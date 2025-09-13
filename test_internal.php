<?php
// Test script that runs from within the server context
require_once __DIR__ . '/system/env.php';

// Test database connection
try {
    require_once __DIR__ . '/system/db.php';
    $pdo = App\System\DB::connect();
    echo "Database connection: SUCCESS\n";
} catch (Exception $e) {
    echo "Database connection: FAILED - " . $e->getMessage() . "\n";
}

// Test basic routing
echo "Testing routing...\n";
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';

ob_start();
try {
    require_once __DIR__ . '/system/router.php';
    $output = ob_get_clean();
    if (strpos($output, 'Welcome to Your PurePHP WebKit') !== false) {
        echo "Homepage routing: SUCCESS\n";
    } else {
        echo "Homepage routing: FAILED\n";
        echo "Output: " . substr($output, 0, 200) . "\n";
    }
} catch (Exception $e) {
    $output = ob_get_clean();
    echo "Homepage routing: ERROR - " . $e->getMessage() . "\n";
}