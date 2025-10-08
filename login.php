<?php
session_start();
require_once 'conn.php';

$login_error = '';
$show_success_toast = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_type = $_POST['user_type'] ?? '';
    $email_or_phone = trim($_POST['email_or_phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($user_type === 'patient') {
        if (!empty($email_or_phone) && !empty($password)) {
            $stmt = $conn->prepare("SELECT * FROM patients WHERE email = ? OR phone = ?");
            $stmt->bind_param("ss", $email_or_phone, $email_or_phone);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if ($password === $user['password']) { // Replace with password_verify for secure
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['user_type'] = 'patient';
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];

                    $_SESSION['login_success'] = true;
                    header("Location: patients-dashboard.php");
                    exit();
                } else {
                    $login_error = "Invalid password.";
                }
            } else {
                $login_error = "Patient not found.";
            }
        } else {
            $login_error = "All fields are required.";
        }
    } elseif ($user_type === 'staff') {
        if (!empty($email_or_phone) && !empty($password) && !empty($role)) {
            $stmt = $conn->prepare("SELECT * FROM admin_dashboard_access WHERE email = ? AND role = ?");
            $stmt->bind_param("ss", $email_or_phone, $role);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if ($password === $user['password']) { // Replace with password_verify
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['user_type'] = $role;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];

                    $_SESSION['login_success'] = true;
                    header("Location: database.php");
                    exit();
                } else {
                    $login_error = "Invalid password.";
                }
            } else {
                $login_error = "No staff user found with those credentials.";
            }
        } else {
            $login_error = "All fields are required.";
        }
    }
}

