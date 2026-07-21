<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  exit;
}

// Collect fields
$first_name = trim($_POST['first_name']  ?? '');
$last_name  = trim($_POST['last_name']   ?? '');
$email      = trim($_POST['email']       ?? '');
$mobile     = trim($_POST['full_mobile'] ?: ($_POST['mobile'] ?? ''));
$country    = trim($_POST['country']     ?? '');
$city       = trim($_POST['city']        ?? '');
$project    = trim($_POST['project']     ?? '');
$event_loc  = trim($_POST['event_location'] ?? '');
$consent    = isset($_POST['consent']) ? 'Yes' : 'No';

$full_name  = "$first_name $last_name";

// Basic validation
if ($first_name === '' || $last_name === '' || $email === '' || $mobile === '') {
  echo "required_missing";
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo "invalid_email";
  exit;
}

$to      = "contactakrutii@gmail.com";
$subject = "$full_name - Home Fest Enquiry";

// ── Plain text fallback ──
$plain  = "New Home Fest Registration\n\n";
$plain .= "Name      : $full_name\n";
$plain .= "Email     : $email\n";
$plain .= "Mobile    : $mobile\n";
if ($country !== '')   $plain .= "Country   : $country\n";
if ($city !== '')      $plain .= "City      : $city\n";
if ($project !== '')   $plain .= "Project   : $project\n";
if ($event_loc !== '') $plain .= "Event Loc : $event_loc\n";
$plain .= "Consent   : $consent\n";

// ── Optional rows for HTML (only shown if value present) ──
$optional_rows = "";
if ($country !== '') {
  $optional_rows .= "
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Country</span><br>
                <span style='color:#222;font-size:15px;'>$country</span>
              </td></tr>";
}
if ($city !== '') {
  $optional_rows .= "
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>City</span><br>
                <span style='color:#222;font-size:15px;'>$city</span>
              </td></tr>";
}
if ($project !== '') {
  $optional_rows .= "
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Project Interested In</span><br>
                <span style='color:#222;font-size:15px;'>$project</span>
              </td></tr>";
}
if ($event_loc !== '') {
  $optional_rows .= "
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Event Location</span><br>
                <span style='color:#222;font-size:15px;'>$event_loc</span>
              </td></tr>";
}

// ── HTML body (same style as careermail.php) ──
$html = "
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f4f4f4;padding:30px 0;'>
    <tr><td align='center'>
      <table width='560' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:8px;overflow:hidden;'>

        <tr>
          <td style='background:#0071bb;padding:24px 32px;'>
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>New Home Fest Registration</h2>
            <p style='margin:4px 0 0;color:#cce5f6;font-size:13px;'>Akruti Developer Website</p>
          </td>
        </tr>

        <tr>
          <td style='padding:28px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0'>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Name</span><br>
                <span style='color:#222;font-size:15px;font-weight:600;'>$full_name</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Email</span><br>
                <span style='color:#0071bb;font-size:15px;'>$email</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Mobile</span><br>
                <span style='color:#222;font-size:15px;'>$mobile</span>
              </td></tr>

              $optional_rows

              <tr><td style='padding:8px 0;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Consent Given</span><br>
                <span style='color:#222;font-size:15px;'>$consent</span>
              </td></tr>

            </table>
          </td>
        </tr>

        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>Sent from the NRI Home Fest registration form on akrutideveloper.com</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";

// ── Build multipart message ──
$boundary      = md5(uniqid());
$innerboundary = md5(uniqid() . "inner");

$headers  = "From: $full_name <info@akrutideveloper.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Return-Path: info@akrutideveloper.com\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "X-Priority: 1\r\n";
$headers .= "Importance: High\r\n";
$headers .= "Precedence: normal\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

$message  = "--$boundary\r\n";
$message .= "Content-Type: multipart/alternative; boundary=\"$innerboundary\"\r\n\r\n";

$message .= "--$innerboundary\r\n";
$message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
$message .= $plain . "\r\n";

$message .= "--$innerboundary\r\n";
$message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
$message .= $html . "\r\n";

$message .= "--$innerboundary--\r\n";
$message .= "--$boundary--";

// ── Send (AJAX response) ──
if (mail($to, $subject, $message, $headers, "-f info@akrutideveloper.com")) {
  echo "success";
} else {
  echo "error";
}
exit;
