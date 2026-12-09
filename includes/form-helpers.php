<?php
/**
 * Shared helpers for every form handler on akrutideveloper.com.
 *
 * Used by every handler in /forms/: contact.php, brochure-request.php, career.php,
 *          nri-enquiry.php, nri-home-fest.php, channel-partner.php, redevelopment.php
 *
 * What it does:
 *  - reads POST fields safely (no arrays, no control characters, max length)
 *  - validates email / phone
 *  - escapes everything that goes into the HTML email
 *  - blocks bots (hidden honeypot field + per-IP rate limit)
 *  - checks uploads by extension AND real file signature (not the browser's MIME type)
 *  - builds and sends the multipart email with native mail() (GoDaddy-friendly, -f sender kept)
 *  - answers JSON to the site's fetch() calls, or a small HTML page if JavaScript is off
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

// Never print PHP warnings into the response (it breaks the AJAX "success" check). Log them instead.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

const MAIL_FROM_ADDRESS = 'info@akrutideveloper.com';
const MAIL_FROM_NAME    = 'Akruti Developer';
const MAIL_ENVELOPE     = '-f info@akrutideveloper.com';   // required on GoDaddy shared hosting
const SITE_PHONE        = '+91 8007-44-9944';

const HONEYPOT_FIELD    = 'hp_field';   // hidden input in every form; humans never fill it
const RATE_LIMIT_MAX    = 6;            // max submissions per IP, per form...
const RATE_LIMIT_WINDOW = 600;          // ...in 10 minutes

/* ------------------------------------------------------------------
   Responses
------------------------------------------------------------------ */

const FORM_MESSAGES = [
    'success'          => 'Thank you! Your details have been submitted successfully.',
    'required_missing' => 'Please fill in all required fields.',
    'invalid_email'    => 'Please enter a valid email address.',
    'invalid_phone'    => 'Please enter a valid phone number (digits only, with country code if outside India).',
    'invalid_rera'     => 'Invalid Maharashtra RERA number. Format: A followed by 11 digits, e.g. A12345678901.',
    'invalid_option'   => 'Please choose an option from the list.',
    'file_required'    => 'Please attach the required document.',
    'invalid_file'     => 'This file type is not allowed.',
    'file_too_large'   => 'The file is too large.',
    'rate_limited'     => 'Too many submissions from your connection. Please try again in a few minutes.',
    'mail_failed'      => 'We could not send your request right now. Please try again later or call us on ' . SITE_PHONE . '.',
    'invalid_request'  => 'Invalid request.',
];

/** True when the request came from the site's fetch() code (it sends Accept: application/json). */
function wants_json(): bool
{
    return stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false
        || !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
}

/**
 * Send the answer and stop.
 * JSON for the website's JavaScript: {"status":"success"|"error","code":"...","msg":"..."}
 * Plain HTML page when the browser posted the form without JavaScript.
 */
function respond(string $code, ?string $message = null, array $extra = []): void
{
    $ok  = ($code === 'success');
    $msg = $message ?? (FORM_MESSAGES[$code] ?? FORM_MESSAGES['invalid_request']);

    if (wants_json()) {
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode(['status' => $ok ? 'success' : 'error', 'code' => $code, 'msg' => $msg] + $extra);
        exit;
    }

    // No-JavaScript fallback: simple page with a way back to the form.
    $back = '/home.html';   // root-absolute: the handlers run from /forms/
    $ref  = $_SERVER['HTTP_REFERER'] ?? '';
    if ($ref !== '' && parse_url($ref, PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ?? '')) {
        $back = $ref;
    }
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<title>' . ($ok ? 'Thank you' : 'Please check the form') . ' | Akruti Developer</title></head>'
       . '<body style="font-family:Arial,sans-serif;max-width:560px;margin:60px auto;padding:0 16px;color:#222;">'
       . '<h2 style="color:#0071bb;">' . ($ok ? 'Thank you' : 'Please check the form') . '</h2>'
       . '<p>' . h($msg) . '</p>'
       . '<p><a href="' . h($back) . '" style="color:#0071bb;">&larr; Back to the website</a></p>'
       . '</body></html>';
    exit;
}

