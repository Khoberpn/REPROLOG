<?php
declare(strict_types=1);

/**
 * REPROLOG — Reproducible Experiment & Computation Ledger
 * Public Web Application Entry Point
 */

// Autoload application classes
spl_autoload_register(function (string $class) {
    $prefix = 'Reprolog\\';
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Load helper functions
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Helpers' . DIRECTORY_SEPARATOR . 'functions.php';

use Reprolog\Core\Database;
use Reprolog\Core\Request;
use Reprolog\Core\Router;
use Reprolog\Helpers\Security;
use Reprolog\Controllers\DashboardController;
use Reprolog\Controllers\ExperimentController;
use Reprolog\Controllers\IntegrityController;
use Reprolog\Controllers\AuditController;
use Reprolog\Controllers\ExportController;
use Reprolog\Controllers\DocsController;

// Initialize Security, Session, and Headers
$config = app_config();
Security::init($config);
Security::applySecurityHeaders();

// Automatically ensure SQLite database & schema are ready
Database::getPdo();

// Initialize Router and define application routes
$router = new Router();

// Command Center
$router->get('/', [DashboardController::class, 'index']);

// Experiment Registry
$router->get('/experiments', [ExperimentController::class, 'index']);
$router->get('/experiments/create', [ExperimentController::class, 'create']);
$router->post('/experiments', [ExperimentController::class, 'store']);
$router->get('/experiments/{id}', [ExperimentController::class, 'show']);
$router->get('/experiments/{id}/edit', [ExperimentController::class, 'edit']);
$router->post('/experiments/{id}', [ExperimentController::class, 'update']);
$router->put('/experiments/{id}', [ExperimentController::class, 'update']);
$router->post('/experiments/{id}/status', [ExperimentController::class, 'updateStatus']);
$router->post('/experiments/{id}/archive', [ExperimentController::class, 'archive']);
$router->get('/experiments/{id}/version/{version}', [ExperimentController::class, 'version']);

// Exports
$router->get('/experiments/{id}/export/json', [ExportController::class, 'exportJson']);
$router->get('/experiments/{id}/export/csv', [ExportController::class, 'exportCsv']);
$router->get('/export/catalog/csv', [ExportController::class, 'exportCatalogCsv']);

// Integrity Verification Center
$router->get('/integrity', [IntegrityController::class, 'index']);
$router->post('/integrity/verify', [IntegrityController::class, 'verifyGlobal']);
$router->post('/integrity/verify-experiment', [IntegrityController::class, 'verifyExperiment']);
$router->post('/experiments/{id}/verify', [IntegrityController::class, 'verifyExperiment']);

// Audit Trail
$router->get('/audit', [AuditController::class, 'index']);
$router->get('/audit/{id}', [AuditController::class, 'show']);

// Documentation & Methodology
$router->get('/docs', [DocsController::class, 'index']);

// Dispatch incoming HTTP request
$request = new Request();
$router->dispatch($request);
