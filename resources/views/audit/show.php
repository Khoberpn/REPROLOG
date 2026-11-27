<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => "Ledger Block #{$event['sequence_number']} — REPROLOG",
    'breadcrumb' => "Event #{$event['sequence_number']}",
]);
?>

<div class="page-header">
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <span class="badge" style="background: #172433; color: #FFFFFF; font-family: var(--font-mono); font-size: 13px;">
                SEQUENCE #<?= (int)$event['sequence_number'] ?>
            </span>
            <span class="badge" style="background: #EBF2F8; color: #2D5276; font-family: var(--font-mono);">
                <?= e($event['event_type']) ?>
            </span>
        </div>
        <h1 class="page-title">
            <span>Cryptographic Event Block #<?= (int)$event['sequence_number'] ?></span>
        </h1>
        <p class="page-subtitle">Recorded on <?= format_date($event['event_timestamp']) ?></p>
    </div>
    <div>
        <a href="<?= url('/audit') ?>" class="btn btn-secondary btn-sm">&larr; Back to Audit Trail</a>
    </div>
</div>

<div class="detail-grid">
    <div>
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">Canonical JSON Event Payload</span>
            </div>
            <div class="section-body">
                <pre class="code-inspector"><?= json_pretty($event['payload_data']) ?></pre>
            </div>
        </div>
    </div>

    <div>
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">Cryptographic Hash Linkages</span>
            </div>
            <div class="section-body">
                <div class="property-list">
                    <div class="property-label">Sequence ID:</div>
                    <div class="property-value mono">#<?= (int)$event['sequence_number'] ?></div>

                    <div class="property-label">Event Type:</div>
                    <div class="property-value mono"><?= e($event['event_type']) ?></div>

                    <div class="property-label">Related Target:</div>
                    <div class="property-value">
                        <?php if ($event['related_experiment_id']): ?>
                            <a href="<?= url('/experiments/' . $event['related_experiment_id']) ?>" class="uuid-tag">
                                <?= e($event['related_experiment_uuid'] ?: ('EXP #' . $event['related_experiment_id'])) ?>
                            </a>
                        <?php else: ?>
                            System Root
                        <?php endif; ?>
                    </div>

                    <div class="property-label">Timestamp:</div>
                    <div class="property-value mono"><?= format_date($event['event_timestamp']) ?></div>
                </div>

                <div style="margin-top: 16px; border-top: 1px solid var(--border-subtle); padding-top: 12px;">
                    <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--text-secondary); margin-bottom: 4px;">Previous Event Hash</div>
                    <div class="hash-badge" style="word-break: break-all; width: 100%;" title="<?= e($event['previous_event_hash']) ?>">
                        <?= e($event['previous_event_hash']) ?>
                    </div>

                    <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: var(--text-secondary); margin-top: 12px; margin-bottom: 4px;">Current Event Hash</div>
                    <div class="hash-badge" style="word-break: break-all; width: 100%; background: #EBF2F8; color: var(--accent-blue);" title="<?= e($event['current_event_hash']) ?>">
                        <?= e($event['current_event_hash']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
