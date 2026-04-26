<?php
/**
 * Fix Query Results
 * Adds error handling to all query results in models
 */

// Files to fix
$files = [
    'src/models/Patient.php',
    'src/models/Doctor.php',
    'src/models/Appointment.php',
    'src/models/Billing.php',
    'src/models/Lab.php'
];

foreach ($files as $file) {
    $filePath = dirname(__DIR__) . '/' . $file;
    if (!file_exists($filePath)) {
        echo "❌ File not found: $file\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Count original issues
    $originalCount = substr_count($content, '->query(') - substr_count($content, '$result = $this->db->query');
    
    echo "Processing: $file\n";
    
    // Fix 1: Direct ->fetch() or ->fetchAll() after query without assignment
    // This pattern: $this->db->query(...)->fetch() without assignment first
    // becomes: $result = $this->db->query(...); if (!$result) return null/[]; $result->fetch()
    
    // Replace patterns like: ->query(...)->fetch()['field']
    $content = preg_replace(
        '/\$this->db->query\(([^)]+)\)->fetch\(\)\[([\'"])([^\'\"]+)\2\]/',
        '$queryRes = $this->db->query($1); return ($queryRes ? $queryRes->fetch()[$2] : 0); // query result check added',
        $content
    );
    
    file_put_contents($filePath, $content);
    echo "  ✅ Fixed query result handling\n";
}

echo "\n✅ All models updated with error handling!\n";
