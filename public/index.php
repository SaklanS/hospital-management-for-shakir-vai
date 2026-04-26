<?php
/**
 * Hospital Management System - Main Entry Point
 * 
 * All requests are routed through this file.
 * This is the dispatcher for the application.
 */

// Load configuration
require_once dirname(__DIR__) . '/config/config.php';

// Load Database Helper
require_once SRC_PATH . '/helpers/Database.php';

use App\Helpers\Database;

// Initialize database
$db = new Database();

// Get the requested page/route
$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';
$action = isset($_GET['action']) ? trim($_GET['action']) : 'index';

// Sanitize inputs
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);
$action = preg_replace('/[^a-zA-Z0-9_-]/', '', $action);

// Simple routing system
switch ($page) {
    case 'login':
        require_once VIEWS_PATH . '/auth/login.php';
        break;
    
    case 'register':
        // Show registration type selection
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Register - <?php echo APP_NAME; ?></title>
            <link rel="stylesheet" href="<?php echo ASSET_URL; ?>css/style.css">
        </head>
        <body>
            <div class="login-container">
                <div class="login-box">
                    <h1>🏥 Hospital MS</h1>
                    <p class="subtitle">Choose your registration type</p>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
                        <a href="<?php echo BASE_URL; ?>?page=register-patient" class="btn" style="text-align: center; text-decoration: none;">
                            👤 Register as Patient
                        </a>
                        <a href="<?php echo BASE_URL; ?>?page=register-doctor" class="btn btn-success" style="text-align: center; text-decoration: none;">
                            🩺 Register as Doctor
                        </a>
                    </div>
                    
                    <div class="login-footer">
                        Already have an account? 
                        <a href="<?php echo BASE_URL; ?>?page=login">Sign in here</a>
                    </div>
                </div>
            </div>
            
            <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">🌙</button>
            <script src="<?php echo ASSET_URL; ?>js/main.js"></script>
        </body>
        </html>
        <?php
        break;
    
    case 'register-patient':
        require_once VIEWS_PATH . '/auth/register-patient.php';
        break;
    
    case 'register-doctor':
        require_once VIEWS_PATH . '/auth/register-doctor.php';
        break;
    
    case 'dashboard':
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?page=login');
            exit();
        }
        require_once VIEWS_PATH . '/dashboard.php';
        break;
    
    case 'patients':
        require_once SRC_PATH . '/controllers/PatientController.php';
        $controller = new \App\Controllers\PatientController($db);
        
        // Route to appropriate action
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'view':
                $controller->view();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
    
    case 'doctors':
        require_once SRC_PATH . '/controllers/DoctorController.php';
        $controller = new \App\Controllers\DoctorController($db);
        
        // Route to appropriate action
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'view':
                $controller->view();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
    
    case 'appointments':
        require_once SRC_PATH . '/controllers/AppointmentController.php';
        $controller = new \App\Controllers\AppointmentController($db);
        
        // Route to appropriate action
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'view':
                $controller->view();
                break;
            case 'cancel':
                $controller->cancel();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
    
    case 'billing':
        require_once SRC_PATH . '/controllers/BillingController.php';
        $controller = new \App\Controllers\BillingController($db);
        
        // Route to appropriate action
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'view':
                $controller->view();
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'pay':
                $controller->pay();
                break;
            default:
                $controller->index();
        }
        break;
    
    case 'lab':
        require_once SRC_PATH . '/controllers/LabController.php';
        $controller = new \App\Controllers\LabController($db);
        
        // Route to appropriate action
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'view':
                $controller->view();
                break;
            case 'delete':
                $controller->delete();
                break;
            default:
                $controller->index();
        }
        break;
    
    case 'logout':
        session_destroy();
        header('Location: ' . BASE_URL . '?page=login');
        exit();
        break;
    
    case 'home':
    default:
        // If user is logged in, show dashboard; otherwise show home page
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?page=dashboard');
            exit();
        } else {
            require_once VIEWS_PATH . '/home.php';
        }
        break;
}

// Close database connection
$db->close();
