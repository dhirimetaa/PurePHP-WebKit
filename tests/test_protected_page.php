<?php
// Test: Protected page redirects to login if not logged in
$base = 'http://localhost:8080';
$ch = curl_init("$base/profile");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
$output = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$location = curl_getinfo($ch, CURLINFO_REDIRECT_URL);
curl_close($ch);

if ($httpcode == 302 || $httpcode == 301) {
    echo "[PASS] Protected page redirects to login when not logged in\n";
} else {
    echo "[FAIL] Protected page did not redirect to login\n";
}
