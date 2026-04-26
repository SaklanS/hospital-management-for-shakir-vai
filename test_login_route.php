<?php
/**
 * Simulate HTTP requests to test actual routes
 */

// Mock $_GET and $_SERVER variables as if coming from HTTP
$_GET['page'] = 'login';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/?page=login';

ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // Suppress session warnings since we're testing
    @session_start();
    
    echo "Testing Route: /?page=login\n";
    echo "============================\n\n";
    
    // Include the router
    require_once 'public/index.php';
    
    echo "\n✅ Login page loaded successfully!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
    exit(1);
}
?>
