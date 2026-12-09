<?php
// Career page form (career.html #careerForm) -> HR inbox, resume attached
require __DIR__ . '/../includes/form-helpers.php';

require_post();
guard_spam('career');

$name        = field('name', 100);
$email       = field('email', 254);
$phone       = field('phone', 25);
$designation = field('designation', 80);
$msg         = field('message', 3000, true);

if ($name === '' || $email === '' || $phone === '' || $designation === '') {
    respond('required_missing');
}
if (!valid_email($email)) {
    respond('invalid_email');
}
if (!valid_phone($phone)) {
    respond('invalid_phone');
}

// Resume: required, PDF / DOC / DOCX only, max 5 MB
$files = uploaded_files('resume');
if (count($files) !== 1) {
    respond('file_required', 'Please attach your resume (PDF, DOC or DOCX).');
}
$resume = check_upload($files[0], ['pdf', 'doc', 'docx'], 5 * 1024 * 1024);
if (!$resume['ok']) {
    respond($resume['code'], $resume['msg']);
}

$rows = [
    ['Name',        $name,  'strong'],
    ['Email',       $email, 'link'],
    ['Phone',       $phone],
    ['Applied For', $designation],
    ['Message',     $msg,   'para'],
];

$sent = send_form_mail(
    'hrakruti1@gmail.com',
    "New Career Application - $name",
    email_plain('New Career Application', $rows),
    email_html('New Career Application', $rows, 'Sent from the career form on akrutideveloper.com'),
    $email,
    [$resume]
);

respond($sent ? 'success' : 'mail_failed', $sent ? 'Your application has been submitted! We will get back to you soon.' : null);
