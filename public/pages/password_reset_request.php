<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

use App\System\DB;

App\System\init_session();
App\System\bootstrap_system();
require_once __DIR__ . '/../../system/validate.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    if (!$username) {
        set_flash('Please enter your username.');
    } else {
        $user = DB::fetch('SELECT * FROM users WHERE username = ?', [$username]);
        if ($user) {
            // In production, generate a token and email it. Here, just show a link.
            $token = bin2hex(random_bytes(16));
            $_SESSION['reset_token'] = $token;
            $_SESSION['reset_user'] = $user['id'];
            set_flash('Password reset link: <a href="/password_reset.php?token=' . $token . '">Reset Password</a>');
        } else {
            set_flash('User not found.');
        }
    }
}
$title = 'Password Reset Request';
ob_start();
?>
<h1>Password Reset</h1>
<?php include __DIR__ . '/../../app/templates/partials/flash.php'; ?>
<form method="post">
    <input name="username" placeholder="Username" required><br>
    <button type="submit">Request Reset</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../app/templates/layout.php';
