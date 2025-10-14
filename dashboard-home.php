<!DOCTYPE html>
<html lang="en">
<?php
require_once 'conn.php';
$appStats = $conn->query("SELECT status, COUNT(*) as count FROM appointment_request GROUP BY status");
$appointments = ['pending' => 0, 'accepted' => 0, 'declined' => 0];
if ($appStats) {
    while ($row = $appStats->fetch_assoc()) {
        $appointments[strtolower($row['status'])] = $row['count'];
    }
}
$emgStats = $conn->query("SELECT status, COUNT(*) as count FROM emergency_request GROUP BY status");
$emergencies = ['pending' => 0, 'completed' => 0];
if ($emgStats) {
    while ($row = $emgStats->fetch_assoc()) {
        $emergencies[strtolower($row['status'])] = $row['count'];
    }
}
$doctorsRes = $conn->query("SELECT COUNT(*) AS total FROM Doctors");
$doctors = $doctorsRes ? $doctorsRes->fetch_assoc()['total'] : 0;
$lastUpdated = date('d M Y, h:i:s A');
// Monthly appointment trends
$monthlyApp = $conn->query("SELECT MONTH(preferred_date) as month, COUNT(*) as count FROM appointment_request GROUP BY MONTH(preferred_date)");
$monthlyAppData = array_fill(1, 12, 0);
if ($monthlyApp) {
    while ($row = $monthlyApp->fetch_assoc()) {
        $monthlyAppData[(int)$row['month']] = (int)$row['count'];
    }
}
// Monthly emergency trends
$monthlyEmg = $conn->query("SELECT MONTH(requested_at) as month, COUNT(*) as count FROM emergency_request GROUP BY MONTH(requested_at)");
$monthlyEmgData = array_fill(1, 12, 0);
if ($monthlyEmg) {
    while ($row = $monthlyEmg->fetch_assoc()) {
        $monthlyEmgData[(int)$row['month']] = (int)$row['count'];
    }
}
$activities = [];
$actApp = $conn->query("SELECT CONCAT('Appointment: ', full_name) as activity, preferred_date as time, status FROM appointment_request ORDER BY preferred_date DESC LIMIT 3");
if ($actApp) {
    while ($row = $actApp->fetch_assoc()) {
        $activities[] = [
            'activity' => $row['activity'],
            'department' => 'Appointments',
            'time' => $row['time'],
            'status' => $row['status']
        ];
    }
}
$actEmg = $conn->query("SELECT CONCAT('Emergency: ', full_name) as activity, requested_at as time, status FROM emergency_request ORDER BY requested_at DESC LIMIT 2");
if ($actEmg) {
    while ($row = $actEmg->fetch_assoc()) {
        $activities[] = [
            'activity' => $row['activity'],
            'department' => 'Emergency',
            'time' => $row['time'],
            'status' => $row['status']
        ];
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mirai Hospital Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #34a853;
            --surface: #fff;
            --background: #f6f8fc;
            --accent: #fbbc05;
            --danger: #ea4335;
            --text-primary: #202124;
            --text-secondary: #5f6368;
        }

        body {
            background: var(--background);
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
        }

        .main-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 32px 24px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 32px 0 16px 0;
        }

        .topbar h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }

        .topbar .last-updated {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .kpi-row {
            display: flex;
            gap: 24px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--surface);
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(26, 115, 232, 0.07);
            display: flex;
            align-items: center;
            min-width: 220px;
            flex: 1;
            padding: 0;
            overflow: hidden;
            position: relative;
        }

        .kpi-accent-bar {
            width: 8px;
            height: 100%;
            background: var(--primary);
            border-top-left-radius: 18px;
            border-bottom-left-radius: 18px;
        }

        .kpi-content {
            align-items: center;
            width: 100%;
            padding: 24px 24px 24px 20px;
        }

        .kpi-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 18px;
            font-size: 2rem;
        }

        .kpi-blue {
            background: #1a73e8;
            color: #fff;
        }

        .kpi-green {
            background: #34a853;
            color: #fff;
        }

        .kpi-yellow {
            background: #fbbc05;
            color: #fff;
        }

        .kpi-red {
            background: #ea4335;
            color: #fff;
        }

        .kpi-label {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 2.1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .kpi-stack {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-left: auto;
        }

        .status-completed {
            background: #1a73e8 !important;
            color: #fff !important;
        }

        .charts-section {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;

        }

        .chart-card {
            background: var(--surface);
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(26, 115, 232, 0.07);
            padding: 24px 20px 18px 20px;
            flex: 1;
            min-width: 340px;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 18px;
        }

        .activity-section {
            background: var(--surface);
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(26, 115, 232, 0.07);
            padding: 24px 20px 18px 20px;
        }

        .activity-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 18px;
        }

        .activity-table th {
            background: var(--background);
            color: var(--text-secondary);
            font-weight: 500;
        }

        .status-pill {
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            display: inline-block;
        }

        .status-success {
            background: var(--secondary);
        }

        .status-pending {
            background: var(--accent);
            color: #202124;
        }

        .status-failed {
            background: var(--danger);
        }

        @media (max-width: 900px) {
            .charts-section {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <div class="topbar">
            <h1>Mirai Hospital Dashboard</h1>
            <span class="last-updated">Last updated: <?= $lastUpdated ?></span>
        </div>
        <div class="kpi-row">
            <div class="kpi-card">
                <div class="kpi-accent-bar"></div>
                <div class="kpi-content">
                    <div class="d-flex">
                        <span class="kpi-icon-circle kpi-blue"><i class="fa-solid fa-calendar-check"></i></span>
                        <span class="kpi-label">Total Appointments</span>
                    </div>
                    <div class="kpi-stack">
                        <span class="kpi-value"><?= array_sum($appointments) ?></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-accent-bar" style="background: #34a853;"></div>
                <div class="kpi-content">
                    <div class="d-flex">
                        <span class="kpi-icon-circle kpi-green"><i class="fa-solid fa-hourglass-half"></i></span>
                        <span class="kpi-label">Pending Appointments</span>
                    </div>
                    <div class="kpi-stack">
                        <span class="kpi-value"><?= $appointments['pending'] ?></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-accent-bar" style="background: #ea4335;"></div>
                <div class="kpi-content">
                    <div class="d-flex">
                        <span class="kpi-icon-circle kpi-red"><i class="fa-solid fa-triangle-exclamation"></i></span>
                        <span class="kpi-label">Emergency Requests</span>
                    </div>
                    <div class="kpi-stack">
                        <span class="kpi-value"><?= array_sum($emergencies) ?></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-accent-bar" style="background: #fbbc05;"></div>
                <div class="kpi-content">
                    <div class="d-flex"> <span class="kpi-icon-circle kpi-yellow"><i class="fa-solid fa-hourglass-start"></i></span>
                        <span class="kpi-label">Pending Emergencies</span>
                    </div>
                    <div class="kpi-stack">
                        <span class="kpi-value"><?= $emergencies['pending'] ?></span>
                    </div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-accent-bar" style="background: #1a73e8;"></div>
                <div class="kpi-content">
                    <div class="d-flex">
                        <span class="kpi-icon-circle kpi-blue"><i class="fa-solid fa-user-md"></i></span>
                        <span class="kpi-label">Number of Doctors</span>
                    </div>
                    <div class="kpi-stack">
                        <span class="kpi-value"><?= $doctors ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="charts-section" style="display:flex; gap:32px; align-items:flex-start;">
            <div style="flex:2; min-width:340px; display:flex; flex-direction:column; gap:32px;">
                <div class="chart-card">
                    <div class="chart-title">Monthly Trends: Appointments & Emergencies</div>
                    <canvas id="patientLineChart"></canvas>
                </div>
            </div>
            <div class="activity-section" style="flex:1; min-width:340px;">
                <div class="activity-title">Recent Activities</div>
                <ul class="list-group mb-3">
                    <?php foreach ($activities as $row): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center" style="border-radius:12px; margin-bottom:10px; box-shadow:0 1px 4px rgba(26,115,232,0.07);">
                            <div>
                                <div style="font-weight:600; color:var(--primary);">
                                    <?= htmlspecialchars($row['activity']) ?>
                                </div>
                                <div style="font-size:0.95rem; color:var(--text-secondary);">
                                    <?= htmlspecialchars($row['department']) ?> &bull; <?= htmlspecialchars(date('h:i A', strtotime($row['time']))) ?>
                                </div>
                            </div>
                            <?php
                            $statusClass = 'status-success';
                            if (strtolower($row['status']) === 'pending') $statusClass = 'status-pending';
                            elseif (strtolower($row['status']) === 'declined' || strtolower($row['status']) === 'failed') $statusClass = 'status-failed';
                            elseif (strtolower($row['status']) === 'completed') $statusClass = 'status-completed';
                            ?>
                            <span class="status-pill <?= $statusClass ?>" title="<?= htmlspecialchars($row['status']) ?>">
                                <i class="fa fa-circle me-1"></i><?= htmlspecialchars($row['status']) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Line Chart: Monthly Appointment & Emergency Trends
            const lineCtx = document.getElementById('patientLineChart').getContext('2d');
            new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                            label: 'Appointments',
                            data: <?= json_encode(array_values($monthlyAppData)) ?>,
                            borderColor: '#1a73e8',
                            backgroundColor: 'rgba(26, 115, 232, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#1a73e8'
                        },
                        {
                            label: 'Emergencies',
                            data: <?= json_encode(array_values($monthlyEmgData)) ?>,
                            borderColor: '#ea4335',
                            backgroundColor: 'rgba(234, 67, 53, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#ea4335'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: '#333'
                            }
                        },
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#555'
                            },
                            grid: {
                                color: '#eee'
                            }
                        },
                        y: {
                            ticks: {
                                color: '#555'
                            },
                            grid: {
                                color: '#eee'
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>