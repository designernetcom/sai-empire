<?php
// Start with an empty error string
$error = "";

// -------------------------
// Validation
// -------------------------
if (!isset($_POST['name']) || trim($_POST['name']) == "") {
    $error .= "\nName is required";
} elseif (!preg_match('/^[a-zA-Z\s]*$/', $_POST['name'])) {
    $error .= "\nEnter valid Name";
}

if (!isset($_POST['email']) || trim($_POST['email']) == "") {
    $error .= "\nEmail is required";
} elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $error .= "\nEnter valid Email Id";
}

if (!isset($_POST['phone']) || trim($_POST['phone']) == "") {
    $error .= "\nPhone is required";
} elseif (!preg_match('/^\d{10}$/', $_POST['phone'])) {
    $error .= "\nEnter valid 10 digit Phone Number";
}

if (!isset($_POST['message']) || trim($_POST['message']) == "") {
    $error .= "\nMessage is required";
}

// -------------------------
// If error → return back
// -------------------------
if ($error != "") {
    echo $error;
    exit;
}

// -------------------------
// Send Email using PHPMailer
// -------------------------
require 'PHPMailer/PHPMailerAutoload.php';

$mail = new PHPMailer;
$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = true;
$mail->Username = 'enquiryformnetcom@gmail.com';                 // SMTP username
$mail->Password = 'wtglpiuuhfqjgfdu';                           // SMTP password
$mail->SMTPSecure = 'ssl';
$mail->Port = 465;

$mail->From = 'saiempire26@gmail.com';  // Sender
$mail->FromName = 'Sai Empire Website';
$mail->addAddress('saiempire26@gmail.com'); // Admin email

// Build email body
$message_body  = "<html><body><table border=1 cellpadding=8>";
$message_body .= "<tr><td colspan='2' style='color:#C50B33; font-size:18px;'><b>Contact Request</b></td></tr>";
$message_body .= "<tr><td>Name:</td><td>" . htmlspecialchars($_POST['name']) . "</td></tr>";
$message_body .= "<tr><td>Email:</td><td>" . htmlspecialchars($_POST['email']) . "</td></tr>";
$message_body .= "<tr><td>Phone:</td><td>" . htmlspecialchars($_POST['phone']) . "</td></tr>";
$message_body .= "<tr><td>Message:</td><td>" . nl2br(htmlspecialchars($_POST['message'])) . "</td></tr>";
$message_body .= "</table></body></html>";

$mail->isHTML(true);
$mail->Subject = 'Sai Empire Services (OPC) PVT. LTD. - New Contact';
$mail->Body    = $message_body;

// -------------------------
// Send mail
// -------------------------
if (!$mail->send()) {
    echo "Sorry, error occurred. Please try again.";
} else {
    echo "sent";

    // -------------------------
    // Auto-reply to user
    // -------------------------
    $reply = new PHPMailer;
    $reply->isSMTP();
    $reply->Host = "smtp.gmail.com";
    $reply->SMTPAuth = true;
    $reply->Username = 'enquiryformnetcom@gmail.com';
    $reply->Password = 'wtglpiuuhfqjgfdu';
    $reply->SMTPSecure = 'ssl';
    $reply->Port = 465;

    $reply->From = 'saiempire26@gmail.com';
    $reply->FromName = 'Sai Empire Services';
    $reply->addAddress($_POST['email']); // user email

    $reply->isHTML(true);
    $reply->Subject = 'Sai Empire Services (OPC) PVT. LTD.';
    $reply->Body    = "Thank you for contacting us. We will get back to you soon.";

    $reply->send();
}
?>
