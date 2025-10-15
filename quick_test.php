<?php
require 'conn.php';
echo "Database connection successful. Database: $dbname\n";
$result = $conn->query("SHOW TABLES");
echo "Tables:\n";
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "\n";
}
