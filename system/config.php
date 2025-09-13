<?php
// Central config loader
function app_config($key, $default = null) {
    static $config = null;
    if ($config === null) {
        $config = [];
        if (file_exists(__DIR__ . '/../config/settings.php')) {
            $config = include __DIR__ . '/../config/settings.php';
        }
        foreach ($_ENV as $k => $v) {
            $config[$k] = $v;
        }
    }
    return $config[$key] ?? $default;
}
