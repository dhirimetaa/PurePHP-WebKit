<?php
// Test: API health endpoint returns status ok
$ch = curl_init('http://localhost:8080/api/health.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$output = curl_exec($ch);
curl_close($ch);

$data = json_decode($output, true);
if (isset($data['status']) && $data['status'] === 'ok') {
    echo "[PASS] API health endpoint returns status ok\n";
} else {
    echo "[FAIL] API health endpoint did not return status ok\n";
}
