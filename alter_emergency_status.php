<?php
require_once 'conn.php';
$query = "ALTER TABLE emergency_request MODIFY COLUMN status ENUM('pending', 'completed') DEFAULT 'pending'";
if ($conn->query($query) === TRUE) {
    echo "Status column updated to ENUM with options 'pending' and 'completed'.";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
