<?php
/**
 * Test all routes and models
 */

require_once dirname(__FILE__) . '/config/config.php';
require_once SRC_PATH . '/helpers/Database.php';

use App\Helpers\Database;

// Start fresh
session_start();
unset($_SESSION['user_id']);

header('Content-Type: application/json');

$results = [
    'database' => 'untested',
    'models' => [],
    'routes' => [],
    'errors' => []
];

try {
    // Test database
    $db = new Database();
    $results['database'] = '✓ Connected';
    
    // Test models
    require_once SRC_PATH . '/models/Patient.php';
    require_once SRC_PATH . '/models/Doctor.php';
    require_once SRC_PATH . '/models/Appointment.php';
    require_once SRC_PATH . '/models/Billing.php';
    require_once SRC_PATH . '/models/Lab.php';
    
    $patient = new \App\Models\Patient($db);
    $doctor = new \App\Models\Doctor($db);
    $appointment = new \App\Models\Appointment($db);
    $billing = new \App\Models\Billing($db);
    $lab = new \App\Models\Lab($db);
    
    // Test model methods
    try {
        $patientList = $patient->getAllPaginated(1, '');
        $results['models']['Patient::getAllPaginated'] = '✓';
    } catch (Exception $e) {
        $results['models']['Patient::getAllPaginated'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Patient::getAllPaginated failed';
    }
    
    try {
        $appointmentList = $appointment->getAllPaginated(1, 10, []);
        $results['models']['Appointment::getAllPaginated'] = '✓';
    } catch (Exception $e) {
        $results['models']['Appointment::getAllPaginated'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Appointment::getAllPaginated failed';
    }
    
    try {
        $doctorList = $doctor->getAllPaginated(1, '');
        $results['models']['Doctor::getAllPaginated'] = '✓';
    } catch (Exception $e) {
        $results['models']['Doctor::getAllPaginated'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Doctor::getAllPaginated failed';
    }
    
    try {
        $billingList = $billing->getAllPaginated(1, []);
        $results['models']['Billing::getAllPaginated'] = '✓';
    } catch (Exception $e) {
        $results['models']['Billing::getAllPaginated'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Billing::getAllPaginated failed';
    }
    
    try {
        $labList = $lab->getAllPaginated(1, []);
        $results['models']['Lab::getAllPaginated'] = '✓';
    } catch (Exception $e) {
        $results['models']['Lab::getAllPaginated'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Lab::getAllPaginated failed';
    }
    
    // Test stats
    try {
        $stats = $patient->getStatistics();
        $results['models']['Patient::getStatistics'] = '✓';
    } catch (Exception $e) {
        $results['models']['Patient::getStatistics'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Patient::getStatistics failed';
    }
    
    try {
        $stats = $appointment->getStatistics();
        $results['models']['Appointment::getStatistics'] = '✓';
    } catch (Exception $e) {
        $results['models']['Appointment::getStatistics'] = '✗ ' . $e->getMessage();
        $results['errors'][] = 'Appointment::getStatistics failed';
    }
    
} catch (Exception $e) {
    $results['database'] = '✗ ' . $e->getMessage();
    $results['errors'][] = $e->getMessage();
}

// Output results
echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
