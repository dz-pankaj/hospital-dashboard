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

    unset($_SESSION['can_access_database']);
    unset($_SESSION['database_access_granted_time']);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mirai Hospital Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        #sidebar {
            height: 100vh;
            width: 250px;
            background-color: #007bff;
            color: #fff;
            transition: width 0.3s ease;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        #sidebar.collapsed {
            width: 70px;
        }

        #sidebarToggle {
            background: none;
            border: none;
            color: inherit;
            font-size: 1.2rem;
            cursor: pointer;
        }

        #sidebarBrand {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #sidebar .nav-link {
            font-size: 0.85rem;
            color: #fff;
            font-weight: 600;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        #sidebar .nav-link.active {
            background-color: #fff !important;
            color: #007bff !important;
        }

        #sidebar .nav-link:hover {
            background-color: #00a2ffb2;
            color: #fff;
        }

        #sidebar .nav-link i {
            font-size: 1.2rem;
            min-width: 24px;
            text-align: center;
        }

        #sidebar.collapsed .nav-link span,
        #sidebar.collapsed #sidebarBrand span,
        #sidebar.collapsed .text-uppercase,
        #sidebar.collapsed .form-check-label {
            display: none !important;
        }

        #sidebar.collapsed .nav-link {
            justify-content: center;
        }

        #sidebar .text-uppercase {
            font-size: 0.65rem;
            opacity: 0.7;
            padding: 0 20px;
            margin-top: 1rem;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .modal-lg {
            max-width: 900px;
        }

        .nav-tabs .nav-link {
            font-weight: 600;
            color: #495057;
        }

        .nav-tabs .nav-link.active {
            color: #007bff;
            border-color: #dee2e6 #dee2e6 #fff;
        }

        .bg-light {
            background-color: #f8f9fa !important;
        }

        .list-group-item {
            font-size: 0.95rem;
        }

        .table thead th {
            font-weight: 600;
        }
    </style>

</head>

