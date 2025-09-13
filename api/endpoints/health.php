
<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

App\System\bootstrap_api();
// Simple health check endpoint
$db_status = 'ok';
try {
    $pdo = App\System\DB::connect();
    $db_status = ($pdo ? 'ok' : 'fail');
} catch (Exception $e) {
    $db_status = 'fail';
}
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok',
    'time' => date('c'),
    'php_version' => PHP_VERSION,
    'db' => $db_status
]);
