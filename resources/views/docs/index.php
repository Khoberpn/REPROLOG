<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Documentation & Scientific Methodology — REPROLOG',
    'breadcrumb' => 'Documentation',
]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <span>Documentation & Scientific Methodology</span>
        </h1>
        <p class="page-subtitle">Architecture overview, cryptographic hash-chain mechanics, threat model, and scientific data provenance standards.</p>
    </div>
</div>

<div class="card">
    <div class="card-body" style="font-size: 14px; line-height: 1.7; color: var(--text-primary); max-width: 900px;">
        <h2 style="font-size: 18px; margin-bottom: 10px; color: var(--accent-blue);">1. Product Philosophy</h2>
        <blockquote style="border-left: 3px solid var(--accent-blue); padding-left: 16px; margin: 16px 0; font-style: italic; color: #2D3748;">
            &ldquo;Scientific computation should not only be executable and reproducible; its numerical behavior, scientific assumptions, and decision history should also be independently verifiable.&rdquo;
        </blockquote>
        <p>
            REPROLOG addresses the <strong>documentation, provenance, and integrity verification</strong> portion of this philosophy. Recording an experiment or validating its hash chain does not demonstrate that its empirical conclusions are true or that the underlying scientific theory is correct. Rather, REPROLOG establishes an auditable, verifiable record of what was done, what was hypothesized, what parameters were supplied, what environment executed the code, and how the findings evolved over time.
        </p>

        <hr style="margin: 24px 0; border: none; border-top: 1px solid var(--border-color);">

        <h2 style="font-size: 18px; margin-bottom: 10px; color: var(--accent-blue);">2. The Six Foundational Questions</h2>
        <p>REPROLOG structures scientific experimentation around six essential questions:</p>
        <ol style="margin-left: 20px; margin-bottom: 16px;">
            <li><strong>What experiment was conducted?</strong> — Specific title, domain, unique identifier (e.g. <code>EXP-2026-XXXX</code>), and abstract.</li>
            <li><strong>What hypothesis or scientific objective motivated it?</strong> — Testable proposition and targeted research objective.</li>
            <li><strong>Which datasets, methods, parameters, and computational environments were involved?</strong> — Complete provenance from input source URLs/hashes to compiler version, operating system, hardware, and dynamic parameter matrices.</li>
            <li><strong>What results and observations were recorded?</strong> — Quantitative metrics compared against baselines, qualitative interpretations, and observed divergences.</li>
            <li><strong>How has the experiment record evolved over time?</strong> — Version-controlled snapshot ledger with change summaries.</li>
            <li><strong>Can the integrity of its recorded history still be verified?</strong> — Cryptographic SHA-256 hash chaining to detect retrofitted data or unauthorized modifications.</li>
        </ol>

        <hr style="margin: 24px 0; border: none; border-top: 1px solid var(--border-color);">

        <h2 style="font-size: 18px; margin-bottom: 10px; color: var(--accent-blue);">3. Cryptographic Integrity Engine Architecture</h2>
        <p>
            REPROLOG maintains an <strong>append-only integrity ledger</strong> in SQLite. Every time an experiment is created, updated, or archived, a ledger block is constructed within the same database transaction.
        </p>

        <div style="background-color: #F8FAFC; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 14px 18px; margin: 16px 0; font-family: var(--font-mono); font-size: 12.5px;">
            event_hash = SHA256( canonical_json({<br>
            &nbsp;&nbsp;&nbsp;&nbsp;sequence_number,<br>
            &nbsp;&nbsp;&nbsp;&nbsp;event_type,<br>
            &nbsp;&nbsp;&nbsp;&nbsp;related_entity_type,<br>
            &nbsp;&nbsp;&nbsp;&nbsp;related_experiment_uuid,<br>
            &nbsp;&nbsp;&nbsp;&nbsp;payload: canonical_normalize(payload_data),<br>
            &nbsp;&nbsp;&nbsp;&nbsp;previous_event_hash,<br>
            &nbsp;&nbsp;&nbsp;&nbsp;event_timestamp<br>
            }) )
        </div>

        <h3 style="font-size: 15px; margin-top: 16px; margin-bottom: 8px;">Deterministic Canonical JSON Serialization</h3>
        <p>
            Because standard JSON encoders can emit arbitrary key orderings and whitespace that produce divergent hashes for identical data, REPROLOG enforces deterministic normalization:
        </p>
        <ul style="margin-left: 20px; margin-bottom: 16px;">
            <li>All associative dictionary keys are sorted lexicographically (<code>ksort($array, SORT_STRING)</code>).</li>
            <li>Sequential arrays maintain their element ordering while recursively normalizing elements.</li>
            <li>Fixed JSON encoding flags: <code>JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION</code>.</li>
            <li>Genesis reference: The initial ledger block (sequence #1) references a well-defined 64-zero genesis constant: <code>0000000000000000000000000000000000000000000000000000000000000000</code>.</li>
        </ul>

        <hr style="margin: 24px 0; border: none; border-top: 1px solid var(--border-color);">

        <h2 style="font-size: 18px; margin-bottom: 10px; color: var(--accent-blue);">4. Threat Model & Scientific Limitations</h2>
        <div class="scientific-callout warning">
            <div class="scientific-callout-title">Important Threat Model Disclosure</div>
            <p>
                A valid hash chain demonstrates that the examined ledger sequence has not been modified after its hashes were committed, assuming the starting genesis and previous hashes are authentic.
            </p>
            <p style="margin-top: 6px;">
                <strong>What SHA-256 hash chaining does NOT guarantee:</strong>
            </p>
            <ul style="margin-left: 20px; margin-top: 4px;">
                <li>It does not prove that an experimenter entered truthful measurements or accurate observations originally.</li>
                <li>It does not prove code reproducibility in third-party environments.</li>
                <li>A privileged local attacker who gains write access to the SQLite file could rewrite the entire database and recompute every SHA-256 hash from sequence #1 to N without detection, <em>unless</em> the tip hash has been anchored or signed externally.</li>
            </ul>
        </div>
        <p style="margin-top: 12px;">
            REPROLOG is designed with a clean architecture so that future releases can publish periodic tip hashes to RFC 3161 cryptographic timestamping authorities or external signed checkpoints.
        </p>

        <hr style="margin: 24px 0; border: none; border-top: 1px solid var(--border-color);">

        <h2 style="font-size: 18px; margin-bottom: 10px; color: var(--accent-blue);">5. Data Export Formats</h2>
        <p>REPROLOG supports two primary interchange formats for peer review and archival preservation:</p>
        <ul style="margin-left: 20px; margin-bottom: 16px;">
            <li><strong>Verifiable JSON Archive:</strong> Contains full metadata, research context, dataset provenance, computational specifications, parameter matrices, numerical observations, version history, and complete cryptographic ledger events with their SHA-256 hashes.</li>
            <li><strong>RFC 4180 Tabular CSV:</strong> Contains standardized headers, escaped fields, and essential experiment summaries suitable for analysis in R, Python (pandas), or spreadsheet software.</li>
        </ul>
    </div>
</div>
