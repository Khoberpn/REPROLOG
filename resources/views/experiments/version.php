<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => "Historical Snapshot v{$versionData['version']} — {$exp['uuid']}",
    'breadcrumb' => "{$exp['uuid']} (v{$versionData['version']})",
]);
?>

<div class="page-header">
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <span class="uuid-tag"><?= e($exp['uuid']) ?></span>
            <span class="badge badge-version">Historical Snapshot: Version <?= (int)$versionData['version'] ?></span>
            <span style="font-size: 12px; color: var(--text-muted);">Preserved <?= format_date($versionData['created_at']) ?></span>
        </div>
        <h1 class="page-title">
            <span><?= e($snapshot['title'] ?? $exp['title']) ?></span>
        </h1>
        <p class="page-subtitle">Change Summary: <strong><?= e($versionData['change_summary'] ?: 'Initial snapshot') ?></strong></p>
    </div>
    <div>
        <a href="<?= url('/experiments/' . $exp['id']) ?>" class="btn btn-secondary btn-sm">&larr; Back to Current (v<?= (int)$exp['version'] ?>)</a>
    </div>
</div>

<div class="limitation-box" style="background-color: #FEF3C7; border-color: #FCD34D; color: #92400E;">
    <strong>Read-Only Historical Record:</strong> You are viewing an immutable snapshot of this experiment as it existed at version <?= (int)$versionData['version'] ?>. The current version in the registry is v<?= (int)$exp['version'] ?>.
</div>

<div class="detail-grid">
    <div>
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">Research Context at v<?= (int)$versionData['version'] ?></span>
            </div>
            <div class="section-body">
                <div class="property-list">
                    <div class="property-label">Domain:</div>
                    <div class="property-value"><?= e($snapshot['domain'] ?? '') ?></div>
                    <div class="property-label">Status:</div>
                    <div class="property-value"><span class="badge badge-<?= e($snapshot['status'] ?? 'draft') ?>"><?= e($snapshot['status'] ?? '') ?></span></div>
                    <div class="property-label">Objective:</div>
                    <div class="property-value"><?= e($snapshot['research_objective'] ?? '—') ?></div>
                    <div class="property-label">Hypothesis:</div>
                    <div class="property-value"><?= e($snapshot['hypothesis'] ?? '—') ?></div>
                    <div class="property-label">Algorithm:</div>
                    <div class="property-value"><?= e($snapshot['method_algorithm'] ?? '—') ?></div>
                </div>
            </div>
        </div>

        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">Canonical Snapshot Payload</span>
            </div>
            <div class="section-body">
                <pre class="code-inspector"><?= json_pretty($snapshot) ?></pre>
            </div>
        </div>
    </div>

    <div>
        <div class="detail-section">
            <div class="section-header">
                <span class="section-title">Version Metadata</span>
            </div>
            <div class="section-body">
                <div class="property-list">
                    <div class="property-label">Version:</div>
                    <div class="property-value mono">v<?= (int)$versionData['version'] ?></div>
                    <div class="property-label">Recorded At:</div>
                    <div class="property-value mono"><?= format_date($versionData['created_at']) ?></div>
                    <div class="property-label">Summary:</div>
                    <div class="property-value"><?= e($versionData['change_summary'] ?: 'Initial snapshot') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