if (isset($_SESSION['login_success'])) {
    $show_success_toast = true;
    unset($_SESSION['login_success']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Mirai Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.5)),
                url('images/login-bg.jpg') center center / cover no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            color: #fff;
        }

        .login-wrapper {
            text-align: center;
            color: #fff;
            margin-bottom: 2.5rem;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 2rem;
            padding: 1rem 2rem 2.5rem;
            max-width: 480px;
            width: 100%;
            color: #fff;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
            transition: background 0.5s ease, color 0.5s ease;
        }

        .nav-tabs {
            border-bottom: none;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .nav-tabs .nav-item {
            flex: 1;
            text-align: center;
        }

        .nav-tabs .nav-link {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
            font-size: 1.15rem;
            padding: 1rem 0;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #fff;
        }

        .nav-tabs .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 4px;
            background: linear-gradient(90deg, #007bff, #00d4ff);
            transition: width 0.3s ease;
        }

        .nav-tabs .nav-link.active {
            color: #fff;
            font-weight: 600;
            background-color: transparent;
        }

        .nav-tabs .nav-link.active::after {
            width: 100%;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 0;
            color: #fff;
            padding: 0.85rem 1.2rem;
            border-radius: 0.75rem;
            width: 100%;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: none !important;
            outline: none !important;
            color: #fff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .btn-primary {
            background: linear-gradient(45deg, #007bff, #00d4ff);
            border: none;
            font-weight: 600;
            padding: 0.85rem 1.75rem;
            border-radius: 0.75rem;
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
            width: 100%;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 191, 255, 0.6);
            background: linear-gradient(45deg, #00d4ff, #007bff);
        }

        .eye-toggle-wrapper {
            position: absolute;
            top: 55%;
            right: 1rem;
            cursor: pointer;
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .eye-toggle-wrapper:hover {
            color: #fff;
        }

        .tab-pane {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* === STAFF THEME FIXED CONTRAST === */
        .staff-theme {
            background: linear-gradient(135deg, #004e92, #000428);
            border: none !important;
            color: #000000ff;
        }

        .staff-theme .form-label,
        .staff-theme .nav-tabs .nav-link,
        .staff-theme .nav-tabs .nav-link.active {
            color: #ffffff !important;
        }

        .staff-theme .form-control {
            background: rgba(255, 255, 255, 0.85);
            color: #000;
            border: 1px solid #ddd;
        }

        .staff-theme .eye-toggle-wrapper {
            color: #555;
        }

        .staff-theme .form-control::placeholder {
            color: #555;
        }

        .staff-theme .custom-select-toggle {
            background: rgba(255, 255, 255, 0.95);
            color: #000;
            border: 1px solid #ddd;
            position: relative;
            z-index: 2;
        }

        .staff-theme .btn-primary {
            background: rgba(0, 0, 0, 0);
            color: rgba(0, 123, 255, 1);
            font-weight: 700;
        }

        .staff-theme .btn-primary:hover {
            color: #007bff;
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.5);
        }

        .custom-select-wrapper {
            width: 100%;
        }

        #roleDropdown {
            background: rgba(255, 255, 255, 0.85);
            display: flex;
            justify-content: space-between;
            cursor: pointer;
        }

        .selected-text,
        .dropdown-icon {
            color: #555;
        }

        .custom-options {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            z-index: 99999;
            background: #fff;
            color: #333;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.2s ease-in-out, transform 0.3s ease;
            list-style: none;
            padding: 0;
            width: 100%;
            /* optional: fixed width */
        }

        .custom-options.expanded {
            max-height: 300px;
        }

        .custom-options li {
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .custom-options li:hover {
            background: #e2e2e2;
            transform: scale(1.03);
        }
    </style>
</head>

<body>
    <div>
        <div class="login-wrapper">
            <h2>Welcome to Mirai Hospital</h2>
            <p>Please log in to continue</p>
        </div>

        <div class="glass-card" id="loginCard">
            <!-- Login Error (Optional) -->
            <?php if (!empty($login_error)): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($login_error) ?></div>
            <?php endif; ?>

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4 nav-justified" id="loginTab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="patient-tab" data-bs-toggle="tab" data-bs-target="#patient" type="button" role="tab">Patient</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="staff-tab" data-bs-toggle="tab" data-bs-target="#staff" type="button" role="tab">Staff</button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Patient Login -->
                <div class="tab-pane fade show active" id="patient" role="tabpanel">
                    <form method="POST">
                        <input type="hidden" name="user_type" value="patient">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

                        <div class="mb-3">
                            <label class="form-label" for="patient_email_or_phone">Patient ID </label>
                            <input type="text" id="patient_email_or_phone" name="email_or_phone" class="form-control" placeholder="Enter email or phone" required>
                        </div>

                        <div class="mb-5 position-relative">
                            <label class="form-label" for="patientPassword">Password</label>
                            <input type="password" id="patientPassword" name="password" class="form-control" placeholder="Enter password" required>
                            <span class="eye-toggle-wrapper" data-target="patientPassword" title="Show/Hide Password">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login as Patient</button>
                    </form>
                </div>

                <!-- Staff Login -->
                <div class="tab-pane fade" id="staff" role="tabpanel">
                    <form method="POST">
                        <input type="hidden" name="user_type" value="staff">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

                        <div class="mb-3">
                            <label class="form-label" for="staff_email">Email</label>
                            <input type="email" id="staff_email" name="email_or_phone" class="form-control" placeholder="staff@example.com" required>
                        </div>

                        <div class="custom-select-wrapper mb-3">
                            <label class="form-label" for="roleDropdown">Role</label>
                            <div class="custom-select-toggle form-control" id="roleDropdown" tabindex="0">
                                <span class="selected-text">Select Role</span>
                                <span class="dropdown-icon">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                                <ul class="custom-options" id="roleOptions">
                                    <li data-value="admin">Admin</li>
                                    <li data-value="doctor">Doctor</li>
                                    <li data-value="staff">Staff</li>
                                </ul>
                            </div>
                            <input type="hidden" name="role" id="roleInput" required>
                        </div>


                        <div class="mb-5 position-relative">
                            <label class="form-label" for="staffPassword">Password</label>
                            <input type="password" id="staffPassword" name="password" class="form-control" placeholder="Enter password" required>
                            <span class="eye-toggle-wrapper" data-target="staffPassword" title="Show/Hide Password">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login as Staff</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast align-items-center text-white bg-success border-0" id="successToast" role="alert">
            <div class="d-flex">
                <div class="toast-body">Login successful! Redirecting...</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const eyeIcon = document.querySelector(`[data-target="${fieldId}"] i`);
            if (!input || !eyeIcon) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            eyeIcon.classList.toggle('fa-eye', !isHidden);
            eyeIcon.classList.toggle('fa-eye-slash', isHidden);
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.eye-toggle-wrapper').forEach(wrapper => {
                wrapper.addEventListener('click', () => {
                    const target = wrapper.getAttribute('data-target');
                    if (target) togglePassword(target);
                });
            });

            <?php if (!empty($show_success_toast)): ?>
                const toastEl = document.getElementById('successToast');
                if (toastEl) {
                    const toast = new bootstrap.Toast(toastEl);
                    toast.show();
                    setTimeout(() => window.location.href = 'database.php', 2000);
                }
            <?php endif; ?>
        });

        // Theme toggle (simplified)
        const glassCard = document.getElementById('loginCard');
        document.querySelectorAll('#loginTab button').forEach(tab => {
            tab.addEventListener('click', () => {
                if (tab.id === 'staff-tab') {
                    glassCard.classList.add('staff-theme');
                } else {
                    glassCard.classList.remove('staff-theme');
                }
            });
        });

        const roleDropdown = document.getElementById('roleDropdown');
        const roleOptions = document.getElementById('roleOptions');
        const selectedText = roleDropdown.querySelector('.selected-text');
        const roleInput = document.getElementById('roleInput');

        roleDropdown.addEventListener('click', (e) => {
            if (!roleOptions.classList.contains('expanded')) {
                roleOptions.classList.add('expanded');
            }
            e.stopPropagation();
        });

        document.querySelectorAll('#roleOptions li').forEach(option => {
            option.addEventListener('click', (e) => {
                e.stopPropagation();
                selectedText.textContent = option.textContent;
                roleInput.value = option.dataset.value;
                roleOptions.classList.remove('expanded');
            });
        });

        document.addEventListener('click', function(e) {
            if (!roleDropdown.contains(e.target) && !roleOptions.contains(e.target)) {
                roleOptions.classList.remove('expanded');
            }
        });
    </script>
</body>

</html>



<!-- <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.35)),
                url('images/login-bg.jpg') center center / cover no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            text-align: center;
            color: #fff;
            margin-bottom: 20px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1rem;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            color: #fff;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .nav-tabs .nav-link.active {
            background-color: #fff;
            color: #007bff;
            border: none;
        }

        .nav-link {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            color: #fff;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.25);
            border: none;
            color: #fff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            font-weight: 600;
        }

        .eye-toggle-wrapper {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style> -->