/* ------------------------------------------------------------------
   Request guards
------------------------------------------------------------------ */

/** Only POST; also catches uploads bigger than PHP's post_max_size (PHP then empties $_POST). */
function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        respond('invalid_request');
    }
    if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        respond('file_too_large', 'The upload is too large. Please attach smaller files.');
    }
}

/** Honeypot + rate limit. A filled honeypot gets a fake "success" so bots don't learn anything. */
function guard_spam(string $bucket): void
{
    $hp = $_POST[HONEYPOT_FIELD] ?? '';
    if (!is_string($hp) || trim($hp) !== '') {
        respond('success');
    }
    if (rate_limited($bucket)) {
        respond('rate_limited');
    }
}

/** File-based counter per IP + form in the system temp folder. Fails open if the folder isn't writable. */
function rate_limited(string $bucket): bool
{
    $dir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'akruti_form_rl';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true)) {
        return false;
    }
    $ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $file = $dir . DIRECTORY_SEPARATOR . md5($bucket . '|' . $ip);
    $fp   = @fopen($file, 'c+');
    if (!$fp) {
        return false;
    }
    flock($fp, LOCK_EX);
    $now  = time();
    $hits = json_decode((string)stream_get_contents($fp), true);
    $hits = is_array($hits) ? $hits : [];
    $hits = array_values(array_filter($hits, fn($t) => is_int($t) && $t > $now - RATE_LIMIT_WINDOW));
    $limited = count($hits) >= RATE_LIMIT_MAX;
    if (!$limited) {
        $hits[] = $now;
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($hits));
    flock($fp, LOCK_UN);
    fclose($fp);
    return $limited;
}

/* ------------------------------------------------------------------
   Input
------------------------------------------------------------------ */

/**
 * Read one POST field as a clean string.
 * - arrays (name[]=x) become '' instead of crashing trim()
 * - control characters (CR/LF etc.) are removed, so a value can never add an email header
 * - $multiline keeps line breaks (for messages / addresses only; never use those in headers)
 */
