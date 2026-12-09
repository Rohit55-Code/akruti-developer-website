<?php
// NRI Corner -> Enquire Now tab (nri-corner.html #nriform)
require __DIR__ . '/../includes/form-helpers.php';

require_post();
guard_spam('nri_enquiry');

$first_name = field('first_name', 60);
$last_name  = field('last_name', 60);
$email      = field('email', 254);
// full_mobile = number WITH country code (filled by intl-tel-input); mobile = fallback if JS failed
$mobile     = field('full_mobile', 25) ?: field('mobile', 25);
$project    = field('project', 80);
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
    ['Project Interested In', $project],
    ['Consent Given',         $consent],
];

$sent = send_form_mail(
    'contactakrutii@gmail.com',
    "New NRI Enquiry - $full_name",
    email_plain('New NRI Enquiry', $rows),
    email_html('New NRI Enquiry', $rows, 'Sent from the NRI enquiry form on akrutideveloper.com'),
    $email
);

respond($sent ? 'success' : 'mail_failed', $sent ? 'Thank you! Your enquiry has been submitted successfully.' : null);
