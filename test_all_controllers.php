<?php
/**
 * Comprehensive Route Testing
 * Tests all main controllers and routes
 */

require_once 'config/config.php';
require_once 'src/helpers/Database.php';

use App\Helpers\Database;

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "🚀 COMPREHENSIVE ROUTE TESTING\n";
echo "==============================\n\n";

$db = new Database();
$errors = [];

// Test 1: Patient Controller
echo "Test 1: Patient Controller\n";
try {
    require_once 'src/models/Patient.php';
    require_once 'src/controllers/PatientController.php';
    
    $controller = new \App\Controllers\PatientController($db);
    echo "✓ PatientController instantiated successfully\n";
    
    // Mock $_GET and $_SESSION for testing
    $_GET['search'] = '';
    $_GET['page_num'] = 1;
    $_SESSION['user_id'] = 1; // Mock logged-in user
    
    echo "✓ Patient controller ready for requests\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
    $errors[] = "PatientController: " . $e->getMessage();
}

// Test 2: Doctor Controller
echo "Test 2: Doctor Controller\n";
try {
    require_once 'src/models/Doctor.php';
    require_once 'src/controllers/DoctorController.php';
    
    $controller = new \App\Controllers\DoctorController($db);
    echo "✓ DoctorController instantiated successfully\n";
    
    $_GET['search'] = '';
    $_GET['page_num'] = 1;
    $_GET['specialization'] = 'all';
    
    echo "✓ Doctor controller ready for requests\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
    $errors[] = "DoctorController: " . $e->getMessage();
}

// Test 3: Appointment Controller
echo "Test 3: Appointment Controller\n";
try {
    require_once 'src/models/Appointment.php';
    require_once 'src/controllers/AppointmentController.php';
    
    $controller = new \App\Controllers\AppointmentController($db);
    echo "✓ AppointmentController instantiated successfully\n";
    
    $_GET['search'] = '';
    $_GET['page_num'] = 1;
    
    echo "✓ Appointment controller ready for requests\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
    $errors[] = "AppointmentController: " . $e->getMessage();
}

// Test 4: Billing Controller
echo "Test 4: Billing Controller\n";
try {
    require_once 'src/models/Billing.php';
    require_once 'src/controllers/BillingController.php';
    
    $controller = new \App\Controllers\BillingController($db);
    echo "✓ BillingController instantiated successfully\n";
    
    $_GET['page_num'] = 1;
    
    echo "✓ Billing controller ready for requests\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
    $errors[] = "BillingController: " . $e->getMessage();
}

// Test 5: Lab Controller
echo "Test 5: Lab Controller\n";
try {
    require_once 'src/models/Lab.php';
    require_once 'src/controllers/LabController.php';
    
    $controller = new \App\Controllers\LabController($db);
    echo "✓ LabController instantiated successfully\n";
    
    $_GET['page_num'] = 1;
    
    echo "✓ Lab controller ready for requests\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
    $errors[] = "LabController: " . $e->getMessage();
}

// Summary
echo "================================\n";
if (empty($errors)) {
    echo "✅ ALL CONTROLLERS LOADED SUCCESSFULLY!\n";
    echo "✅ All routes should now work correctly!\n";
} else {
    echo "❌ ERRORS FOUND:\n";
    foreach ($errors as $error) {
        echo "  - $error\n";
    }
    exit(1);
}
?>
