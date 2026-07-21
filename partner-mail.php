<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* ==========================
       RECEIVER EMAIL
    ========================== */
    $to = "contactakrutii@gmail.com";

    /* ==========================
       SANITIZE & VALIDATE INPUTS
    ========================== */
    $full_name   = trim(filter_input(INPUT_POST, 'full_name',   FILTER_SANITIZE_SPECIAL_CHARS));
    $email       = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone       = trim(filter_input(INPUT_POST, 'phone',       FILTER_SANITIZE_SPECIAL_CHARS));
    $firm_name   = trim(filter_input(INPUT_POST, 'firm_name',   FILTER_SANITIZE_SPECIAL_CHARS));
    $address     = trim(filter_input(INPUT_POST, 'address',     FILTER_SANITIZE_SPECIAL_CHARS));
    $rera_number = trim(filter_input(INPUT_POST, 'rera_number', FILTER_SANITIZE_SPECIAL_CHARS));

    if (!$email || empty($full_name)) {
        echo "<script>alert('Invalid form submission. Please check your email and name.'); window.history.back();</script>";
        exit;
    }

    /* ==========================
       MAHARASHTRA RERA VALIDATION
    ========================== */
    $rera_number = strtoupper($rera_number);
    $mh_rera_pattern = '/^A\d{11}$/';

    if (empty($rera_number)) {
        echo "<script>alert('RERA number is required.'); window.history.back();</script>";
        exit;
    }

    if (!preg_match($mh_rera_pattern, $rera_number)) {
        echo "<script>alert('Invalid Maharashtra RERA number. Format should be A12345678901'); window.history.back();</script>";
        exit;
    }

    /* ==========================
       FILE UPLOAD VALIDATION
    ========================== */
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];

    if (empty($_FILES['rera_certificate']['tmp_name'])) {
        echo "<script>alert('RERA certificate is required.'); window.history.back();</script>";
        exit;
    }

    if (!in_array($_FILES['rera_certificate']['type'], $allowed_types)) {
        echo "<script>alert('Invalid file type. Upload PDF, JPG, or PNG only.'); window.history.back();</script>";
        exit;
    }

    if ($_FILES['rera_certificate']['size'] > 2 * 1024 * 1024) {
        echo "<script>alert('File too large. Maximum 2MB allowed.'); window.history.back();</script>";
        exit;
    }

    $file_tmp  = $_FILES['rera_certificate']['tmp_name'];
    $file_name = preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES['rera_certificate']['name']));
    $file_type = $_FILES['rera_certificate']['type'];
    $file_data = chunk_split(base64_encode(file_get_contents($file_tmp)));

    /* ==========================
       EMAIL SUBJECT
    ========================== */
    $subject = "New Channel Partner Registration - {$full_name}";

    /* ==========================
       PLAIN TEXT BODY
    ========================== */
    $plain  = "Channel Partner / RERA Registration Details\n\n";
    $plain .= "Full Name   : {$full_name}\n";
    $plain .= "Email       : {$email}\n";
    $plain .= "Phone       : {$phone}\n";
    $plain .= "Firm Name   : {$firm_name}\n";
    $plain .= "Address     :\n{$address}\n\n";
    $plain .= "RERA Number : {$rera_number}\n";

    /* ==========================
       HTML EMAIL BODY
    ========================== */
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
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>New Channel Partner Registration</h2>
            <p style='margin:4px 0 0;color:#cce5f6;font-size:13px;'>Akruti Developer Website</p>
          </td>
        </tr>

        <tr>
          <td style='padding:28px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0'>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Full Name</span><br>
                <span style='color:#222;font-size:15px;font-weight:600;'>{$full_name}</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Email</span><br>
                <span style='color:#0071bb;font-size:15px;'>{$email}</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Phone</span><br>
                <span style='color:#222;font-size:15px;'>{$phone}</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Firm Name</span><br>
                <span style='color:#222;font-size:15px;'>{$firm_name}</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Address</span><br>
                <p style='color:#444;font-size:15px;line-height:1.6;margin:6px 0 0;'>{$address}</p>
              </td></tr>

              <tr><td style='padding:8px 0;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>RERA Number</span><br>
                <span style='color:#222;font-size:15px;font-weight:600;'>{$rera_number}</span>
              </td></tr>

            </table>
          </td>
        </tr>

        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>Sent from the channel partner form on akrutideveloper.com</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";

    /* ==========================
       EMAIL HEADERS (multipart/mixed)
    ========================== */
    $boundary      = md5(uniqid());
    $innerboundary = md5(uniqid() . "inner");

    $headers  = "From: \"Akruti Developer\" <info@akrutideveloper.com>\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: info@akrutideveloper.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"";

    /* ==========================
       BUILD EMAIL MESSAGE
    ========================== */
    // Multipart/alternative inner block (plain + HTML)
    $message  = "--{$boundary}\r\n";
    $message .= "Content-Type: multipart/alternative; boundary=\"{$innerboundary}\"\r\n\r\n";

    $message .= "--{$innerboundary}\r\n";
    $message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $message .= $plain . "\r\n";

    $message .= "--{$innerboundary}\r\n";
    $message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $message .= $html . "\r\n";

    $message .= "--{$innerboundary}--\r\n";

    // Attach RERA certificate
    $message .= "--{$boundary}\r\n";
    $message .= "Content-Type: {$file_type}; name=\"{$file_name}\"\r\n";
    $message .= "Content-Disposition: attachment; filename=\"{$file_name}\"\r\n";
    $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $message .= $file_data . "\r\n";

    $message .= "--{$boundary}--";

    /* ==========================
       SEND EMAIL
       -f flag required for GoDaddy shared hosting
    ========================== */
    if (mail($to, $subject, $message, $headers, "-f info@akrutideveloper.com")) {
        echo "<script>alert('Thank you! Your details have been submitted successfully.'); window.location.href='channel-partner.html';</script>";
    } else {
        echo "<script>alert('Mail sending failed. Please try again later.'); window.history.back();</script>";
    }
    exit;
}
