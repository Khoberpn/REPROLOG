-- REPROLOG: Reproducible Experiment & Computation Ledger
-- SQLite Database Schema Definition

PRAGMA foreign_keys = ON;

-- 1. Experiments Table
CREATE TABLE IF NOT EXISTS experiments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    uuid TEXT UNIQUE NOT NULL,
    title TEXT NOT NULL,
    slug TEXT UNIQUE NOT NULL,
    short_description TEXT,
    research_objective TEXT,
    hypothesis TEXT,
    domain TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'draft' CHECK(status IN ('draft', 'in_progress', 'completed', 'archived')),
    
    -- Dataset Provenance
    dataset_name TEXT,
    dataset_version TEXT,
    dataset_source_url TEXT,
    dataset_description TEXT,
    dataset_file_path TEXT,
    
    -- Methodology
    method_algorithm TEXT,
    method_version TEXT,
    experimental_procedure TEXT,
    scientific_assumptions TEXT,
    important_limitations TEXT,
    
    -- Computational Configuration
    prog_language TEXT,
    runtime_version TEXT,
    os_environment TEXT,
    software_dependencies TEXT,
    hardware_info TEXT,
    computational_config TEXT NOT NULL DEFAULT '{}',
    
    -- Parameters Matrix
    parameters TEXT NOT NULL DEFAULT '[]',
    
    -- Results & Observations
    result_summary TEXT,
    numerical_observations TEXT NOT NULL DEFAULT '[]',
    interpretation TEXT,
    results_limitations TEXT,
    research_notes TEXT,
    
    -- Versioning & Metadata
    version INTEGER NOT NULL DEFAULT 1,
    is_archived INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_experiments_status ON experiments(status);
CREATE INDEX IF NOT EXISTS idx_experiments_domain ON experiments(domain);
CREATE INDEX IF NOT EXISTS idx_experiments_created_at ON experiments(created_at);
CREATE INDEX IF NOT EXISTS idx_experiments_updated_at ON experiments(updated_at);
CREATE INDEX IF NOT EXISTS idx_experiments_uuid ON experiments(uuid);

-- 2. Experiment Version Snapshots
CREATE TABLE IF NOT EXISTS experiment_versions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    experiment_id INTEGER NOT NULL REFERENCES experiments(id) ON DELETE CASCADE,
    version INTEGER NOT NULL,
    snapshot TEXT NOT NULL,
    change_summary TEXT,
    created_at TEXT NOT NULL,
    UNIQUE(experiment_id, version)
);

CREATE INDEX IF NOT EXISTS idx_exp_versions_exp_id ON experiment_versions(experiment_id);

-- 3. Append-Only Cryptographic Integrity Ledger
CREATE TABLE IF NOT EXISTS integrity_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sequence_number INTEGER NOT NULL UNIQUE,
    event_type TEXT NOT NULL,
    related_entity_type TEXT NOT NULL DEFAULT 'experiment',
    related_experiment_id INTEGER REFERENCES experiments(id) ON DELETE SET NULL,
    related_experiment_uuid TEXT,
    event_payload TEXT NOT NULL,
    previous_event_hash TEXT NOT NULL,
    current_event_hash TEXT NOT NULL,
    event_timestamp TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_integrity_events_seq ON integrity_events(sequence_number);
CREATE INDEX IF NOT EXISTS idx_integrity_events_exp_id ON integrity_events(related_experiment_id);
CREATE INDEX IF NOT EXISTS idx_integrity_events_type ON integrity_events(event_type);
CREATE INDEX IF NOT EXISTS idx_integrity_events_timestamp ON integrity_events(event_timestamp);

-- 4. Verification Runs Audit Log
CREATE TABLE IF NOT EXISTS verification_runs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    scope TEXT NOT NULL DEFAULT 'global' CHECK(scope IN ('global', 'experiment')),
    target_experiment_id INTEGER REFERENCES experiments(id) ON DELETE SET NULL,
    status TEXT NOT NULL CHECK(status IN ('VERIFIED', 'VERIFICATION FAILED', 'NOT YET VERIFIED')),
    events_examined INTEGER NOT NULL DEFAULT 0,
    events_valid INTEGER NOT NULL DEFAULT 0,
    first_failure_event_id INTEGER,
    failure_reason TEXT,
    executed_at TEXT NOT NULL,
    execution_duration_ms REAL NOT NULL DEFAULT 0.0,
    details TEXT
);

CREATE INDEX IF NOT EXISTS idx_verification_runs_status ON verification_runs(status);
CREATE INDEX IF NOT EXISTS idx_verification_runs_executed_at ON verification_runs(executed_at);
