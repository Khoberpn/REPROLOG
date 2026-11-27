<?php
declare(strict_types=1);

/**
 * REPROLOG Database Initialization Script
 * Safely initializes SQLite database tables idempotently without overwriting data.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Helpers' . DIRECTORY_SEPARATOR . 'functions.php';

// PSR-4 Autoloader
spl_autoload_register(function (string $class) {
    $prefix = 'Reprolog\\';
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
    if (file_exists($file)) require_once $file;
});

use Reprolog\Core\Database;

echo "=== REPROLOG: Database Initialization ===\n";

try {
    $dbPath = app_config('database.path');
    echo "Target SQLite Database: {$dbPath}\n";

    $pdo = Database::getPdo();
    Database::ensureSchema($pdo);

    echo "Status: SQLite schema verified and ready.\n";
    echo "Integrity: Foreign key constraints and WAL journal mode active.\n";
    echo "=== Initialization Completed Successfully ===\n";
    exit(0);
} catch (\Throwable $e) {
    fwrite(STDERR, "Initialization Failed: " . $e->getMessage() . "\n");
    exit(1);
}
