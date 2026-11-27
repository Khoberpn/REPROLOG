<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Audit Trail — Append-Only Cryptographic Ledger',
    'breadcrumb' => 'Audit Trail',
]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <span>Audit Trail</span>
        </h1>
        <p class="page-subtitle">Chronological stream of cryptographic ledger events, previous hash links, and canonical payloads.</p>
    </div>
    <div>
        <span class="badge" style="background: #E2E8F0; color: #1E293B; font-size: 12px; padding: 6px 12px;">
            Total Ledger Blocks: <?= (int)$totalEvents ?>
        </span>
    </div>
</div>

<!-- Filters Bar -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 14px 18px;">
        <form method="GET" action="<?= url('/audit') ?>" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
            <div style="flex: 1; min-width: 180px;">
                <label class="form-label" style="margin-bottom: 4px;">Filter by Event Type</label>
                <select name="type" class="form-control">
                    <option value="all" <?= $selectedType === 'all' ? 'selected' : '' ?>>All Event Types</option>
                    <option value="EXPERIMENT_CREATED" <?= $selectedType === 'EXPERIMENT_CREATED' ? 'selected' : '' ?>>EXPERIMENT_CREATED</option>
                    <option value="EXPERIMENT_UPDATED" <?= $selectedType === 'EXPERIMENT_UPDATED' ? 'selected' : '' ?>>EXPERIMENT_UPDATED</option>
                    <option value="EXPERIMENT_STATUS_CHANGED" <?= $selectedType === 'EXPERIMENT_STATUS_CHANGED' ? 'selected' : '' ?>>EXPERIMENT_STATUS_CHANGED</option>
                    <option value="EXPERIMENT_ARCHIVED" <?= $selectedType === 'EXPERIMENT_ARCHIVED' ? 'selected' : '' ?>>EXPERIMENT_ARCHIVED</option>
                </select>
            </div>

            <div style="flex: 1.5; min-width: 220px;">
                <label class="form-label" style="margin-bottom: 4px;">Filter by Experiment</label>
                <select name="experiment_id" class="form-control">
                    <option value="">All Experiments</option>
                    <?php foreach ($experiments as $exp): ?>
                        <option value="<?= (int)$exp['id'] ?>" <?= $selectedExperimentId === (int)$exp['id'] ? 'selected' : '' ?>>
                            <?= e($exp['uuid']) ?> — <?= e($exp['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; gap: 6px;">
                <button type="submit" class="btn btn-secondary" style="height: 38px;">Filter</button>
                <?php if ($selectedType !== 'all' || $selectedExperimentId !== null): ?>
                    <a href="<?= url('/audit') ?>" class="btn btn-secondary" style="height: 38px;">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Ledger Events Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            <span>Chronological Event Ledger (<?= (int)$totalEvents ?> total events)</span>
        </span>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php if (empty($events)): ?>
            <div class="empty-state">
                <div class="empty-state-title">No Ledger Events Recorded</div>
                <p class="empty-state-text">No integrity blocks match your filter criteria.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Seq #</th>
                            <th>Event Type</th>
                            <th>Related Experiment</th>
                            <th>Previous Event Hash</th>
                            <th>Current Event Hash</th>
                            <th>Timestamp</th>
                            <th style="text-align: right;">Payload</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $ev): ?>
                            <tr>
                                <td class="mono" style="font-weight: 700; color: var(--accent-blue);">
                                    #<?= (int)$ev['sequence_number'] ?>
                                </td>
                                <td>
                                    <span class="badge" style="background: #F1F5F9; color: #1E293B; font-family: var(--font-mono);">
                                        <?= e($ev['event_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($ev['related_experiment_id']): ?>
                                        <a href="<?= url('/experiments/' . $ev['related_experiment_id']) ?>" class="uuid-tag">
                                            <?= e($ev['related_experiment_uuid'] ?? ('EXP #' . $ev['related_experiment_id'])) ?>
                                        </a>
                                        <?php if (!empty($ev['experiment_title'])): ?>
                                            <div style="font-size: 11.5px; color: var(--text-secondary); margin-top: 2px;">
                                                <?= e($ev['experiment_title']) ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted);">System / Genesis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="hash-badge" title="<?= e($ev['previous_event_hash']) ?>">
                                        <?= truncate_hash($ev['previous_event_hash'], 6, 6) ?>
                                        <button type="button" class="copy-btn" data-copy="<?= e($ev['previous_event_hash']) ?>" title="Copy Previous Hash">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                            </svg>
                                        </button>
                                    </span>
                                </td>
                                <td>
                                    <span class="hash-badge" style="background: #EBF2F8; color: var(--accent-blue); border-color: #D1E1EF;" title="<?= e($ev['current_event_hash']) ?>">
                                        <?= truncate_hash($ev['current_event_hash'], 6, 6) ?>
                                        <button type="button" class="copy-btn" data-copy="<?= e($ev['current_event_hash']) ?>" title="Copy Current Hash">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                            </svg>
                                        </button>
                                    </span>
                                </td>
                                <td class="mono" style="font-size: 11.5px; color: var(--text-secondary);">
                                    <?= format_date($ev['event_timestamp']) ?>
                                </td>
                                <td style="text-align: right;">
                                    <button type="button" class="btn btn-secondary btn-sm" style="padding: 2px 8px; font-size: 11px;" data-inspect-event="<?= (int)$ev['id'] ?>">
                                        Inspect
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-secondary);">
                        Page <?= $currentPage ?> of <?= $totalPages ?> (<?= $totalEvents ?> total events)
                    </span>
                    <div style="display: flex; gap: 6px;">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= url('/audit?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))) ?>" class="btn btn-secondary btn-sm">&larr; Previous</a>
                        <?php endif; ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('/audit?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))) ?>" class="btn btn-secondary btn-sm">Next &rarr;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
