<?php
/**
 * HR panel security (hr/index.php, hr/api.php). No database.
 *
 *  - Login: username + password from includes/hr-config.php (password hash; data/hr-password.json wins after a change)
 *  - Session cookie only for /hr/ (HttpOnly, Secure on HTTPS, SameSite=Strict), new session id at login
 *  - Logged out after 30 minutes without activity, and always after 8 hours
 *  - Changing the password logs out every other device
 *  - 5 wrong logins from one connection = locked for 15 minutes
 *  - CSRF token on every form / API call
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require __DIR__ . '/hr-config.php';
require_once __DIR__ . '/jobs-store.php';

const HR_IDLE_TIMEOUT    = 30 * 60;
const HR_MAX_SESSION     = 8 * 3600;
const HR_LOGIN_MAX_FAILS = 5;
const HR_LOGIN_WINDOW    = 15 * 60;
const HR_MIN_PASSWORD    = 10;
const HR_PASSWORD_FILE   = JOBS_DATA_DIR . '/hr-password.json';

/* ------------------------------------------------------------------
   Headers for every HR page / API answer
------------------------------------------------------------------ */

function hr_security_headers(): void
{
    header('Cache-Control: no-store, max-age=0');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; "
        . "font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; form-action 'self'; "
        . "frame-ancestors 'none'; base-uri 'none'");
}

/* ------------------------------------------------------------------
   Session
------------------------------------------------------------------ */

function hr_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function hr_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    // cookie only for the /hr/ folder: the public website never receives it
    $path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/hr/index.php')), '/') . '/';
    session_name('akruti_hr');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => $path,
        'secure'   => hr_is_https(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

/** Short fingerprint of the current password hash: a password change ends all other sessions. */
function hr_password_fingerprint(): string
{
    return substr(hash('sha256', hr_password_hash()), 0, 16);
}

function hr_logged_in(): bool
{
    hr_session_start();
    $s = $_SESSION['hr'] ?? null;
    if (!is_array($s)) {
        return false;
    }
    $now = time();
    if ($now - (int)($s['last'] ?? 0) > HR_IDLE_TIMEOUT
        || $now - (int)($s['since'] ?? 0) > HR_MAX_SESSION
        || !hash_equals(hr_password_fingerprint(), (string)($s['pw'] ?? ''))) {
        hr_logout();
        return false;
    }
    $_SESSION['hr']['last'] = $now;
    return true;
}

function hr_login(): void
{
    hr_session_start();
    session_regenerate_id(true);
    $_SESSION = [
        'hr'   => ['user' => HR_USERNAME, 'since' => time(), 'last' => time(), 'pw' => hr_password_fingerprint()],
        'csrf' => bin2hex(random_bytes(32)),
    ];
}

function hr_logout(): void
{
    hr_session_start();
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'],
        'httponly' => true, 'samesite' => 'Strict',
    ]);
    session_destroy();
}

/* ------------------------------------------------------------------
   CSRF
------------------------------------------------------------------ */

function hr_csrf_token(): string
{
    hr_session_start();
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function hr_csrf_ok($token): bool
{
    hr_session_start();
    return is_string($token) && $token !== ''
        && is_string($_SESSION['csrf'] ?? null) && hash_equals($_SESSION['csrf'], $token);
}

/* ------------------------------------------------------------------
   Password
------------------------------------------------------------------ */

function hr_password_hash(): string
{
    static $hash = null;
    if ($hash !== null) {
        return $hash;
    }
    $hash = HR_PASSWORD_HASH;
    if (is_file(HR_PASSWORD_FILE)) {
        $d = json_decode((string)@file_get_contents(HR_PASSWORD_FILE), true);
        if (is_array($d) && is_string($d['hash'] ?? null) && strpos($d['hash'], '$') === 0) {
            $hash = $d['hash'];
        }
    }
    return $hash;
}

function hr_check_credentials(string $user, string $pass): bool
{
    $userOk = hash_equals(strtolower(HR_USERNAME), strtolower(trim($user)));
    $passOk = password_verify($pass, hr_password_hash());   // always checked, so timing doesn't reveal the username
    return $userOk && $passOk;
}

/** Returns '' on success or an error message. */
function hr_change_password(string $current, string $new, string $confirm): string
{
    if (!password_verify($current, hr_password_hash())) {
        return 'Your current password is not correct.';
    }
    if ($new !== $confirm) {
        return 'The new passwords do not match.';
    }
    $len = function_exists('mb_strlen') ? mb_strlen($new, 'UTF-8') : strlen($new);
    if ($len < HR_MIN_PASSWORD || $len > 72) {
        return 'Use ' . HR_MIN_PASSWORD . ' to 72 characters for the new password.';
    }
    if (!preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) {
        return 'The new password needs at least one letter and one number.';
    }
    if (password_verify($new, hr_password_hash())) {
        return 'The new password must be different from the current one.';
    }
    $doc = ['hash' => password_hash($new, PASSWORD_DEFAULT), 'changed_at' => gmdate('c')];
    if (!data_write_json(HR_PASSWORD_FILE, $doc)) {
        return 'The password could not be saved. Please contact IT.';
    }
    // keep THIS session logged in; other devices are logged out (fingerprint changed)
    $_SESSION['hr']['pw'] = substr(hash('sha256', $doc['hash']), 0, 16);
    return '';
}

/* ------------------------------------------------------------------
   Login lockout (per connection), stored in the system temp folder
------------------------------------------------------------------ */

function hr_attempts_file(): ?string
{
    $dir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'akruti_hr_login';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true)) {
        return null;
    }
    return $dir . DIRECTORY_SEPARATOR . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function hr_attempts(): array
{
    $file = hr_attempts_file();
    if (!$file || !is_file($file)) {
        return [];
    }
    $list = json_decode((string)@file_get_contents($file), true);
    $now  = time();
    return array_values(array_filter(is_array($list) ? $list : [], fn($t) => is_int($t) && $t > $now - HR_LOGIN_WINDOW));
}

/** Seconds until the next login is allowed (0 = not locked). */
function hr_login_locked(): int
{
    $list = hr_attempts();
    if (count($list) < HR_LOGIN_MAX_FAILS) {
        return 0;
    }
    return max(1, min($list) + HR_LOGIN_WINDOW - time());
}

function hr_login_failed(): void
{
    $file = hr_attempts_file();
    if ($file) {
        $list   = hr_attempts();
        $list[] = time();
        @file_put_contents($file, json_encode($list), LOCK_EX);
    }
}

function hr_login_reset(): void
{
    $file = hr_attempts_file();
    if ($file && is_file($file)) {
        @unlink($file);
    }
}

/** Escape for HTML output. */
function hr_h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
