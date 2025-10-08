<?php
include 'conn.php';

$sql = "SELECT * FROM appointment_request ORDER BY id DESC";
$result = $conn->query($sql);

// Count summary
$total = $result->num_rows;
$pending = 0;
$completed = 0;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status = $row['status'] ?? 'pending';
        if ($status === 'pending') $pending++;
        elseif ($status === 'completed') $completed++;
    }
    $result->data_seek(0);  // Reset pointer
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Appointment Requests</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }

        .topbar {
            background-color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            margin: 20px auto;
            width: 96%;
            max-width: 1200px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 24px;
            color: #007bff;
        }

        .btn {
            cursor: pointer;
            border: none;
            border-radius: 16px;
            padding: 10px 18px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            user-select: none;
            text-decoration: none;
            color: #007bff;
        }

        .print-btn,
        .export-btn {
            background-color: inherit;
            border: 2px solid #007bff;
            font-weight: bold;
        }

        .print-btn:hover,
        .export-btn:hover {
            background-color: #007bff;
            color: white;
        }

        .print-btn i,
        .export-btn i {
            margin-right: 8px;
        }

        .top-filter-row {
            width: 96%;
            max-width: 1200px;
            margin: 20px auto 10px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .summary-bar {
            display: flex;
            gap: 20px;
            font-size: 15px;
            color: #333;
            background-color: #ffffff;
            padding: 10px 16px;
            border-radius: 12px;
            flex: 1 1 60%;
            min-width: 260px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
        }

        .summary-bar div strong {
            color: #007bff;
        }

        .search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            flex: 1 1 25%;
            min-width: 250px;
        }

        .search-wrapper i {
            position: absolute;
            left: 10px;
            color: #007bff;
            pointer-events: none;
        }

        .search-wrapper input {
            width: 100%;
            padding: 11px 12px 11px 36px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 16px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
        }

        table {
            width: 96%;
            max-width: 1200px;
            margin: 20px auto 40px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        th,
        td {
            padding: 2px 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            text-align: left;
            border: 1px solid #000;
        }


        th {
            background-color: #007bff;
            font-weight: 600;
            color: white;
            user-select: none;
            text-align: center;
        }

        tbody tr:hover {
            background-color: #eef8ff;
        }

        .status-completed-row {
            background-color: #d4edda;
        }

        .status-pending-row {
            background-color: #fff3cd;
        }

        .status-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        select.status-select {
            background: transparent;
            border: none;
            outline: none;
            appearance: none;
            cursor: pointer;
            width: 24px;
            height: 24px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='black' viewBox='0 0 16 16'%3E%3Cpath d='M1.5 5.5a.5.5 0 0 1 .8-.4L8 10.3l5.7-5.2a.5.5 0 0 1 .8.4v.6a.5.5 0 0 1-.8.4L8 11.7 2.3 6.5a.5.5 0 0 1-.8-.4v-.6z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 12px;
            color: transparent;
        }

        select.status-select option {
            color: black;
        }

        .toast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #28a745;
            color: white;
            padding: 14px 24px;
            border-radius: 8px;
            display: none;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            font-weight: 600;
        }

        @media print {

            .topbar,
            .top-filter-row,
            select.status-select,
            .toast {
                display: none !important;
            }

            table {
                width: 100%;
            }
        }

        @media (max-width: 768px) {

            .topbar,
            .top-filter-row,
            .toast {
                display: none;
            }
        }
    </style>

    <script>
        function printPage() {
            window.print();
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.style.display = 'block';
            setTimeout(() => {
                t.style.display = 'none';
            }, 3000);
        }

        function updateStatus(selectEl, id) {
            const newStatus = selectEl.value;
            const badge = document.getElementById('badge-' + id);
            const row = selectEl.closest('tr');
            const oldStatus = badge.textContent.toLowerCase();

            if (!confirm(`Are you sure you want to change status to "${newStatus}"?`)) {
                // revert select value to old status if cancelled
                selectEl.value = oldStatus;
                return;
            }

            // Update badge & row immediately
            if (badge) {
                badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                badge.className = 'status-badge badge ' + (newStatus === 'completed' ? 'bg-success' : 'bg-warning');
            }
            if (row) {
                row.classList.remove('status-completed-row', 'status-pending-row');
                row.classList.add(newStatus === 'completed' ? 'status-completed-row' : 'status-pending-row');
            }

            // Update summary counts live
            updateSummaryCounts(oldStatus, newStatus);

            fetch('update_appointment_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(newStatus)
                })
                .then(r => r.text())
                .then(text => {
                    showToast('Status updated successfully!');
                })
                .catch(() => {
                    alert('Error updating status.');
                    // revert UI changes on error
                    selectEl.value = oldStatus;
                    if (badge) {
                        badge.textContent = oldStatus.charAt(0).toUpperCase() + oldStatus.slice(1);
                        badge.className = 'status-badge badge ' + (oldStatus === 'completed' ? 'bg-success' : 'bg-warning');
                    }
                    if (row) {
                        row.classList.remove('status-completed-row', 'status-pending-row');
                        row.classList.add(oldStatus === 'completed' ? 'status-completed-row' : 'status-pending-row');
                    }
                    updateSummaryCounts(newStatus, oldStatus);
                });
        }


        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }


        function updateSummaryCounts(oldStatus, newStatus) {
            const totalEl = document.getElementById('totalCount');
            const pendingEl = document.getElementById('pendingCount');
            const completedEl = document.getElementById('completedCount');

            // Parse current counts
            let total = parseInt(totalEl.textContent);
            let pending = parseInt(pendingEl.textContent);
            let completed = parseInt(completedEl.textContent);

            // If status changed, update counts accordingly
            if (oldStatus !== newStatus) {
                if (oldStatus === 'pending') {
                    pending--;
                } else if (oldStatus === 'completed') {
                    completed--;
                }

                if (newStatus === 'pending') {
                    pending++;
                } else if (newStatus === 'completed') {
                    completed++;
                }

                // Update DOM
                pendingEl.textContent = pending;
                completedEl.textContent = completed;
                // total stays same because we only change status, not number of appointments
            }
        }
        // Auto refresh every 60 seconds to get latest data from server
        setTimeout(() => {
            location.reload();
        }, 60000);
    </script>
