<?php
require_once dirname(__FILE__) . '/config/config.php';

try {
    $pdo = new PDO('mysql:host=localhost;dbname=hospital', 'root', '');
    $result = $pdo->query('SHOW TABLES');
    $tables = $result->fetchAll();
    echo 'Tables found: ' . count($tables) . "\n";
    foreach ($tables as $row) {
        echo '  - ' . $row[0] . "\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
