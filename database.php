<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (isset($_SESSION['can_access_database']) && $_SESSION['can_access_database'] === true) {
    $granted_time = $_SESSION['database_access_granted_time'] ?? 0;
    if (time() - $granted_time > 5) {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
    unset($_SESSION['can_access_database'], $_SESSION['database_access_granted_time']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mirai Hospital Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />

    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --primary-color: #1a73e8;
            --hover-bg: #f1f3f4;
            --text-dark: #202124;
            --text-muted: #5f6368;
            --border-color: #e0e0e0;
            --transition-speed: 0.3s;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Google Sans", "Roboto", sans-serif;
            background-color: #f8f9fa;
            color: var(--text-dark);
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: width var(--transition-speed) ease;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.05);
        }

        #sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        #sidebarToggle {
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.4rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            transition: background var(--transition-speed);
        }

        #sidebarToggle:hover {
            background: var(--hover-bg);
        }

        #sidebarBrand {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            font-weight: 600;
            font-size: 1rem;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 16px;
        }

        /* Nav Links */
        .nav-link {
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--text-dark);
            padding: 10px 18px;
            border-radius: 8px;
            margin: 4px 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all var(--transition-speed);
        }

        .nav-link:hover {
            background: var(--hover-bg);
            color: var(--primary-color);
            transform: translateX(3px);
        }

        .nav-link.active {
            background: rgba(26, 115, 232, 0.1);
            color: var(--primary-color);
            font-weight: 600;
        }

        #sidebar.collapsed .nav-link span,
        #sidebar.collapsed #sidebarBrand span {
            display: none !important;
        }

        #sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 10px 0;
        }

        .text-uppercase {
            font-size: 0.65rem;
            color: var(--text-muted);
            padding: 12px 20px 4px;
            opacity: 0.7;
            letter-spacing: 0.5px;
        }

        #sidebar.collapsed .text-uppercase {
            padding: 5px 8px 2px;
            text-align: center;
        }

        /* User Info */
        .user-info {
            border-top: 1px solid var(--border-color);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: var(--text-muted);
            transition: background var(--transition-speed);
        }

        .user-info:hover {
            background: var(--hover-bg);
        }

        .user-info img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Main content */
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Smooth animations */
        .fade-enter {
            opacity: 0;
            transform: translateY(5px);
        }

        .fade-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: all var(--transition-speed) ease;
        }

        /* Modal improvements */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.25s ease-in-out;
        }

        .modal-content:hover {
            transform: scale(1.01);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--border-color);
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <nav id="sidebar" class="d-flex flex-column">
        <div id="sidebarBrand">
            <button id="sidebarToggle">
                <i class="fas fa-hospital-symbol"><span> Mirai_Hospital</span></i>
            </button>
        </div>

        <div class="text-uppercase">Main</div>
        <a href="#" class="nav-link active" data-src="dashboard-home.php"><i class="fas fa-home"></i> <span>Home</span></a>

        <div class="text-uppercase">Patients</div>
        <a href="#" class="nav-link" data-src="appointment-request.php"><i class="fas fa-calendar-alt"></i> <span>Appointments</span></a>
        <a href="#" class="nav-link" data-src="emergency-request.php"><i class="fas fa-ambulance"></i> <span>Emergencies</span></a>
        <a href="#" class="nav-link" data-src="patients-dashboard.php"><i class="fas fa-notes-medical"></i> <span>Records</span></a>

        <div class="text-uppercase">Team</div>
        <a href="#" class="nav-link" data-src="#"><i class="fas fa-user-md"></i> <span>Staff</span></a>

        <div class="text-uppercase">System</div>
        <a href="#" class="nav-link" data-src="notifications.php"><i class="fas fa-bell"></i> <span>Notifications</span></a>
        <a href="#" class="nav-link" data-src="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a>

        <div class="flex-grow-1"></div>


        <!-- User Info -->
        <div class="user-info" data-bs-toggle="modal" data-bs-target="#userProfileModal">
            <img src="images/doc-1.jpg" alt="Profile">
            <div><strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></strong><br><small><?= htmlspecialchars(ucfirst($_SESSION['user_type'] ?? 'Role')) ?></small></div>
        </div>
    </nav>

    <!-- Main content -->
    <div id="main-content" class="flex-grow-1">
        <iframe id="contentFrame" src="dashboard-home.php"></iframe>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="userProfileModal" tabindex="-1" aria-labelledby="userProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userProfileModalLabel">Doctor Profile</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="images/doc-1.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Profile">
                    <h4 class="fw-semibold"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></h4>
                    <p class="text-muted mb-1"><?= htmlspecialchars(ucfirst($_SESSION['user_type'] ?? 'Role')) ?></p>
                    <p class="small text-secondary">Welcome to Mirai Hospital Dashboard.</p>
                </div>
                <div class="modal-footer">
                    <a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("sidebarToggle");
        const navLinks = document.querySelectorAll(".nav-link");
        const iframe = document.getElementById("contentFrame");
        const searchInput = document.getElementById("sidebarSearch");

        // Restore last active page from localStorage
        const lastPage = localStorage.getItem('activePage');
        if (lastPage) {
            iframe.src = lastPage;
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('data-src') === lastPage) {
                    link.classList.add('active');
                }
            });
        }

        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
        });

        navLinks.forEach(link => {
            link.addEventListener("click", e => {
                e.preventDefault();
                const src = link.getAttribute("data-src");
                iframe.src = src;
                navLinks.forEach(l => l.classList.remove("active"));
                link.classList.add("active");
                localStorage.setItem('activePage', src); // Save active page
            });
        });

        searchInput.addEventListener("input", () => {
            const term = searchInput.value.toLowerCase();
            navLinks.forEach(link => {
                link.style.display = link.textContent.toLowerCase().includes(term) ? "flex" : "none";
            });
        });
    </script>
</body>

</html>