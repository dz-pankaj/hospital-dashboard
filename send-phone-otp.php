<?php
require_once 'vendor/autoload.php'; // Ensure Twilio is installed via Composer

use Twilio\Rest\Client;

session_start();
header("Content-Type: application/json");

// Get phone number from request
$data = json_decode(file_get_contents("php://input"), true);
$phone = $data['phone'] ?? '';

if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
    echo json_encode(["success" => false, "message" => "Invalid phone number"]);
    exit;
}

// Generate OTP and store it in session
$otp = rand(100000, 999999);
$_SESSION['phone_otp'] = (string)$otp;
$_SESSION['phone_otp_time'] = time();

// Twilio credentials (replace with your own)
$account_sid = 'YOUR_TWILIO_SID';
$auth_token = 'YOUR_TWILIO_AUTH_TOKEN';
$twilio_number = 'YOUR_TWILIO_PHONE_NUMBER';

try {
    $client = new Client($account_sid, $auth_token);

    $message = $client->messages->create(
        $phone, // To number (must be in international format like +91xxxxxxxxxx)
        [
            'from' => $twilio_number,
            'body' => "Your OTP for verification is: $otp. Valid for 5 minutes."
        ]
    );

    echo json_encode(["success" => true]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Failed to send OTP. Error: " . $e->getMessage()]);
}
