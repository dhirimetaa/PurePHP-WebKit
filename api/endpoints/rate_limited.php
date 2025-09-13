<?php
require_once __DIR__ . '/../../system/rate_limit.php';
rate_limit('api_rate_limited', 5, 60); // 5 requests per minute per IP
header('Content-Type: application/json');
echo json_encode(['status' => 'ok', 'message' => 'You are under the rate limit.']);
