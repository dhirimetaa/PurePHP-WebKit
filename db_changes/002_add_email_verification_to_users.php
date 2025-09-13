<?php
// Database Change: Add email verification columns to users table
// Run: php db_changes/002_add_email_verification_to_users.php
require_once __DIR__ . '/../system/env.php';
require_once __DIR__ . '/../system/db.php';
use App\System\DB;
$driver = $_ENV['DB_DRIVER'] ?? 'sqlite';
echo "[INFO] DB_DRIVER: $driver\n";
try {
    if ($driver === 'mysql') {
        DB::execute("ALTER TABLE users ADD COLUMN is_verified TINYINT(1) NOT NULL DEFAULT 0");
        DB::execute("ALTER TABLE users ADD COLUMN verify_token VARCHAR(255) DEFAULT NULL");
    } else {
        DB::execute("ALTER TABLE users ADD COLUMN is_verified INTEGER NOT NULL DEFAULT 0");
        DB::execute("ALTER TABLE users ADD COLUMN verify_token TEXT DEFAULT NULL");
    }
    echo "Email verification columns added to users table.\n";
} catch (Exception $e) {
    echo "[ERROR] Migration failed: " . $e->getMessage() . "\n";
}
