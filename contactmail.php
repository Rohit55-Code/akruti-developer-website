<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $form_type = isset($_POST["form_type"]) ? trim($_POST["form_type"]) : "";

  if ($form_type === "contact_form") {

    $name     = isset($_POST["name"])     ? trim($_POST["name"])     : "";
    $email    = isset($_POST["email"])    ? trim($_POST["email"])    : "";
    $phone    = isset($_POST["phone"])    ? trim($_POST["phone"])    : "";
    $category = isset($_POST["category"]) ? trim($_POST["category"]) : "";
    $project  = isset($_POST["project"])  ? trim($_POST["project"])  : "";
    $budget   = isset($_POST["budget"])   ? trim($_POST["budget"])   : "";
    $msg      = isset($_POST["message"])  ? trim($_POST["message"])  : "";

    $to      = "contactakrutii@gmail.com";
    $subject = "New Contact Enquiry - Akruti Developer";

    $boundary = md5(uniqid());

    $headers  = "From: \"Akruti Developer\" <info@akrutideveloper.com>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: info@akrutideveloper.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"";

    // Plain text version
    $plain  = "New Contact Enquiry\n\n";
    $plain .= "Name     : {$name}\n";
    $plain .= "Email    : {$email}\n";
    $plain .= "Phone    : {$phone}\n";
    $plain .= "Category : {$category}\n";
    $plain .= "Project  : {$project}\n";
    $plain .= "Budget   : {$budget}\n\n";
    $plain .= "Message:\n{$msg}";

    // HTML version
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
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>New Contact Enquiry</h2>
            <p style='margin:4px 0 0;color:#cce5f6;font-size:13px;'>Akruti Developer Website</p>
          </td>
        </tr>

        <tr>
          <td style='padding:28px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0'>
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Name</span><br>
                <span style='color:#222;font-size:15px;font-weight:600;'>{$name}</span>
              </td></tr>
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Email</span><br>
                <span style='color:#0071bb;font-size:15px;'>{$email}</span>
              </td></tr>
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Phone</span><br>
                <span style='color:#222;font-size:15px;'>{$phone}</span>
              </td></tr>
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Category</span><br>
                <span style='color:#222;font-size:15px;'>{$category}</span>
              </td></tr>
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Project</span><br>
                <span style='color:#222;font-size:15px;'>{$project}</span>
              </td></tr>
              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Budget</span><br>
                <span style='color:#222;font-size:15px;'>{$budget}</span>
              </td></tr>
              <tr><td style='padding:12px 0 0;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;'>Message</span><br>
                <p style='color:#444;font-size:15px;line-height:1.6;margin:6px 0 0;'>{$msg}</p>
              </td></tr>
            </table>
          </td>
        </tr>

        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>Sent from the contact form on akrutideveloper.com</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";

    $message  = "--{$boundary}\r\n";
    $message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $message .= $plain . "\r\n";
    $message .= "--{$boundary}\r\n";
    $message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $message .= $html . "\r\n";
    $message .= "--{$boundary}--";

    $additional_params = "-f info@akrutideveloper.com";

    if (mail($to, $subject, $message, $headers, $additional_params)) {
      echo json_encode(["status" => "success"]);
    } else {
      echo json_encode(["status" => "error", "msg" => "mail() failed"]);
    }

    exit();
  }

  echo json_encode(["status" => "error", "msg" => "Invalid form type"]);
  exit();
}

echo json_encode(["status" => "error", "msg" => "Invalid request method"]);
