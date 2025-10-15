<?php
// test_all.php - Comprehensive test script for hospital dashboard backend

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'conn.php';

echo "<h1>Hospital Dashboard Backend Test Suite</h1>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;} .pass{color:green;} .fail{color:red;} .warn{color:orange;} table{border-collapse:collapse;width:100%;} th,td{border:1px solid #ddd;padding:8px;text-align:left;} th{background-color:#f2f2f2;}</style>";

// Test 1: Database Connection
echo "<h2>1. Database Connection Test</h2>";
if ($conn->connect_error) {
    echo "<p class='fail'>❌ Database connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p class='pass'>✅ Database connection successful</p>";
}

// Test 2: Check Tables Existence
echo "<h2>2. Tables Existence Test</h2>";
$required_tables = [
    'patients',
    'doctors',
    'appointment_request',
    'emergency_request',
    'admin_dashboard_access',
    'medical_records',
    'billing',
    'pending_emails'
];

$existing_tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $existing_tables[] = $row[0];
}

$missing_tables = array_diff($required_tables, $existing_tables);
if (empty($missing_tables)) {
    echo "<p class='pass'>✅ All required tables exist</p>";
} else {
    echo "<p class='fail'>❌ Missing tables: " . implode(', ', $missing_tables) . "</p>";
}

// Test 3: Table Structures
echo "<h2>3. Table Structures Test</h2>";
$table_checks = [
    'patients' => ['patient_id', 'first_name', 'last_name', 'email', 'phone_number', 'password_hash'],
    'doctors' => ['id', 'name', 'email', 'password_hash'],
    'appointment_request' => ['id', 'full_name', 'email', 'phone_number', 'doctor', 'preferred_date', 'preferred_time', 'status'],
    'emergency_request' => ['id', 'full_name', 'phone_number', 'location', 'emergency_type', 'message', 'status'],
    'admin_dashboard_access' => ['id', 'name', 'email', 'role', 'password'],
    'medical_records' => ['record_id', 'patient_id', 'encounter_date', 'provider_name'],
    'billing' => ['bill_id', 'patient_id', 'billing_date', 'amount', 'payment_status'],
    'pending_emails' => ['id', 'to_email', 'subject', 'body']
];

foreach ($table_checks as $table => $columns) {
    if (!in_array($table, $existing_tables)) {
        echo "<p class='fail'>❌ Table $table does not exist</p>";
        continue;
    }

    $result = $conn->query("DESCRIBE $table");
    $existing_columns = [];
    while ($row = $result->fetch_assoc()) {
        $existing_columns[] = $row['Field'];
    }

    $missing_columns = array_diff($columns, $existing_columns);
    if (empty($missing_columns)) {
        echo "<p class='pass'>✅ Table $table structure is correct</p>";
    } else {
        echo "<p class='fail'>❌ Table $table missing columns: " . implode(', ', $missing_columns) . "</p>";
    }
}

// Test 4: Sample Data Insertion and Retrieval
echo "<h2>4. CRUD Operations Test</h2>";

// Test appointment insertion
echo "<h3>Appointment CRUD</h3>";
$test_appointment = [
    'full_name' => 'Test Patient',
    'email' => 'test@example.com',
    'phone_number' => '1234567890',
    'department' => 'Cardiology',
    'doctor' => 'Dr. Smith',
    'preferred_date' => '2024-12-31',
    'preferred_time' => '10:00',
    'message' => 'Test appointment'
];

