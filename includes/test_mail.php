[15:32, 11/09/2025] ChatGPT: <?php
require 'includes/PHPMailer/PHPMailer.php';
require 'includes/PHPMailer/SMTP.php';
require 'includes/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

mail = new PHPMailer(true);

try 
    // Server settingsmail->isSMTP();
    mail->Host = 'smtp.example.com'; // Use your SMTP hostmail->SMTPAuth = true;
    mail->Username = 'your_email@example.com';mail->Password = 'your_password';
    mail->SMTPSecure = 'tls';mail->Port = 587;

    // Recipients
[15:32, 11/09/2025] ChatGPT: mail->setFrom('your_email@example.com', 'Your Name');mail->addAddress('recipient@example.com', 'Recipient Name');

    // Content
    mail->Subject = 'Test Email';mail->Body    = 'Hello! This is a test email sent using PHPMailer without Composer.';

    mail->send();
    echo 'Message sent successfully!';
 catch (Exceptione) {
    echo "Message failed. Error: {$mail->ErrorInfo}";
}