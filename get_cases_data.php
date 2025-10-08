<?php
include 'conn.php';

header('Content-Type: application/json');

// Initialize counts
$emergencyPending = 0;
$emergencySolved = 0;
$appointmentPending = 0;
$appointmentSolved = 0;

// Emergency cases
$sql_emergency = "SELECT status, COUNT(*) as count FROM emergency_request GROUP BY status";
$result_emergency = $conn->query($sql_emergency);
if ($result_emergency) {
    while ($row = $result_emergency->fetch_assoc()) {
        if ($row['status'] === 'pending') {
            $emergencyPending = (int)$row['count'];
        } elseif ($row['status'] === 'solved' || $row['status'] === 'completed') {
            $emergencySolved = (int)$row['count'];
        }
    }
}

// Appointment cases
$sql_appointment = "SELECT status, COUNT(*) as count FROM appointment_request GROUP BY status";
$result_appointment = $conn->query($sql_appointment);
if ($result_appointment) {
    while ($row = $result_appointment->fetch_assoc()) {
        if ($row['status'] === 'pending') {
            $appointmentPending = (int)$row['count'];
        } elseif ($row['status'] === 'solved' || $row['status'] === 'completed') {
            $appointmentSolved = (int)$row['count'];
        }
    }
}

echo json_encode([
    'emergency' => [
        'pending' => $emergencyPending,
        'solved' => $emergencySolved
    ],
    'appointment' => [
        'pending' => $appointmentPending,
        'solved' => $appointmentSolved
    ]
]);

$conn->close();
