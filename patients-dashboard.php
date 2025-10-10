<?php
session_start();
require_once 'conn.php';

// Check login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_type'] !== 'patient') {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];

// Fetch patient info
$stmt = $conn->prepare("SELECT * FROM Patients WHERE patient_id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

// Fetch medical records
$stmt_med = $conn->prepare("SELECT * FROM Medical_Records WHERE patient_id = ? ORDER BY encounter_date DESC");
$stmt_med->bind_param("i", $patient_id);
$stmt_med->execute();
$medical_records = $stmt_med->get_result();

// Fetch billing info
$stmt_bill = $conn->prepare("SELECT * FROM Billing WHERE patient_id = ? ORDER BY billing_date DESC");
$stmt_bill->bind_param("i", $patient_id);
$stmt_bill->execute();
$billing_records = $stmt_bill->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard - Mirai Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f8;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .logout-btn {
            font-weight: 600;
            padding: 8px 16px;
        }

        .card-header {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .nav-tabs .nav-link.active {
            font-weight: bold;
            background-color: #0d6efd;
            color: #fff;
        }

        .badge {
            font-size: 0.85rem;
        }

        @media (max-width: 576px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .logout-btn {
                align-self: flex-end;
            }
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h2>

        <!-- Top Bar: Tabs + Logout -->
        <div class="top-bar">
            <ul class="nav nav-tabs" id="dashboardTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button">Profile</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="records-tab" data-bs-toggle="tab" data-bs-target="#records" type="button">Medical Records</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="billing-tab" data-bs-toggle="tab" data-bs-target="#billing" type="button">Billing</button>
                </li>
            </ul>

            <a href="logout.php" class="btn btn-outline-danger logout-btn">Logout</a>
        </div>



        <!-- Tab Contents -->
        <div class="tab-content" id="dashboardTabContent">

            <!-- Profile -->
            <div class="tab-pane fade show active" id="profile">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">Your Profile</div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?= $patient['first_name'] . ' ' . $patient['last_name'] ?></p>
                        <p><strong>DOB:</strong> <?= $patient['date_of_birth'] ?></p>
                        <p><strong>Phone:</strong> <?= $patient['phone_number'] ?></p>
                        <p><strong>Email:</strong> <?= $patient['email'] ?></p>
                        <p><strong>Address:</strong> <?= $patient['address_line_1'] . ', ' . $patient['city'] . ', ' . $patient['state_province'] ?></p>
                        <p><strong>Emergency Contact:</strong> <?= $patient['emergency_contact_name'] . ' (' . $patient['emergency_contact_phone'] . ')' ?></p>
                    </div>
                </div>
            </div>

            <!-- Medical Records -->
            <div class="tab-pane fade" id="records">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">Medical Records</div>
                    <div class="card-body">
                        <?php if ($medical_records->num_rows > 0): ?>
                            <?php while ($record = $medical_records->fetch_assoc()): ?>
                                <div>
                                    <p><strong>Date:</strong> <?= $record['encounter_date'] ?></p>
                                    <p><strong>Provider:</strong> <?= $record['provider_name'] ?></p>
                                    <p><strong>Complaint:</strong> <?= $record['chief_complaint'] ?></p>
                                    <p><strong>Diagnosis:</strong> <?= $record['diagnosis'] ?></p>
                                    <p><strong>Prescriptions:</strong> <?= $record['prescriptions'] ?></p>
                                    <p><strong>Notes:</strong> <?= $record['progress_notes'] ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No medical records found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Billing -->
            <div class="tab-pane fade" id="billing">
                <div class="card mb-4">
                    <div class="card-header bg-warning">Billing</div>
                    <div class="card-body">
                        <?php if ($billing_records->num_rows > 0): ?>
                            <?php while ($bill = $billing_records->fetch_assoc()): ?>
                                <div>
                                    <p><strong>Billing Date:</strong> <?= $bill['billing_date'] ?></p>
                                    <p><strong>Amount:</strong> $<?= $bill['amount'] ?></p>
                                    <p><strong>Status:</strong>
                                        <span class="badge bg-<?= strtolower($bill['payment_status']) === 'paid' ? 'success' : 'danger' ?>">
                                            <?= $bill['payment_status'] ?>
                                        </span>
                                    </p>
                                    <p><strong>Insurance:</strong> <?= $bill['insurance_provider'] ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No billing records found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>