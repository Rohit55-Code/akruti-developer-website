<?php
// Contact page form (contact.html #contactForm)
require __DIR__ . '/../includes/form-helpers.php';

require_post();
guard_spam('contact');

if (field('form_type') !== 'contact_form') {
    respond('invalid_request');
}

$name     = field('name', 100);
$email    = field('email', 254);
$phone    = field('phone', 25);
$category = field('category', 60);
$project  = field('project', 60);
$budget   = field('budget', 40);
$msg      = field('message', 3000, true);

if ($name === '' || $email === '' || $phone === '' || $category === '' || $project === '' || $budget === '') {
    respond('required_missing');
}
if (!valid_email($email)) {
    respond('invalid_email');
}
if (!valid_phone($phone)) {
    respond('invalid_phone');
}

$rows = [
    ['Name',     $name,  'strong'],
    ['Email',    $email, 'link'],
    ['Phone',    $phone],
    ['Category', $category],
    ['Project',  $project],
    ['Budget',   $budget],
    ['Message',  $msg,   'para'],
];

$sent = send_form_mail(
    'contactakrutii@gmail.com',
    'New Contact Enquiry - Akruti Developer',
    email_plain('New Contact Enquiry', $rows),
    email_html('New Contact Enquiry', $rows, 'Sent from the contact form on akrutideveloper.com'),
    $email
);

respond($sent ? 'success' : 'mail_failed', $sent ? 'Thank you! Your enquiry has been submitted successfully.' : null);
