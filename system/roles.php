<?php
// User roles and permissions
function is_admin() {
    return !empty($_SESSION['user_id']) && current_user()['role'] === 'admin';
}
function require_admin() {
    if (!is_admin()) {
        http_response_code(403);
        exit('Forbidden: Admins only');
    }
}
