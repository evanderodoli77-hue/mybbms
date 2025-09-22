<?php
require_once __DIR__ . '/../../config.php';
if (!isset($_SESSION['user'])) json_response(['error'=>'Unauthorized'], 401);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

function send_email($to, $subject, $message) {
    require_once __DIR__ . '/../../includes/PHPMailer.php';
    require_once __DIR__ . '/../../includes/SMTP.php';
    require_once __DIR__ . '/../../includes/Exception.php';
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Correct host
        $mail->SMTPAuth = true;
        $mail->Username = 'evanderodoli77@gmail.com'; // Your Gmail address
        $mail->Password = 'miol xors wqiu lcem'; // Your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('evanderodoli77@gmail.com', 'BBMS'); // Use your Gmail address
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true); // Optional: send HTML emails
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        return ['status'=>'sent'];
    } catch (PHPMailer\PHPMailer\Exception $e) {
        return ['status'=>'error', 'error'=>$mail->ErrorInfo];
    }
}

if ($action === 'list') {
    $rows = db()->query("SELECT id, to_email, subject, message, status, created_at FROM email_logs ORDER BY id DESC")->fetchAll();
    json_response(['rows'=>$rows]);
} elseif ($action === 'create') {
    require_post();
    $to = $_POST['to_email'];
    $subject = $_POST['subject'];
    $msg = $_POST['message'];
    
    $send = send_email($to, $subject, $msg);
    
    $stmt = db()->prepare("INSERT INTO email_logs (to_email, subject, message, status) VALUES (?,?,?,?)");
    $stmt->execute([$to, $subject, $msg, $send['status']]);
    json_response(['ok'=>true, 'status'=>$send['status']]);
} elseif ($action === 'update') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("UPDATE email_logs SET to_email=?, subject=?, message=? WHERE id=?");
    $stmt->execute([$_POST['to_email'], $_POST['subject'], $_POST['message'], $id]);
    json_response(['ok'=>true]);
} elseif ($action === 'delete') {
    require_post();
    $id = (int)$_POST['id'];
    $stmt = db()->prepare("DELETE FROM email_logs WHERE id=?");
    $stmt->execute([$id]);
    json_response(['ok'=>true]);
}
json_response(['error'=>'Unknown action'], 400);