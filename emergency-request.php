<?php
include 'conn.php';

// Fetch data ordered by ID (newest first)
$sql = "SELECT * FROM emergency_request ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Emergency Requests</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        :root {
            --primary: #1a73e8;
            --secondary: #e8f0fe;
            --success: #34a853;
            --warning: #fbbc04;
            --background: #f6f8fc;
            --text: #202124;
            --card: #ffffff;
            --border: #dadce0;
        }

        body {
            margin: 0;
            font-family: "Google Sans", "Segoe UI", Roboto, Arial, sans-serif;
            background-color: var(--background);
            color: var(--text);
        }

        /* ======= TOPBAR ======= */
        .topbar {
            width: 100%;
            max-width: 1260px;
            margin: 24px auto 10px auto;
            background-color: var(--card);
            border-radius: 14px;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .topbar h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }


        .topbar-actions {
            display: flex;
            gap: 10px;
        }

        /* ======= BUTTONS ======= */
        .btn {
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn i {
            font-size: 15px;
        }

        .print-btn,
        .export-btn {
            background-color: var(--card);
            border: 1.5px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
        }

        .print-btn:hover,
        .export-btn:hover {
            background-color: var(--primary);
            color: white;
        }

        /* ======= SUMMARY + SEARCH ======= */
        .top-filter-row {
            width: 96%;
            max-width: 1300px;
            margin: 10px auto 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 20px;
            flex-wrap: wrap;
        }

        .summary-bar {
            flex: 1;
            min-width: 320px;
            background-color: var(--card);
            border-radius: 12px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 14px 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.07);
            font-size: 15px;
        }

        .summary-bar div strong {
            color: var(--primary);
        }

        .search-wrapper {
            flex: 0.6;
            min-width: 280px;
            position: relative;
            background-color: var(--card);
            border-radius: 30px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }

        .search-wrapper:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .search-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 16px;
        }

        .search-wrapper input {
            width: 50%;
            padding: 17px 20px 15px 42px;
            border: none;
            outline: none;
            border-radius: 30px;
            background-color: transparent;
            font-size: 14px;
            color: var(--text);
        }

        .search-wrapper input::placeholder {
            color: #888;
        }

        /* ======= TABLE ======= */
        table {
            width: 96%;
            max-width: 1300px;
            margin: 24px auto 50px auto;
            border-collapse: collapse;
            background: var(--card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 12px 16px;
            font-size: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: center;
        }

        tbody tr:hover {
            background-color: var(--secondary);
        }

        /* ======= STATUS ======= */
        .status-container {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
        }

        .status-badge {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .bg-success {
            background-color: var(--success);
            color: white;
        }

        .bg-warning {
            background-color: var(--warning);
            color: black;
        }

        select.status-select {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 4px;
            cursor: pointer;
            outline: none;
            font-size: 13px;
        }

        select.status-select:hover {
            border-color: var(--primary);
        }

        /* ======= TOAST ======= */
        .toast {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--success);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            display: none;
            z-index: 1000;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* ======= ROW COLORS ======= */
        .status-completed-row {
            background-color: #e6f4ea !important;
        }

        .status-pending-row {
            background-color: #fff8e1 !important;
        }

        /* ======= PRINT MODE ======= */
        @media print {

            .topbar,
            .top-filter-row,
            .toast {
                display: none;
            }

            table {
                width: 100%;
                box-shadow: none;
            }

            th {
                color: black;
                background: #ddd;
            }
        }
    </style>


    <script>
        function updateStatus(selectEl, id) {
            const newStatus = selectEl.value;
            const badge = document.getElementById('badge-' + id);
            const row = selectEl.closest('tr');
            const oldStatus = badge.classList.contains('bg-success') ? 'completed' : 'pending';

            alert('Updating status for ID ' + id + ' to ' + newStatus);

            if (!confirm(`Are you sure you want to change status to "${newStatus}"?`)) {
                // revert select value to old status if cancelled
                selectEl.value = oldStatus;
                return;
            }

            // Update badge & row immediately
            if (badge) {
                badge.className = 'status-badge ' + (newStatus === 'completed' ? 'bg-success' : 'bg-warning');
            }
            if (row) {
                row.classList.remove('status-completed-row', 'status-pending-row');
                row.classList.add(newStatus === 'completed' ? 'status-completed-row' : 'status-pending-row');
            }

            // Update summary counts live
            updateSummaryCounts(oldStatus, newStatus);

            fetch('update_emergency_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(newStatus)
                })
                .then(r => r.text())
                .then(text => {
                    alert('Response: ' + text);
                    showToast('Status updated successfully!');
                })
                .catch(err => {
                    alert('Error updating status: ' + err.message);
                    // revert UI changes on error
                    selectEl.value = oldStatus;
                    if (badge) {
                        badge.className = 'status-badge ' + (oldStatus === 'completed' ? 'bg-success' : 'bg-warning');
                    }
                    if (row) {
                        row.classList.remove('status-completed-row', 'status-pending-row');
                        row.classList.add(oldStatus === 'completed' ? 'status-completed-row' : 'status-pending-row');
                    }
                    updateSummaryCounts(newStatus, oldStatus);
                });
        }


        function showToast(msg) {
            const toast = document.getElementById("toast");
            toast.textContent = msg;
            toast.style.display = "block";
            setTimeout(() => {
                toast.style.display = "none";
            }, 3000);
        }

        function filterTable() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const rows = document.querySelectorAll("table tbody tr");
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(input) ? "" : "none";
            });
        }

        function printPage() {
            window.print();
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
        <h2>Emergency Requests</h2>
        <div>
            <button class="btn print-btn" onclick="printPage()"><i class="fa fa-print"></i> Print</button>
            <a href="" class="btn export-btn"><i class="fa fa-file-excel"></i> Export</a>
        </div>
    </div>

    <div class="top-filter-row">
        <div class="summary-bar">
            <?php
            $total = $result->num_rows;
            $pending = 0;
            $completed = 0;
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                if ($row['status'] === 'pending') $pending++;
                if ($row['status'] === 'completed') $completed++;
                $rows[] = $row;
            }
            ?>
            <div>Total Emergency Cases: <strong id="totalCount"><?= $total ?></strong></div>
            <div>Pending Cases: <strong id="pendingCount"><?= $pending ?></strong></div>
            <div>Completed Cases: <strong id="completedCount"><?= $completed ?></strong></div>
        </div>
        <div class="search-wrapper">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Search by name, phone, location..." />
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Location</th>
                <th>Emergency</th>
                <th>Message</th>
                <th>Requested At</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($rows as $row) {
                $status = $row['status'] ?? 'pending';
                $rowClass = $status === 'completed' ? 'status-completed-row' : 'status-pending-row';
                echo "<tr id='row-{$row['id']}' class='$rowClass'>";
                echo "<td>{$row['id']}</td>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['location']) . "</td>";
                echo "<td>" . htmlspecialchars($row['emergency_type']) . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($row['message'])) . "</td>";
                echo "<td>{$row['requested_at']}</td>";
                echo "<td>
                                <div class='status-container'>
                                    <span id='badge-{$row['id']}' class='status-badge " . ($status === 'completed' ? 'bg-success' : 'bg-warning') . "'></span>
                                    <select class='status-select' onchange='updateStatus(this, {$row['id']})'>
                                        <option value='pending'" . ($status === 'pending' ? ' selected' : '') . ">Pending</option>
                                        <option value='completed'" . ($status === 'completed' ? ' selected' : '') . ">Completed</option>
                                    </select>
                                </div>
                            </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>