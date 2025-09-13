<?php
// Simple logger utility
function app_log($message, $level = 'info') {
    $file = __DIR__ . '/../app/data/app.log';
    $entry = date('[Y-m-d H:i:s]') . " [$level] $message\n";
    file_put_contents($file, $entry, FILE_APPEND);
}
