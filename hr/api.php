<?php
/**
 * HR panel API (called by hr/hr.js only). Logged-in HR + CSRF token required for everything.
 * POST JSON: {"action": "...", ...}   Answer: {"status":"success"|"error","msg":"...","jobs":[...]}
 *
 * Actions: list | save {id?, title, location, experience, visible} | toggle {id, visible}
 *          delete {id} | reorder {ids: [...]} | password {current, new, confirm}
 */
require __DIR__ . '/../includes/hr-auth.php';

hr_security_headers();
header('Content-Type: application/json; charset=UTF-8');

function api_out(bool $ok, string $msg = '', array $extra = [], int $http = 200): void
{
    http_response_code($http);
    echo json_encode(['status' => $ok ? 'success' : 'error', 'msg' => $msg] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    api_out(false, 'Method not allowed.', [], 405);
}

// Same-site requests only (the browser sends Origin on fetch POST)
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
    api_out(false, 'Invalid request.', [], 403);
}

if (!hr_logged_in()) {
    api_out(false, 'Your session has ended. Please log in again.', ['code' => 'login_required'], 401);
}
if (!hr_csrf_ok($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    api_out(false, 'Your page is out of date. Please reload it.', ['code' => 'csrf'], 403);
}

$raw = (string)file_get_contents('php://input', false, null, 0, 20000);
$in  = json_decode($raw, true);
if (!is_array($in)) {
    api_out(false, 'Invalid request.', [], 400);
}
$action = is_string($in['action'] ?? null) ? $in['action'] : '';

/** Position of an opening in the list, or -1. */
function job_index(array $jobs, $id): int
{
    foreach ($jobs as $i => $j) {
        if ($j['id'] === $id) {
            return $i;
        }
    }
    return -1;
}

/** Same title twice would confuse the "Position" list in the application form. */
function title_taken(array $jobs, string $title, string $exceptId = ''): bool
{
    $key = function_exists('mb_strtolower') ? mb_strtolower($title, 'UTF-8') : strtolower($title);
    foreach ($jobs as $j) {
        $other = function_exists('mb_strtolower') ? mb_strtolower($j['title'], 'UTF-8') : strtolower($j['title']);
        if ($j['id'] !== $exceptId && $other === $key) {
            return true;
        }
    }
    return false;
}

function finish(array $r, string $okMsg): void
{
    if ($r['ok']) {
        api_out(true, $okMsg, ['jobs' => $r['jobs']]);
    }
    api_out(false, $r['msg'], ['jobs' => $r['jobs']], 422);
}

switch ($action) {
    case 'list':
        api_out(true, '', ['jobs' => jobs_load()]);

    case 'save':
        $clean = job_clean($in);
        if (is_string($clean)) {
            api_out(false, $clean, [], 422);
        }
        $id = $in['id'] ?? '';
        if ($id !== '' && $id !== null && !job_valid_id($id)) {
            api_out(false, 'Invalid opening.', [], 400);
        }
        $isNew = ($id === '' || $id === null);
        $r = jobs_update(function (array $jobs) use ($clean, $id, $isNew) {
            if (title_taken($jobs, $clean['title'], $isNew ? '' : $id)) {
                return 'An opening called "' . $clean['title'] . '" already exists. Use a different name (for example add the location).';
            }
            if ($isNew) {
                array_unshift($jobs, ['id' => job_new_id()] + $clean);
                return $jobs;
            }
            $i = job_index($jobs, $id);
            if ($i < 0) {
                return 'This opening was deleted in the meantime. Please reload the page.';
            }
            $jobs[$i] = ['id' => $id] + $clean;
            return $jobs;
        });
        finish($r, $isNew ? 'Opening added.' : 'Changes saved.');

    case 'toggle':
        $id      = $in['id'] ?? '';
        $visible = filter_var($in['visible'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if (!job_valid_id($id) || $visible === null) {
            api_out(false, 'Invalid request.', [], 400);
        }
        $r = jobs_update(function (array $jobs) use ($id, $visible) {
            $i = job_index($jobs, $id);
            if ($i < 0) {
                return 'This opening was deleted in the meantime. Please reload the page.';
            }
            $jobs[$i]['visible'] = $visible;
            return $jobs;
        });
        finish($r, $visible ? 'Now shown on the website.' : 'Hidden from the website.');

    case 'delete':
        $id = $in['id'] ?? '';
        if (!job_valid_id($id)) {
            api_out(false, 'Invalid request.', [], 400);
        }
        $r = jobs_update(function (array $jobs) use ($id) {
            $i = job_index($jobs, $id);
            if ($i < 0) {
                return 'This opening was already deleted.';
            }
            array_splice($jobs, $i, 1);
            return $jobs;
        });
        finish($r, 'Opening deleted.');

    case 'reorder':
        $ids = $in['ids'] ?? null;
        if (!is_array($ids) || count($ids) > JOBS_MAX) {
            api_out(false, 'Invalid request.', [], 400);
        }
        foreach ($ids as $id) {
            if (!job_valid_id($id)) {
                api_out(false, 'Invalid request.', [], 400);
            }
        }
        $r = jobs_update(function (array $jobs) use ($ids) {
            $byId = [];
            foreach ($jobs as $j) {
                $byId[$j['id']] = $j;
            }
            // must be exactly the same openings, only in a new order
            if (count($ids) !== count($byId) || count(array_unique($ids)) !== count($ids)
                || array_diff($ids, array_keys($byId))) {
                return 'The list was changed on another device. The latest list is shown now; please try again.';
            }
            return array_map(fn($id) => $byId[$id], $ids);
        });
        finish($r, 'Order saved.');

    case 'password':
        $s = fn($k) => is_string($in[$k] ?? null) ? $in[$k] : '';
        $err = hr_change_password($s('current'), $s('new'), $s('confirm'));
        if ($err !== '') {
            api_out(false, $err, [], 422);
        }
        api_out(true, 'Password changed. Use the new password next time you log in.');

    default:
        api_out(false, 'Unknown action.', [], 400);
}
