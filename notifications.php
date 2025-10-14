<?php
$doctor = 'Dr. Omar Siddiqui';
require 'conn.php';

// Fetch notifications
$stmt = $conn->prepare("SELECT * FROM notifications WHERE recipient = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $doctor);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Notifications | <?= htmlspecialchars($doctor) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f6f8fc;
            color: #202124;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 10px 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header .logo {
            color: #1a73e8;
            font-weight: 500;
        }

        header input[type="search"] {
            width: 40%;
            padding: 8px 12px;
            border-radius: 20px;
            border: 1px solid #dadce0;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: #e8f0fe;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            box-shadow: 1px 0 4px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            text-align: center;
            color: #1a73e8;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 30px;
            color: #202124;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #d2e3fc;
        }

        .sidebar a.active {
            background: #c2dbff;
            border-left-color: #1a73e8;
        }

        main {
            flex: 1;
            padding: 30px 40px;
        }

        .notification-card {
            background: #fff;
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.1s;
        }

        .notification-card:hover {
            transform: scale(1.01);
        }

        .notification-card h4 {
            margin: 0 0 6px;
            font-weight: 500;
            color: #1a73e8;
        }

        .notification-card small {
            color: #777;
            font-size: 0.85rem;
        }

        @media(max-width:900px) {
            .sidebar {
                display: none;
            }

            header input[type="search"] {
                width: 60%;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">Mirai Hospital — Notifications</div>
        <input type="search" placeholder="Search notifications…">
        <div><strong><?= htmlspecialchars($doctor) ?></strong></div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <h2>Menu</h2>
            <a href="dashboard.php">Dashboard</a>
            <a href="notifications.php" class="active">Notifications</a>
            <a href="settings.php">Settings</a>
        </aside>

        <main>
            <h2>Recent Notifications</h2>
            <?php if ($result->num_rows === 0): ?>
                <p>No new notifications.</p>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="notification-card">
                        <h4><?= htmlspecialchars($row['title']) ?></h4>
                        <p><?= htmlspecialchars($row['message']) ?></p>
                        <small><?= htmlspecialchars($row['created_at']) ?></small>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </main>
    </div>
</body>

</html>