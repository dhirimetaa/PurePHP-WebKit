<?php
$title = '403 - Forbidden';
ob_start();
?>
<h1 style="color:#c00">403 - Forbidden</h1>
<p>You do not have permission to access this page.</p>
<a href="/" style="color:#3182ce;text-decoration:underline">Go Home</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
