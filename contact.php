<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject_input = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($message)) {
        header("Location: index.html?status=error&message=Please+fill+out+all+required+fields");
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'olarihostine@gmail.com';
        $mail->Password   = 'apkr mtpj kmwm annf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('olarihostine@gmail.com', 'Lifetime Plumbing Services');
        $mail->addAddress('olarihostine@gmail.com');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Message: " . ($subject_input ?: "General Inquiry");

        $body  = "<h2>New Message from Lifetime Plumbing Services</h2>";
        $body .= "<p><strong>Name:</strong> {$name}</p>";
        $body .= "<p><strong>Email:</strong> {$email}</p>";
        $body .= "<p><strong>Subject:</strong> " . ($subject_input ?: "N/A") . "</p>";
        $body .= "<p><strong>Message:</strong><br>" . nl2br($message) . "</p>";

        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        header("Location: index.html?status=success#contact");
    } catch (Exception $e) {
        header("Location: index.html?status=error&message=Could+not+send+message");
    }
} else {
    header("Location: index.html");
}
exit;
