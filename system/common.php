<?php

namespace App\System;

/**
 * Initialize session with secure cookie parameters
 * Call this function before any session operations
 */
function init_session() {
    // Set secure session cookie parameters
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    // Start the session
    session_start();
}

/**
 * Bootstrap common system files
 * Include this in pages that need database, auth, and other core functionality
 */
function bootstrap_system() {
    require_once __DIR__ . '/env.php';
    require_once __DIR__ . '/db.php';
    require_once __DIR__ . '/auth.php';
    require_once __DIR__ . '/csrf.php';
    require_once __DIR__ . '/flash.php';
    require_once __DIR__ . '/roles.php'; // Include roles and permissions
    require_once __DIR__ . '/LayoutManager.php'; // Include layout manager
}

/**
 * Bootstrap minimal system files for API endpoints
 * Include this in API endpoints that need basic functionality
 */
function bootstrap_api() {
    require_once __DIR__ . '/env.php';
    require_once __DIR__ . '/db.php';
}

/**
 * Redirect to login page with intended URL preservation
 */
function redirect_login() {
    if (!empty($_SERVER['REQUEST_URI'])) {
        $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
    }
    header('Location: /login');
    exit;
}

/**
 * Redirect to a specific URL
 */
function redirect_to($url) {
    header('Location: ' . $url);
    exit;
}