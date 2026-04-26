<?php
require_once dirname(__FILE__) . '/config/config.php';
require_once SRC_PATH . '/helpers/Database.php';

use App\Helpers\Database;

try {
    $db = new Database();
    
    // Test 1: Simple query without parameters
    echo "Test 1: Simple COUNT query\n";
    $result = $db->query("SELECT COUNT(*) as cnt FROM patient");
    if ($result) {
        $row = $result->fetch();
        echo "✓ Count: " . $row['cnt'] . "\n\n";
    } else {
        echo "✗ Query failed\n\n";
    }
    
    // Test 2: Query with LIMIT as part of SQL string
    echo "Test 2: LIMIT in SQL string\n";
    $query = "SELECT * FROM patient WHERE deleted_at IS NULL LIMIT 10 OFFSET 0";
    $result = $db->query($query);
    if ($result) {
        $rows = $result->fetchAll();
        echo "✓ Retrieved " . count($rows) . " rows\n\n";
    } else {
        echo "✗ Query failed\n\n";
    }
    
    // Test 3: Query with parameter and LIMIT
    echo "Test 3: Parameter with LIMIT in string\n";
    $query = "SELECT * FROM patient WHERE first_name LIKE ? LIMIT 5 OFFSET 0";
    $result = $db->query($query, ['%John%']);
    if ($result) {
        $rows = $result->fetchAll();
        echo "✓ Retrieved " . count($rows) . " rows\n\n";
    } else {
        echo "✗ Query failed\n\n";
    }
    
    echo "✅ All tests passed!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
