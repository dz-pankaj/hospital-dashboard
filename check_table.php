<?php
require 'conn.php';
$result = $conn->query('DESCRIBE appointment_request');
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
