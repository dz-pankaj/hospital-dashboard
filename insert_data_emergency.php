<?php
require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Trim and get all values
    $fullName = trim($_POST['full_name'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $emergencyType = trim($_POST['emergency_type'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // ✅ Validation
    if (empty($fullName) || empty($phoneNumber) || empty($location) || empty($emergencyType) || empty($message)) {
        echo "❌ Please fill in all required fields.";
        exit;
    }

    if (!preg_match('/^\d{10}$/', $phoneNumber)) {
        echo "❌ Invalid phone number format. Must be 10 digits.";
        exit;
    }

    // ✅ Prepare SQL
    $stmt = $conn->prepare("
        INSERT INTO emergency_request (full_name, phone_number, location, emergency_type, message, requested_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");

    if (!$stmt) {
        echo "❌ Database error: " . $conn->error;
        exit;
    }

    // ✅ Bind and execute
    $stmt->bind_param("sssss", $fullName, $phoneNumber, $location, $emergencyType, $message);

    if ($stmt->execute()) {
        echo "✅ Emergency request submitted successfully!";
    } else {
        echo "❌ Failed to submit emergency request. Please try again.";
    }

    $stmt->close();
} else {
    echo "Invalid request method.";
}

$conn->close();
