# REPROLOG (Reproducible Experiment & Computation Ledger)

> **A functional, locally runnable scientific experiment documentation and cryptographic integrity verification platform.**

---

## 1. Project Overview

**REPROLOG** is a framework-free research record system engineered to document computational experiments, preserve methodological context, maintain an auditable timeline of mutations, and mathematically verify the integrity of recorded scientific history.

REPROLOG enables researchers, computational scientists, and engineering teams to answer six critical questions:
1. **What experiment was conducted?** — Title, domain, unique identifier (`EXP-YYYY-XXXX`), and abstract.
2. **What hypothesis or scientific objective motivated it?** — Explicit research objectives and testable scientific propositions.
3. **Which datasets, methods, parameters, and computational environments were involved?** — Dataset source URLs/DOIs, algorithm versions, physical/mathematical assumptions, runtime dependencies, hardware specifications, and dynamic parameter matrices.
4. **What results and observations were recorded?** — Quantitative metrics compared against baselines, qualitative interpretations, and documented limitations.
5. **How has the experiment record evolved over time?** — Immutable version snapshots tracking every revision and change summary.
6. **Can the integrity of its recorded history still be verified?** — Deterministic SHA-256 hash chaining to detect unauthorized alterations, omissions, or retrofitted records.

---

## 2. Core Problem & Motivation

Modern computational research faces an acute reproducibility crisis. Code repositories and notebook files frequently capture execution instructions but omit the critical scientific decision history:
- Why were specific hyperparameters chosen?
- What physical assumptions were made during preprocessing?
- Which compiler flags, GPU drivers, or library versions produced the observations?
- Has the recorded result been altered after initial execution?

REPROLOG bridges the divide between computational code and permanent scientific record-keeping by providing a structured, locally hosted provenance ledger.

---

## 3. Product Philosophy

> **Scientific computation should not only be executable and reproducible; its numerical behavior, scientific assumptions, and decision history should also be independently verifiable.**

REPROLOG addresses the **documentation, provenance tracking, and cryptographic integrity** portion of this philosophy. 

*Important Scientific Distinction:* Successfully validating an experiment's cryptographic hash chain proves mathematical continuity and historical tamper-detection against the stored chain. It **does not** prove that the underlying scientific theory is correct, that the empirical observations were truthful, or that another laboratory will achieve identical findings under divergent physical conditions.

---

## 4. Main Features

- **Command Center (Dashboard):** Operational overview displaying registered experiments by status (draft, in-progress, completed, archived), total integrity events, live verification status, recent activity timeline, and recently updated records. Never fabricates statistics.
- **Experiment Registry:** Searchable, filterable, and sortable registry supporting full-text queries, status filtering, domain filtering, and pagination.
- **Scientific Provenance Detail View:** Dedicated multi-section view organizing:
  - Identity & Research Context (Objective, Hypothesis, Abstract)
  - Dataset Provenance (Source URLs, DOIs, local paths, preprocessing steps)
  - Methodology & Assumptions (Algorithms, procedures, physical assumptions, constraints)
  - Computational Environment (Language, runtime, OS, hardware, dependencies, structured key-values)
  - Parameter Matrix (Interactive table of names, values, data types, units, and rationales)
  - Results & Observations (Quantitative metrics vs. baselines, interpretations, anomalies)
  - Version Timeline (Immutable snapshots of all historical revisions)
  - Cryptographic Ledger (Block sequence numbers, previous hashes, current hashes, and raw canonical payloads)
- **Integrity Verification Engine:** SHA-256 hash chaining over deterministic canonical JSON serialization (lexicographically sorted dictionary keys, standardized scalar types, and consistent encoding flags). Detects any payload tampering, sequence gap, or broken hash reference.
- **Verification Center:** Global ledger verification and single-experiment provenance auditing with pass/fail node diagnostics, execution timers, and historical verification logs.
- **Chronological Audit Trail:** Immutable event stream with copy-to-clipboard hash badges and canonical payload inspection modal.
- **Export Engine:** One-click downloads of comprehensive JSON Archives (including full metadata, version snapshots, and hash chains) and RFC 4180-compliant tabular CSV files.

---

## 5. Architecture Overview

REPROLOG follows a clean, framework-free native PHP architecture:

