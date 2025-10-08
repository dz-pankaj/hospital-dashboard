<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName       = trim($_POST['full_name'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $phoneNumber    = trim($_POST['phone_number'] ?? '');
    $department     = trim($_POST['department'] ?? '');
    $doctor         = trim($_POST['doctor'] ?? '');
    $preferredDate  = trim($_POST['preferred_date'] ?? '');
    $preferredTime  = trim($_POST['preferred_time'] ?? '');
    $message        = trim($_POST['message'] ?? '');

    if (!$fullName || !$email || !$phoneNumber || !$department || !$doctor || !$preferredDate || !$preferredTime) {
        echo "❌ Please fill in all required fields.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Invalid email format.";
        exit;
    }

    if (!preg_match('/^\d{10}$/', $phoneNumber)) {
        echo "❌ Invalid phone number format.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO appointment_request 
        (full_name, email, phone_number, department, doctor, preferred_date, preferred_time, message, requested_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    if (!$stmt) {
        echo "❌ DB Error: " . $conn->error;
        exit;
    }

    $stmt->bind_param("ssssssss", $fullName, $email, $phoneNumber, $department, $doctor, $preferredDate, $preferredTime, $message);

    if ($stmt->execute()) {
        echo "✅ Appointment request submitted successfully!";
    } else {
        echo "❌ Submission failed. Try again later.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
