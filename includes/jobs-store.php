<?php
/**
 * Career openings store - no database, one JSON file: data/jobs.json
 *
 * Used by:  forms/jobs.php (public list for career.html)  and  hr/api.php (HR panel).
 *
 * - The file is created the first time HR saves something in the HR panel (akrutideveloper.com/hr/).
 *   Until then the list in jobs_seed() below is shown (the openings that used to be hard-coded in career.html).
 * - Every save keeps the previous version as data/jobs.backup.json and writes atomically (temp file + rename),
 *   so a half-written file can never break the career page.
 * - IMPORTANT: when you re-upload the website later, do NOT overwrite or delete the /data/ folder on the server.
 *   It holds HR's live list (and the HR password if HR changed it).
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

const JOBS_DATA_DIR = __DIR__ . '/../data';
const JOBS_FILE     = JOBS_DATA_DIR . '/jobs.json';
const JOBS_BACKUP   = JOBS_DATA_DIR . '/jobs.backup.json';
const JOBS_LOCK     = JOBS_DATA_DIR . '/jobs.lock';
const JOBS_MAX      = 100;

// Max length per field. Title max 80 = the "designation" limit in forms/career.php.
const JOB_LIMITS = ['title' => 80, 'location' => 60, 'experience' => 40];

/** First-run list (shown until HR saves the list once). */
function jobs_seed(): array
{
    $rows = [
        ['seed01', 'Project Manager',           'Pune', '10–15+ years'],
        ['seed02', 'Manager - Sales Executive', 'Pune', '2+ years'],
        ['seed03', 'Architect',                 'Pune', '2+ years'],
        ['seed04', 'Purchase Head',             'Pune', '2+ years'],
        ['seed05', 'HR Recruiter',              'Pune', '0–1+ years'],
        ['seed06', 'Marketing Executive',       'Pune', '3+ years'],
        ['seed07', 'Site Engineer',             'Pune', '4+ years'],
    ];
    return array_map(fn($r) => [
        'id' => $r[0], 'title' => $r[1], 'location' => $r[2], 'experience' => $r[3], 'visible' => true,
    ], $rows);
}

/* ------------------------------------------------------------------
   Reading
------------------------------------------------------------------ */

/** All openings in display order (HR panel). */
function jobs_load(): array
{
    if (!is_file(JOBS_FILE)) {
        return jobs_seed();
    }
    foreach ([JOBS_FILE, JOBS_BACKUP] as $file) {
        $jobs = jobs_read_file($file);
        if ($jobs !== null) {
            return $jobs;
        }
        error_log("jobs-store: could not read {$file}");
    }
    return [];
}

/** Openings HR marked "Show on website" - only the fields the public page needs. */
function jobs_public(): array
{
    $out = [];
    foreach (jobs_load() as $j) {
        if ($j['visible']) {
            $out[] = ['title' => $j['title'], 'location' => $j['location'], 'experience' => $j['experience']];
        }
    }
    return $out;
}

/** null when the file is missing or not valid JSON. */
function jobs_read_file(string $file): ?array
{
    if (!is_file($file)) {
        return null;
    }
    $fp = @fopen($file, 'rb');
    if (!$fp) {
        return null;
    }
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    $doc = json_decode((string)$raw, true);
    if (!is_array($doc) || !isset($doc['jobs']) || !is_array($doc['jobs'])) {
        return null;
    }
    $jobs = [];
    foreach ($doc['jobs'] as $j) {
        if (!is_array($j) || !job_valid_id($j['id'] ?? null)) {
            continue;
        }
        $clean = job_clean($j);
        if (is_array($clean)) {
            $jobs[] = ['id' => $j['id']] + $clean;
        }
    }
    return $jobs;
}

/* ------------------------------------------------------------------
   Validation
------------------------------------------------------------------ */

function job_valid_id($id): bool
{
    return is_string($id) && preg_match('/^[a-z0-9]{4,24}$/', $id) === 1;
}

