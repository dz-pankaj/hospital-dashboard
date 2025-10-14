<?php
require 'conn.php';

// Fetch profile info
$doctor = $_SESSION['user_name'] ?? 'Dr. Omar Siddiqui';
$stmt = $conn->prepare("SELECT email, phone, specialization FROM doctors WHERE name = ?");
$stmt->bind_param("s", $doctor);
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();

// Fetch hospital settings
$settings_stmt = $conn->prepare("SELECT * FROM settings WHERE hospital_id = 1");
$settings_stmt->execute();
$settings = $settings_stmt->get_result()->fetch_assoc();

// Handle POST for all sections
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['section'])) {
        switch ($_POST['section']) {
            case 'profile':
                // Update doctor profile
                $update = $conn->prepare("UPDATE doctors SET email=?, phone=?, specialization=? WHERE name=?");
                $update->bind_param("ssss", $_POST['email'], $_POST['phone'], $_POST['specialization'], $doctor);
                $update->execute();
                break;
            case 'hospital':
                $update = $conn->prepare("UPDATE settings SET hospital_name=?, address=?, contact_email=?, contact_phone=?, theme_color=? WHERE hospital_id=1");
                $update->bind_param("sssss", $_POST['hospital_name'], $_POST['address'], $_POST['contact_email'], $_POST['contact_phone'], $_POST['theme_color']);
                $update->execute();
                break;
            case 'security':
                // Change password (example, add hashing in real app)
                if (!empty($_POST['password'])) {
                    $update = $conn->prepare("UPDATE doctors SET password=? WHERE name=?");
                    $update->bind_param("ss", $_POST['password'], $doctor);
                    $update->execute();
                }
                break;
            case 'notifications':
                $update = $conn->prepare("UPDATE doctors SET notifications=? WHERE name=?");
                $update->bind_param("ss", $_POST['notifications'], $doctor);
                $update->execute();
                break;
            case 'appearance':
                $update = $conn->prepare("UPDATE settings SET theme_color=? WHERE hospital_id=1");
                $update->bind_param("s", $_POST['theme_color']);
                $update->execute();
                break;
            case 'system':
                $update = $conn->prepare("UPDATE settings SET maintenance_mode=?, patient_registration=? WHERE hospital_id=1");
                $update->bind_param("ss", $_POST['maintenance_mode'], $_POST['patient_registration']);
                $update->execute();
                break;
        }
        // Reload settings after update
        $settings_stmt->execute();
        $settings = $settings_stmt->get_result()->fetch_assoc();
        $stmt->execute();
        $info = $stmt->get_result()->fetch_assoc();
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Settings | Mirai Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #ffffffff;
            color: #000000ff;
        }

        .settings-layout {
            display: flex;
            min-height: 100vh;
        }

        .settings-sidebar {
            width: 280px;
            background: #ffffffff;
            padding: 32px 0 0 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #23272a;
        }

        .settings-sidebar h2 {
            color: #1a73e8;
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0 0 24px 24px;
        }

        .settings-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .settings-nav li {
            margin-bottom: 8px;
        }

        .settings-nav button {
            width: 100%;
            background: none;
            border: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: #202124;
            text-align: left;
            padding: 12px 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .settings-nav button.active,
        .settings-nav button:hover {
            width: 96%;
            background: #f1f3f4;
            color: #1a73e8;
            transform: translateX(3px);
            font-weight: 600;
        }

        .settings-content {
            flex: 1;
            padding: 48px 60px;
            background: #23272a;
        }

        .settings-section {
            display: none;
            max-width: 540px;
            margin: 0 auto;
        }

        .settings-section.active {
            display: block;
        }

        .settings-section h3 {
            color: #7289da;
            font-size: 1.3rem;
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: 500;
            color: #f6f6f7;
        }

        input,
        select {
            width: 100%;
            padding: 10px 14px;
            border-radius: 6px;
            border: 1px solid #36393f;
            margin-top: 6px;
            font-size: 1rem;
            background: #2c2f33;
            color: #f6f6f7;
        }

        button[type="submit"] {
            margin-top: 28px;
            background: #7289da;
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1.05rem;
        }

        button[type="submit"]:hover {
            background: #5b6eae;
        }

        .success-msg {
            color: #43b581;
            font-weight: 600;
            margin-bottom: 18px;
        }

        @media(max-width:900px) {
            .settings-layout {
                flex-direction: column;
            }

            .settings-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #23272a;
                padding: 16px 0 0 0;
            }

            .settings-content {
                padding: 24px 10px;
            }
        }
    </style>
    <script>
        function showSection(id) {
            document.querySelectorAll('.settings-section').forEach(s => s.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            document.querySelectorAll('.settings-nav button').forEach(b => b.classList.remove('active'));
            document.getElementById('btn-' + id).classList.add('active');
        }
        window.onload = function() {
            showSection('profile');
        };
    </script>
</head>

<body>
    <div class="settings-layout">
        <aside class="settings-sidebar">
            <h2>Settings</h2>
            <ul class="settings-nav">
                <li><button id="btn-profile" onclick="showSection('profile')"><i class="fa fa-user"></i> Profile</button></li>
                <li><button id="btn-hospital" onclick="showSection('hospital')"><i class="fa fa-hospital"></i> Hospital</button></li>
                <li><button id="btn-security" onclick="showSection('security')"><i class="fa fa-lock"></i> Security</button></li>
                <li><button id="btn-notifications" onclick="showSection('notifications')"><i class="fa fa-bell"></i> Notifications</button></li>
                <li><button id="btn-appearance" onclick="showSection('appearance')"><i class="fa fa-paint-brush"></i> Appearance</button></li>
                <li><button id="btn-system" onclick="showSection('system')"><i class="fa fa-server"></i> System</button></li>
            </ul>
        </aside>
        <main class="settings-content">
            <?php if (!empty($success)): ?>
                <div class="success-msg">Settings updated successfully!</div>
            <?php endif; ?>
            <form class="settings-section" id="profile" method="post">
                <input type="hidden" name="section" value="profile">
                <h3><i class="fa fa-user"></i> Profile Settings</h3>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($info['email'] ?? '') ?>">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($info['phone'] ?? '') ?>">
                <label>Specialization</label>
                <input type="text" name="specialization" value="<?= htmlspecialchars($info['specialization'] ?? '') ?>">
                <button type="submit">Save Profile</button>
            </form>
            <form class="settings-section" id="hospital" method="post">
                <input type="hidden" name="section" value="hospital">
                <h3><i class="fa fa-hospital"></i> Hospital Settings</h3>
                <label>Hospital Name</label>
                <input type="text" name="hospital_name" value="<?= isset($settings['hospital_name']) ? htmlspecialchars($settings['hospital_name']) : 'Mirai Hospital' ?>">
                <label>Address</label>
                <input type="text" name="address" value="<?= isset($settings['address']) ? htmlspecialchars($settings['address']) : '123 Main St, City' ?>">
                <label>Contact Email</label>
                <input type="email" name="contact_email" value="<?= isset($settings['contact_email']) ? htmlspecialchars($settings['contact_email']) : 'info@miraihospital.com' ?>">
                <label>Contact Phone</label>
                <input type="text" name="contact_phone" value="<?= isset($settings['contact_phone']) ? htmlspecialchars($settings['contact_phone']) : '+91-1234567890' ?>">
                <label>Theme Color</label>
                <input type="color" name="theme_color" value="<?= isset($settings['theme_color']) ? htmlspecialchars($settings['theme_color']) : '#7289da' ?>">
                <button type="submit">Save Hospital</button>
            </form>
            <form class="settings-section" id="security" method="post">
                <input type="hidden" name="section" value="security">
                <h3><i class="fa fa-lock"></i> Security</h3>
                <label>Change Password</label>
                <input type="password" name="password" placeholder="Enter new password">
                <button type="submit">Change Password</button>
            </form>
            <form class="settings-section" id="notifications" method="post">
                <input type="hidden" name="section" value="notifications">
                <h3><i class="fa fa-bell"></i> Notifications</h3>
                <label>Notifications</label>
                <select name="notifications">
                    <option value="Enabled">Enabled</option>
                    <option value="Disabled">Disabled</option>
                </select>
                <button type="submit">Save Notifications</button>
            </form>
            <form class="settings-section" id="appearance" method="post">
                <input type="hidden" name="section" value="appearance">
                <h3><i class="fa fa-paint-brush"></i> Appearance</h3>
                <label>Theme Color</label>
                <input type="color" name="theme_color" value="<?= isset($settings['theme_color']) ? htmlspecialchars($settings['theme_color']) : '#7289da' ?>">
                <button type="submit">Save Appearance</button>
            </form>
            <form class="settings-section" id="system" method="post">
                <input type="hidden" name="section" value="system">
                <h3><i class="fa fa-server"></i> System</h3>
                <label>Enable Maintenance Mode</label>
                <select name="maintenance_mode">
                    <option value="off" <?= (isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == 'off') ? 'selected' : '' ?>>Off</option>
                    <option value="on" <?= (isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == 'on') ? 'selected' : '' ?>>On</option>
                </select>
                <label>Allow Patient Registration</label>
                <select name="patient_registration">
                    <option value="yes" <?= (isset($settings['patient_registration']) && $settings['patient_registration'] == 'yes') ? 'selected' : '' ?>>Yes</option>
                    <option value="no" <?= (isset($settings['patient_registration']) && $settings['patient_registration'] == 'no') ? 'selected' : '' ?>>No</option>
                </select>
                <button type="submit">Save System</button>
            </form>
        </main>
    </div>
</body>

</html>