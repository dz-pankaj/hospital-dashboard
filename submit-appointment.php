<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';

    // You can store in DB or send email
    // For demo, we simply return success message
    echo "Appointment submitted successfully for $name ($email)";
} else {
    echo "Invalid request";
}
