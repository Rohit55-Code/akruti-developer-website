<?php
// Public list of open positions for career.html (assets/js/career.js).
// Only the openings HR marked "Show on website" in the HR panel (/hr/), in HR's order.
// Answer: {"status":"success","jobs":[{"title":"...","location":"...","experience":"..."}]}
ini_set('display_errors', '0');
ini_set('log_errors', '1');

require __DIR__ . '/../includes/jobs-store.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET' && $method !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD');
    echo json_encode(['status' => 'error', 'msg' => 'Method not allowed.']);
    exit;
}

echo json_encode(
    ['status' => 'success', 'jobs' => jobs_public()],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
