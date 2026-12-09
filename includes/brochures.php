<?php
// Brochure list shared by forms/brochure-request.php (form) and forms/brochure-download.php (download).
// To add a brochure: put the PDF in /brochures/, add a key here and set data-brochure="<key>" on the page's Download Brochure button.
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(404);
    exit;
}

// PDFs live here (the folder is closed to direct web access by its own .htaccess)
const BROCHURE_DIR = __DIR__ . '/../brochures/';

// file   = PDF name inside /brochures/
// page   = project page the visitor is sent to when the download is not unlocked yet
// legacy = old file name from the site root, so old shared links (/ABT%20Launching%20Soon.pdf) still work
const BROCHURES = [
    'abt'     => ['name' => 'ABT',            'file' => 'abt-brochure.pdf',            'page' => 'abt.html',            'legacy' => 'ABT Launching Soon.pdf'],
    'antaaya' => ['name' => 'Antaaya',        'file' => 'antaaya-brochure.pdf',        'page' => 'antaaya.html',        'legacy' => 'Antaaya Comming Soon.pdf'],
    'avl'     => ['name' => 'Antaaya Villas', 'file' => 'antaaya-villas-brochure.pdf', 'page' => 'antaaya-villas.html', 'legacy' => 'AVL Launching Soon.pdf'],
];
