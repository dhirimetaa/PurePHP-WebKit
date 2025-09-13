<?php
// Admin audit log viewer
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../system/common.php';
require_once __DIR__ . '/../../system/audit_log.php';

App\System\init_session();
App\System\bootstrap_system();
require_login();
require_admin();
$logfile = __DIR__ . '/../../storage/audit.log';
$lines = file_exists($logfile) ? file($logfile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$search = isset($_GET['q']) ? strtolower(trim($_GET['q'])) : '';
$results = [];
foreach ($lines as $line) {
    $entry = json_decode($line, true);
    if (!$entry) continue;
    if ($search) {
        $haystack = strtolower(json_encode($entry));
        if (strpos($haystack, $search) === false) continue;
    }
    $results[] = $entry;
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Audit Log</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <main class="container">
        <h1>Audit Log</h1>
        <form method="get" style="margin-bottom:1em;">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search...">
            <button type="submit">Search</button>
        </form>
        <table border="1" cellpadding="4" style="width:100%;font-size:0.95em;">
            <thead><tr><th>Time</th><th>User ID</th><th>Action</th><th>Meta</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach (array_reverse($results) as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['time']) ?></td>
                    <td><?= htmlspecialchars($row['user_id']) ?></td>
                    <td><?= htmlspecialchars($row['action']) ?></td>
                    <td><pre><?= htmlspecialchars(json_encode($row['meta'], JSON_PRETTY_PRINT)) ?></pre></td>
                    <td><?= htmlspecialchars($row['ip']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (!$results): ?>
            <p>No log entries found.</p>
        <?php endif; ?>
    </main>
</body>
</html>
