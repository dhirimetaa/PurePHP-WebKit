<?php
// Auto-discover and handle routes for public pages and API endpoints

function discover_routes($dir, $base_url = '') {
    $routes = [];
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($rii as $file) {
        if ($file->isDir()) continue;
        $path = $file->getPathname();
        // Normalize directory separators
    $relative = substr($path, strlen($dir));
    $relative = $relative ? str_replace(DIRECTORY_SEPARATOR, '/', $relative) : '';
    $relative = ltrim($relative, '/');
        $route = $base_url . '/' . preg_replace('/\\.php$/', '', $relative);
        $route = preg_replace('/index$/', '', $route); // /about/index.php -> /about
        $route = rtrim($route, '/');
        if ($route === '') $route = '/';
        $routes[$route] = $path;
    }
    return $routes;
}

function handle_request() {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = rtrim($uri, '/');
    if ($uri === '') $uri = '/';

    // API endpoints
    if (strpos($uri, '/api') === 0) {
        $routes = discover_routes(__DIR__ . '/../api/endpoints', '/api');
        // Try exact match
        if (isset($routes[$uri])) {
            require $routes[$uri];
            exit;
        }
        // Try with .php extension
        if (isset($routes[$uri . '.php'])) {
            require $routes[$uri . '.php'];
            exit;
        }
        http_response_code(404);
        echo json_encode(['error' => 'API endpoint not found']);
        exit;
    }

    // Public pages
    $routes = discover_routes(__DIR__ . '/../public/pages', '');
    // Try exact match
    if (isset($routes[$uri])) {
        require $routes[$uri];
        exit;
    }
    // Try with .php extension
    if (isset($routes[$uri . '.php'])) {
        require $routes[$uri . '.php'];
        exit;
    }
    elseif ($uri === '/' && isset($routes['/home'])) {
        require $routes['/home'];
        exit;
    } else {
        http_response_code(404);
        include __DIR__ . '/../app/templates/404.php';
        exit;
    }
}

handle_request();
