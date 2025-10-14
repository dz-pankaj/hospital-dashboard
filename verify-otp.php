<?php
session_start();
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$otp = trim($data['otp'] ?? '');

// Check if OTP session exists
if (
    !isset($_SESSION['email_otp'], $_SESSION['email_otp_email'], $_SESSION['email_otp_time'])
) {
    echo json_encode(["valid" => false, "message" => "No OTP found. Please request a new one."]);
    exit;
}

// Check expiration (5 minutes)
if (time() - $_SESSION['email_otp_time'] > 300) {
    unset($_SESSION['email_otp'], $_SESSION['email_otp_email'], $_SESSION['email_otp_time']);
    echo json_encode(["valid" => false, "message" => "OTP expired. Please request a new one."]);
    exit;
}

// Compare OTP
if ($otp === $_SESSION['email_otp']) {
    $_SESSION['otp_verified'] = true;
    unset($_SESSION['email_otp'], $_SESSION['email_otp_time']); // Remove used OTP
    echo json_encode(["valid" => true, "message" => "OTP verified successfully."]);
} else {
    echo json_encode(["valid" => false, "message" => "Invalid OTP."]);
}
