<?php
// Database Change: Create the users table
// Run: php db_changes/001_create_users_table.php
require_once __DIR__ . '/../system/env.php';
require_once __DIR__ . '/../system/db.php';
use App\System\DB;
$driver = $_ENV['DB_DRIVER'] ?? 'sqlite';
echo "[INFO] DB_DRIVER: $driver\n";
if ($driver === 'mysql') {
    echo "[INFO] DB_NAME: {$_ENV['DB_NAME']}\n";
}
try {
    if ($driver === 'mysql') {
        DB::execute("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(32) NOT NULL DEFAULT 'user',
            last_login DATETIME,
            last_ip VARCHAR(45)
        )");
    } else {
        DB::execute("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'user',
            last_login TEXT,
            last_ip TEXT
        )");
    }
    echo "Users table created or already exists.\n";
} catch (Exception $e) {
    echo "[ERROR] Migration failed: " . $e->getMessage() . "\n";
}
