<?php
// Enhanced error handler and logger
function log_error($message, $context = []) {
    $logfile = __DIR__ . '/../app/data/error.log';
    $logDir = dirname($logfile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $timestamp = date('[Y-m-d H:i:s]');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $contextStr = !empty($context) ? ' | Context: ' . json_encode($context) : '';
    $fullMessage = "$timestamp | IP: $ip | UA: $userAgent | $message$contextStr\n";
    file_put_contents($logfile, $fullMessage, FILE_APPEND | LOCK_EX);
}

function is_development() {
    return (getenv('APP_ENV') === 'development' || ($_ENV['APP_ENV'] ?? '') === 'development');
}

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    $context = [
        'errno' => $errno,
        'file' => $errfile,
        'line' => $errline,
        'trace' => is_development() ? debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS) : null
    ];
    log_error("Error: $errstr", $context);
    http_response_code(500);
    include __DIR__ . '/../app/templates/500.php';
    exit;
});

set_exception_handler(function($e) {
    $context = [
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => is_development() ? $e->getTrace() : null
    ];
    log_error("Exception: " . $e->getMessage(), $context);
    http_response_code(500);
    include __DIR__ . '/../app/templates/500.php';
    exit;
});
