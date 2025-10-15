<?php
require 'conn.php';
$result = $conn->query('SELECT * FROM appointment_request WHERE status = "pending" LIMIT 1');
if ($row = $result->fetch_assoc()) {
    print_r($row);
} else {
    echo 'No pending appointments';
}
