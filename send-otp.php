<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
session_start();
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Invalid email address"]);
    exit;
}

// Generate OTP
$otp = rand(100000, 999999);

// Store in session
$_SESSION['email_otp'] = (string)$otp;
$_SESSION['email_otp_email'] = $email; // <-- Important line
$_SESSION['email_otp_time'] = time();

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username = 'pankaj.dazonn@gmail.com';
    $mail->Password = 'nvpu hofi bqri pdoq';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('pankaj.dazonn@gmail.com', 'Appointment System');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code';
    $mail->Body    = "<h3>Your OTP is: <strong>$otp</strong></h3><p>This code is valid for 5 minutes.</p>";

    $mail->send();
    echo json_encode(["success" => true, "message" => "OTP sent successfully"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Failed to send OTP: {$mail->ErrorInfo}"]);
}
