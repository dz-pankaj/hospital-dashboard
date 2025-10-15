<?php
// send_pending_emails.php - Script to send queued emails

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require 'conn.php';

echo "Starting email sending process...\n";

// Fetch pending emails
$result = $conn->query("SELECT * FROM pending_emails WHERE sent = 0 ORDER BY created_at ASC LIMIT 10");

if ($result->num_rows === 0) {
    echo "No pending emails to send.\n";
    exit;
}

$sent_count = 0;
$failed_count = 0;

while ($row = $result->fetch_assoc()) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'pankaj.dazonn@gmail.com';
        $mail->Password   = 'kqfn lvhv fuyv rtnp';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('pankaj.dazonn@gmail.com', 'Mirai Hospital');
        $mail->addAddress($row['to_email']);
        $mail->isHTML(true);
        $mail->Subject = $row['subject'];
        $mail->Body    = $row['body'];

        $mail->send();

        // Mark as sent
        $update_stmt = $conn->prepare("UPDATE pending_emails SET sent = 1 WHERE id = ?");
        $update_stmt->bind_param("i", $row['id']);
        $update_stmt->execute();
        $update_stmt->close();

        $sent_count++;
        echo "Sent email to {$row['to_email']} - {$row['subject']}\n";
    } catch (Exception $e) {
        $failed_count++;
        echo "Failed to send email to {$row['to_email']}: {$mail->ErrorInfo}\n";
    }
}

echo "Process complete. Sent: $sent_count, Failed: $failed_count\n";
