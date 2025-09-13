<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';

App\System\init_session();
App\System\bootstrap_system();
require_login();
require_admin();
$title = 'Admin Panel';
ob_start();
?>
<h1>Admin Panel</h1>
<p>Only admins can see this page.</p>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../app/templates/layout.php';
