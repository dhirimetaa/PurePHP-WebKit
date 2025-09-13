<?php
// Simple file-based cache helper
function cache_set($key, $value, $ttl = 60) {
    $file = __DIR__ . '/../app/data/cache_' . md5($key);
    $data = ['value' => $value, 'expires' => time() + $ttl];
    file_put_contents($file, serialize($data));
}
function cache_get($key) {
    $file = __DIR__ . '/../app/data/cache_' . md5($key);
    if (!file_exists($file)) return null;
    $data = unserialize(file_get_contents($file));
    if ($data['expires'] < time()) {
        unlink($file);
        return null;
    }
    return $data['value'];
}
