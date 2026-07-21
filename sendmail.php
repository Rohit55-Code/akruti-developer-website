<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Identify which form is sending
    $form_type = isset($_POST["form_type"]) ? trim($_POST["form_type"]) : "";

    // Your email (receiver)
    $to = "contactakrutii@gmail.com";

    // ------------------------------------------
    // BROCHURE POPUP FORM (AJAX)
    // ------------------------------------------
    if ($form_type === "brochure_form") {

        // Collect brochure popup fields
        $title   = isset($_POST["title"])      ? trim($_POST["title"])      : "";
        $first   = isset($_POST["first_name"]) ? trim($_POST["first_name"]) : "";
        $last    = isset($_POST["last_name"])  ? trim($_POST["last_name"])  : "";
        $email   = isset($_POST["email"])      ? trim($_POST["email"])      : "";
        $country = isset($_POST["country"])    ? trim($_POST["country"])    : "";
        $phone   = isset($_POST["phone"])      ? trim($_POST["phone"])      : "";

        // Full name for display
        $full_name = trim("$title $first $last");

        // Get brochure name sent from JS
        $brochure = isset($_POST["brochure_name"]) ? trim($_POST["brochure_name"]) : "Brochure";

        // Email subject
        $subject = "Brochure Download Request - $brochure";

        // ── Plain text fallback ──
        $plain  = "New Brochure Download Request\n\n";
        $plain .= "Name     : $full_name\n";
        $plain .= "Email    : $email\n";
        $plain .= "Phone    : $phone\n";
        $plain .= "Country  : $country\n";
        $plain .= "Brochure : $brochure\n";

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
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>Brochure Download Request</h2>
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
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Phone</span><br>
                <span style='color:#222;font-size:15px;'>$phone</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Country</span><br>
                <span style='color:#222;font-size:15px;'>$country</span>
              </td></tr>

              <tr><td style='padding:8px 0;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Brochure Requested</span><br>
                <span style='color:#222;font-size:15px;font-weight:600;'>$brochure</span>
              </td></tr>

            </table>
          </td>
        </tr>

        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>Sent from the brochure download popup on akrutideveloper.com</p>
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

        $headers  = "From: Akruti Developer <info@akrutideveloper.com>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Return-Path: info@akrutideveloper.com\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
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
        exit();
    }

    // Unknown form fallback
    echo "invalid";
    exit();
}
