<?php
declare(strict_types=1);

namespace Reprolog\Core;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Database connection manager for SQLite with foreign key enforcement
 * and automated idempotent schema initialization.
 */
class Database
{
    private static ?PDO $pdo = null;
    private static ?string $customDbPath = null;

    public static function setCustomPath(?string $path): void
    {
        self::$customDbPath = $path;
        self::$pdo = null; // Reset connection
    }

    public static function getPdo(): PDO
    {
        if (self::$pdo === null) {
            $dbPath = self::$customDbPath ?? app_config('database.path');
            $dir = dirname($dbPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            try {
                $dsn = 'sqlite:' . $dbPath;
                $pdo = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);

                // Enforce foreign key constraints and use WAL mode for concurrency
                $pdo->exec('PRAGMA foreign_keys = ON;');
                $pdo->exec('PRAGMA journal_mode = WAL;');
                $pdo->exec('PRAGMA busy_timeout = 5000;');

                self::$pdo = $pdo;
                self::ensureSchema($pdo);
            } catch (PDOException $e) {
                throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
            }
        }

        return self::$pdo;
    }

    public static function ensureSchema(PDO $pdo): void
    {
        // Check if experiments table exists
        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='experiments'");
        $tableExists = $stmt->fetchColumn() !== false;

        if (!$tableExists) {
            $schemaPath = app_config('database.schema_path');
            if (file_exists($schemaPath)) {
                $sql = file_get_contents($schemaPath);
                $pdo->exec($sql);
            } else {
                throw new RuntimeException('Schema file not found at: ' . $schemaPath);
            }
        }
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::getPdo();
        $isExistingTransaction = $pdo->inTransaction();

        if (!$isExistingTransaction) {
            $pdo->beginTransaction();
        }

        try {
            $result = $callback($pdo);
            if (!$isExistingTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }
            return $result;
        } catch (\Throwable $e) {
            if (!$isExistingTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
