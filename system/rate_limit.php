<?php
// Simple API rate limiting (per IP, per endpoint)
function rate_limit($key, $limit = 60, $seconds = 60) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
    $file = sys_get_temp_dir() . '/ratelimit_' . md5($key . $ip);
    $data = @json_decode(@file_get_contents($file), true) ?: ['count' => 0, 'time' => time()];
    if (time() - $data['time'] > $seconds) {
        $data = ['count' => 1, 'time' => time()];
    } else {
        $data['count']++;
    }
    file_put_contents($file, json_encode($data));
    if ($data['count'] > $limit) {
        http_response_code(429);
        exit('Rate limit exceeded. Try again later.');
    }
}
