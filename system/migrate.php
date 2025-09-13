<?php
// Run: php system/migrate.php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/db.php';

use App\System\DB;

$driver = $_ENV['DB_DRIVER'] ?? 'sqlite';


if ($driver === 'mysql') {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(32) NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
    $alter = "ALTER TABLE users ADD COLUMN role VARCHAR(32) NOT NULL DEFAULT 'user';";
} else {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT NOT NULL DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );";
    $alter = "ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'user';";
}

try {
    DB::execute($sql);
    // Try to add role column if it doesn't exist (ignore error if already exists)
    try { DB::execute($alter); } catch (Exception $e) {}
    echo "Migration complete.\n";
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
