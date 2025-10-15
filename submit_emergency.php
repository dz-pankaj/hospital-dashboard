<?php
require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST['full_name'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $emergencyType = trim($_POST['emergency_type'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($fullName) || empty($phoneNumber) || empty($location) || empty($emergencyType) || empty($message)) {
        echo "❌ Please fill in all required fields.";
        exit;
    }

    if (!preg_match('/^\d{10}$/', $phoneNumber)) {
        echo "❌ Invalid phone number format. Must be 10 digits.";
        exit;
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO emergency_request (full_name, phone_number, location, emergency_type, message, requested_at) VALUES (?, ?, ?, ?, ?, NOW())");

    if (!$stmt) {
        echo "❌ Database Error: " . $conn->error;
        exit;
    }

    $stmt->bind_param("sssss", $fullName, $phoneNumber, $location, $emergencyType, $message);

    if ($stmt->execute()) {
        echo "✅ Emergency request submitted successfully!";
    } else {
        echo "❌ Submission failed. Try again later.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
