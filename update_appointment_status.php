<?php
include 'conn.php'; // Database connection

// Check if ID and status are sent via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    // Validate
    if ($id <= 0 || !in_array($status, ['pending', 'completed'])) {
        http_response_code(400);
        echo "Invalid request data.";
        exit;
    }

    // Prepare and execute update query
    $stmt = $conn->prepare("UPDATE appointment_request SET status = ? WHERE id = ?");
    if (!$stmt) {
        http_response_code(500);
        echo "Failed to prepare query.";
        exit;
    }

    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo "Status updated";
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
