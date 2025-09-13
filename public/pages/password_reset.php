<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

use App\System\DB;

App\System\init_session();
App\System\bootstrap_system();
require_once __DIR__ . '/../../system/validate.php';

$token = $_GET['token'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!$token || !isset($_SESSION['reset_token']) || $token !== $_SESSION['reset_token']) {
        set_flash('Invalid or expired token.');
    } else {
        $password_validation = validate_password($password);
        if (!$password_validation['valid']) {
            $error_msg = 'Password must contain: ' . implode(', ', $password_validation['errors']);
            set_flash($error_msg);
        } elseif (!$password) {
            set_flash('Please enter a password.');
        } else {
            $user_id = $_SESSION['reset_user'] ?? null;
            if ($user_id) {
                DB::execute('UPDATE users SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user_id]);
                unset($_SESSION['reset_token'], $_SESSION['reset_user']);
                set_flash('Password reset successful! Please log in.');
                header('Location: /login');
                exit;
            } else {
                set_flash('User not found.');
            }
        }
    }
}
$title = 'Reset Password';
ob_start();
?>
<h1>Reset Password</h1>
<?php include __DIR__ . '/../../app/templates/partials/flash.php'; ?>
<form method="post">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <input name="password" type="password" placeholder="New Password" required><br>
    <button type="submit">Reset Password</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../app/templates/layout.php';
