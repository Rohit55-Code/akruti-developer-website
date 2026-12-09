<?php
// Channel Partner form (channel-partner.html #partnerForm), RERA certificate attached
require __DIR__ . '/../includes/form-helpers.php';

require_post();
guard_spam('partner');

$full_name   = field('full_name', 100);
$email       = field('email', 254);
$phone       = field('phone', 25);
$firm_name   = field('firm_name', 120);
$address     = field('address', 500, true);
$rera_number = strtoupper(field('rera_number', 20));

if ($full_name === '' || $email === '' || $phone === '' || $firm_name === '' || $address === '' || $rera_number === '') {
    respond('required_missing');
}
if (!valid_email($email)) {
    respond('invalid_email');
}
if (!valid_phone($phone)) {
    respond('invalid_phone');
}
// Maharashtra RERA agent number: A + 11 digits
if (!preg_match('/^A\d{11}$/', $rera_number)) {
    respond('invalid_rera');
}

// RERA certificate: required, PDF / JPG / PNG only, max 2 MB
$files = uploaded_files('rera_certificate');
if (count($files) !== 1) {
    respond('file_required', 'Please attach your RERA certificate (PDF, JPG or PNG).');
}
$cert = check_upload($files[0], ['pdf', 'jpg', 'jpeg', 'png'], 2 * 1024 * 1024);
if (!$cert['ok']) {
    respond($cert['code'], $cert['msg']);
}

$rows = [
    ['Full Name',   $full_name,   'strong'],
    ['Email',       $email,       'link'],
    ['Phone',       $phone],
    ['Firm Name',   $firm_name],
    ['Address',     $address,     'para'],
    ['RERA Number', $rera_number, 'strong'],
];

$sent = send_form_mail(
    'contactakrutii@gmail.com',
    "New Channel Partner Registration - $full_name",
    email_plain('Channel Partner / RERA Registration Details', $rows),
    email_html('New Channel Partner Registration', $rows, 'Sent from the channel partner form on akrutideveloper.com'),
    $email,
    [$cert]
);

respond($sent ? 'success' : 'mail_failed', $sent ? 'Thank you! Your details have been submitted successfully.' : null);
