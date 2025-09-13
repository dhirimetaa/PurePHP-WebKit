<?php
// Simple API token authentication (Bearer)
function api_authenticate() {
    $headers = getallheaders();
    if (empty($headers['Authorization'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Missing Authorization header']);
        exit;
    }
    if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
        $token = $matches[1];
        // TODO: Validate token (e.g., check DB or static value)
        if ($token === ($_ENV['API_TOKEN'] ?? 'changeme')) {
            return true;
        }
    }
    http_response_code(401);
    echo json_encode(['error' => 'Invalid API token']);
    exit;
}
