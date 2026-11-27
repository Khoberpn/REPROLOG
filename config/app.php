<?php
declare(strict_types=1);

/**
 * REPROLOG - Reproducible Experiment & Computation Ledger
 * Main Application Configuration
 */

return [
    'name' => 'REPROLOG',
    'full_name' => 'Reproducible Experiment & Computation Ledger',
    'version' => '1.0.0',
    'env' => 'development', // 'development' or 'production'
    'timezone' => 'UTC',

    'database' => [
        'driver' => 'sqlite',
        'path' => dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'reprolog.sqlite',
        'schema_path' => dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'schema.sql',
    ],

    'security' => [
        'session_lifetime' => 86400,
        'csrf_token_name' => '_reprolog_csrf_token',
        'hash_algo' => 'sha256',
        'genesis_hash' => '0000000000000000000000000000000000000000000000000000000000000000',
    ],

    'pagination' => [
        'default_per_page' => 15,
        'max_per_page' => 100,
    ],

    'domains' => [
        'Computational Biology & Bioinformatics',
        'Machine Learning & AI Evaluation',
        'Astrophysics & Cosmological Simulation',
        'Materials Science & Nanotechnology',
        'Computational Chemistry & Drug Discovery',
        'Climate Science & Geophysics',
        'Quantum Information & Computing',
        'Applied Mathematics & Numerical Analysis',
        'Experimental Physics',
        'Other / Interdisciplinary',
    ],

    'statuses' => [
        'draft' => 'Draft',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'archived' => 'Archived',
    ],
];
