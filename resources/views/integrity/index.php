<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Verification Center — Cryptographic Ledger Integrity',
    'breadcrumb' => 'Verification Center',
]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <span>Verification Center</span>
        </h1>
        <p class="page-subtitle">Cryptographic SHA-256 hash-chain verification and mathematical provenance checks.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <form method="POST" action="<?= url('/integrity/verify') ?>" style="display: inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span>Run Global Ledger Verification</span>
            </button>
        </form>
    </div>
</div>

<!-- Scientific & Cryptographic Limitation Disclosure -->
<div class="limitation-box">
    <div class="limitation-header">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
        <span>Scientific Integrity & Threat Model Limitation</span>
    </div>
    <p>
        <strong>Cryptographic Verification vs. Scientific Validity:</strong> A successful SHA-256 hash-chain check proves mathematical continuity and detects retroactive modifications, omitted records, or out-of-order alterations in the stored database ledger. It <em>does not</em> guarantee that the recorded empirical observations are scientifically accurate, reproducible in another laboratory, or free from experimental error. Furthermore, a local hash chain does not prevent a privileged attacker with full database access from recalculating an entirely new synthetic ledger unless external signed checkpoint anchors are employed.
    </p>
</div>

<!-- Status Banner -->
<div class="card" style="border-left: 6px solid <?= !$latestGlobal ? '#64748B' : ($latestGlobal['status'] === 'VERIFIED' ? 'var(--state-success)' : 'var(--state-danger)') ?>;">
    <div class="card-body" style="padding: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-secondary); margin-bottom: 6px;">
                    Overall Ledger Integrity Status
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <?php if (!$latestGlobal): ?>
                        <span class="badge badge-unverified" style="font-size: 15px; padding: 6px 12px;">NOT YET VERIFIED</span>
                        <span style="color: var(--text-secondary); font-size: 13.5px;">No global verification run has been executed yet.</span>
                    <?php elseif ($latestGlobal['status'] === 'VERIFIED'): ?>
                        <span class="badge badge-verified" style="font-size: 15px; padding: 6px 12px;">VERIFIED</span>
                        <span style="color: var(--text-primary); font-size: 13.5px; font-weight: 500;">
                            All <?= (int)$latestGlobal['events_examined'] ?> recorded events verified unbroken and cryptographically sound.
                        </span>
                    <?php else: ?>
                        <span class="badge badge-failed" style="font-size: 15px; padding: 6px 12px;">VERIFICATION FAILED</span>
                        <span style="color: var(--state-danger); font-size: 13.5px; font-weight: 600;">
                            Ledger inconsistency detected: <?= e($latestGlobal['failure_reason']) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($latestGlobal): ?>
                <div style="text-align: right;">
                    <div style="font-size: 12px; color: var(--text-secondary);">Last Verified:</div>
                    <div class="mono" style="font-weight: 600; color: var(--text-primary);">
                        <?= format_date($latestGlobal['executed_at']) ?>
                    </div>
                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                        Execution time: <?= number_format((float)$latestGlobal['execution_duration_ms'], 2) ?> ms
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="detail-grid">
    <!-- Left: Single Experiment Verification Box -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                </svg>
                <span>Scoped Experiment Provenance Audit</span>
            </span>
        </div>
        <div class="card-body">
            <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 16px;">
                Verify that a specific experiment's version lineage and recorded integrity events match the continuous hash chain:
            </p>

            <form method="POST" action="<?= url('/integrity/verify-experiment') ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Select Target Experiment</label>
                    <select name="experiment_id" class="form-control" required>
                        <option value="">-- Choose an Experiment --</option>
                        <?php foreach ($experiments as $exp): ?>
                            <option value="<?= (int)$exp['id'] ?>">
                                <?= e($exp['uuid']) ?> — <?= e($exp['title']) ?> (v<?= (int)$exp['version'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-secondary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Audit Selected Experiment</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Cryptographic Architecture Specs -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Ledger Specifications</span>
            </span>
        </div>
        <div class="card-body" style="font-size: 13px;">
            <div class="property-list">
                <div class="property-label">Hash Algorithm:</div>
                <div class="property-value mono">SHA-256 (FIPS 180-4)</div>

                <div class="property-label">Genesis Hash:</div>
                <div class="property-value mono" style="font-size: 11px;">0000000000000000000000000000000000000000000000000000000000000000</div>

                <div class="property-label">Serialization:</div>
                <div class="property-value">Deterministic Canonical JSON (RFC 8785 normalized)</div>

                <div class="property-label">Total Events:</div>
                <div class="property-value mono"><strong><?= (int)$totalEvents ?></strong></div>

                <div class="property-label">Immutability:</div>
                <div class="property-value">Append-only (no application delete/edit endpoints)</div>
            </div>
        </div>
    </div>
</div>

<!-- Historical Verification Runs Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            <span>Verification Audit Log (Last <?= count($recentRuns) ?> Executions)</span>
        </span>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php if (empty($recentRuns)): ?>
            <div class="empty-state">
                <div class="empty-state-title">No Prior Verification Runs Logged</div>
                <p class="empty-state-text">Execute a global ledger verification above to initiate the first cryptographic integrity check.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Execution ID</th>
                            <th>Scope & Target</th>
                            <th>Status Result</th>
                            <th>Events Examined</th>
                            <th>Events Valid</th>
                            <th>Duration</th>
                            <th>Timestamp</th>
                            <th>Diagnostics</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentRuns as $run): ?>
                            <tr>
                                <td class="mono">#<?= (int)$run['id'] ?></td>
                                <td>
                                    <?php if ($run['scope'] === 'global'): ?>
                                        <span class="badge" style="background: #EBF2F8; color: #2D5276;">Global Ledger</span>
                                    <?php else: ?>
                                        <span class="badge" style="background: #EAF4F2; color: #3D7068;">Experiment</span>
                                        <?php if ($run['experiment_uuid']): ?>
                                            <a href="<?= url('/experiments/' . $run['target_experiment_id']) ?>" class="uuid-tag" style="margin-left: 4px;">
                                                <?= e($run['experiment_uuid']) ?>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($run['status'] === 'VERIFIED'): ?>
                                        <span class="badge badge-verified">VERIFIED</span>
                                    <?php elseif ($run['status'] === 'VERIFICATION FAILED'): ?>
                                        <span class="badge badge-failed">FAILED</span>
                                    <?php else: ?>
                                        <span class="badge badge-unverified"><?= e($run['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="mono"><?= (int)$run['events_examined'] ?></td>
                                <td class="mono"><?= (int)$run['events_valid'] ?></td>
                                <td class="mono" style="font-size: 11.5px;"><?= number_format((float)$run['execution_duration_ms'], 2) ?> ms</td>
                                <td class="mono" style="font-size: 11.5px; color: var(--text-secondary);">
                                    <?= format_date($run['executed_at']) ?>
                                </td>
                                <td style="font-size: 12px; color: var(--text-secondary);">
                                    <?= e($run['failure_reason'] ?: 'All cryptographic constraints satisfied.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
