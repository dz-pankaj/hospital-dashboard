<?php
session_start();
require_once 'conn.php';

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$login_error = $_SESSION['login_error'] ?? '';
$login_success = $_SESSION['login_success'] ?? '';
$redirect_after_login = $_SESSION['redirect_after_login'] ?? null;
$active_tab = $_SESSION['active_tab'] ?? 'patient';

// Clear flash messages after use
unset($_SESSION['login_error'], $_SESSION['login_success'], $_SESSION['redirect_after_login'], $_SESSION['active_tab']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['user_type'] = 'patient';
                    $_SESSION['user_id'] = $user['patient_id'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['login_success'] = "Login successful! Welcome back, " . htmlspecialchars($user['first_name']) . ".";
                    $_SESSION['redirect_after_login'] = 'patients-dashboard.php';

                    header("Location: login.php");
                    exit;
                }
            }
            $_SESSION['login_error'] = "Invalid email/phone or password.";
        } else {
            $_SESSION['login_error'] = "All fields are required.";
        }
    } elseif ($user_type === 'staff') {
        if ($email_or_phone && $password && $role) {
            $allowed_roles = ['admin', 'doctor', 'staff'];
            if (!in_array($role, $allowed_roles)) {
                $_SESSION['login_error'] = "Invalid role selected.";
                header("Location: login.php");
                exit;
            }

            if ($role === 'doctor') {
                // Doctor login from Doctors table
                $stmt = $conn->prepare("SELECT * FROM Doctors WHERE email = ?");
                $stmt->bind_param("s", $email_or_phone);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password_hash'])) {
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['user_type'] = 'doctor';
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['doctor_name'] = $user['name'];
                        $_SESSION['doctor_email'] = $user['email'];
                        $_SESSION['login_success'] = "Login successful! Welcome Dr. " . htmlspecialchars($user['name']) . ".";
                        $_SESSION['redirect_after_login'] = 'doctor_dashboard.php';
                        header("Location: login.php");
                        exit;
                    }
                }
                $_SESSION['login_error'] = "Invalid doctor email or password.";
            } else {
                // Admin and staff login from admin_dashboard_access
                $stmt = $conn->prepare("SELECT * FROM admin_dashboard_access WHERE email = ? AND role = ?");
                $stmt->bind_param("ss", $email_or_phone, $role);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['user_type'] = $role;
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['login_success'] = "Login successful! Welcome back, " . htmlspecialchars($user['name']) . ".";
                        if ($role === 'admin') {
                            $_SESSION['redirect_after_login'] = 'database.php';
                        } else {
                            $_SESSION['redirect_after_login'] = 'staff-dashboard.php';
                        }
                        header("Location: login.php");
                        exit;
                    }
                }
                $_SESSION['login_error'] = "Invalid email or password.";
            }
        } else {
            $_SESSION['login_error'] = "All fields are required.";
        }
    } else {
        $_SESSION['login_error'] = "Invalid login type.";
    }

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Login - Mirai Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="Cache-Control" content="no-store" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        /* ===== GLOBAL PAGE ===== */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, rgba(25, 25, 25, 0.8), rgba(0, 0, 0, 0.7)),
                url('images/login-bg11.jpg') center center / cover no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #fff;
            overflow: hidden;
        }

        #pageWrapper {
            min-height: 100vh;
            background-color: #f5f7fa;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        /* ===== LOGIN WRAPPER ===== */
        .login-wrapper {
            text-align: center;
            color: #fff;
            margin-bottom: 2rem;
            letter-spacing: 0.5px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 1.75rem;
            padding: 2rem;
            max-width: 460px;
            width: 100%;
            color: #fff;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6);
        }

        /* ===== TABS ===== */
        .nav-tabs {
            border: none;
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .nav-tabs .nav-link {
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
            font-size: 1.1rem;
            padding: 0.8rem 1rem;
            position: relative;
            transition: all 0.3s ease;
            border-radius: 0.5rem;
        }

        .nav-tabs .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-tabs .nav-link.active {
            color: #fff;
            font-weight: 600;
            background: linear-gradient(45deg, #007bff, #00d4ff);
            box-shadow: 0 0 8px rgba(0, 191, 255, 0.3);
        }

        /* ===== FORM FIELDS ===== */
        .form-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            margin-bottom: 0.4rem;
            display: block;
            font-size: 0.95rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #fff;
            padding: 0.9rem 1.2rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 191, 255, 0.3);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #00c3ff);
            border: none;
            font-weight: 600;
            padding: 0.9rem 1.75rem;
            border-radius: 0.75rem;
            width: 100%;
            box-shadow: 0 8px 25px rgba(0, 191, 255, 0.35);
            transition: all 0.3s ease-in-out;
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 191, 255, 0.55);
            background: linear-gradient(45deg, #00d4ff, #007bff);
        }

        /* ===== PASSWORD TOGGLE ===== */
        .eye-toggle-wrapper {
            position: absolute;
            top: 50%;
            right: 1rem;
            cursor: pointer;
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.65);
            transition: color 0.3s ease;
        }

        .eye-toggle-wrapper:hover {
            color: #fff;
        }

        /* ===== MESSAGES ===== */
        .error {
            color: #ff4d4f;
            background: rgba(255, 77, 79, 0.15);
            padding: 10px;
            border-radius: 12px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }

        .success {
            color: #28a745;
            background: rgba(40, 167, 69, 0.15);
            padding: 10px;
            border-radius: 12px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }

        /* ===== STAFF THEME ===== */
        .staff-theme {
            background: linear-gradient(135deg, #004e92, #000428);
            border: none !important;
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

        .staff-theme .form-control::placeholder {
            color: #555;
        }

        .staff-theme .btn-primary {
            background: rgba(0, 123, 255, 0.85);
            color: #fff;
            font-weight: 600;
        }

        .staff-theme .btn-primary:hover {
            background: #007bff;
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.5);
        }

        /* ===== CUSTOM DROPDOWN ===== */
        .custom-select-wrapper {
            position: relative;
            width: 100%;
        }

        #roleDropdown {
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            color: #333;
        }

        .custom-options {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            width: 100%;
            background: #fff;
            color: #333;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.3s ease;
            z-index: 10;
            list-style: none;
            padding: 0;
        }

        .custom-options.expanded {
            max-height: 250px;
        }

        .custom-options li {
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .custom-options li:hover {
            background: #f0f0f0;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tab-pane {
            animation: fadeIn 0.4s ease-in-out;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 576px) {
            .glass-card {
                padding: 1.5rem;
                border-radius: 1.25rem;
            }

            .nav-tabs .nav-link {
                font-size: 1rem;
                padding: 0.7rem;
            }
        }
    </style>

</head>

<body>
    <div>
        <div class="login-wrapper">
            <h2>Welcome to Mirai Hospital</h2>
            <p>Please log in to continue</p>
        </div>

        <div class="glass-card" id="loginCard" tabindex="-1" aria-live="polite" aria-atomic="true">
            <?php if ($login_success && $redirect_after_login): ?>
                <script>
                    setTimeout(() => {
                        window.location.href = "<?= htmlspecialchars($redirect_after_login) ?>";
                    }, 3000); // Redirect after 3 seconds
                </script>
            <?php endif; ?>

            <?php if ($login_error): ?>
                <div class="error" role="alert" id="loginAlert"><?php echo $login_error; ?></div>
            <?php endif; ?>

            <?php if ($login_success): ?>
                <div class="success" role="alert" id="successAlert"><?php echo $login_success; ?></div>
            <?php endif; ?>

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4 nav-justified" id="loginTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $active_tab === 'patient' ? 'active' : '' ?>" id="patient-tab" data-bs-toggle="tab"
                        data-bs-target="#patient" type="button" role="tab" aria-controls="patient" aria-selected="<?= $active_tab === 'patient' ? 'true' : 'false' ?>">
                        Patient
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $active_tab === 'staff' ? 'active' : '' ?>" id="staff-tab" data-bs-toggle="tab"
                        data-bs-target="#staff" type="button" role="tab" aria-controls="staff" aria-selected="<?= $active_tab === 'staff' ? 'true' : 'false' ?>">
                        Staff
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Patient Login -->
                <div class="tab-pane fade <?= $active_tab === 'patient' ? 'show active' : '' ?>" id="patient" role="tabpanel" aria-labelledby="patient-tab">
                    <form method="POST" novalidate id="patientForm">
                        <input type="hidden" name="user_type" value="patient" />
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />

                        <div class="mb-3">
                            <label class="form-label" for="patient_email_or_phone">Email or Phone</label>
                            <input type="text" id="patient_email_or_phone" name="email_or_phone" class="form-control" placeholder="Enter email or phone" required />
                        </div>

                        <div class="mb-5 position-relative">
                            <label class="form-label" for="patientPassword">Password</label>
                            <input type="password" id="patientPassword" name="password" class="form-control" placeholder="Enter password" required />
                            <span class="eye-toggle-wrapper" data-target="patientPassword" title="Show/Hide Password" role="button" tabindex="0" aria-label="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login as Patient</button>
                    </form>
                </div>

                <!-- Staff Login -->
                <div class="tab-pane fade <?= $active_tab === 'staff' ? 'show active' : '' ?>" id="staff" role="tabpanel" aria-labelledby="staff-tab">
                    <form method="POST" novalidate id="staffForm">
                        <input type="hidden" name="user_type" value="staff" />
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>" />

                        <div class="mb-3">
                            <label class="form-label" for="staff_email">Email</label>
                            <input type="email" id="staff_email" name="email_or_phone" class="form-control" placeholder="staff@example.com" required />
                        </div>

                        <div class="custom-select-wrapper mb-3" style="position: relative;">
                            <label class="form-label" for="roleDropdown">Role</label>
                            <div class="custom-select-toggle form-control" id="roleDropdown" tabindex="0" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="roleDropdownLabel" aria-activedescendant="">
                                <span class="selected-text" id="roleDropdownLabel">Select Role</span>
                                <span class="dropdown-icon">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </div>
                            <ul class="custom-options" role="listbox" tabindex="-1" aria-labelledby="roleDropdownLabel" id="roleOptions" style="display:none; margin:0; padding-left:0;">
                                <li role="option" tabindex="0" data-value="admin" aria-selected="false">Admin</li>
                                <li role="option" tabindex="0" data-value="doctor" aria-selected="false">Doctor</li>
                                <li role="option" tabindex="0" data-value="staff" aria-selected="false">Staff</li>
                            </ul>
                            <input type="hidden" name="role" id="roleInput" required />
                        </div>

                        <div class="mb-5 position-relative">
                            <label class="form-label" for="staffPassword">Password</label>
                            <input type="password" id="staffPassword" name="password" class="form-control" placeholder="Enter password" required />
                            <span class="eye-toggle-wrapper" data-target="staffPassword" title="Show/Hide Password" role="button" tabindex="0" aria-label="Toggle password visibility">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login as Staff</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password visibility toggle
        document.querySelectorAll(".eye-toggle-wrapper").forEach(el => {
            el.addEventListener("click", () => {
                const targetId = el.dataset.target;
                const input = document.getElementById(targetId);
                if (input.type === "password") {
                    input.type = "text";
                    el.querySelector("i").classList.remove("fa-eye");
                    el.querySelector("i").classList.add("fa-eye-slash");
                } else {
                    input.type = "password";
                    el.querySelector("i").classList.remove("fa-eye-slash");
                    el.querySelector("i").classList.add("fa-eye");
                }
            });

            // Accessibility: toggle on enter/space key
            el.addEventListener("keydown", e => {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    el.click();
                }
            });
        });

        // Custom dropdown for staff role
        const roleDropdown = document.getElementById('roleDropdown');
        const roleOptions = document.getElementById('roleOptions');
        const roleInput = document.getElementById('roleInput');
        const selectedText = roleDropdown.querySelector('.selected-text');

        function closeDropdown() {
            roleOptions.style.display = 'none';
            roleDropdown.setAttribute('aria-expanded', 'false');
            roleOptions.classList.remove('expanded');
        }

        function openDropdown() {
            roleOptions.style.display = 'block';
            roleDropdown.setAttribute('aria-expanded', 'true');
            roleOptions.classList.add('expanded');
            roleOptions.focus();
        }

        if (roleDropdown) {
            roleDropdown.addEventListener('click', () => {
                if (roleOptions.style.display === 'block') {
                    closeDropdown();
                } else {
                    openDropdown();
                }
            });

            // Keyboard navigation for dropdown
            roleDropdown.addEventListener('keydown', e => {
                const options = Array.from(roleOptions.querySelectorAll('li'));
                let focusedIndex = options.findIndex(opt => opt === document.activeElement);

                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        if (roleOptions.style.display !== 'block') {
                            openDropdown();
                        } else {
                            focusedIndex = (focusedIndex + 1) % options.length;
                            options[focusedIndex].focus();
                        }
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        if (roleOptions.style.display !== 'block') {
                            openDropdown();
                        } else {
                            focusedIndex = (focusedIndex - 1 + options.length) % options.length;
                            options[focusedIndex].focus();
                        }
                        break;
                    case 'Enter':
                    case ' ':
                        e.preventDefault();
                        if (roleOptions.style.display === 'block') {
                            if (document.activeElement.parentNode === roleOptions) {
                                selectOption(document.activeElement);
                            }
                        } else {
                            openDropdown();
                        }
                        break;
                    case 'Escape':
                        e.preventDefault();
                        closeDropdown();
                        roleDropdown.focus();
                        break;
                }
            });

            roleOptions.querySelectorAll('li').forEach(option => {
                option.addEventListener('click', () => {
                    selectOption(option);
                });

                option.addEventListener('keydown', e => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        selectOption(option);
                    }
                });
            });

            function selectOption(option) {
                const value = option.getAttribute('data-value');
                const text = option.textContent;
                roleInput.value = value;
                selectedText.textContent = text;

                // Update aria-selected
                roleOptions.querySelectorAll('li').forEach(li => {
                    li.setAttribute('aria-selected', 'false');
                });
                option.setAttribute('aria-selected', 'true');

                closeDropdown();
                roleDropdown.focus();
            }

            // Close dropdown on click outside
            document.addEventListener('click', (e) => {
                if (!roleDropdown.contains(e.target) && !roleOptions.contains(e.target)) {
                    closeDropdown();
                }
            });
        }

        // Staff form validation (only for staff login)
        const staffForm = document.getElementById('staffForm');
        if (staffForm) {
            staffForm.addEventListener('submit', function(e) {
                const roleInput = document.getElementById('roleInput');
                if (!roleInput || !roleInput.value) {
                    e.preventDefault();
                    alert('Please select a role.');
                    if (roleDropdown) {
                        roleDropdown.focus();
                    }
                }
            });
        }

        // Optional: Auto-hide alerts after 3 seconds
        window.addEventListener('load', () => {
            const alertElements = document.querySelectorAll('#loginAlert, #successAlert');
            alertElements.forEach(alert => {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 3000);
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>