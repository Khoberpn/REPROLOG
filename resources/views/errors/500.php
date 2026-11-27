<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'System Processing Error — REPROLOG',
    'breadcrumb' => '500 Error',
]);
?>

<div class="empty-state" style="padding: 60px 20px;">
    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--state-danger);">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="8" x2="12" y2="12"></line>
        <line x1="12" y1="16" x2="12.01" y2="16"></line>
    </svg>
    <div class="empty-state-title" style="font-size: 20px; color: var(--state-danger);">500 — Processing Error</div>
    <p class="empty-state-text">
        <?= e($message ?? 'An internal scientific ledger error occurred.') ?>
    </p>

    <?php if (!empty($trace)): ?>
        <div style="max-width: 800px; margin: 20px auto; text-align: left;">
            <pre class="code-inspector"><?= e($trace) ?></pre>
        </div>
    <?php endif; ?>

    <a href="<?= url('/') ?>" class="btn btn-secondary btn-sm">Return to Command Center</a>
</div>
