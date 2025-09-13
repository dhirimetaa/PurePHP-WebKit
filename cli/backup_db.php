<?php
// Simple DB backup script
$src = __DIR__ . '/../app/data/app.db';
$dest = __DIR__ . '/../app/data/app_' . date('Ymd_His') . '.bak';
if (file_exists($src)) {
    copy($src, $dest);
    echo "Backup created: $dest\n";
} else {
    echo "No database file found.\n";
}
