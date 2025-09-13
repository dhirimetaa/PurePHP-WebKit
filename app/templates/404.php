<?php
$title = '404 - Page Not Found';
ob_start();
?>
<h1 style="color:#c00">404 - Page Not Found</h1>
<p>The page you are looking for does not exist.</p>
<a href="/" style="color:#3182ce;text-decoration:underline">Go Home</a>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
