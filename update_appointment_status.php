<?php
include 'conn.php'; // Database connection

// Check if ID and status are sent via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and fetch POST data safely
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';

    // Validate ID and status
    $allowed_statuses = ['pending', 'completed'];  // You can add more statuses if needed
    if ($id <= 0 || !in_array($status, $allowed_statuses)) {
        http_response_code(400);
        echo "Invalid request data.";
        exit;
    }

    // Prepare the SQL statement
    $stmt = $conn->prepare("UPDATE appointment_request SET status = ? WHERE id = ?");
    if (!$stmt) {
        http_response_code(500);
        echo "Failed to prepare query.";
        exit;
    }

    // Bind parameters and execute
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        echo "Status updated successfully.";
    } else {
        http_response_code(500);
        echo "Failed to update status.";
    }

    $stmt->close();
    $conn->close();
} else {
    http_response_code(405); // Method Not Allowed
    echo "Only POST requests are allowed.";
}
