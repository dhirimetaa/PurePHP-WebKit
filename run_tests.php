<?php
// Test runner - uses PHPUnit if available, else simple runner
if (class_exists('PHPUnit\\Framework\\TestCase')) {
    // Use PHPUnit
    require_once 'vendor/autoload.php';
    $command = 'vendor/bin/phpunit';
    if (file_exists($command)) {
        passthru($command);
    } else {
        echo "PHPUnit not found. Run 'composer install' first.\n";
    }
} else {
    // Fallback to simple test runner
    echo "Running simple tests (install PHPUnit for better testing)...\n";
    foreach (glob(__DIR__ . '/tests/test_*.php') as $file) {
        echo "\n--- Running: $file ---\n";
        include $file;
    }
    echo "\nAll tests complete.\n";
}