</head>

<body>
    <div class="topbar">
        <h2>Appointment Requests</h2>
        <div>
            <button class="btn print-btn" onclick="printPage()"><i class="fa fa-print"></i> Print</button>
            <a href="" class="btn export-btn"><i class="fa fa-file-excel"></i> Export</a>
        </div>
    </div>

    <div class="top-filter-row">
        <div class="summary-bar">
            <div>Total Appointments: <strong id="totalCount"><?= $total ?></strong></div>
            <div>Pending Requests: <strong id="pendingCount"><?= $pending ?></strong></div>
            <div>Completed Appointments: <strong id="completedCount"><?= $completed ?></strong></div>

        </div>

        <div class="search-wrapper">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Search by name, email, phone..." />
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Doctor</th>
                <th>Preferred Date</th>
                <th>Preferred Time</th>
                <th>Message</th>
                <th>Requested At</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $status = $row['status'] ?? 'pending';
                    $rowClass = ($status === 'completed') ? 'status-completed-row' : 'status-pending-row';

                    echo "<tr class='$rowClass'>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['doctor']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['preferred_date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['preferred_time']) . "</td>";
                    echo "<td>" . nl2br(htmlspecialchars($row['message'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['requested_at']) . "</td>";
                    echo "<td>";
                    echo "<div class='status-container'>";
                    echo "<span class='status-badge badge " . ($status === 'completed' ? 'bg-success' : 'bg-warning') . "' id='badge-{$row['id']}'>" . ucfirst($status) . "</span>";
                    echo "<select class='status-select' onchange='updateStatus(this, {$row['id']})'>";
                    echo "<option value='pending'" . ($status === 'pending' ? ' selected' : '') . ">Pending</option>";
                    echo "<option value='completed'" . ($status === 'completed' ? ' selected' : '') . ">Completed</option>";
                    echo "</select>";
                    echo "</div>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='11'>No appointment requests found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>