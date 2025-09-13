<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

App\System\bootstrap_api();
require_once __DIR__ . '/../../system/api_auth.php';
api_authenticate();
header('Content-Type: application/json');
echo json_encode(['user' => 'api user', 'status' => 'ok']);
