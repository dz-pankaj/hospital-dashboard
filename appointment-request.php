<?php
include 'conn.php';

$sql = "SELECT * FROM appointment_request ORDER BY id DESC";
$result = $conn->query($sql);

// Count summary
$total = $result->num_rows;
$accepted = 0;
$declined = 0;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status = $row['status'] ?? 'declined';
        if ($status === 'accepted') $accepted++;
        elseif ($status === 'declined') $declined++;
    }
    $result->data_seek(0);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Appointment Requests</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        :root {
            --primary: #1a73e8;
            --background: #f6f8fc;
            --card: #ffffff;
            --text: #202124;
            --border: #dadce0;
            --success-bg: #e6f4ea;
            --danger-bg: #fdecea;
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
            width: 95%;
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
            width: 75%;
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
            padding: 10px 14px;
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
            background-color: var(--background);
        }

        /* ======= STATUS COLORS ======= */
        .status-accepted-row {
            background-color: var(--success-bg) !important;
        }

        .status-declined-row {
            background-color: var(--danger-bg) !important;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            text-transform: capitalize;
            text-align: center;
            display: inline-block;
        }

        .bg-accepted {
            background-color: #34a853;
            color: white;
        }

        .bg-declined {
            background-color: #ea4335;
            color: white;
        }

        @media print {

            .topbar,
            .top-filter-row {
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
        function printPage() {
            window.print();
        }

        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        // Auto refresh every 60 seconds
        setTimeout(() => location.reload(), 60000);
    </script>
</head>

<body>
    <div class="topbar">
        <h2>Appointment Requests</h2>
        <div class="topbar-actions">
            <button class="btn print-btn" onclick="printPage()"><i class="fa fa-print"></i> Print</button>
            <a href="export_appointments.php" class="btn export-btn" target="_blank" rel="noopener"><i class="fa fa-file-excel"></i> Export</a>
        </div>
    </div>


    <div class="top-filter-row" style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
        <div class="summary-bar">
            <div>Total Appointments: <strong id="totalCount"><?= $total ?></strong></div>
            <div>Accepted: <strong id="acceptedCount"><?= $accepted ?></strong></div>
            <div>Declined: <strong id="declinedCount"><?= $declined ?></strong></div>
        </div>
        <div>
            <select id="statusFilter" style="height: 50px; text-align: center;border-radius:16px; padding:8px; border:1px solid #0000001c; font-size:14px; color: #202124;">
                <option value="all">All Statuses</option>
                <option value="accepted">Accepted</option>
                <option value="declined">Declined</option>
            </select>
        </div>
        <div class="search-wrapper" style="min-width:280px; flex:1;">
            <i class="fa fa-search"></i>
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Search by name, email, phone...">
        </div>
    </div>


    <table id="appointmentsTable">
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
        <?php
        if ($result->num_rows > 0) {
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            foreach ($rows as $row) {
                $status = strtolower($row['status'] ?? 'declined');
                $rowClass = ($status === 'accepted') ? 'status-accepted-row' : 'status-declined-row';
                $badgeClass = ($status === 'accepted') ? 'bg-accepted' : 'bg-declined';
                echo "<tr class='$rowClass' data-status='$status'>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                echo "<td>" . htmlspecialchars($row['doctor']) . "</td>";
                echo "<td>" . htmlspecialchars($row['preferred_date']) . "</td>";
                echo "<td>" . htmlspecialchars($row['preferred_time']) . "</td>";
                echo "<td>" . nl2br(htmlspecialchars($row['message'])) . "</td>";
                echo "<td>" . htmlspecialchars($row['requested_at']) . "</td>";
                echo "<td><span class='status-badge $badgeClass'>" . ucfirst($status) . "</span></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11' style='text-align:center;'>No appointment requests found.</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <script>
        function printPage() {
            window.print();
        }

        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        document.getElementById('statusFilter').addEventListener('change', function() {
            const val = this.value;
            document.querySelectorAll('#appointmentsTable tbody tr').forEach(row => {
                if (val === 'all' || row.getAttribute('data-status') === val) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Auto refresh every 60 seconds
        setTimeout(() => location.reload(), 60000);
    </script>
</body>

</html>