<?php
// Serves a brochure PDF only to visitors who submitted the brochure form in the last 30 minutes.
// The PDFs sit in /brochures/ (no direct access). Old root PDF links are rewritten here by .htaccess.
require __DIR__ . '/../includes/brochures.php';

$key = isset($_GET['b']) && is_string($_GET['b']) ? $_GET['b'] : '';

// Old direct links like /ABT%20Launching%20Soon.pdf arrive here as ?f=<file name without .pdf>
if ($key === '' && isset($_GET['f']) && is_string($_GET['f'])) {
    $asked = $_GET['f'] . '.pdf';
    foreach (BROCHURES as $k => $b) {
        if (strcasecmp($b['file'], $asked) === 0 || strcasecmp($b['legacy'] ?? '', $asked) === 0) {
            $key = $k;
            break;
        }
    }
}

if (!isset(BROCHURES[$key])) {
    http_response_code(404);
    exit('Brochure not found.');
}

session_start();
$granted = $_SESSION['brochure_ok'][$key] ?? 0;
$path    = BROCHURE_DIR . BROCHURES[$key]['file'];

if (!is_int($granted) || $granted < time() - 1800 || !is_file($path)) {
    // Not unlocked (or expired): send them to the project page to fill the form.
    // Root-absolute, because this script runs from /forms/.
    header('Location: /' . BROCHURES[$key]['page'] . '#openPopupBrochure', true, 302);
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . BROCHURES[$key]['file'] . '"');
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
