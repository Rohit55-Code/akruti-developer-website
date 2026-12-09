<?php
// NRI Corner -> NRI Home Fest tab (nri-corner.html #nri-fest-register)
require __DIR__ . '/../includes/form-helpers.php';

require_post();
guard_spam('nri_home_fest');

$first_name = field('first_name', 60);
$last_name  = field('last_name', 60);
$email      = field('email', 254);
// full_mobile = number WITH country code (filled by intl-tel-input); mobile = fallback if JS failed
$mobile     = field('full_mobile', 25) ?: field('mobile', 25);
$country    = field('country', 60);
$city       = field('city', 60);
$project    = field('project', 80);
$event_loc  = field('event_location', 80);
$consent    = field('consent', 10) !== '' ? 'Yes' : 'No';

if ($first_name === '' || $last_name === '' || $email === '' || $mobile === '') {
    respond('required_missing');
}
if (!valid_email($email)) {
    respond('invalid_email');
}
if (!valid_phone($mobile)) {
    respond('invalid_phone');
}

$full_name = "$first_name $last_name";

$rows = [
    ['Name',                  $full_name, 'strong'],
    ['Email',                 $email,     'link'],
    ['Mobile',                $mobile],
    ['Country',               $country],
    ['City',                  $city],
    ['Project Interested In', $project],
    ['Event Location',        $event_loc],
    ['Consent Given',         $consent],
];

// From is always "Akruti Developer" (the visitor's name is only in the body/subject — fixes header injection A2).
$sent = send_form_mail(
    'contactakrutii@gmail.com',
    "$full_name - Home Fest Enquiry",
    email_plain('New Home Fest Registration', $rows),
    email_html('New Home Fest Registration', $rows, 'Sent from the NRI Home Fest registration form on akrutideveloper.com'),
    $email
);

respond($sent ? 'success' : 'mail_failed', $sent ? 'Thank you! Your registration has been submitted successfully.' : null);