function field(string $key, int $max = 200, bool $multiline = false): string
{
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) {
        return '';
    }
    if (!preg_match('//u', $v)) {
        // invalid UTF-8: keep only plain printable ASCII
        $v = preg_replace('/[^\x20-\x7E\n\t]/', '', $v) ?? '';
    }
    if ($multiline) {
        $v = str_replace(["\r\n", "\r"], "\n", $v);
        $v = preg_replace('/[^\P{C}\n\t]+/u', '', $v) ?? '';
    } else {
        $v = preg_replace('/\p{C}+/u', ' ', $v) ?? '';
    }
    $v = trim($v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

/** Field restricted to a fixed list of choices ('' if it isn't one of them). */
function choice(string $key, array $allowed): string
{
    $v = field($key, 120);
    return in_array($v, $allowed, true) ? $v : '';
}

function valid_email(string $email): bool
{
    return $email !== '' && strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** 7–15 digits, optional +, spaces, dashes, dots, brackets. */
function valid_phone(string $phone): bool
{
    if (!preg_match('/^\+?[0-9\s\-().]{7,25}$/', $phone)) {
        return false;
    }
    $digits = strlen(preg_replace('/\D/', '', $phone));
    return $digits >= 7 && $digits <= 15;
}

/** Escape for the HTML email. */
function h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ------------------------------------------------------------------
   Uploads (checked by extension + file signature, never by the browser's MIME type)
------------------------------------------------------------------ */

const UPLOAD_TYPES = [
    'pdf'  => ['mime' => 'application/pdf', 'magic' => ["%PDF-"]],
    'jpg'  => ['mime' => 'image/jpeg',      'magic' => ["\xFF\xD8\xFF"]],
    'jpeg' => ['mime' => 'image/jpeg',      'magic' => ["\xFF\xD8\xFF"]],
    'png'  => ['mime' => 'image/png',       'magic' => ["\x89PNG\r\n\x1A\n"]],
    'doc'  => ['mime' => 'application/msword', 'magic' => ["\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"]],
    'docx' => ['mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'magic' => ["PK\x03\x04"]],
];

/** Turn $_FILES[$key] (single or name[] multiple) into a list of single-file arrays. */
function uploaded_files(string $key): array
{
    if (empty($_FILES[$key]) || !is_array($_FILES[$key])) {
        return [];
    }
    $f = $_FILES[$key];
    if (!is_array($f['name'])) {
        return ($f['error'] === UPLOAD_ERR_NO_FILE) ? [] : [$f];
    }
    $list = [];
    foreach ($f['name'] as $i => $name) {
        if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $list[] = [
            'name'     => $name,
            'tmp_name' => $f['tmp_name'][$i] ?? '',
            'error'    => $f['error'][$i] ?? UPLOAD_ERR_NO_FILE,
            'size'     => $f['size'][$i] ?? 0,
        ];
    }
    return $list;
}

/**
 * Validate one uploaded file. Returns ['ok'=>true,'name','mime','data'] or ['ok'=>false,'code','msg'].
 * $allowedExt e.g. ['pdf','doc','docx'];  $maxBytes e.g. 5 * 1024 * 1024
 */
function check_upload(array $file, array $allowedExt, int $maxBytes): array
{
    $maxMb = round($maxBytes / 1048576, 1);
    $list  = strtoupper(implode(', ', $allowedExt));

    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || (int)$file['size'] > $maxBytes) {
        return ['ok' => false, 'code' => 'file_too_large', 'msg' => "Each file must be {$maxMb} MB or smaller."];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'code' => 'invalid_file', 'msg' => 'The file could not be uploaded. Please try again.'];
    }

    $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true) || !isset(UPLOAD_TYPES[$ext])) {
        return ['ok' => false, 'code' => 'invalid_file', 'msg' => "Allowed file types: {$list}."];
    }

    $data = (string)file_get_contents($file['tmp_name']);
    $sigOk = false;
    foreach (UPLOAD_TYPES[$ext]['magic'] as $magic) {
        if (strncmp($data, $magic, strlen($magic)) === 0) {
            $sigOk = true;
            break;
        }
    }
    if (!$sigOk) {
        return ['ok' => false, 'code' => 'invalid_file', 'msg' => "The file content doesn't match a real {$list} file."];
    }

    $base = pathinfo((string)$file['name'], PATHINFO_FILENAME);
    $base = trim(preg_replace('/[^A-Za-z0-9._-]+/', '_', $base) ?? '', '._') ?: 'document';
    return [
        'ok'   => true,
        'name' => substr($base, 0, 80) . '.' . $ext,
        'mime' => UPLOAD_TYPES[$ext]['mime'],
        'data' => $data,
    ];
}

/* ------------------------------------------------------------------
   Email building + sending
------------------------------------------------------------------ */

/**
 * $rows: list of [label, value, style]   style: 'strong' | 'link' | 'text' (default) | 'para' (multi-line)
 * Empty values are skipped.
 */