<body class="d-flex">

    <!-- Sidebar -->
    <nav id="sidebar" class="d-flex flex-column">
        <div id="sidebarBrand">
            <button id="sidebarToggle" aria-label="Toggle Sidebar">
                <i class="fas fa-hospital-symbol"></i>
                <span>Mirai Hospital</span>
            </button>
        </div>

        <!-- Main section -->
        <div class="text-uppercase text-white small">Main</div>
        <a href="#" class="nav-link" data-src="dashboard-home.php" data-bs-toggle="tooltip" title="Home">
            <i class="fas fa-home"></i> <span>Home</span>
        </a>

        <!-- Patients -->
        <div class="text-uppercase text-white small">Patients</div>
        <a href="#" class="nav-link" data-src="appointment-request.php" data-bs-toggle="tooltip" title="Appointments">
            <i class="fas fa-calendar-alt"></i> <span>Appointments</span>
        </a>
        <a href="#" class="nav-link" data-src="emergency-request.php" data-bs-toggle="tooltip" title="Emergencies">
            <i class="fas fa-ambulance"></i> <span>Emergencies</span>
        </a>
        <a href="#" class="nav-link" data-src="patient-records.php" data-bs-toggle="tooltip" title="Records">
            <i class="fas fa-notes-medical"></i> <span>Records</span>
        </a>

        <!-- Team -->
        <div class="text-uppercase text-white small">Team</div>
        <a href="#" class="nav-link" data-src="" data-bs-toggle="tooltip" title="Staff Directory">
            <i class="fas fa-user-md"></i> <span>Staff</span>
        </a>

        <!-- System -->
        <div class="text-uppercase text-white small">System</div>
        <a href="#" class="nav-link" data-src="" data-bs-toggle="tooltip" title="Notifications">
            <i class="fas fa-bell"></i> <span>Notifications</span>
        </a>
        <a href="#" class="nav-link" data-src="" data-bs-toggle="tooltip" title="Settings">
            <i class="fas fa-cog"></i> <span>Settings</span>
        </a>

        <div class="flex-grow-1"></div>



        <!-- User info -->
        <div class="px-3 py-2 text-white border-top-50 small" data-bs-toggle="modal" data-bs-target="#userProfileModal" style="cursor: pointer;">
            <i class="fas fa-user-circle me-2"></i> <span>Dr. Jane Doe</span><br />
            <span class="text-white-50">Administrator</span>
        </div>

    </nav>

    <!-- Main content -->
    <div id="main-content" class="flex-grow-1 d-flex flex-column">
        <iframe id="contentFrame" name="content-frame" title="Content Frame"></iframe>
    </div>

    <!-- Admin Profile Modal -->
    <div class="modal fade" id="userProfileModal" tabindex="-1" aria-labelledby="userProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <!-- Header -->
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold text-primary" id="userProfileModalLabel">User Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <!-- Top info: image + summary -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-4">
                            <img src="images/doc-1.jpg" alt="Profile"
                                class="rounded-circle shadow-sm border border-3 border-primary"
                                style="width: 120px; height: 120px; object-fit: cover;">
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="fw-bold mb-1">Dr. Jane Doe</h4>
                            <div class="mb-2">
                                <span class="badge bg-primary me-2"><i class="fas fa-user-shield me-1"></i>Administrator</span>
                                <span class="badge bg-info text-dark"><i class="fas fa-heartbeat me-1"></i>Cardiology</span>
                            </div>
                            <p class="mb-1 text-muted fst-italic" style="font-size: 0.95rem;">
                                Dedicated to patient care, specialized in cardiology across 12+ years.
                            </p>
                            <ul class="list-inline mb-0" style="font-size: 0.9rem; color: #6c757d;">
                                <li class="list-inline-item me-3">
                                    <i class="fas fa-calendar-alt me-1 text-primary"></i> Joined: <span>Jan 2015</span>
                                </li>
                                <li class="list-inline-item me-3">
                                    <i class="fas fa-user-injured me-1 text-primary"></i> Patients: <span>8,432</span>
                                </li>
                                <li class="list-inline-item">
                                    <i class="fas fa-award me-1 text-primary"></i> Awards: <span>5</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tabs nav -->
                    <ul class="nav nav-tabs mb-3" id="profileTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview"
                                type="button" role="tab"><i class="fas fa-info-circle me-1"></i>Overview</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="achievements-tab" data-bs-toggle="tab" data-bs-target="#achievements"
                                type="button" role="tab"><i class="fas fa-trophy me-1"></i>Achievements</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history"
                                type="button" role="tab"><i class="fas fa-history me-1"></i>History</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profileTabContent">
                        <!-- Overview -->
                        <div class="tab-pane fade show active p-3" id="overview" role="tabpanel">
                            <p class="text-muted" style="font-size: 0.9rem;">
                                Dr. Jane Doe is a senior cardiologist specializing in interventional cardiology, preventive care, and serves as a clinical lead in community health. Known for high patient satisfaction, mentoring juniors, and publishing in reputed medical journals.
                            </p>
                            <div class="row mt-4">
                                <div class="col-md-4 mb-3">
                                    <div class="bg-light rounded-3 p-3 text-center">
                                        <i class="fas fa-user-injured fa-2x text-primary mb-2"></i>
                                        <h5 class="mb-0">8,432</h5>
                                        <small class="text-muted">Patients Seen</small>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="bg-light rounded-3 p-3 text-center">
                                        <i class="fas fa-notes-medical fa-2x text-primary mb-2"></i>
                                        <h5 class="mb-0">182</h5>
                                        <small class="text-muted">Procedures Done</small>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="bg-light rounded-3 p-3 text-center">
                                        <i class="fas fa-award fa-2x text-primary mb-2"></i>
                                        <h5 class="mb-0">5</h5>
                                        <small class="text-muted">Awards</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Achievements -->
                        <div class="tab-pane fade p-3" id="achievements" role="tabpanel">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <i class="fas fa-award text-warning me-2"></i> 2023: Best Doctor Award
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-graduation-cap text-success me-2"></i> 2021: Research Grant Recipient
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-smile-beam text-info me-2"></i> 2020: Top Patient Satisfaction Score
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-hands-helping text-primary me-2"></i> 2018: Outstanding Community Service
                                </li>
                            </ul>
                        </div>

                        <!-- History -->
                        <div class="tab-pane fade p-3" id="history" role="tabpanel">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-calendar-alt me-1"></i>Year</th>
                                        <th><i class="fas fa-briefcase me-1"></i>Role / Dept</th>
                                        <th><i class="fas fa-info me-1"></i>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2015–2018</td>
                                        <td>Junior Cardiologist</td>
                                        <td>Trained in core cardiology procedures</td>
                                    </tr>
                                    <tr>
                                        <td>2018–2021</td>
                                        <td>Senior Cardiologist</td>
                                        <td>Led interventional cardiology unit</td>
                                    </tr>
                                    <tr>
                                        <td>2021–2025</td>
                                        <td>Department Head</td>
                                        <td>Managing team & clinical operations</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer border-0">
                    <a href="logout.php" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                </div>

            </div>
        </div>
    </div>





    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const navLinks = sidebar.querySelectorAll('.nav-link');
        const iframe = document.getElementById('contentFrame');
        const searchInput = document.getElementById('sidebarSearch');
        const darkModeToggle = document.getElementById('darkModeToggle');

        // Load last page from localStorage
        const savedPage = localStorage.getItem('mirai-dashboard-current-page');
        if (savedPage) {
            iframe.src = savedPage;
            navLinks.forEach(link => link.classList.toggle('active', link.getAttribute('data-src') === savedPage));
        } else {
            iframe.src = 'dashboard-home.php';
            navLinks.forEach(link => link.classList.toggle('active', link.getAttribute('data-src') === 'dashboard-home.php'));
        }


        // Sidebar toggle
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });

        // Navigation click
        navLinks.forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const src = link.getAttribute('data-src');
                iframe.src = src;
                localStorage.setItem('mirai-dashboard-current-page', src);
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            });
        });

        // Search menu items
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.toLowerCase();
            navLinks.forEach(link => {
                const text = link.textContent.toLowerCase();
                link.style.display = text.includes(term) ? 'flex' : 'none';
            });
        });
    </script>
</body>

</html>