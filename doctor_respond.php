<?php
// doctor_respond.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
header("Content-Type: application/json");

require 'conn.php';
require 'vendor/autoload.php';

try {
    // Parse input safely
    $raw = file_get_contents("php://input");
    if (!$raw) throw new Exception("No data received");

    $data = json_decode($raw, true);
    if (!is_array($data)) throw new Exception("Invalid JSON format");

    $id = intval($data['id'] ?? 0);
    $decision = trim($data['decision'] ?? '');
    $note = trim($data['note'] ?? '');

    if (!$id || !in_array($decision, ['accepted', 'declined'])) {
        throw new Exception("Invalid input or missing parameters");
    }

    // ✅ Fetch appointment
    $stmt = $conn->prepare("SELECT * FROM appointment_request WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        throw new Exception("Appointment not found");
    }

    $appointment = $res->fetch_assoc();
    $stmt->close();

    // ✅ Update appointment
    $stmt2 = $conn->prepare("UPDATE appointment_request 
        SET status = ?, doctor_response_message = ?, doctor_response_time = NOW() 
        WHERE id = ?");
    $stmt2->bind_param("ssi", $decision, $note, $id);
    if (!$stmt2->execute()) {
        throw new Exception("Database update failed: " . $stmt2->error);
    }
    $stmt2->close();

    // ✅ Email details
    if ($decision === 'accepted') {
        $subject = "Appointment Confirmed";
        $body = "
            <p>Dear {$appointment['full_name']},</p>
            <p>Your appointment with Dr. {$appointment['doctor']} on
            {$appointment['preferred_date']} at {$appointment['preferred_time']}
            has been <strong>confirmed</strong>.</p>
            <p>Doctor's note: " . nl2br(htmlspecialchars($note)) . "</p>
          ";
    } elseif ($decision === 'declined' && strpos($note, 'Cancelled by doctor') !== false) {
        $subject = "Appointment Cancelled";
        $body = "
            <p>Dear {$appointment['full_name']},</p>
            <p>Your appointment with Dr. {$appointment['doctor']} on
            {$appointment['preferred_date']} at {$appointment['preferred_time']}
            has been <strong>cancelled</strong> by the doctor.</p>
            <p>Reason: " . nl2br(htmlspecialchars($note)) . "</p>
          ";
    } else {
        $subject = "Appointment Declined";
        $body = "
            <p>Dear {$appointment['full_name']},</p>
            <p>Your appointment request with Dr. {$appointment['doctor']} on
            {$appointment['preferred_date']} at {$appointment['preferred_time']}
            has been <strong>declined</strong>.</p>
            <p>Reason: " . nl2br(htmlspecialchars($note)) . "</p>
          ";
    }

    // ✅ Insert into pending_emails
    $stmt3 = $conn->prepare("INSERT INTO pending_emails (to_email, subject, body, created_at) VALUES (?, ?, ?, NOW())");
    if (!$stmt3) {
        throw new Exception("Prepare failed for pending_emails: " . $conn->error);
    }
    $stmt3->bind_param("sss", $appointment['email'], $subject, $body);
    if (!$stmt3->execute()) {
        throw new Exception("Failed to insert into pending_emails: " . $stmt3->error);
    }
    $stmt3->close();

    echo json_encode([
        "success" => true,
        "message" => "Appointment response recorded successfully. Email queued for sending."
    ]);
    exit;
} catch (Exception $e) {
    // Catch and return JSON error
    echo json_encode([
        "success" => false,
        "message" => "Server Error: " . $e->getMessage()
    ]);
    exit;
}
