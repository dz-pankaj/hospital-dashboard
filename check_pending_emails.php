<?php
require 'conn.php';
$result = $conn->query('SELECT * FROM pending_emails ORDER BY id DESC LIMIT 5');
while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, To: {$row['to_email']}, Subject: {$row['subject']}, Created: {$row['created_at']}\n";
}
