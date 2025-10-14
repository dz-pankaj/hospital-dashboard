<?php
session_start();
require_once 'conn.php';

// Secure cookie session settings
session_set_cookie_params([
    'secure' => true,       // requires HTTPS
    'httponly' => true,
    'samesite' => 'Strict'
]);

// Security: Timeout session after 30 minutes
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Check for POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

// CSRF check
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['login_error'] = "Invalid CSRF token.";
    header("Location: login.php");
    exit;
}

$user_type = $_POST['user_type'] ?? '';
$email_or_phone = trim($_POST['email_or_phone'] ?? '');
$password = $_POST['password'] ?? '';
$role = ($user_type === 'staff') ? ($_POST['role'] ?? '') : '';
$_SESSION['active_tab'] = $user_type;

// --- PATIENT LOGIN ---
if ($user_type === 'patient') {
    if ($email_or_phone && $password) {
        $stmt = null;

        if (filter_var($email_or_phone, FILTER_VALIDATE_EMAIL)) {
            $stmt = $conn->prepare("SELECT * FROM Patients WHERE email = ?");
        } else {
            $stmt = $conn->prepare("SELECT * FROM Patients WHERE phone_number = ?");
        }

        $stmt->bind_param("s", $email_or_phone);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_type'] = 'patient';
                $_SESSION['user_id'] = $user['patient_id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];

                header("Location: patients-dashboard.php");
                exit;
            }
        }

        $_SESSION['login_error'] = "Invalid email/phone or password.";
    } else {
        $_SESSION['login_error'] = "All fields are required.";
    }
}

// --- STAFF LOGIN ---
elseif ($user_type === 'staff') {
    if ($email_or_phone && $password && $role) {
        $allowed_roles = ['admin', 'doctor', 'staff'];
        if (!in_array($role, $allowed_roles)) {
            $_SESSION['login_error'] = "Invalid role selected.";
            header("Location: login.php");
            exit;
        }

        $stmt = $conn->prepare("SELECT * FROM admin_dashboard_access WHERE email = ? AND role = ?");
        $stmt->bind_param("ss", $email_or_phone, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_type'] = $role;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Redirect based on role
                switch ($role) {
                    case 'admin':
                        header("Location: admin-dashboard.php");
                        break;
                    case 'doctor':
                        header("Location: doctor-dashboard.php");
                        break;
                    case 'staff':
                        header("Location: staff-dashboard.php");
                        break;
                }
                exit;
            }
        }

        $_SESSION['login_error'] = "Invalid email or password.";
    } else {
        $_SESSION['login_error'] = "All fields are required.";
    }
} else {
    $_SESSION['login_error'] = "Invalid login type.";
}

// Redirect back to login on failure
header("Location: login.php");
exit;
