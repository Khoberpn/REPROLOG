<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Command Center — Scientific Operations Overview',
    'breadcrumb' => 'Command Center',
]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <span>Command Center</span>
        </h1>
        <p class="page-subtitle">Scientific repository overview, activity ledger, and cryptographic integrity state.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <form method="POST" action="<?= url('/integrity/verify') ?>" style="display: inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-secondary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span>Verify Ledger</span>
            </button>
        </form>
        <a href="<?= url('/export/catalog/csv') ?>" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span>Export Catalog (CSV)</span>
        </a>
    </div>
</div>

<!-- Scientific Metrics Grid -->
<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
            </svg>
            <span>Total Registered</span>
        </div>
        <div class="metric-value"><?= (int)$statusCounts['total'] ?></div>
        <div class="metric-sub">Across all scientific domains</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 14 14"></polyline>
            </svg>
            <span>In Progress</span>
        </div>
        <div class="metric-value"><?= (int)$statusCounts['in_progress'] ?></div>
        <div class="metric-sub">Active computations</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>Completed</span>
        </div>
        <div class="metric-value"><?= (int)$statusCounts['completed'] ?></div>
        <div class="metric-sub">Final observations recorded</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
            </svg>
            <span>Drafts</span>
        </div>
        <div class="metric-value"><?= (int)$statusCounts['draft'] ?></div>
        <div class="metric-sub">Formulating methodology</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            <span>Integrity Events</span>
        </div>
        <div class="metric-value"><?= (int)$totalEvents ?></div>
        <div class="metric-sub">Cryptographic ledger blocks</div>
    </div>

    <div class="metric-card">
        <div class="metric-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            <span>Chain Status</span>
        </div>
        <div class="metric-value" style="font-size: 16px; margin-top: 10px;">
            <?php if (!$latestVerification): ?>
                <span class="badge badge-unverified">NOT YET VERIFIED</span>
            <?php elseif ($latestVerification['status'] === 'VERIFIED'): ?>
                <span class="badge badge-verified">VERIFIED</span>
            <?php else: ?>
                <span class="badge badge-failed">VERIFICATION FAILED</span>
            <?php endif; ?>
        </div>
        <div class="metric-sub">
            <?= $latestVerification ? 'Checked ' . format_date($latestVerification['executed_at'], 'M j, H:i') : 'No check executed yet' ?>
        </div>
    </div>
</div>

<div class="detail-grid">
    <!-- Recent Experiments Table -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                </svg>
                <span>Recently Updated Experiments</span>
            </span>
            <a href="<?= url('/experiments') ?>" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <?php if (empty($recentExperiments)): ?>
                <div class="empty-state">
                    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                        <line x1="9" y1="9" x2="15" y2="9"></line>
                        <line x1="9" y1="13" x2="15" y2="13"></line>
                    </svg>
                    <div class="empty-state-title">No Experiments Recorded Yet</div>
                    <p class="empty-state-text">Start documenting your research, methodology, computational parameters, and datasets in the ledger.</p>
                    <a href="<?= url('/experiments/create') ?>" class="btn btn-primary btn-sm">Register First Experiment</a>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>UUID</th>
                                <th>Title & Domain</th>
                                <th>Status</th>
                                <th>Version</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentExperiments as $exp): ?>
                                <tr>
                                    <td>
                                        <a href="<?= url('/experiments/' . $exp['id']) ?>" class="uuid-tag">
                                            <?= e($exp['uuid']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600;">
                                            <a href="<?= url('/experiments/' . $exp['id']) ?>">
                                                <?= e($exp['title']) ?>
                                            </a>
                                        </div>
                                        <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">
                                            <?= e($exp['domain']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= e($exp['status']) ?>">
                                            <?= e(app_config('statuses.' . $exp['status'], $exp['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-version">v<?= (int)$exp['version'] ?></span>
                                    </td>
                                    <td class="mono" style="font-size: 11.5px; color: var(--text-secondary);">
                                        <?= format_date($exp['updated_at']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Latest Cryptographic Activity Timeline -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Audit Activity Stream</span>
            </span>
            <a href="<?= url('/audit') ?>" class="btn btn-secondary btn-sm">Audit Trail</a>
        </div>
        <div class="card-body">
            <?php if (empty($recentEvents)): ?>
                <div style="text-align: center; color: var(--text-muted); padding: 30px 10px; font-size: 13px;">
                    Append-only ledger is awaiting the first research event.
                </div>
            <?php else: ?>
                <div class="timeline">
                    <?php foreach ($recentEvents as $event): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <span class="timeline-title">
                                        #<?= (int)$event['sequence_number'] ?> <?= e($event['event_type']) ?>
                                    </span>
                                    <span class="timeline-time"><?= format_date($event['event_timestamp'], 'H:i:s') ?></span>
                                </div>
                                <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 6px;">
                                    <?php if ($event['experiment_title']): ?>
                                        <span>Target: <strong><?= e($event['experiment_title']) ?></strong> (<?= e($event['experiment_uuid']) ?>)</span>
                                    <?php else: ?>
                                        <span>Target: System Ledger</span>
                                    <?php endif; ?>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span class="hash-badge" title="<?= e($event['current_event_hash']) ?>">
                                        <?= truncate_hash($event['current_event_hash'], 6, 6) ?>
                                        <button type="button" class="copy-btn" data-copy="<?= e($event['current_event_hash']) ?>" title="Copy SHA-256 hash">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                            </svg>
                                        </button>
                                    </span>
                                    <button type="button" class="btn btn-secondary btn-sm" style="padding: 2px 6px; font-size: 11px;" data-inspect-event="<?= (int)$event['id'] ?>">
                                        Inspect
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
