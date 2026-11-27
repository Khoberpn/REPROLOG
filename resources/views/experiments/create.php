<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Register New Experiment — REPROLOG',
    'breadcrumb' => 'Register Experiment',
]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <span>Register Scientific Experiment</span>
        </h1>
        <p class="page-subtitle">Document methodological parameters, dataset origins, assumptions, and computational context.</p>
    </div>
    <div>
        <a href="<?= url('/experiments') ?>" class="btn btn-secondary btn-sm">&larr; Back to Registry</a>
    </div>
</div>

<form method="POST" action="<?= url('/experiments') ?>" id="experiment-form">
    <?= csrf_field() ?>

    <!-- 1. General Research Context -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>1. General Information & Research Objective</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Experiment Title <span class="required">*</span></label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Robustness Evaluation of Transformer Attention Maps Under Adversarial Noise" value="<?= e($old['title'] ?? '') ?>" required>
                <?php if (isset($errors['title'])): ?>
                    <div class="form-error"><?= e($errors['title']) ?></div>
                <?php endif; ?>
                <span class="form-hint">A precise, descriptive title identifying the study.</span>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Scientific Domain / Category <span class="required">*</span></label>
                    <select name="domain" class="form-control" required>
                        <option value="">-- Select Research Domain --</option>
                        <?php foreach ($domains as $d): ?>
                            <option value="<?= e($d) ?>" <?= ($old['domain'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['domain'])): ?>
                        <div class="form-error"><?= e($errors['domain']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Initial Status <span class="required">*</span></label>
                    <select name="status" class="form-control" required>
                        <?php foreach ($statuses as $code => $label): ?>
                            <option value="<?= e($code) ?>" <?= ($old['status'] ?? 'draft') === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Short Description / Abstract</label>
                <textarea name="short_description" class="form-control" rows="2" placeholder="Brief summary of the experimental scope, goals, and setup..."><?= e($old['short_description'] ?? '') ?></textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Research Objective</label>
                    <textarea name="research_objective" class="form-control" rows="3" placeholder="What specific question or computational challenge does this investigation resolve?"><?= e($old['research_objective'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Scientific Hypothesis</label>
                    <textarea name="hypothesis" class="form-control" rows="3" placeholder="Formulate the testable scientific hypothesis being examined..."><?= e($old['hypothesis'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Dataset Provenance -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <span>2. Dataset Provenance & Input References</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Dataset Name</label>
                    <input type="text" name="dataset_name" class="form-control" placeholder="e.g. ImageNet-1K / UniProtKB 2024_02" value="<?= e($old['dataset_name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Dataset Version / Release</label>
                    <input type="text" name="dataset_version" class="form-control" placeholder="e.g. v2.1.0 or 2026.11" value="<?= e($old['dataset_version'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Source URL or DOI</label>
                    <input type="url" name="dataset_source_url" class="form-control" placeholder="https://doi.org/10.xxxx/..." value="<?= e($old['dataset_source_url'] ?? '') ?>">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Local File Path or Reference</label>
                    <input type="text" name="dataset_file_path" class="form-control mono-input" placeholder="e.g. data/raw/features_normalized.parquet" value="<?= e($old['dataset_file_path'] ?? '') ?>">
                    <span class="form-hint">Internal or storage path to recorded input files.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Dataset Description & Preprocessing</label>
                    <input type="text" name="dataset_description" class="form-control" placeholder="e.g. 50,000 validation samples, normalized with zero-mean unit-variance" value="<?= e($old['dataset_description'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Methodology & Assumptions -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
                <span>3. Methodology, Procedure & Scientific Assumptions</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Method / Algorithm Name</label>
                    <input type="text" name="method_algorithm" class="form-control" placeholder="e.g. Monte Carlo Molecular Dynamics / AdamW with Cosine Annealing" value="<?= e($old['method_algorithm'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Algorithm Version / Reference</label>
                    <input type="text" name="method_version" class="form-control" placeholder="e.g. v1.4.2 or arXiv:2401.xxxxx" value="<?= e($old['method_version'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Experimental Procedure</label>
                <textarea name="experimental_procedure" class="form-control" rows="3" placeholder="Step-by-step procedure: initialization, burn-in period, sampling intervals, and evaluation protocol..."><?= e($old['experimental_procedure'] ?? '') ?></textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Scientific Assumptions</label>
                    <textarea name="scientific_assumptions" class="form-control" rows="3" placeholder="State underlying physical or mathematical assumptions (e.g. adiabatic approximation, i.i.d. observations, linearity)..."><?= e($old['scientific_assumptions'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Known Limitations & Constraints</label>
                    <textarea name="important_limitations" class="form-control" rows="3" placeholder="Boundary constraints, precision limits, sample size constraints, or domain simplifications..."><?= e($old['important_limitations'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Computational Configuration -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                    <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                    <line x1="6" y1="6" x2="6.01" y2="6"></line>
                    <line x1="6" y1="18" x2="6.01" y2="18"></line>
                </svg>
                <span>4. Computational Environment</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Programming Language</label>
                    <input type="text" name="prog_language" class="form-control" placeholder="e.g. Python / Julia / C++ / Rust" value="<?= e($old['prog_language'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Runtime / Compiler Version</label>
                    <input type="text" name="runtime_version" class="form-control" placeholder="e.g. 3.12.3 / GCC 13.2" value="<?= e($old['runtime_version'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Operating System</label>
                    <input type="text" name="os_environment" class="form-control" placeholder="e.g. Ubuntu 24.04 LTS x86_64" value="<?= e($old['os_environment'] ?? '') ?>">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Hardware Architecture</label>
                    <input type="text" name="hardware_info" class="form-control" placeholder="e.g. 1x NVIDIA H100 80GB, AMD EPYC 7763 64-Core, 256GB RAM" value="<?= e($old['hardware_info'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Software Dependencies</label>
                    <input type="text" name="software_dependencies" class="form-control mono-input" placeholder="e.g. torch==2.4.0, scipy==1.13.1, numpy==1.26.4" value="<?= e($old['software_dependencies'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Additional Structured Computational Properties</label>
                <div id="config-rows-container">
                    <!-- Dynamic key-value pairs added via JS -->
                </div>
                <button type="button" class="btn btn-secondary btn-sm" id="btn-add-config" style="margin-top: 6px;">
                    + Add Configuration Key-Value
                </button>
            </div>
        </div>
    </div>

    <!-- 5. Parameters Matrix -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="4" y1="21" x2="4" y2="14"></line>
                    <line x1="4" y1="10" x2="4" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12" y2="3"></line>
                    <line x1="20" y1="21" x2="20" y2="16"></line>
                    <line x1="20" y1="12" x2="20" y2="3"></line>
                    <line x1="1" y1="14" x2="7" y2="14"></line>
                    <line x1="9" y1="8" x2="15" y2="8"></line>
                    <line x1="17" y1="16" x2="23" y2="16"></line>
                </svg>
                <span>5. Experimental Parameters Matrix</span>
            </span>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-add-param">+ Add Parameter</button>
        </div>
        <div class="card-body">
            <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 12px;">
                Define all hyper-parameters, boundary constants, sampling rates, thresholds, and seeds used in the execution:
            </div>

            <div id="parameters-rows-container">
                <div class="dynamic-row">
                    <input type="text" name="param_names[]" class="form-control" placeholder="Param Name (e.g. learning_rate)" value="random_seed" required>
                    <input type="text" name="param_values[]" class="form-control mono-input" placeholder="Value" value="42" required>
                    <select name="param_types[]" class="form-control">
                        <option value="int" selected>int</option>
                        <option value="float">float</option>
                        <option value="string">string</option>
                        <option value="boolean">boolean</option>
                        <option value="json">json</option>
                    </select>
                    <input type="text" name="param_units[]" class="form-control" placeholder="Unit (e.g. ms, eV)">
                    <input type="text" name="param_descriptions[]" class="form-control" placeholder="Deterministic RNG Seed" value="Global pseudorandom generator seed">
                    <button type="button" class="btn-remove-row" title="Remove parameter">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 6. Results and Observations -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>6. Results, Numerical Observations & Interpretation</span>
            </span>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-add-metric">+ Add Metric</button>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Result Summary</label>
                <textarea name="result_summary" class="form-control" rows="2" placeholder="Summary of primary computational findings, convergence, or empirical outcomes..."><?= e($old['result_summary'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Structured Numerical Observations (Metrics & Baselines)</label>
                <div id="metrics-rows-container">
                    <!-- Dynamic metrics rows added via JS -->
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Scientific Interpretation</label>
                    <textarea name="interpretation" class="form-control" rows="3" placeholder="Scientific meaning of the observations in the context of the hypothesis..."><?= e($old['interpretation'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Results Limitations & Anomalies</label>
                    <textarea name="results_limitations" class="form-control" rows="3" placeholder="Observed divergences, outliers, convergence failures, or unexpected artifacts..."><?= e($old['results_limitations'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Additional Research Notes</label>
                <textarea name="research_notes" class="form-control" rows="2" placeholder="Supplementary remarks, next steps, or related preprint citations..."><?= e($old['research_notes'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 40px;">
        <a href="<?= url('/experiments') ?>" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary" style="padding: 9px 24px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                <polyline points="7 3 7 8 15 8"></polyline>
            </svg>
            <span>Record Experiment to Ledger</span>
        </button>
    </div>
</form>
