<?php
/**
 * Quick Verification Script
 * Verifies that all key files and routes are accessible
 */

require_once dirname(__FILE__) . '/config/config.php';

$checks = [];
$passed = 0;
$failed = 0;

// Check if files exist
$requiredFiles = [
    'config/config.php',
    'config/config.php',
    'src/helpers/Database.php',
    'src/helpers/Auth.php',
    'src/models/Patient.php',
    'src/models/Doctor.php',
    'src/models/Appointment.php',
    'src/models/Billing.php',
    'src/models/Lab.php',
    'src/controllers/PatientController.php',
    'src/controllers/DoctorController.php',
    'src/controllers/AppointmentController.php',
    'src/controllers/BillingController.php',
    'src/controllers/LabController.php',
    'src/views/auth/login.php',
    'src/views/dashboard.php',
    'public/index.php',
    'sql/schema.sql',
    'assets/css/style.css',
    'assets/js/main.js'
];

foreach ($requiredFiles as $file) {
    $filePath = PROJECT_ROOT . '/' . $file;
    $exists = file_exists($filePath);
    $checks[] = ($exists ? '✓' : '✗') . ' ' . $file;
    if ($exists) $passed++; else $failed++;
}

// Check database
try {
    require_once SRC_PATH . '/helpers/Database.php';
    $db = new \App\Helpers\Database();
    $checks[] = '✓ Database connection successful';
    $passed++;
    
    // Check tables
    $tables = ['patient', 'doctor', 'appointment', 'billing', 'lab_test'];
    foreach ($tables as $table) {
        $result = $db->query("SHOW TABLES LIKE ?", [$table]);
        if ($result && $result->rowCount() > 0) {
            $checks[] = '✓ Table: ' . $table;
            $passed++;
        } else {
            $checks[] = '✗ Table: ' . $table . ' (missing)';
            $failed++;
        }
    }
} catch (Exception $e) {
    $checks[] = '✗ Database connection failed: ' . $e->getMessage();
    $failed++;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Report - Hospital Management System</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #2196F3; border-bottom: 3px solid #2196F3; padding-bottom: 10px; }
        .check-list { background: #f9f9f9; padding: 15px; border-left: 4px solid #2196F3; margin: 15px 0; }
        .check-item { padding: 8px 0; font-family: monospace; }
        .summary { background: #e8f5e9; padding: 20px; border-radius: 4px; margin-top: 20px; }
        .passed { color: #4CAF50; font-weight: bold; }
        .failed { color: #f44336; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 Hospital Management System - Verification Report</h1>
        
        <div class="check-list">
            <h3>File & Database Checks</h3>
            <?php foreach ($checks as $check): ?>
                <div class="check-item">
                    <?php if (strpos($check, '✓') === 0): ?>
                        <span class="passed"><?php echo htmlspecialchars($check); ?></span>
                    <?php else: ?>
                        <span class="failed"><?php echo htmlspecialchars($check); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="summary">
            <h3>Summary</h3>
            <p>Checks Passed: <span class="passed"><?php echo $passed; ?></span></p>
            <p>Checks Failed: <span class="failed"><?php echo $failed; ?></span></p>
            <p>Total Checks: <?php echo $passed + $failed; ?></p>
            
            <?php if ($failed === 0): ?>
                <div style="margin-top: 20px; padding: 15px; background: #4CAF50; color: white; border-radius: 4px; text-align: center;">
                    <h3>✓ All checks passed! System is ready.</h3>
                </div>
            <?php else: ?>
                <div style="margin-top: 20px; padding: 15px; background: #f44336; color: white; border-radius: 4px;">
                    <h3>⚠ Some checks failed. Please review above.</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