- **Single Document Root:** All external web traffic enters through `public/index.php`. Internal storage, configuration, templates, models, and SQLite database files reside safely outside the web root.
- **Separation of Concerns:**
  - `Core/`: Routing, HTTP Request/Response abstraction, View engine with layouts, and SQLite connection manager.
  - `Models/`: Data access layer for experiments, version snapshots, integrity events, and verification runs.
  - `Services/`: Business logic, transactional mutations, cryptographic hashing, canonical serialization, and export generation.
  - `Controllers/`: HTTP handlers dispatching views and processing user actions.
  - `Helpers/`: CSRF protection, secure sessions, security headers, and contextual output escaping.

---

## 6. Technology Stack

- **Backend:** Native PHP 8.3+ (tested on PHP 8.5) without Laravel or external frameworks.
- **Database:** SQLite 3 via PHP PDO with WAL journal mode (`PRAGMA journal_mode = WAL;`) and enforced foreign keys (`PRAGMA foreign_keys = ON;`).
- **Cryptography:** PHP native `hash('sha256', ...)` and constant-time comparison `hash_equals()`.
- **Frontend:** Semantic HTML5, custom scientific CSS3, and vanilla JavaScript (no npm, Node.js, Webpack, React, or Vue dependencies).
- **Icons:** Lightweight inline SVG icons.

---

## 7. Directory Structure

```text
reprolog/
├── app/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── ExperimentController.php
│   │   ├── IntegrityController.php
│   │   ├── AuditController.php
│   │   ├── ExportController.php
│   │   └── DocsController.php
│   ├── Services/
│   │   ├── IntegrityService.php
│   │   ├── ExperimentService.php
│   │   ├── ExportService.php
│   │   └── ValidationService.php
│   ├── Models/
│   │   ├── Experiment.php
│   │   ├── IntegrityEvent.php
│   │   └── VerificationRun.php
│   ├── Core/
│   │   ├── Database.php
│   │   ├── Router.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── View.php
│   └── Helpers/
│       ├── Security.php
│       └── functions.php
├── config/
│   └── app.php
├── database/
│   └── schema.sql
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       │   ├── main.css
│       │   ├── components.css
│       │   └── responsive.css
│       └── js/
│           ├── app.js
│           ├── experiments.js
│           └── integrity.js
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── main.php
│       ├── dashboard/
│       │   └── index.php
│       ├── experiments/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── show.php
│       │   ├── edit.php
│       │   └── version.php
│       ├── integrity/
│       │   └── index.php
│       ├── audit/
│       │   ├── index.php
│       │   └── show.php
│       ├── docs/
│       │   └── index.php
│       └── errors/
│           ├── 404.php
│           └── 500.php
├── scripts/
│   ├── initialize.php
│   └── seed_demo.php
├── storage/
│   ├── .gitkeep
│   └── reprolog.sqlite (generated)
├── tests/
│   ├── IntegrityServiceTest.php
│   ├── ExperimentServiceTest.php
│   ├── ExportServiceTest.php
│   └── run.php
├── .gitignore
├── README.md
└── LICENSE
```

---

## 8. Database Design

SQLite database schema (`database/schema.sql`):

1. **`experiments`**: Current state of all registered experiments (title, UUID, domain, status, dataset fields, methodology, parameters JSON, observations JSON, version number, timestamps).
2. **`experiment_versions`**: Immutable historical snapshots capturing complete experiment state at each revision number with change summaries.
3. **`integrity_events`**: Append-only cryptographic ledger storing `sequence_number`, `event_type`, `related_experiment_id`, `event_payload` (canonical JSON), `previous_event_hash`, `current_event_hash`, and `event_timestamp`.
4. **`verification_runs`**: Audit log recording every global or scoped verification check, duration in ms, and pass/fail diagnostics.

---

## 9. Integrity Verification Mechanism

### SHA-256 Hash Chaining
For each event $i$ in the ledger:
$$\text{event\_hash}_i = \text{SHA256}(\text{canonical\_data}_i)$$

Where $\text{canonical\_data}_i$ consists of:
- `sequence_number`: Strictly monotonic integer ($1, 2, 3, \dots, N$)
- `event_type`: Event identifier (`EXPERIMENT_CREATED`, `EXPERIMENT_UPDATED`, etc.)
- `related_entity_type`: `experiment`
- `related_experiment_uuid`: Target experiment identifier
- `payload`: Deterministically normalized payload structure
- `previous_event_hash`: For $i=1$, equals the 64-zero Genesis constant (`0000000000000000000000000000000000000000000000000000000000000000`). For $i > 1$, equals $\text{event\_hash}_{i-1}$.
- `event_timestamp`: UTC ISO 8601 timestamp

