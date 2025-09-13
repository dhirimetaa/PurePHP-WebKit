<?php
// Test: Homepage loads and contains welcome text
$ch = curl_init('http://localhost:8080/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$output = curl_exec($ch);
curl_close($ch);

if (strpos($output, 'Welcome to Your PurePHP WebKit') !== false) {
    echo "[PASS] Homepage loads and contains welcome text\n";
} else {
    echo "[FAIL] Homepage missing welcome text\n";
}
