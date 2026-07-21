<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $to = "contactakrutii@gmail.com";

    $title        = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS));
    $full_name    = trim(filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email        = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone        = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS));
    $designation  = trim(filter_input(INPUT_POST, 'designation', FILTER_SANITIZE_SPECIAL_CHARS));
    $society_name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $location     = trim(filter_input(INPUT_POST, 'firm_name', FILTER_SANITIZE_SPECIAL_CHARS));

    if (!$email || empty($full_name) || empty($society_name)) {
        die("Invalid form submission. Please fill in all required fields.");
    }

    $subject = "New Redevelopment Enquiry - {$full_name}";

    // Plain text fallback
    $plain  = "Redevelopment Enquiry Details\n\n";
    $plain .= "Title        : {$title}\n";
    $plain .= "Full Name    : {$full_name}\n";
    $plain .= "Email        : {$email}\n";
    $plain .= "Phone        : {$phone}\n";
    $plain .= "Designation  : {$designation}\n";
    $plain .= "Society Name : {$society_name}\n";
    $plain .= "Location     : {$location}\n";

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
            <h2 style='margin:0;color:#ffffff;font-size:18px;font-weight:600;'>New Redevelopment Enquiry</h2>
            <p style='margin:4px 0 0;color:#cce5f6;font-size:13px;'>Akruti Developer Website</p>
          </td>
        </tr>

        <tr>
          <td style='padding:28px 32px;'>
            <table width='100%' cellpadding='0' cellspacing='0'>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Title</span><br>
                <span style='color:#222;font-size:15px;'>{$title}</span>
              </td></tr>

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
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Designation</span><br>
                <span style='color:#222;font-size:15px;'>{$designation}</span>
              </td></tr>

              <tr><td style='padding:8px 0;border-bottom:1px solid #eeeeee;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Society Name</span><br>
                <span style='color:#222;font-size:15px;'>{$society_name}</span>
              </td></tr>

              <tr><td style='padding:8px 0;'>
                <span style='color:#888;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;'>Location</span><br>
                <span style='color:#222;font-size:15px;'>{$location}</span>
              </td></tr>

            </table>
          </td>
        </tr>

        <tr>
          <td style='background:#f9f9f9;padding:16px 32px;border-top:1px solid #eeeeee;'>
            <p style='margin:0;color:#aaa;font-size:12px;'>Sent from the redevelopment form on akrutideveloper.com</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>";

    // File upload validation
    $allowed_types = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    $max_file_size = 25 * 1024 * 1024;
    $total_size = 0;
    $attachments = [];

    if (!empty($_FILES['Document']['tmp_name'][0])) {
        foreach ($_FILES['Document']['tmp_name'] as $key => $tmp_name) {
            if (empty($tmp_name)) continue;

            $file_type = $_FILES['Document']['type'][$key];
            $file_size = $_FILES['Document']['size'][$key];
            $file_name = preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES['Document']['name'][$key]));

            if (!in_array($file_type, $allowed_types)) {
                die("Invalid file type for '{$file_name}'. Upload PDF, JPG, PNG, DOC, or DOCX only.");
            }
            if ($file_size > 5 * 1024 * 1024) {
                die("File '{$file_name}' is too large. Maximum 5MB per file allowed.");
            }
            $total_size += $file_size;
            if ($total_size > $max_file_size) {
                die("Total file size exceeds 25MB.");
            }

            $attachments[] = [
                'name' => $file_name,
                'type' => $file_type,
                'data' => chunk_split(base64_encode(file_get_contents($tmp_name)))
            ];
        }
    }

    // Build email
    $boundary      = md5(uniqid());
    $innerboundary = md5(uniqid() . "inner");

    $headers  = "From: \"Akruti Developer\" <info@akrutideveloper.com>\r\n";
    $headers .= "Sender: info@akrutideveloper.com\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Return-Path: info@akrutideveloper.com\r\n";
    $headers .= "Organization: Akruti Developer\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 3\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"";

    // HTML + plain text part
    $message  = "--{$boundary}\r\n";
    $message .= "Content-Type: multipart/alternative; boundary=\"{$innerboundary}\"\r\n\r\n";
    $message .= "--{$innerboundary}\r\n";
    $message .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $message .= $plain . "\r\n";
    $message .= "--{$innerboundary}\r\n";
    $message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $message .= $html . "\r\n";
    $message .= "--{$innerboundary}--\r\n";

    // Attachments
    foreach ($attachments as $attachment) {
        $message .= "--{$boundary}\r\n";
        $message .= "Content-Type: {$attachment['type']}; name=\"{$attachment['name']}\"\r\n";
        $message .= "Content-Disposition: attachment; filename=\"{$attachment['name']}\"\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $message .= $attachment['data'] . "\r\n";
    }

    $message .= "--{$boundary}--";

    if (mail($to, $subject, $message, $headers, "-f info@akrutideveloper.com")) {
        echo "<script>alert('Thank you! Your redevelopment enquiry has been submitted successfully.'); window.location.href='redevelopment.html';</script>";
    } else {
        echo "<script>alert('Mail sending failed. Please try again later.');</script>";
    }
}
