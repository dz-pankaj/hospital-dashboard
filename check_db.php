<?php
require 'conn.php';
echo "Database: $dbname\n";
echo "Connection: " . ($conn->connect_error ? 'Failed' : 'Success') . "\n";
$result = $conn->query('SHOW TABLES');
echo "Tables:\n";
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "\n";
}
