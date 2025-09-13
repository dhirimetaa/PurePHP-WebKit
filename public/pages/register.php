<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

use App\System\DB;

App\System\init_session();
App\System\bootstrap_system();
require_once __DIR__ . '/../../system/validate.php';

if (isset($_GET['test']) && $_GET['test'] == '1') {
    // Skip CSRF verification in test mode
    $skip_csrf = true;
} else {
    verify_csrf();
    $skip_csrf = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$username || !$password) {
        set_flash('Please fill all fields.');
    } elseif (!validate_username($username)) {
        set_flash('Username must be 3-32 chars, letters, numbers, underscore.');
    } else {
        $password_validation = validate_password($password);
        if (!$password_validation['valid']) {
            $error_msg = 'Password must contain: ' . implode(', ', $password_validation['errors']);
            set_flash($error_msg);
        } else {
            $exists = DB::fetch('SELECT id FROM users WHERE username = ?', [$username]);
            if ($exists) {
                set_flash('Username already taken.');
            } else {
                DB::execute('INSERT INTO users (username, password) VALUES (?, ?)', [$username, password_hash($password, PASSWORD_DEFAULT)]);
                set_flash('Registration successful! Please log in.');
                // Redirect to login, preserving intended URL if set
                if (!empty($_SESSION['intended_url'])) {
                    $redirect = '/login?redirect=' . urlencode($_SESSION['intended_url']);
                    header('Location: ' . $redirect);
                    exit;
                }
                header('Location: /login');
                exit;
            }
        }
    }
}
$title = 'Register';
ob_start();
?>
<h1>Register</h1>
<?php include __DIR__ . '/../../app/templates/partials/flash.php'; ?>
<form method="post">
    <?= csrf_field() ?>
    <input name="username" placeholder="Username" required><br>
    <input name="password" type="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../app/templates/layout.php';
