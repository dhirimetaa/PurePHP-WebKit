<?php

namespace App\System {

use App\System\DB;

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/flash.php';

function login($username, $password) {
    $user = DB::fetch('SELECT * FROM users WHERE username = ?', [$username]);
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        DB::execute('UPDATE users SET last_login = ?, last_ip = ? WHERE id = ?', [date('Y-m-d H:i:s'), $_SERVER['REMOTE_ADDR'] ?? '', $user['id']]);
        if (function_exists('app_log')) app_log('User ' . $user['username'] . ' logged in from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        return true;
    }
    return false;
}

function logout() {
    unset($_SESSION['user_id']);
}

function current_user() {
    if (!empty($_SESSION['user_id'])) {
        return DB::fetch('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
    }
    return null;
}

}

namespace {

require_once __DIR__ . '/common.php';

function require_login() {
    if (empty($_SESSION['user_id'])) {
        App\System\redirect_login();
    }
}

function logout() {
    \App\System\logout();
}

function current_user() {
    return \App\System\current_user();
}

// Conditional login handling
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    if (\App\System\login($_POST['username'], $_POST['password'])) {
        set_flash('Welcome!');
        if (!empty($_SESSION['intended_url'])) {
            $redirect = $_SESSION['intended_url'];
            unset($_SESSION['intended_url']);
            header('Location: ' . $redirect);
            exit;
        } else {
            header('Location: /profile');
            exit;
        }
    } else {
        set_flash('Invalid credentials');
    }
}

}
