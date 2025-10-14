<?php
session_start();
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$enteredOtp = trim($data['otp'] ?? '');

if (!isset($_SESSION['phone_otp']) || !isset($_SESSION['phone_otp_time'])) {
    echo json_encode(["valid" => false, "message" => "OTP not found. Please request again."]);
    exit;
}

if (time() - $_SESSION['phone_otp_time'] > 300) { // OTP expires after 5 minutes
    unset($_SESSION['phone_otp'], $_SESSION['phone_otp_time']);
    echo json_encode(["valid" => false, "message" => "OTP expired."]);
    exit;
}

if ((string)$_SESSION['phone_otp'] === (string)$enteredOtp) {
    unset($_SESSION['phone_otp'], $_SESSION['phone_otp_time']);
    echo json_encode(["valid" => true]);
} else {
    echo json_encode(["valid" => false, "message" => "Invalid OTP."]);
}
