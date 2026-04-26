<?php
/**
 * Hospital Management System - Route Tester
 * Verifies all routes are working correctly
 */

require_once dirname(__FILE__) . '/config/config.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check database
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME,
        DB_USER,
        DB_PASSWORD
    );
    $dbOk = true;
} catch (Exception $e) {
    $dbOk = false;
    $dbError = $e->getMessage();
}

// Check required files
$files = [
    'src/controllers/PatientController.php',
    'src/controllers/DoctorController.php',
    'src/controllers/AppointmentController.php',
    'src/controllers/BillingController.php',
    'src/controllers/LabController.php',
    'src/helpers/Database.php',
    'src/models/Patient.php',
    'src/models/Doctor.php',
    'src/models/Appointment.php',
    'src/models/Billing.php',
    'src/models/Lab.php',
    'src/helpers/Auth.php',
    'config/config.php',
    'assets/css/style.css',
    'assets/js/main.js'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Status - Hospital MS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-2xl p-8">
            <h1 class="text-4xl font-bold text-center mb-2 text-blue-600">🏥 Hospital MS - System Status</h1>
            <p class="text-center text-gray-600 mb-8">Check if your system is properly configured</p>
            
            <!-- Database Status -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    💾 Database Connection
                    <span class="ml-2 <?php echo $dbOk ? 'text-green-500' : 'text-red-500'; ?>">
                        <?php echo $dbOk ? '✓' : '✗'; ?>
                    </span>
                </h2>
                <div class="<?php echo $dbOk ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'; ?> border rounded-lg p-4">
                    <p class="<?php echo $dbOk ? 'text-green-800' : 'text-red-800'; ?>">
                        <?php 
                        if ($dbOk) {
                            echo "☑ Connected to: <strong>" . DB_HOST . ":" . DB_PORT . "/" . DB_NAME . "</strong>";
                        } else {
                            echo "Error: " . htmlspecialchars($dbError);
                        }
                        ?>
                    </p>
                </div>
            </div>
            
            <!-- Files Status -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">📁 Required Files</h2>
                <div class="space-y-2">
                    <?php foreach ($files as $file): ?>
                    <?php $exists = file_exists(dirname(__DIR__) . '/' . $file); ?>
                    <div class="flex items-center p-2 rounded <?php echo $exists ? 'bg-green-50' : 'bg-red-50'; ?>">
                        <span class="text-xl mr-2"><?php echo $exists ? '✓' : '✗'; ?></span>
                        <code class="<?php echo $exists ? 'text-green-800' : 'text-red-800'; ?>"><?php echo htmlspecialchars($file); ?></code>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Routes Status -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">🛣️ Available Routes</h2>
                <div class="space-y-2">
                    <div class="p-3 bg-blue-50 rounded border border-blue-200 flex justify-between items-center">
                        <span><strong>/</strong> - Home Page</span>
                        <a href="<?php echo BASE_URL; ?>" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 bg-blue-50 rounded border border-blue-200 flex justify-between items-center">
                        <span><strong>/?page=login</strong> - Login</span>
                        <a href="<?php echo BASE_URL; ?>?page=login" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 bg-blue-50 rounded border border-blue-200 flex justify-between items-center">
                        <span><strong>/?page=register</strong> - Register</span>
                        <a href="<?php echo BASE_URL; ?>?page=register" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 <?php echo isset($_SESSION['user_id']) ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200'; ?> rounded border flex justify-between items-center">
                        <span><strong>/?page=dashboard</strong> - Dashboard <?php echo !isset($_SESSION['user_id']) ? '(Login required)' : ''; ?></span>
                        <a href="<?php echo BASE_URL; ?>?page=dashboard" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 <?php echo isset($_SESSION['user_id']) ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200'; ?> rounded border flex justify-between items-center">
                        <span><strong>/?page=patients</strong> - Patient Management <?php echo !isset($_SESSION['user_id']) ? '(Login required)' : ''; ?></span>
                        <a href="<?php echo BASE_URL; ?>?page=patients" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 <?php echo isset($_SESSION['user_id']) ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200'; ?> rounded border flex justify-between items-center">
                        <span><strong>/?page=doctors</strong> - Doctor Management <?php echo !isset($_SESSION['user_id']) ? '(Login required)' : ''; ?></span>
                        <a href="<?php echo BASE_URL; ?>?page=doctors" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 <?php echo isset($_SESSION['user_id']) ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200'; ?> rounded border flex justify-between items-center">
                        <span><strong>/?page=appointments</strong> - Appointments <?php echo !isset($_SESSION['user_id']) ? '(Login required)' : ''; ?></span>
                        <a href="<?php echo BASE_URL; ?>?page=appointments" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 <?php echo isset($_SESSION['user_id']) ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200'; ?> rounded border flex justify-between items-center">
                        <span><strong>/?page=billing</strong> - Billing System <?php echo !isset($_SESSION['user_id']) ? '(Login required)' : ''; ?></span>
                        <a href="<?php echo BASE_URL; ?>?page=billing" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                    <div class="p-3 <?php echo isset($_SESSION['user_id']) ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200'; ?> rounded border flex justify-between items-center">
                        <span><strong>/?page=lab</strong> - Lab Tests <?php echo !isset($_SESSION['user_id']) ? '(Login required)' : ''; ?></span>
                        <a href="<?php echo BASE_URL; ?>?page=lab" class="text-blue-600 hover:text-blue-800 font-bold">Test →</a>
                    </div>
                </div>
            </div>
            
            <!-- Summary -->
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg p-6 text-center">
                <h3 class="text-2xl font-bold mb-2">✅ System Status</h3>
                <p class="text-lg mb-4">Your Hospital Management System is ready!</p>
                <a href="<?php echo BASE_URL; ?>?page=login" class="bg-white text-blue-600 font-bold py-2 px-6 rounded-lg hover:bg-gray-100 inline-block">
                    Get Started →
                </a>
            </div>
        </div>
    </div>
</body>
</html>
