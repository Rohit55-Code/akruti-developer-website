<?php
// Brochure popup (abt.html, antaaya.html, antaaya-villas.html).
// On success the visitor gets a download link to forms/brochure-download.php (the PDFs in /brochures/ are not public).
require __DIR__ . '/../includes/form-helpers.php';
require __DIR__ . '/../includes/brochures.php';

require_post();
guard_spam('brochure');

if (field('form_type') !== 'brochure_form') {
    respond('invalid_request');
}

$key = field('brochure', 20);
if (!isset(BROCHURES[$key])) {
    respond('invalid_request');
}

$title   = choice('title', ['Mr.', 'Ms.', 'Mrs.', 'Dr.']);
$first   = field('first_name', 60);
$last    = field('last_name', 60);
$email   = field('email', 254);
$country = field('country', 40);
$phone   = field('phone', 25);

if ($first === '' || $last === '' || $email === '' || $phone === '' || $country === '') {
    respond('required_missing');
}
if (!valid_email($email)) {
    respond('invalid_email');
}
if (!valid_phone($phone)) {
    respond('invalid_phone');
}

$brochure  = BROCHURES[$key]['name'];
$full_name = trim("$title $first $last");

$rows = [
    ['Name',               $full_name, 'strong'],
    ['Email',              $email,     'link'],
    ['Phone',              $phone],
    ['Country',            $country],
    ['Brochure Requested', $brochure,  'strong'],
];

$sent = send_form_mail(
    'contactakrutii@gmail.com',
    "Brochure Download Request - $brochure",
    email_plain('New Brochure Download Request', $rows),
    email_html('Brochure Download Request', $rows, 'Sent from the brochure download popup on akrutideveloper.com'),
    $email
);

if (!$sent) {
    respond('mail_failed');
}

// Let this visitor download this brochure for the next 30 minutes.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$_SESSION['brochure_ok'][$key] = time();

respond('success', 'Thank you! Your brochure is downloading.', ['download' => '/forms/brochure-download.php?b=' . rawurlencode($key)]);
