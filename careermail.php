<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "hrakruti1@gmail.com";

    $name        = isset($_POST["name"])        ? trim($_POST["name"])        : "";
    $email       = isset($_POST["email"])       ? trim($_POST["email"])       : "";
    $phone       = isset($_POST["phone"])       ? trim($_POST["phone"])       : "";
    $designation = isset($_POST["designation"]) ? trim($_POST["designation"]) : "";
    $msg         = isset($_POST["message"])     ? trim($_POST["message"])     : "";

    $subject = "New Career Application - $name";

    $boundary = md5(uniqid());

    $headers  = "From: Akruti Developer <info@akrutideveloper.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Return-Path: info@akrutideveloper.com\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

    // Plain text fallback
    $plain  = "New Career Application\n\n";
    $plain .= "Name        : $name\n";
    $plain .= "Email       : $email\n";
    $plain .= "Phone       : $phone\n";
    $plain .= "Applied For : $designation\n\n";
    $plain .= "Message:\n$msg";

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
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>New Career Application</h2>
            <p style='margin:4px 0 0;color:#cce5f6;font-size:13px;'>Akruti Developer Website</p>
          </td>
        </tr>

        <tr>
          <td style='padding:28px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0'>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Name</span><br>
                <span style='color:#222;font-size:15px;font-weight:600;'>$name</span>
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
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Applied For</span><br>
                <span style='color:#222;font-size:15px;'>$designation</span>
              </td></tr>

              <tr><td style='padding:12px 0 0;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Message</span><br>
                <p style='color:#444;font-size:15px;line-height:1.6;margin:6px 0 0;'>$msg</p>
              </td></tr>

            </table>
          </td>
        </tr>

        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>Sent from the career form on akrutideveloper.com</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";

    // Build multipart message — plain text first, then HTML, then attachment
    $innerboundary = md5(uniqid() . "inner");

    $message  = "--$boundary\r\n";
    $message .= "Content-Type: multipart/alternative; boundary=\"$innerboundary\"\r\n\r\n";
    $message .= "--$innerboundary\r\n";
    $message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $message .= $plain . "\r\n";
    $message .= "--$innerboundary\r\n";
    $message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $message .= $html . "\r\n";
    $message .= "--$innerboundary--\r\n";

    // Attach resume if uploaded
    $file_tmp  = $_FILES["resume"]["tmp_name"];
    $file_name = $_FILES["resume"]["name"];
    $file_type = $_FILES["resume"]["type"];

    if (!empty($file_tmp)) {
        $file_content = chunk_split(base64_encode(file_get_contents($file_tmp)));
        $message .= "--$boundary\r\n";
        $message .= "Content-Type: $file_type; name=\"$file_name\"\r\n";
        $message .= "Content-Disposition: attachment; filename=\"$file_name\"\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $message .= $file_content . "\r\n";
    }

    $message .= "--$boundary--";

    if (mail($to, $subject, $message, $headers, "-f info@akrutideveloper.com")) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}
