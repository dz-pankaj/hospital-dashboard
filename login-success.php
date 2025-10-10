<?php
session_start();

if (!isset($_SESSION['login_success']) || $_SESSION['login_success'] !== true) {
    header('Location: login.php');
    exit();
}

$user_type = $_SESSION['user_type'] ?? '';

unset($_SESSION['login_success']);

if ($user_type === 'patient') {
    $redirect_url = 'patients-dashboard.php';
} elseif ($user_type === 'admin' || $user_type === 'staff') {
    $redirect_url = 'database.php';
} else {
    $redirect_url = 'login.php';
}

$_SESSION['can_access_database'] = true;
$_SESSION['database_access_granted_time'] = time();

header("Location: $redirect_url");
exit();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Redirecting...</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* Full screen center */
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #000000, #111111, #1a1a1a);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Lato', sans-serif;
            overflow: hidden;
        }

        /* Loader styles from Uiverse.io */
        .loader {
            width: 130px;
            height: 170px;
            position: relative;
        }

        .loader::before,
        .loader::after {
            content: "";
            width: 0;
            height: 0;
            position: absolute;
            bottom: 30px;
            left: 15px;
            z-index: 1;
            border-left: 50px solid transparent;
            border-right: 50px solid transparent;
            border-bottom: 20px solid #1b2a33;
            transform: scale(0);
            transition: all 0.2s ease;
        }

        .loader::after {
            border-right: 15px solid transparent;
            border-bottom: 20px solid #162229;
        }

        .loader .binary {
            width: 100%;
            height: 140px;
            display: block;
            color: white;
            position: absolute;
            top: 0;
            left: 15px;
            z-index: 2;
            overflow: hidden;
        }

        .loader .binary::before,
        .loader .binary::after {
            font-size: 24px;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
        }

        .loader .binary:nth-child(1)::before {
            content: "0";
            animation: a 1.1s linear infinite;
        }

        .loader .binary:nth-child(1)::after {
            content: "0";
            animation: b 1.3s linear infinite;
        }

        .loader .binary:nth-child(2)::before {
            content: "1";
            animation: c 0.9s linear infinite;
        }

        .loader .binary:nth-child(2)::after {
            content: "1";
            animation: d 0.7s linear infinite;
        }

        .loader.JS_on::before,
        .loader.JS_on::after {
            transform: scale(1);
        }

        .loader .getting-there {
            width: 120%;
            text-align: center;
            position: absolute;
            bottom: 0;
            left: -7%;
            font-size: 12px;
            letter-spacing: 2px;
            color: white;
        }

        /* Animations */
        @keyframes a {
            0% {
                transform: translate(30px, 0) rotate(30deg);
                opacity: 0;
            }

            100% {
                transform: translate(30px, 150px) rotate(-50deg);
                opacity: 1;
            }
        }

        @keyframes b {
            0% {
                transform: translate(50px, 0) rotate(-40deg);
                opacity: 0;
            }

            100% {
                transform: translate(40px, 150px) rotate(80deg);
                opacity: 1;
            }
        }

        @keyframes c {
            0% {
                transform: translate(70px, 0) rotate(10deg);
                opacity: 0;
            }

            100% {
                transform: translate(60px, 150px) rotate(70deg);
                opacity: 1;
            }
        }

        @keyframes d {
            0% {
                transform: translate(30px, 0) rotate(-50deg);
                opacity: 0;
            }

            100% {
                transform: translate(45px, 150px) rotate(30deg);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <!-- Loader Element -->
    <div class="loader JS_on">
        <span class="binary"></span>
        <span class="binary"></span>
        <span class="getting-there">LOADING DATA...</span>
    </div>

    <!-- JS redirect after 2 seconds -->
    <script>
        setTimeout(() => {
            window.location.href = "database.php"; // or database.php
        }, 5000);
    </script>

</body>

</html>