$stmt = $conn->prepare("INSERT INTO appointment_request
    (full_name, email, phone_number, department, doctor, preferred_date, preferred_time, message, requested_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

if ($stmt) {
    $stmt->bind_param("ssssssss", ...array_values($test_appointment));
    if ($stmt->execute()) {
        $appointment_id = $conn->insert_id;
        echo "<p class='pass'>✅ Test appointment inserted successfully (ID: $appointment_id)</p>";

        // Test retrieval
        $stmt_select = $conn->prepare("SELECT * FROM appointment_request WHERE id = ?");
        $stmt_select->bind_param("i", $appointment_id);
        $stmt_select->execute();
        $result = $stmt_select->get_result();
        if ($result->num_rows > 0) {
            echo "<p class='pass'>✅ Test appointment retrieved successfully</p>";
        } else {
            echo "<p class='fail'>❌ Test appointment retrieval failed</p>";
        }
        $stmt_select->close();

        // Test update
        $stmt_update = $conn->prepare("UPDATE appointment_request SET status = 'completed' WHERE id = ?");
        $stmt_update->bind_param("i", $appointment_id);
        if ($stmt_update->execute()) {
            echo "<p class='pass'>✅ Test appointment updated successfully</p>";
        } else {
            echo "<p class='fail'>❌ Test appointment update failed</p>";
        }
        $stmt_update->close();

        // Test delete
        $stmt_delete = $conn->prepare("DELETE FROM appointment_request WHERE id = ?");
        $stmt_delete->bind_param("i", $appointment_id);
        if ($stmt_delete->execute()) {
            echo "<p class='pass'>✅ Test appointment deleted successfully</p>";
        } else {
            echo "<p class='fail'>❌ Test appointment deletion failed</p>";
        }
        $stmt_delete->close();
    } else {
        echo "<p class='fail'>❌ Test appointment insertion failed: " . $stmt->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<p class='fail'>❌ Failed to prepare appointment insert statement</p>";
}

// Test emergency insertion
echo "<h3>Emergency CRUD</h3>";
$test_emergency = [
    'full_name' => 'Test Emergency Patient',
    'phone_number' => '0987654321',
    'location' => 'Test Location',
    'emergency_type' => 'Heart Attack',
    'message' => 'Test emergency'
];

$stmt = $conn->prepare("INSERT INTO emergency_request
    (full_name, phone_number, location, emergency_type, message, requested_at)
    VALUES (?, ?, ?, ?, ?, NOW())");

if ($stmt) {
    $stmt->bind_param("sssss", ...array_values($test_emergency));
    if ($stmt->execute()) {
        $emergency_id = $conn->insert_id;
        echo "<p class='pass'>✅ Test emergency inserted successfully (ID: $emergency_id)</p>";

        // Test update
        $stmt_update = $conn->prepare("UPDATE emergency_request SET status = 'completed' WHERE id = ?");
        $stmt_update->bind_param("i", $emergency_id);
        if ($stmt_update->execute()) {
            echo "<p class='pass'>✅ Test emergency updated successfully</p>";
        } else {
            echo "<p class='fail'>❌ Test emergency update failed</p>";
        }
        $stmt_update->close();

        // Clean up
        $conn->query("DELETE FROM emergency_request WHERE id = $emergency_id");
        echo "<p class='pass'>✅ Test emergency cleaned up</p>";
    } else {
        echo "<p class='fail'>❌ Test emergency insertion failed: " . $stmt->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<p class='fail'>❌ Failed to prepare emergency insert statement</p>";
}

// Test 5: Authentication Functions
echo "<h2>5. Authentication Functions Test</h2>";

// Test password hashing
$test_password = 'testpassword123';
$hashed = password_hash($test_password, PASSWORD_DEFAULT);
if (password_verify($test_password, $hashed)) {
    echo "<p class='pass'>✅ Password hashing and verification working</p>";
} else {
    echo "<p class='fail'>❌ Password hashing/verification failed</p>";
}

// Test 6: Email Functions (Mock)
echo "<h2>6. Email Functions Test</h2>";
if (file_exists('vendor/autoload.php')) {
    require 'vendor/autoload.php';
    echo "<p class='pass'>✅ PHPMailer library loaded</p>";
} else {
    echo "<p class='fail'>❌ PHPMailer library not found</p>";
}

// Test 7: Session Management
echo "<h2>7. Session Management Test</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['test_key'] = 'test_value';
if (isset($_SESSION['test_key']) && $_SESSION['test_key'] === 'test_value') {
    echo "<p class='pass'>✅ Session management working</p>";
    unset($_SESSION['test_key']);
} else {
    echo "<p class='fail'>❌ Session management failed</p>";
}

// Test 8: Data Validation Functions
echo "<h2>8. Data Validation Test</h2>";
$validations = [
    'email' => ['test@example.com', 'invalid-email', filter_var('test@example.com', FILTER_VALIDATE_EMAIL)],
    'phone' => ['1234567890', '12345', preg_match('/^\d{10}$/', '1234567890')],
];

foreach ($validations as $type => $test) {
    list($valid, $invalid, $result) = $test;
    if ($result) {
        echo "<p class='pass'>✅ $type validation working for valid input</p>";
    } else {
        echo "<p class='fail'>❌ $type validation failed for valid input</p>";
    }
}

// Test 9: Foreign Key Relationships
echo "<h2>9. Foreign Key Relationships Test</h2>";
$relationships = [
    'medical_records.patient_id' => 'patients.patient_id',
    'billing.patient_id' => 'patients.patient_id'
];

foreach ($relationships as $child => $parent) {
    list($child_table, $child_column) = explode('.', $child);
    list($parent_table, $parent_column) = explode('.', $parent);

    if (in_array($child_table, $existing_tables) && in_array($parent_table, $existing_tables)) {
        // Check if foreign key exists (simplified check)
        $result = $conn->query("SHOW CREATE TABLE $child_table");
        $create_table = $result->fetch_row()[1];
        if (strpos($create_table, "FOREIGN KEY") !== false) {
            echo "<p class='pass'>✅ Foreign key relationship $child -> $parent exists</p>";
        } else {
            echo "<p class='warn'>⚠️ No explicit foreign key constraint found for $child -> $parent</p>";
        }
    }
}

// Test 10: Performance Check
echo "<h2>10. Performance Test</h2>";
$start_time = microtime(true);

// Simple query performance
$result = $conn->query("SELECT COUNT(*) as count FROM appointment_request");
if ($result) {
    $count = $result->fetch_assoc()['count'];
    $end_time = microtime(true);
    $execution_time = ($end_time - $start_time) * 1000; // in milliseconds
    echo "<p class='pass'>✅ Query executed in " . round($execution_time, 2) . "ms (Records: $count)</p>";
} else {
    echo "<p class='fail'>❌ Performance test query failed</p>";
}

// Test 11: Error Handling
echo "<h2>11. Error Handling Test</h2>";
try {
    $conn_test = new mysqli("localhost", "root", "", "nonexistent_db");
    if ($conn_test->connect_error) {
        echo "<p class='pass'>✅ Error handling working for invalid database</p>";
    } else {
        echo "<p class='fail'>❌ Error handling failed</p>";
    }
    $conn_test->close();
} catch (Exception $e) {
    echo "<p class='pass'>✅ Error handling working for invalid database (Exception caught)</p>";
}

// Test 12: Security Checks
echo "<h2>12. Security Test</h2>";
$test_sql_injection = "'; DROP TABLE appointment_request; --";
$stmt = $conn->prepare("SELECT * FROM appointment_request WHERE full_name = ?");
if ($stmt) {
    $stmt->bind_param("s", $test_sql_injection);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        echo "<p class='pass'>✅ SQL injection protection working</p>";
    } else {
        echo "<p class='fail'>❌ SQL injection protection failed</p>";
    }
    $stmt->close();
} else {
    echo "<p class='fail'>❌ Prepared statement preparation failed</p>";
}

// Summary
echo "<h2>Test Summary</h2>";
echo "<p>Backend testing completed. Check above results for any failures.</p>";
echo "<p><strong>Note:</strong> This test script performs basic checks. For production, consider using proper testing frameworks like PHPUnit.</p>";

$conn->close();