function email_html(string $title, array $rows, string $footer): string
{
    $label = "color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;";
    $out   = '';
    $rows  = array_values(array_filter($rows, fn($r) => ($r[1] ?? '') !== ''));
    $last  = count($rows) - 1;
    foreach ($rows as $i => $r) {
        [$name, $value] = $r;
        $style  = $r[2] ?? 'text';
        $border = ($i === $last) ? '' : 'border-bottom:1px solid #eeeeee;';
        if ($style === 'para') {
            $out .= "<tr><td style='padding:12px 0 0;{$border}'><span style='{$label}'>" . h($name) . "</span><br>"
                  . "<p style='color:#444;font-size:15px;line-height:1.6;margin:6px 0 0;'>" . nl2br(h($value)) . "</p></td></tr>";
            continue;
        }
        $styles   = [
            'strong' => 'color:#222;font-size:15px;font-weight:600;',
            'link'   => 'color:#0071bb;font-size:15px;',
        ];
        $valStyle = $styles[$style] ?? 'color:#222;font-size:15px;';
        $out .= "<tr><td style='padding:8px 0;{$border}'><span style='{$label}'>" . h($name) . "</span><br>"
              . "<span style='{$valStyle}'>" . h($value) . "</span></td></tr>";
    }

    return "<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f4f4;padding:30px 0;'>
    <tr><td align='center'>
      <table width='560' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:8px;overflow:hidden;'>
        <tr>
          <td style='background:#0071bb;padding:24px 32px;'>
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>" . h($title) . "</h2>
            <p style='margin:4px 0 0;color:#cce5f6;font-size:13px;'>Akruti Developer Website</p>
          </td>
        </tr>
        <tr>
          <td style='padding:28px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0'>{$out}</table>
          </td>
        </tr>
        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>" . h($footer) . "</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>";
}

/** Plain-text version of the same rows. */
function email_plain(string $title, array $rows): string
{
    $out = $title . "\n\n";
    foreach ($rows as $r) {
        if (($r[1] ?? '') === '') {
            continue;
        }
        $out .= (($r[2] ?? '') === 'para')
            ? "\n{$r[0]}:\n{$r[1]}\n"
            : str_pad($r[0], 14) . ": {$r[1]}\n";
    }
    return $out;
}

/** UTF-8 safe subject (Marathi/Hindi names etc.). Input is already free of CR/LF via field(). */
function encode_subject(string $subject): string
{
    $subject = preg_replace('/[\r\n]+/', ' ', $subject) ?? '';
    if (!preg_match('/[^\x20-\x7E]/', $subject)) {
        return $subject;
    }
    return function_exists('mb_encode_mimeheader')
        ? mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n")
        : '=?UTF-8?B?' . base64_encode($subject) . '?=';
}

/**
 * Send multipart/mixed (plain + HTML, optional attachments) with native mail().
 * $replyTo must already be validated with valid_email().
 * $attachments: list of ['name','mime','data'] from check_upload().
 * $extraHeaders: complete header lines, e.g. 'Organization: Akruti Developer'.
 */
function send_form_mail(string $to, string $subject, string $plain, string $html,
                        string $replyTo = '', array $attachments = [], array $extraHeaders = []): bool
{
    $mixed = 'mix_' . bin2hex(random_bytes(12));
    $alt   = 'alt_' . bin2hex(random_bytes(12));

    $headers   = [];
    $headers[] = 'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM_ADDRESS . '>';
    if ($replyTo !== '' && valid_email($replyTo)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $headers[] = 'Return-Path: ' . MAIL_FROM_ADDRESS;
    foreach ($extraHeaders as $line) {
        $headers[] = preg_replace('/[\r\n]+/', ' ', $line);
    }
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: multipart/mixed; boundary="' . $mixed . '"';

    $body  = "--{$mixed}\r\n";
    $body .= "Content-Type: multipart/alternative; boundary=\"{$alt}\"\r\n\r\n";
    $body .= "--{$alt}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: quoted-printable\r\n\r\n";
    $body .= quoted_printable_encode($plain) . "\r\n";
    $body .= "--{$alt}\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: quoted-printable\r\n\r\n";
    $body .= quoted_printable_encode($html) . "\r\n";
    $body .= "--{$alt}--\r\n";

    foreach ($attachments as $a) {
        $body .= "--{$mixed}\r\n";
        $body .= "Content-Type: {$a['mime']}; name=\"{$a['name']}\"\r\n";
        $body .= "Content-Disposition: attachment; filename=\"{$a['name']}\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($a['data'])) . "\r\n";
    }
    $body .= "--{$mixed}--";

    return mail($to, encode_subject($subject), $body, implode("\r\n", $headers), MAIL_ENVELOPE);
}
