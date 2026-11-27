<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => e($exp['title']) . ' (' . $exp['uuid'] . ') — REPROLOG',
    'breadcrumb' => $exp['uuid'],
]);
?>

<div class="page-header">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
            <span class="uuid-tag"><?= e($exp['uuid']) ?></span>
            <span class="badge badge-<?= e($exp['status']) ?>">
                <?= e(app_config('statuses.' . $exp['status'], $exp['status'])) ?>
            </span>
            <span class="badge badge-version">Version <?= (int)$exp['version'] ?></span>
            <?php if ($latestVerification && $latestVerification['status'] === 'VERIFIED'): ?>
                <span class="badge badge-verified">Provenance: Verified</span>
            <?php elseif ($latestVerification && $latestVerification['status'] === 'VERIFICATION FAILED'): ?>
                <span class="badge badge-failed">Provenance: Inconsistency Detected</span>
            <?php else: ?>
                <span class="badge badge-unverified">Provenance: Unchecked</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title" style="margin-top: 2px;">
            <?= e($exp['title']) ?>
        </h1>
        <p class="page-subtitle"><?= e($exp['domain']) ?> &bull; Created <?= format_date($exp['created_at']) ?> &bull; Last updated <?= format_date($exp['updated_at']) ?></p>
    </div>

    <!-- Actions Toolbar -->
    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
        <form method="POST" action="<?= url('/experiments/' . $exp['id'] . '/verify') ?>" style="display: inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-secondary btn-sm" title="Verify hash chain for this experiment">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span>Verify Integrity</span>
            </button>
        </form>

        <a href="<?= url('/experiments/' . $exp['id'] . '/export/json') ?>" class="btn btn-secondary btn-sm" title="Download verifiable JSON archive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span>Export JSON</span>
        </a>

        <a href="<?= url('/experiments/' . $exp['id'] . '/export/csv') ?>" class="btn btn-secondary btn-sm" title="Download tabular CSV record">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span>Export CSV</span>
        </a>

        <a href="<?= url('/experiments/' . $exp['id'] . '/edit') ?>" class="btn btn-primary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
            </svg>
            <span>Edit Record</span>
        </a>

        <?php if ($exp['status'] !== 'archived'): ?>
            <form method="POST" action="<?= url('/experiments/' . $exp['id'] . '/archive') ?>" style="display: inline;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-secondary btn-sm" data-confirm="Are you sure you want to move this experiment to the archive?">
                    Archive
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="detail-grid">
    <!-- Left Column: Core Scientific Documentation -->
    <div>
        <!-- 1. Research Context & Objectives -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>Research Context & Scientific Objective</span>
                </span>
            </div>
            <div class="section-body">
                <?php if ($exp['short_description']): ?>
                    <div style="font-size: 13.5px; line-height: 1.6; margin-bottom: 16px; color: var(--text-primary);">
                        <?= nl2br(e($exp['short_description'])) ?>
                    </div>
                <?php endif; ?>

                <div class="property-list">
                    <div class="property-label">Research Objective:</div>
                    <div class="property-value"><?= e($exp['research_objective'] ?: 'Not formally documented.') ?></div>

                    <div class="property-label">Hypothesis:</div>
                    <div class="property-value" style="font-style: italic;"><?= e($exp['hypothesis'] ?: 'No hypothesis formulated.') ?></div>

                    <div class="property-label">Domain:</div>
                    <div class="property-value"><?= e($exp['domain']) ?></div>
                </div>
            </div>
        </div>

        <!-- 2. Dataset Provenance -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    </svg>
                    <span>Dataset Provenance</span>
                </span>
            </div>
            <div class="section-body">
                <div class="property-list">
                    <div class="property-label">Dataset Name:</div>
                    <div class="property-value"><strong><?= e($exp['dataset_name'] ?: 'None documented') ?></strong></div>

                    <div class="property-label">Release / Version:</div>
                    <div class="property-value mono"><?= e($exp['dataset_version'] ?: 'Unversioned') ?></div>

                    <div class="property-label">Source URL / DOI:</div>
                    <div class="property-value">
                        <?php if ($exp['dataset_source_url']): ?>
                            <a href="<?= e($exp['dataset_source_url']) ?>" target="_blank" rel="noopener noreferrer">
                                <?= e($exp['dataset_source_url']) ?> &nearr;
                            </a>
                        <?php else: ?>
                            <span style="color: var(--text-muted);">None</span>
                        <?php endif; ?>
                    </div>

                    <div class="property-label">Local File Path:</div>
                    <div class="property-value mono" style="font-size: 12px;"><?= e($exp['dataset_file_path'] ?: 'None') ?></div>

                    <div class="property-label">Description:</div>
                    <div class="property-value"><?= e($exp['dataset_description'] ?: 'No preprocessing notes recorded.') ?></div>
                </div>
            </div>
        </div>

        <!-- 3. Methodology & Assumptions -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                    </svg>
                    <span>Methodology & Scientific Assumptions</span>
                </span>
            </div>
            <div class="section-body">
                <div class="property-list">
                    <div class="property-label">Method / Algorithm:</div>
                    <div class="property-value"><strong><?= e($exp['method_algorithm'] ?: 'Not specified') ?></strong></div>

                    <div class="property-label">Algorithm Version:</div>
                    <div class="property-value mono"><?= e($exp['method_version'] ?: 'N/A') ?></div>

                    <div class="property-label">Procedure:</div>
                    <div class="property-value"><?= nl2br(e($exp['experimental_procedure'] ?: 'No detailed procedure recorded.')) ?></div>
                </div>

                <?php if ($exp['scientific_assumptions']): ?>
                    <div class="scientific-callout">
                        <div class="scientific-callout-title">Documented Scientific Assumptions</div>
                        <div><?= nl2br(e($exp['scientific_assumptions'])) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($exp['important_limitations']): ?>
                    <div class="scientific-callout warning">
                        <div class="scientific-callout-title">Known Limitations & Constraints</div>
                        <div><?= nl2br(e($exp['important_limitations'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 4. Parameter Matrix -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="21" x2="4" y2="14"></line>
                        <line x1="4" y1="10" x2="4" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12" y2="3"></line>
                        <line x1="20" y1="21" x2="20" y2="16"></line>
                        <line x1="20" y1="12" x2="20" y2="3"></line>
                    </svg>
                    <span>Experimental Parameter Matrix (<?= count($exp['parameters_parsed']) ?> entries)</span>
                </span>
            </div>
            <div class="section-body" style="padding: 0;">
                <?php if (empty($exp['parameters_parsed'])): ?>
                    <div style="padding: 20px; color: var(--text-muted); font-size: 13px;">
                        No explicit parameters were entered into the matrix.
                    </div>
                <?php else: ?>
                    <div class="table-wrapper">
                        <table class="matrix-table">
                            <thead>
                                <tr>
                                    <th>Parameter Name</th>
                                    <th>Assigned Value</th>
                                    <th>Type</th>
                                    <th>Unit</th>
                                    <th>Description / Rationale</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($exp['parameters_parsed'] as $p): ?>
                                    <tr>
                                        <td><strong><?= e($p['name'] ?? '') ?></strong></td>
                                        <td><?= e((string)($p['value'] ?? '')) ?></td>
                                        <td style="color: var(--text-secondary);"><?= e($p['type'] ?? 'string') ?></td>
                                        <td style="color: var(--text-muted);"><?= e($p['unit'] ?: '—') ?></td>
                                        <td class="desc-col"><?= e($p['description'] ?: '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 5. Results & Numerical Observations -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <span>Results & Numerical Observations</span>
                </span>
            </div>
            <div class="section-body">
                <?php if ($exp['result_summary']): ?>
                    <div style="margin-bottom: 16px;">
                        <div style="font-weight: 600; font-size: 12.5px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Summary</div>
                        <div style="font-size: 13.5px; line-height: 1.6;"><?= nl2br(e($exp['result_summary'])) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($exp['numerical_observations_parsed'])): ?>
                    <div style="margin-bottom: 16px;">
                        <div style="font-weight: 600; font-size: 12.5px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 8px;">Recorded Metrics</div>
                        <div class="table-wrapper">
                            <table class="matrix-table">
                                <thead>
                                    <tr>
                                        <th>Metric Name</th>
                                        <th>Observed Value</th>
                                        <th>Baseline Comparison</th>
                                        <th>Unit</th>
                                        <th>Variance / Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($exp['numerical_observations_parsed'] as $obs): ?>
                                        <tr>
                                            <td><strong><?= e($obs['metric'] ?? '') ?></strong></td>
                                            <td style="color: var(--accent-blue); font-weight: 600;"><?= e((string)($obs['value'] ?? '')) ?></td>
                                            <td style="color: var(--text-muted);"><?= e((string)($obs['baseline'] ?? '—')) ?></td>
                                            <td><?= e($obs['unit'] ?: '—') ?></td>
                                            <td class="desc-col"><?= e($obs['notes'] ?: '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($exp['interpretation']): ?>
                    <div style="margin-bottom: 14px;">
                        <div style="font-weight: 600; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Scientific Interpretation</div>
                        <div style="font-size: 13px; line-height: 1.6;"><?= nl2br(e($exp['interpretation'])) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($exp['results_limitations']): ?>
                    <div class="scientific-callout warning">
                        <div class="scientific-callout-title">Results Limitations & Divergences</div>
                        <div><?= nl2br(e($exp['results_limitations'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Computational Context, Versioning, and Cryptographic Ledger -->
    <div>
        <!-- Computational Configuration -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                        <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                    </svg>
                    <span>Computational Context</span>
                </span>
            </div>
            <div class="section-body">
                <div class="property-list">
                    <div class="property-label">Language:</div>
                    <div class="property-value mono"><?= e($exp['prog_language'] ?: 'Unspecified') ?></div>

                    <div class="property-label">Runtime:</div>
                    <div class="property-value mono"><?= e($exp['runtime_version'] ?: 'Unspecified') ?></div>

                    <div class="property-label">OS:</div>
                    <div class="property-value"><?= e($exp['os_environment'] ?: 'Unspecified') ?></div>

                    <div class="property-label">Hardware:</div>
                    <div class="property-value"><?= e($exp['hardware_info'] ?: 'Standard architecture') ?></div>

                    <div class="property-label">Dependencies:</div>
                    <div class="property-value mono" style="font-size: 11.5px;"><?= e($exp['software_dependencies'] ?: 'None declared') ?></div>
                </div>

                <?php if (!empty($exp['computational_config_parsed'])): ?>
                    <div style="margin-top: 14px; border-top: 1px solid var(--border-subtle); padding-top: 10px;">
                        <div style="font-size: 11.5px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 6px;">Structured Properties</div>
                        <table class="matrix-table">
                            <?php foreach ($exp['computational_config_parsed'] as $k => $v): ?>
                                <tr>
                                    <td style="width: 40%; color: var(--text-secondary);"><?= e((string)$k) ?></td>
                                    <td><?= e(is_array($v) ? json_encode($v) : (string)$v) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cryptographic Ledger Provenance -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span>Ledger Events (<?= count($integrityEvents) ?>)</span>
                </span>
            </div>
            <div class="section-body">
                <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 12px;">
                    Append-only SHA-256 event blocks tied to this experiment:
                </div>

                <div class="timeline">
                    <?php foreach ($integrityEvents as $ev): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <span class="timeline-title">#<?= (int)$ev['sequence_number'] ?> <?= e($ev['event_type']) ?></span>
                                    <span class="timeline-time"><?= format_date($ev['event_timestamp'], 'M j, H:i') ?></span>
                                </div>
                                <div style="margin: 6px 0;">
                                    <span class="hash-badge" title="<?= e($ev['current_event_hash']) ?>">
                                        <?= truncate_hash($ev['current_event_hash'], 8, 8) ?>
                                        <button type="button" class="copy-btn" data-copy="<?= e($ev['current_event_hash']) ?>" title="Copy Hash">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                            </svg>
                                        </button>
                                    </span>
                                </div>
                                <div style="display: flex; justify-content: flex-end;">
                                    <button type="button" class="btn btn-secondary btn-sm" style="padding: 2px 6px; font-size: 11px;" data-inspect-event="<?= (int)$ev['id'] ?>">
                                        Inspect Canonical Payload
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Historical Version Snapshots -->
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Version Snapshots (<?= count($versions) ?>)</span>
                </span>
            </div>
            <div class="section-body" style="padding: 0;">
                <table class="data-table" style="font-size: 12.5px;">
                    <thead>
                        <tr>
                            <th>Version</th>
                            <th>Change Summary</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($versions as $v): ?>
                            <tr>
                                <td>
                                    <span class="badge badge-version">v<?= (int)$v['version'] ?></span>
                                    <?php if ((int)$v['version'] === (int)$exp['version']): ?>
                                        <span style="font-size: 10px; color: var(--accent-blue);">(current)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($v['change_summary'] ?: 'No summary') ?></td>
                                <td class="mono" style="font-size: 11px; color: var(--text-muted);"><?= format_date($v['created_at'], 'M j') ?></td>
                                <td style="text-align: right;">
                                    <a href="<?= url('/experiments/' . $exp['id'] . '/version/' . $v['version']) ?>" class="btn btn-secondary btn-sm" style="padding: 2px 6px; font-size: 11px;">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
