<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Page Not Found — REPROLOG',
    'breadcrumb' => '404 Not Found',
]);
?>

<div class="empty-state" style="padding: 60px 20px;">
    <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="8" x2="12" y2="12"></line>
        <line x1="12" y1="16" x2="12.01" y2="16"></line>
    </svg>
    <div class="empty-state-title" style="font-size: 20px;">404 — Resource Not Found</div>
    <p class="empty-state-text">
        The requested scientific record or ledger endpoint <code><?= e($path ?? '') ?></code> does not exist in this REPROLOG instance.
    </p>
    <a href="<?= url('/') ?>" class="btn btn-primary btn-sm">Return to Command Center</a>
</div>
