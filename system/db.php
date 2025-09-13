<?php
namespace App\System;

use PDO;

require_once __DIR__ . '/env.php';
// Database abstraction for SQLite and MySQL
class DB {
    private static $pdo = null;
    public static function connect() {
        if (self::$pdo) return self::$pdo;
        $driver = $_ENV['DB_DRIVER'] ?? 'sqlite';
        // Log which driver is being used
        if (function_exists('log_debug')) {
            log_debug('DB_DRIVER: ' . $driver);
        }
        if ($driver === 'mysql') {
            $dsn = "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8";
            if (function_exists('log_debug')) {
                log_debug('Connecting to MySQL: ' . $dsn);
            }
            self::$pdo = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASS']);
        } else {
            $dbPath = $_ENV['DB_PATH'] ?? __DIR__ . '/../app/data/app.db';
            $dir = dirname($dbPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            // Auto-create SQLite DB file if it doesn't exist
            if (!file_exists($dbPath)) {
                touch($dbPath);
            }
            $dsn = 'sqlite:' . $dbPath;
            if (function_exists('log_debug')) {
                log_debug('Connecting to SQLite: ' . $dsn);
            }
            self::$pdo = new PDO($dsn);
        }
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return self::$pdo;
    }
    public static function query($sql, $params = []) {
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    public static function fetch($sql, $params = []) {
        return self::query($sql, $params)->fetch(PDO::FETCH_ASSOC);
    }
    public static function fetchAll($sql, $params = []) {
        return self::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function execute($sql, $params = []) {
        return self::query($sql, $params)->rowCount();
    }

    public static function lastInsertId() {
        return self::connect()->lastInsertId();
    }
}