### Deterministic Canonical Serialization
To prevent divergent hash computations caused by arbitrary dictionary key ordering or whitespace:
1. Associative array keys are sorted lexicographically (`ksort($arr, SORT_STRING)`).
2. Sequential lists maintain element ordering with recursive normalization of children.
3. Encoded using `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION`.

---

## 10. Threat Model & Security Considerations

### What the Hash Chain Guarantees
- **Tamper Evidence:** Modifying any historical field in the database causes an immediate hash mismatch during verification.
- **Insertion / Deletion Detection:** Removing an event or injecting an event out of sequence breaks sequence continuity and predecessor hash linkages.
- **Transactional Consistency:** Experiment mutations and ledger events are written atomically inside a SQLite transaction; a failed update never leaves an incomplete ledger event.

### Threat Model Limitations
- **Local Privileged Attacker:** A local administrator with direct write access to `storage/reprolog.sqlite` could rewrite all entries and recalculate all hashes from sequence 1 to $N$. Complete protection against retroactive local history replacement requires publishing periodic tip hashes to an external timestamp authority (RFC 3161) or public ledger.
- **Scientific Correctness:** Cryptographic verification confirms records have not been altered since submission; it does not confirm that original measurements were truthful or experimentally sound.
- **Single-User Scope:** This version is intended as a local single-user research record system. Multi-user deployment requires additional authentication and role-based access control.

---

## 11. Installation & Local Execution (Windows)

### Prerequisites
- PHP 8.3 or newer with `pdo_sqlite` extension enabled.

Verify PHP:
```powershell
php -v
php -m | Select-String "pdo_sqlite"
```

### Database Initialization
Run the idempotent initialization script:
```powershell
php scripts\initialize.php
```

### Optional Synthetic Demo Data
Seed realistic research records across Computational Biology, Machine Learning, Computational Chemistry, and Astrophysics:
```powershell
php scripts\seed_demo.php
```

### Start Local Web Server
Launch PHP's built-in development server from the project root:
```powershell
php -S localhost:8000 -t public
```

Open your browser to:
[http://localhost:8000](http://localhost:8000)

---

## 12. Automated Testing Suite

REPROLOG includes a built-in automated test suite requiring no third-party test runners:

```powershell
php tests\run.php
```

### Tested Scenarios (41 automated assertions):
- **Integrity Service:**
  - Deterministic canonical normalization with scrambled key ordering
  - Genesis hash validation on block #1
  - Consecutive predecessor hash linkage across all blocks
  - Full ledger verification on unaltered database
  - Detection of direct SQLite payload tampering
  - Detection of broken previous-hash references
  - Detection of deleted blocks / sequence gaps
- **Experiment Service:**
  - Required field validation (title length, domain restrictions)
  - Experiment creation with UUID generation
  - Version incrementation and snapshot preservation
  - Status updates and archival
  - Keyword search and domain filtering
- **Export Service:**
  - Complete JSON archive generation and schema compliance
  - RFC 4180 CSV generation with delimiter and quote escaping
  - Multi-record catalog CSV export

---

## 13. Data Export Formats

- **JSON Archive (`/experiments/{id}/export/json`):** Downloadable JSON file containing experiment identity, research objectives, hypothesis, dataset provenance, computational configuration, parameters matrix, numerical observations, all historical version snapshots, and complete cryptographic ledger events with SHA-256 hashes.
- **Tabular CSV (`/experiments/{id}/export/csv`):** Single experiment tabular summary with RFC 4180 escaping.
- **Catalog CSV (`/export/catalog/csv`):** Tabular download of all experiments matching current filters.

---

## 14. Known Limitations & Roadmap

- **External Anchoring:** Future releases will support RFC 3161 cryptographic timestamping and Git commit anchoring to verify tip hashes against external public anchors.
- **Binary Dataset Hashing:** Future work will integrate direct BLAKE3/SHA-256 file hashing of local dataset files directly from the UI.
- **Multi-Researcher Authentication:** Planned integration of Argon2id password hashing and session tokens for multi-seat research laboratories.

---

## 15. License

Open source under the REPROLOG Software License. See [LICENSE](file:///d:/30%20DAY%2030%20PROJECT/03%20REPROLOG/LICENSE) for details.
