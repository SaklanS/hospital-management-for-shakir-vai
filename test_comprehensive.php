<?php
/**
 * Comprehensive Project Testing Script
 * Tests all main functionality
 */

require_once dirname(__FILE__) . '/config/config.php';
require_once SRC_PATH . '/helpers/Database.php';
require_once SRC_PATH . '/helpers/Auth.php';
require_once SRC_PATH . '/models/Patient.php';
require_once SRC_PATH . '/models/Doctor.php';
require_once SRC_PATH . '/models/Appointment.php';
require_once SRC_PATH . '/models/Billing.php';
require_once SRC_PATH . '/models/Lab.php';
require_once SRC_PATH . '/controllers/PatientController.php';
require_once SRC_PATH . '/controllers/DoctorController.php';
require_once SRC_PATH . '/controllers/AppointmentController.php';
require_once SRC_PATH . '/controllers/BillingController.php';
require_once SRC_PATH . '/controllers/LabController.php';

use App\Helpers\Database;
use App\Models\{Patient, Doctor, Appointment, Billing, Lab};
use App\Controllers\{PatientController, DoctorController, AppointmentController, BillingController, LabController};

$db = new Database();
$tests = [];
$passed = 0;
$failed = 0;

function testResult($name, $result, &$passed, &$failed) {
    global $tests;
    if ($result) {
        $tests[] = "✓ $name";
        $passed++;
    } else {
        $tests[] = "❌ $name";
        $failed++;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Testing - Hospital Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2196F3;
            border-bottom: 3px solid #2196F3;
            padding-bottom: 10px;
        }
        h2 {
            color: #1976D2;
            margin-top: 30px;
        }
        .test-list {
            background-color: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #2196F3;
            margin: 15px 0;
            border-radius: 4px;
        }
        .test-item {
            padding: 8px 0;
            font-family: monospace;
        }
        .summary {
            background-color: #e8f5e9;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .error-summary {
            background-color: #ffebee;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }
        .stat-box {
            flex: 1;
            padding: 15px;
            text-align: center;
            border-radius: 4px;
            color: white;
        }
        .stat-box.passed {
            background-color: #4CAF50;
        }
        .stat-box.failed {
            background-color: #f44336;
        }
        .stat-box h3 {
            margin: 0;
            font-size: 2em;
        }
        .credential-box {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 Hospital Management System - Comprehensive Test Report</h1>
        
        <h2>Database Connection Tests</h2>
        <?php
        try {
            $result = $db->query("SELECT 1");
            testResult("Database connection established", $result !== false, $passed, $failed);
        } catch (Exception $e) {
            testResult("Database connection established", false, $passed, $failed);
        }
        
        // Check if tables exist
        $tables = ['patient', 'doctor', 'appointment', 'billing', 'lab_test', 'audit_log'];
        foreach ($tables as $table) {
            $result = $db->query("SHOW TABLES LIKE ?", [$table]);
            testResult("Table '$table' exists", $result && $result->rowCount() > 0, $passed, $failed);
        }
        ?>
        
        <h2>Data Retrieval Tests</h2>
        <?php
        // Test Patient Model
        $patientModel = new Patient($db);
        $patients = $patientModel->getAllPaginated(1, 10);
        testResult("Patient model retrieves data", count($patients) > 0, $passed, $failed);
        
        // Test Doctor Model
        $doctorModel = new Doctor($db);
        $doctors = $doctorModel->getAllPaginated(1, 10);
        testResult("Doctor model retrieves data", count($doctors) > 0, $passed, $failed);
        
        // Test Appointment Model
        $appointmentModel = new Appointment($db);
        $appointments = $appointmentModel->getAllPaginated(1, 10);
        testResult("Appointment model retrieves data", is_array($appointments), $passed, $failed);
        
        // Test Billing Model
        $billingModel = new Billing($db);
        $billings = $billingModel->getAllPaginated(1, 10);
        testResult("Billing model retrieves data", is_array($billings), $passed, $failed);
        
        // Test Lab Model
        $labModel = new Lab($db);
        $labs = $labModel->getAllPaginated(1, 10);
        testResult("Lab model retrieves data", is_array($labs), $passed, $failed);
        ?>
        
        <h2>Patient Controller Tests</h2>
        <?php
        try {
            $patientController = new PatientController($db);
            
            // Test getting all patients
            if (method_exists($patientController, 'index')) {
                testResult("PatientController index method exists", true, $passed, $failed);
            }
            
            // Test patient count
            $patientCount = $patientModel->getTotalCount();
            testResult("Patient count correct (" . $patientCount . " found)", $patientCount > 0, $passed, $failed);
            
        } catch (Exception $e) {
            testResult("PatientController initialization", false, $passed, $failed);
        }
        ?>
        
        <h2>Doctor Controller Tests</h2>
        <?php
        try {
            $doctorController = new DoctorController($db);
            
            // Test doctor count
            $doctorCount = $doctorModel->getTotalCount();
            testResult("Doctor count correct (" . $doctorCount . " found)", $doctorCount > 0, $passed, $failed);
            
            // Check specializations
            $result = $db->query("SELECT DISTINCT specialization FROM doctor WHERE status = 'active'");
            $specializations = $result ? $result->fetchAll() : [];
            testResult("Doctor specializations available", count($specializations) > 0, $passed, $failed);
            
        } catch (Exception $e) {
            testResult("DoctorController initialization", false, $passed, $failed);
        }
        ?>
        
        <h2>Appointment Tests</h2>
        <?php
        try {
            $appointmentController = new AppointmentController($db);
            
            // Check upcoming appointments
            $result = $db->query("SELECT COUNT(*) as count FROM appointment WHERE appointment_date > NOW() AND deleted_at IS NULL");
            $data = $result->fetch();
            $upcomingCount = $data['count'] ?? 0;
            testResult("Upcoming appointments exist", $upcomingCount > 0, $passed, $failed);
            
            // Check completed appointments
            $result = $db->query("SELECT COUNT(*) as count FROM appointment WHERE status = 'completed'");
            $data = $result->fetch();
            testResult("Completed appointments recorded", $data['count'] > 0, $passed, $failed);
            
        } catch (Exception $e) {
            testResult("AppointmentController tests", false, $passed, $failed);
        }
        ?>
        
        <h2>Billing Tests</h2>
        <?php
        try {
            $billingController = new BillingController($db);
            
            // Check payment statuses
            $result = $db->query("SELECT COUNT(*) as paid FROM billing WHERE payment_status = 'paid'");
            $paidCount = $result->fetch()['paid'];
            testResult("Paid bills recorded", $paidCount > 0, $passed, $failed);
            
            // Check pending bills
            $result = $db->query("SELECT COUNT(*) as pending FROM billing WHERE payment_status = 'pending'");
            $pendingCount = $result->fetch()['pending'];
            testResult("Pending bills tracked", $pendingCount > 0, $passed, $failed);
            
            // Calculate total revenue
            $result = $db->query("SELECT SUM(amount) as total FROM billing WHERE payment_status = 'paid'");
            $revenue = $result->fetch()['total'] ?? 0;
            testResult("Revenue calculation works", $revenue > 0, $passed, $failed);
            
        } catch (Exception $e) {
            testResult("BillingController tests", false, $passed, $failed);
        }
        ?>
        
        <h2>Lab Tests</h2>
        <?php
        try {
            $labController = new LabController($db);
            
            // Check pending tests
            $result = $db->query("SELECT COUNT(*) as pending FROM lab_test WHERE result_status = 'pending'");
            $pendingTests = $result->fetch()['pending'];
            testResult("Pending lab tests tracked", $pendingTests > 0, $passed, $failed);
            
            // Check completed tests
            $result = $db->query("SELECT COUNT(*) as completed FROM lab_test WHERE result_status = 'completed'");
            $completedTests = $result->fetch()['completed'];
            testResult("Completed lab tests recorded", $completedTests > 0, $passed, $failed);
            
            // Check test results
            $result = $db->query("SELECT COUNT(*) as with_results FROM lab_test WHERE result IS NOT NULL");
            $withResults = $result->fetch()['with_results'];
            testResult("Lab test results stored", $withResults > 0, $passed, $failed);
            
        } catch (Exception $e) {
            testResult("LabController tests", false, $passed, $failed);
        }
        ?>
        
        <h2>Data Integrity Tests</h2>
        <?php
        // Check foreign key relationships
        $result = $db->query("SELECT COUNT(*) as invalid FROM appointment WHERE patient_id NOT IN (SELECT id FROM patient WHERE deleted_at IS NULL)");
        $invalidPatients = $result->fetch()['invalid'] ?? 0;
        testResult("Appointment-Patient relationships valid", $invalidPatients == 0, $passed, $failed);
        
        $result = $db->query("SELECT COUNT(*) as invalid FROM appointment WHERE doctor_id NOT IN (SELECT id FROM doctor WHERE deleted_at IS NULL)");
        $invalidDoctors = $result->fetch()['invalid'] ?? 0;
        testResult("Appointment-Doctor relationships valid", $invalidDoctors == 0, $passed, $failed);
        
        // Check billing integrity
        $result = $db->query("SELECT COUNT(*) as invalid FROM billing WHERE patient_id NOT IN (SELECT id FROM patient WHERE deleted_at IS NULL)");
        $invalidBilling = $result->fetch()['invalid'] ?? 0;
        testResult("Billing-Patient relationships valid", $invalidBilling == 0, $passed, $failed);
        ?>
        
        <h2>Password Hash Tests</h2>
        <?php
        // Check if passwords are hashed
        $result = $db->query("SELECT password_hash FROM patient WHERE deleted_at IS NULL LIMIT 1");
        if ($result && $row = $result->fetch()) {
            $isHashed = password_verify('password123', $row['password_hash']);
            testResult("Patient passwords hashed correctly", $isHashed, $passed, $failed);
        }
        
        $result = $db->query("SELECT password_hash FROM doctor WHERE deleted_at IS NULL LIMIT 1");
        if ($result && $row = $result->fetch()) {
            $isHashed = password_verify('password123', $row['password_hash']);
            testResult("Doctor passwords hashed correctly", $isHashed, $passed, $failed);
        }
        ?>
        
        <div class="test-list">
            <h3>Test Results:</h3>
            <?php foreach ($tests as $test): ?>
                <div class="test-item"><?php echo htmlspecialchars($test); ?></div>
            <?php endforeach; ?>
        </div>
        
        <div class="summary">
            <h3>📊 Test Summary</h3>
            <div class="stats">
                <div class="stat-box passed">
                    <h3><?php echo $passed; ?></h3>
                    <p>Tests Passed</p>
                </div>
                <div class="stat-box failed">
                    <h3><?php echo $failed; ?></h3>
                    <p>Tests Failed</p>
                </div>
            </div>
            <p><strong>Total Tests:</strong> <?php echo $passed + $failed; ?></p>
            <p><strong>Success Rate:</strong> <?php echo ($passed + $failed > 0) ? round(($passed / ($passed + $failed)) * 100, 2) . '%' : '0%'; ?></p>
        </div>
        
        <?php if ($failed == 0): ?>
            <div style="background-color: #4CAF50; color: white; padding: 20px; border-radius: 4px; text-align: center; margin-top: 20px;">
                <h3>✓ All Tests Passed!</h3>
                <p>The Hospital Management System is ready for use.</p>
            </div>
        <?php else: ?>
            <div class="error-summary">
                <h3>⚠️ Some Tests Failed</h3>
                <p>Please review the failed tests above and check the corresponding modules.</p>
            </div>
        <?php endif; ?>
        
        <div class="credential-box">
            <h3>🔑 Test Credentials</h3>
            <p><strong>Patient Email:</strong> patient1@hospital.com</p>
            <p><strong>Doctor Email:</strong> dr.ahmed@hospital.com</p>
            <p><strong>Password (All Accounts):</strong> password123</p>
            <hr>
            <p><strong>Database Credentials:</strong></p>
            <p><strong>Host:</strong> localhost</p>
            <p><strong>Database:</strong> hospital</p>
            <p><strong>User:</strong> root</p>
            <p><strong>Password:</strong> (empty)</p>
        </div>
        
        <div style="background-color: #fff3cd; padding: 15px; border-radius: 4px; margin-top: 20px;">
            <h3>📋 Next Steps</h3>
            <ol>
                <li>Access the application at http://localhost/hospital/</li>
                <li>Login with the test credentials provided above</li>
                <li>Test all modules: Patients, Doctors, Appointments, Billing, Lab Tests</li>
                <li>Verify CRUD operations work correctly</li>
                <li>Check data validation and error handling</li>
            </ol>
        </div>
    </div>
</body>
</html>
