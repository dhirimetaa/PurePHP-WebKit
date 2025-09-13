<?php
// Test: User registration and login flow
$base = 'http://localhost:8080';
$username = 'testuser_' . rand(1000,9999);
$password = 'testpass123';

// Register
$ch = curl_init("$base/register");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'username' => $username,
    'password' => $password,
]));
curl_setopt($ch, CURLOPT_COOKIEJAR, __DIR__.'/cookie.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__.'/cookie.txt');
$output = curl_exec($ch);
curl_close($ch);

if (strpos($output, 'Registration successful') !== false) {
    echo "[PASS] Registration works\n";
} else {
    echo "[FAIL] Registration failed\n";
}

// Login
$ch = curl_init("$base/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'username' => $username,
    'password' => $password,
]));
curl_setopt($ch, CURLOPT_COOKIEJAR, __DIR__.'/cookie.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__.'/cookie.txt');
$output = curl_exec($ch);
curl_close($ch);

if (strpos($output, 'Welcome!') !== false || strpos($output, 'Profile') !== false) {
    echo "[PASS] Login works\n";
} else {
    echo "[FAIL] Login failed\n";
}
