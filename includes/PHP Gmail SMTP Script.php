<?php
require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'evanderodoli77@gmail.com';
    $mail->Password   = 'miol xors wqiu lcem'; // App password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('evanderodoli77@gmail.com', 'BBMS');
    $mail->addAddress('recipient@example.com', 'Recipient');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Gmail SMTP';
    $mail->Body    = 'This email was sent using Gmail SMTP server via PHPMailer.';
    $mail->send();
    echo 'Message sent successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}