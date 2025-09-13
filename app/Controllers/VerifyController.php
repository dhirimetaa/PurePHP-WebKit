<?php
// Handles user email verification
require_once __DIR__ . '/../../system/db.php';
require_once __DIR__ . '/../../system/flash.php';
require_once __DIR__ . '/../../core/session.php';
use App\System\DB;

class VerifyController {
    public static function verify($token) {
        $user = DB::fetch('SELECT * FROM users WHERE verify_token = ?', [$token]);
        if ($user && !$user['is_verified']) {
            DB::query('UPDATE users SET is_verified = 1, verify_token = NULL WHERE id = ?', [$user['id']]);
            set_flash(['type' => 'success', 'msg' => 'Your email has been verified. You can now log in.']);
        } else {
            set_flash(['type' => 'error', 'msg' => 'Invalid or expired verification link.']);
        }
        header('Location: /login');
        exit;
    }
}

// Route: /verify?token=...
if (isset($_GET['token'])) {
    VerifyController::verify($_GET['token']);
    exit;
}
