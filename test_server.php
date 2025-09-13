<?php
// Simple test script to check server functionality
echo "Testing server...\n";

// Test homepage
$homepage = @file_get_contents('http://localhost:8080/');
if ($homepage && strpos($homepage, 'Welcome to Your PurePHP WebKit') !== false) {
    echo "[PASS] Homepage loads and contains welcome text\n";
} else {
    echo "[FAIL] Homepage test failed\n";
    echo "Response: " . substr($homepage, 0, 200) . "...\n";
}

// Test API health
$api = @file_get_contents('http://localhost:8080/api/health.php');
$data = json_decode($api, true);
if ($data && isset($data['status']) && $data['status'] === 'ok') {
    echo "[PASS] API health endpoint returns status ok\n";
} else {
    echo "[FAIL] API health test failed\n";
    echo "Response: " . substr($api, 0, 200) . "...\n";
}

echo "Test complete.\n";