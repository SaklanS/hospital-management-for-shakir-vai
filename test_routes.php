<?php
/**
 * Test routes to verify all models work with LIMIT/OFFSET fixes
 */

require_once 'config/config.php';
require_once 'src/helpers/Database.php';
require_once 'src/models/Patient.php';
require_once 'src/models/Doctor.php';
require_once 'src/models/Appointment.php';
require_once 'src/models/Billing.php';
require_once 'src/models/Lab.php';

use App\Helpers\Database;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Lab;

echo "🧪 Testing All Routes with LIMIT/OFFSET Fixes\n";
echo "============================================\n\n";

$db = new Database();

try {
    // Test Patient model
    echo "Testing Patient Model...\n";
    $patientModel = new Patient($db);
    $patients = $patientModel->getAllPaginated(1, 10, '');
    echo "✓ getAllPaginated: Retrieved " . count($patients) . " patients\n";
    $totalPatients = $patientModel->getTotalCount();
    echo "✓ getTotalCount: " . $totalPatients . " total patients\n\n";
    
    // Test Doctor model
    echo "Testing Doctor Model...\n";
    $doctorModel = new Doctor($db);
    $doctors = $doctorModel->getAllPaginated(1, 10, '', 'all');
    echo "✓ getAllPaginated: Retrieved " . count($doctors) . " doctors\n";
    $totalDoctors = $doctorModel->getTotalCount();
    echo "✓ getTotalCount: " . $totalDoctors . " total doctors\n\n";
    
    // Test Appointment model
    echo "Testing Appointment Model...\n";
    $appointmentModel = new Appointment($db);
    $appointments = $appointmentModel->getAllPaginated(1, 10, []);
    echo "✓ getAllPaginated: Retrieved " . count($appointments) . " appointments\n";
    $totalAppointments = $appointmentModel->getTotalCount();
    echo "✓ getTotalCount: " . $totalAppointments . " total appointments\n\n";
    
    // Test Billing model
    echo "Testing Billing Model...\n";
    $billingModel = new Billing($db);
    $bills = $billingModel->getAllPaginated(1, []);
    echo "✓ getAllPaginated: Retrieved " . count($bills) . " billing records\n";
    $totalBills = $billingModel->getTotalCount();
    echo "✓ getTotalCount: " . $totalBills . " total billing records\n\n";
    
    // Test Lab model
    echo "Testing Lab Model...\n";
    $labModel = new Lab($db);
    $tests = $labModel->getAllPaginated(1, []);
    echo "✓ getAllPaginated: Retrieved " . count($tests) . " lab tests\n";
    $totalTests = $labModel->getTotalCount();
    echo "✓ getTotalCount: " . $totalTests . " total lab tests\n\n";
    
    echo "✅ ALL TESTS PASSED! Routes should now work correctly.\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
    exit(1);
}
?>
