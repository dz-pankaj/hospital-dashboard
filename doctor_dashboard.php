<?php
session_start();
require 'conn.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'doctor') {
    header('Location: login.php');
    exit;
}

$doctor = $_SESSION['doctor_name'] ?? '';
$doctor_email = $_SESSION['doctor_email'] ?? '';

$stmtPending = $conn->prepare("SELECT * FROM appointment_request WHERE doctor = ? AND status = 'pending' ORDER BY id DESC");
$stmtPending->bind_param("s", $doctor);
$stmtPending->execute();
$pendingRes = $stmtPending->get_result();

$stmtAccepted = $conn->prepare("SELECT * FROM appointment_request WHERE doctor = ? AND status = 'accepted' ORDER BY preferred_date ASC, preferred_time ASC");
$stmtAccepted->bind_param("s", $doctor);
$stmtAccepted->execute();
$acceptedRes = $stmtAccepted->get_result();

$stmtPast = $conn->prepare("SELECT * FROM appointment_request WHERE doctor = ? AND status != 'pending' ORDER BY id DESC");
$stmtPast->bind_param("s", $doctor);
$stmtPast->execute();
$pastRes = $stmtPast->get_result();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= htmlspecialchars($doctor ?: 'Doctor') ?> — Mirai Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --muted: #6b7280;
            --text: #0f1724;
            --accent: #1a73e8;
            --success: #059669;
            --danger: #dc2626;
            --warning: #b45309;
            --glass: rgba(255, 255, 255, 0.6);
            --radius: 12px;
            --shadow: 0 6px 20px rgba(12, 28, 56, 0.06);
            --header-h: 64px;
            --sidebar-w: 260px;
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            height: 100%;
            font-family: Inter, system-ui, Segoe UI, Roboto, Helvetica, Arial;
            background: linear-gradient(180deg, #f9fbff 0%, var(--bg) 100%);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow: hidden;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--header-h);
            background: var(--card);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px;
            border-bottom: 1px solid #eef2f6;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand .logo-mark {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent), #6fb3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700
        }

        .brand .title {
            font-weight: 700;
            color: var(--accent);
            font-size: 1rem
        }

        .header .controls {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .search {
            width: 420px;
            max-width: 48%;
            background: #f1f5f9;
            border-radius: 999px;
            padding: 6px 10px;
            border: 1px solid #e6eef7;
            display: flex;
            align-items: center;
            gap: 8px
        }

        .search input {
            border: 0;
            background: transparent;
            outline: none;
            width: 100%;
            padding: 6px 8px;
            font-size: 0.95rem
        }

        .header .profile {
            display: flex;
            align-items: center;
            gap: 10px
        }

        .profile .name {
            font-weight: 600;
            font-size: 0.95rem
        }

        .profile .avatar {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            overflow: hidden;
            background: #e6eef7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-weight: 700
        }

        /* Layout */
        .page {

            height: 100vh;
            padding-top: var(--header-h);
            overflow: hidden
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: var(--header-h);
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: var(--card);
            border-right: 1px solid #eef2f6;
            padding: 0 12px;
            overflow: auto;
        }


        .menu {
            margin-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 6px
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text);
            text-decoration: none;
            font-weight: 600
        }

        .menu a svg {
            opacity: 0.9
        }

        .menu a:hover {
            background: #f6f9ff;
            color: var(--accent)
        }

        .menu a.active {
            background: linear-gradient(90deg, rgba(26, 115, 232, 0.06), rgba(26, 115, 232, 0.02));
            color: var(--accent);
            box-shadow: inset 0 0 0 1px rgba(26, 115, 232, 0.02)
        }

        .sidebar .spacer {
            flex: 1
        }

        .logout-btn {
            display: block;
            margin-top: 12px;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            background: #fff4f4;
            color: var(--danger);
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(220, 38, 38, 0.08)
        }

        /* Main content area */
        .content {
            margin-left: var(--sidebar-w);
            padding: 20px 28px;
            height: calc(100vh - var(--header-h));
            overflow: auto;
            background: transparent;
        }


        /* Cards */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 18px;
            margin-top: 12px
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 16px;
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .card:hover {
            box-shadow: 0 14px 36px rgba(12, 28, 56, 0.09)
        }

        .row {
            display: flex;
            gap: 12px;
            align-items: center
        }

        .col {
            flex: 1
        }

        /* Appointment list item */
        .list-item {
            display: flex;
            gap: 12px;
            align-items: flex-start
        }

        .avatar-sm {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f1f7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-weight: 700
        }

        .item-body {
            flex: 1
        }

        .item-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px
        }

        .item-name {
            font-weight: 700
        }

        .item-meta {
            color: var(--muted);
            font-size: 0.9rem
        }

        .item-msg {
            color: #374151;
            font-size: 0.95rem;
            margin-top: 8px;
            white-space: pre-wrap
        }

        /* Buttons */
        .btns {
            display: flex;
            gap: 8px;
            align-items: center
        }

        .btn {
            padding: 8px 12px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-weight: 700
        }

        .btn-accept {
            background: var(--accent);
            color: #fff
        }

        .btn-decline {
            background: var(--danger);
            color: #fff
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid #e6eef7;
            color: var(--muted)
        }

        /* Status badge and colored left border for past items */
        .past-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 18px;
            margin-top: 12px
        }

        .past-card {
            background: var(--card);
            border-radius: 12px;
            padding: 14px;
            border-left: 6px solid transparent;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 10px
        }

        .past-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(12, 28, 56, 0.08)
        }

        .badge {
            display: inline-flex;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.82rem;
            align-items: center;
            gap: 8px
        }

        .badge.accepted {
            background: rgba(5, 150, 105, 0.08);
            color: var(--success)
        }

        .badge.declined {
            background: rgba(220, 38, 38, 0.08);
            color: var(--danger)
        }

        .badge.pending {
            background: rgba(180, 83, 9, 0.06);
            color: var(--warning)
        }

        .past-card.accepted {
            border-left-color: var(--success);
            background: linear-gradient(180deg, rgba(5, 150, 105, 0.02), transparent)
        }

        .past-card.declined {
            border-left-color: var(--danger);
            background: linear-gradient(180deg, rgba(220, 38, 38, 0.02), transparent)
        }

        .past-card.pending {
            border-left-color: var(--warning);
            background: linear-gradient(180deg, rgba(180, 83, 9, 0.02), transparent)
        }

        .past-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--muted);
            font-size: 0.9rem
        }

        .past-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 0.94rem;
            color: #253244
        }

        .past-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px
        }

        .view-report {
            background: var(--accent);
            color: #fff;
            padding: 8px 10px;
            border-radius: 8px;
            border: 0
        }

        /* Schedule cards */
        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 18px;
            margin-top: 12px
        }

        .schedule-card {
            background: var(--card);
            border-radius: 12px;
            padding: 14px;
            border-left: 6px solid rgba(26, 115, 232, 0.18);
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 10px
        }

        .schedule-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start
        }

        .appt-id {
            font-size: 0.85rem;
            color: var(--muted)
        }

        .date-block {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            color: var(--muted);
            font-size: 0.9rem
        }

        .tag {
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.08);
            color: #2563eb;
            font-size: 0.85rem
        }

        /* Empty state */
        .empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 36px;
            color: var(--muted)
        }

        .empty img {
            width: 88px;
            opacity: 0.8;
            margin-bottom: 12px
        }

        /* Utilities */
        .kv {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px
        }

        .small {
            font-size: 0.9rem;
            color: var(--muted)
        }

        @media(max-width:920px) {
            .search {
                display: none
            }

            .sidebar {
                display: none
            }

            .content {
                margin-left: 0
            }

            .header {
                padding: 10px
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="brand">
            <div class="logo-mark">M</div>
            <div>
                <div class="title">Mirai Hospital</div>
                <div class="small" style="font-weight:600;color:var(--muted)">Doctor Portal</div>
            </div>
        </div>

        <div class="controls">
            <div class="search" role="search">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <path d="M21 21l-4.35-4.35" stroke="#9AA6B2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <input id="globalSearch" placeholder="Search patients, dates, notes..." />
            </div>

            <div class="profile">
                <div class="name"><?= htmlspecialchars($doctor ?: ($_SESSION['user_name'] ?? 'Doctor')) ?></div>
                <div class="avatar"><?php $initial = strtoupper(substr($doctor ?: ($_SESSION['user_name'] ?? 'D'), 0, 1));
                                    echo $initial; ?></div>
            </div>
        </div>
    </div>

    <div class="page">
        <aside class="sidebar">
            <nav class="menu" id="menu">
                <a href="#" class="active" data-tab="pending">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M6 3v12" stroke="#1a73e8" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                    Inbox
                </a>
                <a href="#" data-tab="schedule">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="5" width="18" height="16" rx="2" stroke="#6b7280" stroke-width="1.6" />
                    </svg>
                    Scheduled
                </a>
                <a href="#" data-tab="past">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M12 6v6l4 2" stroke="#6b7280" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                    History
                </a>

                <a href="notifications.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M15 17h5l-1.405-1.405" stroke="#6b7280" stroke-width="1.6" />
                    </svg>
                    Notifications
                </a>

                <a href="settings.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7z" stroke="#6b7280" stroke-width="1.6" />
                    </svg>
                    Settings
                </a>
            </nav>

            <div class="spacer"></div>

            <a href="logout.php" class="logout-btn">Logout</a>
        </aside>

        <main class="content" id="content">


            <div id="pending" class="section active">
                <div class="card">
                    <div class="row" style="align-items:center;justify-content:space-between">
                        <div>
                            <div style="font-weight:700">Pending Requests</div>
                            <div class="small"><?= ($pendingRes ? $pendingRes->num_rows : 0) ?> waiting for review</div>
                        </div>
                        <div class="small">Last updated: <strong><?= date('d M Y, h:i A') ?></strong></div>
                    </div>

                    <div style="margin-top:12px">
                        <?php if (!$pendingRes || $pendingRes->num_rows === 0): ?>
                            <div class="empty">
                                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" alt="empty">
                                <div>No pending appointment requests.</div>
                            </div>
                        <?php else: ?>
                            <div class="grid">
                                <?php while ($row = $pendingRes->fetch_assoc()): ?>
                                    <div class="card">
                                        <div class="list-item">
                                            <div class="avatar-sm"><?= strtoupper(substr($row['full_name'] ?? 'P', 0, 1)) ?></div>
                                            <div class="item-body">
                                                <div class="item-head">
                                                    <div>
                                                        <div class="item-name"><?= htmlspecialchars($row['full_name']) ?></div>
                                                        <div class="item-meta"><?= htmlspecialchars($row['preferred_date']) ?> • <?= htmlspecialchars($row['preferred_time']) ?></div>
                                                    </div>
                                                    <div class="item-meta"><?= htmlspecialchars($row['email']) ?></div>
                                                </div>
                                                <div class="item-msg"><?= nl2br(htmlspecialchars($row['message'] ?: '-')) ?></div>
                                                <div style="margin-top:10px;display:flex;gap:8px">
                                                    <button class="btn btn-accept" onclick="respond(<?= (int)$row['id'] ?>,'accepted', this)">Accept</button>
                                                    <button class="btn btn-decline" onclick="respond(<?= (int)$row['id'] ?>,'declined', this)">Decline</button>
                                                    <button class="btn btn-ghost" onclick="openReport(<?= (int)$row['id'] ?>)">View</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div id="schedule" class="section" style="display:none">
                <div class="section-head">
                    <div>
                        <h2>Scheduled Appointments</h2>
                        <div class="section-desc">Upcoming appointments you've accepted.</div>
                    </div>
                    <div class="small">Tip: Click View to see full details</div>
                </div>

                <?php if (!$acceptedRes || $acceptedRes->num_rows === 0): ?>
                    <div class="empty">
                        <img src="https://cdn-icons-png.flaticon.com/512/882/882704.png" alt="empty">
                        <div>No scheduled appointments right now.</div>
                    </div>
                <?php else: ?>
                    <div class="schedule-grid">
                        <?php while ($row = $acceptedRes->fetch_assoc()): ?>
                            <div class="schedule-card">
                                <div class="schedule-head">
                                    <div>
                                        <div style="font-weight:700;font-size:1rem"><?= htmlspecialchars($row['full_name']) ?></div>
                                        <div class="appt-id">#APT<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></div>
                                    </div>
                                    <div class="date-block">
                                        <div style="font-weight:700;color:#0f1724"><?= htmlspecialchars($row['preferred_date']) ?></div>
                                        <div class="small"><?= htmlspecialchars($row['preferred_time']) ?></div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="info-row">
                                        <div class="label" style="width:120px;color:var(--muted);font-weight:700">Email</div>
                                        <div><?= htmlspecialchars($row['email']) ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label" style="width:120px;color:var(--muted);font-weight:700">Contact</div>
                                        <div><?= htmlspecialchars($row['phone'] ?? 'Not Provided') ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label" style="width:120px;color:var(--muted);font-weight:700">Patient Note</div>
                                        <div><?= htmlspecialchars($row['message'] ?: '-') ?></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label" style="width:120px;color:var(--muted);font-weight:700">Doctor Note</div>
                                        <div><?= htmlspecialchars($row['doctor_response_message'] ?: '-') ?></div>
                                    </div>
                                </div>

                                <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center">
                                    <div class="tag">Upcoming</div>
                                    <div class="actions">
                                        <button class="view-btn" onclick="openReport(<?= (int)$row['id'] ?>)">View</button>
                                        <button class="cancel-btn" onclick="cancelApt(<?= (int)$row['id'] ?>, this)">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div id="past" class="section" style="display:none">
                <div class="section-head">
                    <div>
                        <h2>History</h2>
                        <div class="section-desc">Past and completed appointment records with doctor responses.</div>
                    </div>
                    <div class="small">Use View Report for full patient details and printable summary.</div>
                </div>

                <?php if (!$pastRes || $pastRes->num_rows === 0): ?>
                    <div class="empty">
                        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" alt="empty">
                        <div>No past appointment records yet.</div>
                    </div>
                <?php else: ?>
                    <div class="past-grid">
                        <?php while ($row = $pastRes->fetch_assoc()): ?>
                            <div class="past-card <?= htmlspecialchars($row['status']) ?>">
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div>
                                        <div style="font-weight:700;font-size:1rem"><?= htmlspecialchars($row['full_name']) ?></div>
                                        <div style="margin-top:6px"><span class="badge <?= htmlspecialchars($row['status']) ?>"><?= ucfirst($row['status']) ?></span></div>
                                    </div>
                                    <div style="text-align:right">
                                        <div style="font-weight:700"><?= htmlspecialchars($row['preferred_date']) ?></div>
                                        <div class="small"><?= htmlspecialchars($row['preferred_time']) ?></div>
                                    </div>
                                </div>

                                <div class="past-info">
                                    <div><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></div>
                                    <div><strong>Contact:</strong> <?= htmlspecialchars($row['phone'] ?? 'Not Provided') ?></div>
                                    <div><strong>Patient Note:</strong> <?= htmlspecialchars($row['message'] ?: '-') ?></div>
                                    <div><strong>Doctor’s Response:</strong> <?= htmlspecialchars($row['doctor_response_message'] ?: '-') ?></div>
                                </div>

                                <div class="past-footer">
                                    <div class="small">Responded on <strong><?= htmlspecialchars($row['doctor_response_time'] ?: '-') ?></strong></div>
                                    <div>
                                        <button class="view-report" onclick="openReport(<?= (int)$row['id'] ?>)">View Report</button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

    <script>
        (function() {
            const menu = document.getElementById('menu');
            const tabs = document.querySelectorAll('.menu a');
            const sections = document.querySelectorAll('.section');

            tabs.forEach(t => {
                t.addEventListener('click', e => {
                    e.preventDefault();
                    const target = t.getAttribute('data-tab');
                    if (!target) return;
                    tabs.forEach(x => x.classList.remove('active'));
                    t.classList.add('active');
                    sections.forEach(s => s.style.display = 'none');
                    const el = document.getElementById(target);
                    if (el) el.style.display = 'block';
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            });

            window.respond = function(id, decision, btn) {
                const note = prompt('Optional note (OK to leave blank):');
                if (btn) btn.disabled = true;
                fetch('doctor_respond.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id,
                        decision,
                        note: note || ''
                    })
                }).then(r => r.json()).then(res => {
                    if (btn) btn.disabled = false;
                    if (res.success) {
                        alert(res.message);
                        location.reload();
                    } else alert('Error: ' + (res.message || 'Unknown'));
                }).catch(() => {
                    if (btn) btn.disabled = false;
                    alert('Server error');
                });
            };

            window.openReport = function(id) {
                const w = window.open('report_view.php?id=' + encodeURIComponent(id), '_blank');
                if (!w) alert('Popup blocked. Allow popups for this site to view reports.');
            };

            window.cancelApt = function(id, btn) {
                if (!confirm('Cancel this appointment?')) return;
                if (btn) btn.disabled = true;
                fetch('doctor_respond.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id,
                        decision: 'declined',
                        note: 'Cancelled by doctor'
                    })
                }).then(r => r.json()).then(res => {
                    if (btn) btn.disabled = false;
                    if (res.success) {
                        alert('Appointment cancelled');
                        location.reload();
                    } else alert('Error: ' + (res.message || 'Unknown'));
                }).catch(() => {
                    if (btn) btn.disabled = false;
                    alert('Server error');
                });
            };

            document.getElementById('globalSearch').addEventListener('input', function(e) {
                const term = e.target.value.trim().toLowerCase();
                if (!term) {
                    document.querySelectorAll('.grid .card, .schedule-grid .schedule-card, .past-grid .past-card').forEach(n => n.style.display = '');
                    return;
                }
                const items = document.querySelectorAll('.grid .card, .schedule-grid .schedule-card, .past-grid .past-card');
                items.forEach(item => {
                    const text = item.innerText.toLowerCase();
                    item.style.display = text.includes(term) ? '' : 'none';
                });
            });
        })();
    </script>
</body>

</html>