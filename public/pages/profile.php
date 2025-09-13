<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

use App\System\DB;

App\System\init_session();
App\System\bootstrap_system();
require_once __DIR__ . '/../../system/validate.php';
require_login();

$user = DB::fetch('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
if (!$user) {
    set_flash('User not found.');
    header('Location: /login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    if (!$username) {
        set_flash('Please enter a username.');
    } elseif (!validate_username($username)) {
        set_flash('Username must be 3-32 chars, letters, numbers, underscore.');
    } else {
        DB::execute('UPDATE users SET username = ? WHERE id = ?', [$username, $user['id']]);
        set_flash('Profile updated.');
        header('Location: /profile');
        exit;
    }
}
$title = 'Profile';
ob_start();
?>
<h1>Profile</h1>
<?php include __DIR__ . '/../../app/templates/partials/flash.php'; ?>

<div class="profile-actions">
    <?php if (function_exists('is_admin') && is_admin()): ?>
    <a href="/layout-selector" class="btn-secondary">🎨 Change Layout</a>
    <?php endif; ?>
</div>

<form method="post">
    <input name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br>
    <button type="submit">Update</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../app/templates/layout.php';
?>

<style>
.profile-actions {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.btn-secondary {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: #e2e8f0;
    border-color: #94a3b8;
    color: #334155;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>
