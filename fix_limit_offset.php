<?php
/**
 * Fix all models for LIMIT/OFFSET issue
 * Converts parameterized LIMIT/OFFSET to embedded values in SQL
 */

$modelFiles = [
    'src/models/Patient.php',
    'src/models/Doctor.php',
    'src/models/Appointment.php',
    'src/models/Billing.php',
    'src/models/Lab.php'
];

foreach ($modelFiles as $file) {
    $filePath = dirname(__DIR__) . '/' . $file;
    if (!file_exists($filePath)) {
        echo "❌ Not found: $file\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    $original = $content;
    
    // Pattern 1: LIMIT ? OFFSET ? with intval()
    // Replace: $query .= " ORDER BY ... LIMIT ? OFFSET ?"; $params[] = (int)$limit; $params[] = (int)$offset;
    // With: $query .= " ORDER BY ... LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    
    $pattern1 = 'LIMIT \? OFFSET \?.*?\$params\[\]\s*=\s*\(int\)\$limit.*?\$params\[\]\s*=\s*\(int\)\$offset';
    $replacement1 = function ($matches) {
        // Extract the part before LIMIT
  $beforeLimit = substr($matches[0], 0, strpos($matches[0], 'LIMIT'));
        return $beforeLimit . 'LIMIT " . intval($limit) . " OFFSET " . intval($offset) . "';
    };
    
    // Simpler approach - just replace the specific problematic patterns
    $content = preg_replace(
        '/\s*\$params\[\]\s*=\s*\(int\)\$limit;\s*\$params\[\]\s*=\s*\(int\)\$offset;/',
        '',
        $content
    );
    
    $content = str_replace(
        'LIMIT ? OFFSET ?',
        'LIMIT " . intval($limit) . " OFFSET " . intval($offset) . "',
        $content
    );
    
    // Also handle cases with ITEMS_PER_PAGE
    $content = preg_replace(
        '/LIMIT \? OFFSET \?.*?\$params\[\]\s*=\s*\(int\)ITEMS_PER_PAGE;/',
        'LIMIT " . intval(ITEMS_PER_PAGE) . " OFFSET " . intval($offset) . "',
        $content,
        -1,
        $count
    );
    
    if ($content !== $original) {
        file_put_contents($filePath, $content);
        echo "✅ Fixed: $file\n";
    } else {
        echo "⚠️  No changes needed: $file\n";
    }
}

echo "\n✅ All models updated!\n";
