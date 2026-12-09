<?php
// Redevelopment enquiry (redevelopment.html #redevelopmentform), society documents attached
require __DIR__ . '/../includes/form-helpers.php';

const REDEV_MAX_FILE  = 5 * 1024 * 1024;    // per file
const REDEV_MAX_TOTAL = 15 * 1024 * 1024;   // all files together (keeps the email deliverable)
const REDEV_MAX_COUNT = 10;

require_post();
guard_spam('redevelopment');

$title        = choice('title', ['Mr.', 'Mrs.', 'Ms.', 'Shri.', 'Dr.']);
$full_name    = field('full_name', 100);
$email        = field('email', 254);
$phone        = field('phone', 25);
$designation  = field('designation', 80);
$society_name = field('name', 150);        // field name "name" = Society Name
$location     = field('firm_name', 150);   // field name "firm_name" = Location

if ($full_name === '' || $email === '' || $phone === '' || $designation === '' || $society_name === '' || $location === '') {
    respond('required_missing');
}
if (!valid_email($email)) {
    respond('invalid_email');
}
if (!valid_phone($phone)) {
    respond('invalid_phone');
}

// Documents: at least one, PDF / JPG / PNG / DOC / DOCX, 5 MB each, 15 MB total
$files = uploaded_files('Document');
if (!$files) {
    respond('file_required', 'Please attach at least one society document.');
}
if (count($files) > REDEV_MAX_COUNT) {
    respond('invalid_file', 'Please attach at most ' . REDEV_MAX_COUNT . ' files.');
}
$attachments = [];
$total       = 0;
foreach ($files as $f) {
    $doc = check_upload($f, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'], REDEV_MAX_FILE);
    if (!$doc['ok']) {
        respond($doc['code'], $doc['msg'] . ' (' . basename((string)$f['name']) . ')');
    }
    $total += strlen($doc['data']);
    if ($total > REDEV_MAX_TOTAL) {
        respond('file_too_large', 'All files together must be 15 MB or smaller.');
    }
    $attachments[] = $doc;
}

$rows = [
    ['Title',        $title],
    ['Full Name',    $full_name,    'strong'],
    ['Email',        $email,        'link'],
    ['Phone',        $phone],
    ['Designation',  $designation],
    ['Society Name', $society_name, 'strong'],
    ['Location',     $location],
];

$sent = send_form_mail(
    'contactakrutii@gmail.com',
    "New Redevelopment Enquiry - $full_name",
    email_plain('Redevelopment Enquiry Details', $rows),
    email_html('New Redevelopment Enquiry', $rows, 'Sent from the redevelopment form on akrutideveloper.com'),
    $email,
    $attachments,
    ['Sender: ' . MAIL_FROM_ADDRESS, 'Organization: Akruti Developer']
);

respond($sent ? 'success' : 'mail_failed', $sent ? 'Thank you! Your redevelopment enquiry has been submitted successfully.' : null);
