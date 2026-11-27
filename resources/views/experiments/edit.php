<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Edit ' . $exp['uuid'] . ' — REPROLOG',
    'breadcrumb' => 'Edit ' . $exp['uuid'],
]);
?>

<div class="page-header">
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <span class="uuid-tag"><?= e($exp['uuid']) ?></span>
            <span class="badge badge-version">Current: v<?= (int)$exp['version'] ?></span>
            <span style="font-size: 12px; color: var(--accent-blue); font-weight: 500;">&rarr; Next: v<?= (int)$exp['version'] + 1 ?></span>
        </div>
        <h1 class="page-title">
            <span>Edit Experiment Record</span>
        </h1>
        <p class="page-subtitle">Modifying this experiment will increment its version, preserve a historical snapshot, and append a new SHA-256 block to the ledger.</p>
    </div>
    <div>
        <a href="<?= url('/experiments/' . $exp['id']) ?>" class="btn btn-secondary btn-sm">&larr; Back to Detail</a>
    </div>
</div>

<form method="POST" action="<?= url('/experiments/' . $exp['id']) ?>" id="edit-experiment-form">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PUT">

    <!-- Version Bump Change Summary -->
    <div class="card" style="border-left: 4px solid var(--accent-blue);">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Provenance Change Summary (Version <?= (int)$exp['version'] + 1 ?>)</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Scientific Rationale for this Revision <span class="required">*</span></label>
                <input type="text" name="change_summary" class="form-control" placeholder="e.g. Added 500 training steps; recorded final convergence metrics and adjusted hyper-parameters." required>
                <span class="form-hint">This summary is cryptographically recorded in the ledger with the new version snapshot.</span>
            </div>
        </div>
    </div>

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
                <input type="text" name="title" class="form-control" value="<?= e($old['title'] ?? $exp['title']) ?>" required>
                <?php if (isset($errors['title'])): ?>
                    <div class="form-error"><?= e($errors['title']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Scientific Domain / Category <span class="required">*</span></label>
                    <select name="domain" class="form-control" required>
                        <?php foreach ($domains as $d): ?>
                            <option value="<?= e($d) ?>" <?= ($old['domain'] ?? $exp['domain']) === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Experiment Status <span class="required">*</span></label>
                    <select name="status" class="form-control" required>
                        <?php foreach ($statuses as $code => $label): ?>
                            <option value="<?= e($code) ?>" <?= ($old['status'] ?? $exp['status']) === $code ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Short Description / Abstract</label>
                <textarea name="short_description" class="form-control" rows="2"><?= e($old['short_description'] ?? $exp['short_description']) ?></textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Research Objective</label>
                    <textarea name="research_objective" class="form-control" rows="3"><?= e($old['research_objective'] ?? $exp['research_objective']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Scientific Hypothesis</label>
                    <textarea name="hypothesis" class="form-control" rows="3"><?= e($old['hypothesis'] ?? $exp['hypothesis']) ?></textarea>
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
                </svg>
                <span>2. Dataset Provenance</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Dataset Name</label>
                    <input type="text" name="dataset_name" class="form-control" value="<?= e($old['dataset_name'] ?? $exp['dataset_name']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Dataset Version</label>
                    <input type="text" name="dataset_version" class="form-control" value="<?= e($old['dataset_version'] ?? $exp['dataset_version']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Source URL or DOI</label>
                    <input type="url" name="dataset_source_url" class="form-control" value="<?= e($old['dataset_source_url'] ?? $exp['dataset_source_url']) ?>">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Local File Path or Reference</label>
                    <input type="text" name="dataset_file_path" class="form-control mono-input" value="<?= e($old['dataset_file_path'] ?? $exp['dataset_file_path']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Dataset Description</label>
                    <input type="text" name="dataset_description" class="form-control" value="<?= e($old['dataset_description'] ?? $exp['dataset_description']) ?>">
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
                <span>3. Methodology & Scientific Assumptions</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Method / Algorithm Name</label>
                    <input type="text" name="method_algorithm" class="form-control" value="<?= e($old['method_algorithm'] ?? $exp['method_algorithm']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Algorithm Version</label>
                    <input type="text" name="method_version" class="form-control" value="<?= e($old['method_version'] ?? $exp['method_version']) ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Experimental Procedure</label>
                <textarea name="experimental_procedure" class="form-control" rows="3"><?= e($old['experimental_procedure'] ?? $exp['experimental_procedure']) ?></textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Scientific Assumptions</label>
                    <textarea name="scientific_assumptions" class="form-control" rows="3"><?= e($old['scientific_assumptions'] ?? $exp['scientific_assumptions']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Known Limitations & Constraints</label>
                    <textarea name="important_limitations" class="form-control" rows="3"><?= e($old['important_limitations'] ?? $exp['important_limitations']) ?></textarea>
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
                </svg>
                <span>4. Computational Environment</span>
            </span>
        </div>
        <div class="card-body">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Programming Language</label>
                    <input type="text" name="prog_language" class="form-control" value="<?= e($old['prog_language'] ?? $exp['prog_language']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Runtime / Compiler Version</label>
                    <input type="text" name="runtime_version" class="form-control" value="<?= e($old['runtime_version'] ?? $exp['runtime_version']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Operating System</label>
                    <input type="text" name="os_environment" class="form-control" value="<?= e($old['os_environment'] ?? $exp['os_environment']) ?>">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Hardware Architecture</label>
                    <input type="text" name="hardware_info" class="form-control" value="<?= e($old['hardware_info'] ?? $exp['hardware_info']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Software Dependencies</label>
                    <input type="text" name="software_dependencies" class="form-control mono-input" value="<?= e($old['software_dependencies'] ?? $exp['software_dependencies']) ?>">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Additional Structured Computational Properties</label>
                <div id="config-rows-container">
                    <?php foreach ($exp['computational_config_parsed'] as $k => $v): ?>
                        <div class="dynamic-row config-row">
                            <input type="text" name="config_keys[]" class="form-control" value="<?= e((string)$k) ?>" required>
                            <input type="text" name="config_vals[]" class="form-control mono-input" value="<?= e(is_array($v) ? json_encode($v) : (string)$v) ?>" required>
                            <button type="button" class="btn-remove-row" title="Remove entry">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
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
                    <line x1="12" y1="21" x2="12" y2="12"></line>
                    <line x1="20" y1="21" x2="20" y2="16"></line>
                </svg>
                <span>5. Experimental Parameters Matrix</span>
            </span>
            <button type="button" class="btn btn-secondary btn-sm" id="btn-add-param">+ Add Parameter</button>
        </div>
        <div class="card-body">
            <div id="parameters-rows-container">
                <?php foreach ($exp['parameters_parsed'] as $p): ?>
                    <div class="dynamic-row">
                        <input type="text" name="param_names[]" class="form-control" value="<?= e($p['name'] ?? '') ?>" required>
                        <input type="text" name="param_values[]" class="form-control mono-input" value="<?= e((string)($p['value'] ?? '')) ?>" required>
                        <select name="param_types[]" class="form-control">
                            <?php foreach (['string', 'float', 'int', 'boolean', 'json'] as $t): ?>
                                <option value="<?= $t ?>" <?= ($p['type'] ?? 'string') === $t ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="param_units[]" class="form-control" value="<?= e($p['unit'] ?? '') ?>" placeholder="Unit">
                        <input type="text" name="param_descriptions[]" class="form-control" value="<?= e($p['description'] ?? '') ?>" placeholder="Description">
                        <button type="button" class="btn-remove-row" title="Remove parameter">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                <?php endforeach; ?>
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
                <textarea name="result_summary" class="form-control" rows="2"><?= e($old['result_summary'] ?? $exp['result_summary']) ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Structured Numerical Observations</label>
                <div id="metrics-rows-container">
                    <?php foreach ($exp['numerical_observations_parsed'] as $obs): ?>
                        <div class="dynamic-row metric-row">
                            <input type="text" name="metric_names[]" class="form-control" value="<?= e($obs['metric'] ?? '') ?>" required>
                            <input type="text" name="metric_values[]" class="form-control mono-input" value="<?= e((string)($obs['value'] ?? '')) ?>" required>
                            <input type="text" name="metric_baselines[]" class="form-control mono-input" value="<?= e((string)($obs['baseline'] ?? '')) ?>" placeholder="Baseline">
                            <input type="text" name="metric_units[]" class="form-control" value="<?= e($obs['unit'] ?? '') ?>" placeholder="Unit">
                            <input type="text" name="metric_notes[]" class="form-control" value="<?= e($obs['notes'] ?? '') ?>" placeholder="Notes">
                            <button type="button" class="btn-remove-row" title="Remove metric">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Scientific Interpretation</label>
                    <textarea name="interpretation" class="form-control" rows="3"><?= e($old['interpretation'] ?? $exp['interpretation']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Results Limitations</label>
                    <textarea name="results_limitations" class="form-control" rows="3"><?= e($old['results_limitations'] ?? $exp['results_limitations']) ?></textarea>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Additional Research Notes</label>
                <textarea name="research_notes" class="form-control" rows="2"><?= e($old['research_notes'] ?? $exp['research_notes']) ?></textarea>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 40px;">
        <a href="<?= url('/experiments/' . $exp['id']) ?>" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary" style="padding: 9px 24px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                <polyline points="17 21 17 13 7 13 7 21"></polyline>
            </svg>
            <span>Save Changes & Append Block</span>
        </button>
    </div>
</form>
