<?php
declare(strict_types=1);

/**
 * REPROLOG Native Test Runner
 * Executes mandatory test suites for experiment management, integrity engine, and exports.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Helpers' . DIRECTORY_SEPARATOR . 'functions.php';

// PSR-4 Autoloader
spl_autoload_register(function (string $class) {
    $prefix = 'Reprolog\\';
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);

    if (str_starts_with($relativeClass, 'Tests\\')) {
        $testRelative = substr($relativeClass, 6);
        $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $testRelative) . '.php';
    } else {
        $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
    }

    if (file_exists($file)) require_once $file;
});

use Reprolog\Core\Database;
use Reprolog\Tests\IntegrityServiceTest;
use Reprolog\Tests\ExperimentServiceTest;
use Reprolog\Tests\ExportServiceTest;

echo "========================================================\n";
echo "       REPROLOG AUTOMATED TEST SUITE RUNNER            \n";
echo "========================================================\n";

// Ensure database schema is ready
Database::ensureSchema(Database::getPdo());

$passed = 0;
$failed = 0;
$startTime = microtime(true);

$assert = function (string $description, bool $condition) use (&$passed, &$failed) {
    if ($condition) {
        $passed++;
        echo "  [PASS] {$description}\n";
    } else {
        $failed++;
        echo "  [FAIL] {$description}\n";
    }
};

try {
    IntegrityServiceTest::runAll($assert);
    ExperimentServiceTest::runAll($assert);
    ExportServiceTest::runAll($assert);
} catch (\Throwable $e) {
    echo "\n[FATAL ERROR during test execution]: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    $failed++;
}

$duration = round((microtime(true) - $startTime) * 1000, 2);

echo "\n========================================================\n";
echo "TEST SUMMARY:\n";
echo "  Total Assertions : " . ($passed + $failed) . "\n";
echo "  Passed           : {$passed}\n";
echo "  Failed           : {$failed}\n";
echo "  Duration         : {$duration} ms\n";
echo "========================================================\n";

if ($failed === 0) {
    echo "STATUS: ALL TESTS PASSED SUCCESSFULLY.\n";
    exit(0);
} else {
    echo "STATUS: TEST SUITE FAILED WITH {$failed} FAILURES.\n";
    exit(1);
}
