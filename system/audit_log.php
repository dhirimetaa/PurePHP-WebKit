<?php
// Simple admin audit log utility
function audit_log($action, $user_id = null, $meta = []) {
    $entry = [
        'time' => date('c'),
        'user_id' => $user_id,
        'action' => $action,
        'meta' => $meta,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null
    ];
    $logfile = __DIR__ . '/../storage/audit.log';
    file_put_contents($logfile, json_encode($entry) . "\n", FILE_APPEND | LOCK_EX);
}