function job_new_id(): string
{
    return 'j' . bin2hex(random_bytes(6));
}

/** One line of text: no control characters, single spaces, trimmed, max length. '' if not a string. */
function job_text($v, int $max): string
{
    if (!is_string($v)) {
        return '';
    }
    if (!preg_match('//u', $v)) {
        $v = preg_replace('/[^\x20-\x7E]/', '', $v) ?? '';
    }
    $v = preg_replace('/[\p{C}\s]+/u', ' ', $v) ?? '';
    $v = trim($v);
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

/**
 * Clean the editable fields of one opening.
 * Returns ['title','location','experience','visible'] or an error message (string).
 */
function job_clean(array $in)
{
    $out = [];
    $names = ['title' => 'Position', 'location' => 'Location', 'experience' => 'Experience'];
    foreach (JOB_LIMITS as $key => $max) {
        $out[$key] = job_text($in[$key] ?? '', $max);
        if ($out[$key] === '') {
            return "Please fill in {$names[$key]}.";
        }
    }
    $out['visible'] = filter_var($in['visible'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true;
    return $out;
}

/* ------------------------------------------------------------------
   Writing
------------------------------------------------------------------ */

/** Create data/ (with a deny-all .htaccess, in case the uploaded one is missing). */
function jobs_ensure_dir(): bool
{
    if (!is_dir(JOBS_DATA_DIR) && !@mkdir(JOBS_DATA_DIR, 0755, true)) {
        error_log('jobs-store: cannot create ' . JOBS_DATA_DIR);
        return false;
    }
    $ht = JOBS_DATA_DIR . '/.htaccess';
    if (!is_file($ht)) {
        @file_put_contents($ht, "# HR data - never served to the browser\n"
            . "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n"
            . "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n");
    }
    return is_writable(JOBS_DATA_DIR);
}

/** Write any JSON file in data/ atomically (temp file + rename). */
function data_write_json(string $file, array $doc): bool
{
    if (!jobs_ensure_dir()) {
        return false;
    }
    $json = json_encode($doc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) {
        @unlink($tmp);
        error_log("jobs-store: cannot write {$tmp}");
        return false;
    }
    @chmod($tmp, 0640);
    if (!@rename($tmp, $file)) {
        @unlink($tmp);
        error_log("jobs-store: cannot replace {$file}");
        return false;
    }
    return true;
}

/**
 * Change the list safely: lock, load, let $change edit the list, save.
 * $change(array $jobs) returns the new list (array) or an error message (string).
 * Returns ['ok' => bool, 'jobs' => current list, 'msg' => error message or ''].
 */
function jobs_update(callable $change, string $by = 'hr'): array
{
    if (!jobs_ensure_dir()) {
        return ['ok' => false, 'jobs' => jobs_load(), 'msg' => 'The server cannot save the list (the data folder is not writable). Please contact IT.'];
    }
    $lock = @fopen(JOBS_LOCK, 'c');
    if ($lock) {
        flock($lock, LOCK_EX);
    }
    try {
        $jobs   = jobs_load();
        $result = $change($jobs);
        if (is_string($result)) {
            return ['ok' => false, 'jobs' => $jobs, 'msg' => $result];
        }
        $result = array_values($result);
        if (count($result) > JOBS_MAX) {
            return ['ok' => false, 'jobs' => $jobs, 'msg' => 'You can keep up to ' . JOBS_MAX . ' openings. Please delete old ones first.'];
        }
        if (is_file(JOBS_FILE)) {
            @copy(JOBS_FILE, JOBS_BACKUP);
        }
        $doc = ['version' => 1, 'updated_at' => gmdate('c'), 'updated_by' => $by, 'jobs' => $result];
        if (!data_write_json(JOBS_FILE, $doc)) {
            return ['ok' => false, 'jobs' => $jobs, 'msg' => 'The list could not be saved. Please try again or contact IT.'];
        }
        return ['ok' => true, 'jobs' => $result, 'msg' => ''];
    } finally {
        if ($lock) {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
