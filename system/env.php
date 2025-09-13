<?php
// Loads .env file into environment variables
function log_debug($msg) {
    $logFile = __DIR__ . '/../app/log/debug.log';
    $ts = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$ts] $msg\n", FILE_APPEND);
}

function load_env($path = __DIR__ . '/../.env') {
    if (!file_exists($path)) return;
    $envVars = [];
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($name, $value) = array_map('trim', explode('=', $line, 2));
        // Remove surrounding quotes from value
        if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') || (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
            $value = substr($value, 1, -1);
        }
        $_ENV[$name] = $value;
        putenv("$name=$value");
        $envVars[$name] = $value;
    }
    log_debug('Loaded env: ' . json_encode($envVars));
}
load_env();
