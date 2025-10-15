<?php
require_once 'conn.php';
$result = $conn->query("DESCRIBE billing");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "<br>";
}
