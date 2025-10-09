<?php
session_start();
require_once 'conn.php';

if (isset($_SESSION['user_logged_in']) && isset($_SESSION['session_id'])) {
    $logout_time = date('Y-m-d H:i:s');
    $login_time = $_SESSION['login_time'];
    $session_id = $_SESSION['session_id'];

    // Calculate session duration in seconds and update the session record
    $query = "UPDATE admin_sessions 
              SET logout_time = ?, 
                  session_duration = TIMESTAMPDIFF(SECOND, login_time, ?) 
              WHERE session_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $logout_time, $logout_time, $session_id);
    $stmt->execute();
}

// Destroy session and redirect to login
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Logged Out - Mirai Hospital</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .logout-container {
            text-align: center;
            background: white;
            padding: 3rem 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 123, 255, 0.15);
            max-width: 400px;
            width: 90%;
        }

        .logout-container h1 {
            font-weight: 700;
            color: #007bff;
            margin-bottom: 1rem;
        }

        .logout-container p {
            color: #6c757d;
            margin-bottom: 2rem;
        }

        .btn-home {
            background-color: #007bff;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            transition: background-color 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-home:hover {
            background-color: #0056b3;
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="logout-container">
        <h1>You've been logged out</h1>
        <p>Thank you for visiting Mirai Hospital. You have successfully logged out.</p>
        <a href="login.php" class="btn-home">Go to Login Page</a>
    </div>
</body>

</html>