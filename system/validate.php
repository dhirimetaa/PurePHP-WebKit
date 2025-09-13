<?php
// Validation and sanitization helpers
function validate_username($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,32}$/', $username);
}
function validate_password($password) {
    $errors = [];

    if (strlen($password) < 8) {
        $errors[] = 'at least 8 characters';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'one lowercase letter';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'one uppercase letter';
    }
    if (!preg_match('/\d/', $password)) {
        $errors[] = 'one number';
    }
    if (!preg_match('/[@$!%*?&]/', $password)) {
        $errors[] = 'one special character (@$!%*?&)';
    }

    if (empty($errors)) {
        return ['valid' => true];
    } else {
        return ['valid' => false, 'errors' => $errors];
    }
}
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
function sanitize_email($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}
