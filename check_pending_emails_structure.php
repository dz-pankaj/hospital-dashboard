<?php
require 'conn.php';
$result = $conn->query('DESCRIBE pending_emails');
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
