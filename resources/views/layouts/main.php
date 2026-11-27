<?php
declare(strict_types=1);

use Reprolog\Models\IntegrityEvent;
use Reprolog\Models\VerificationRun;

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$latestRun = VerificationRun::latest('global');
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'REPROLOG — Reproducible Experiment & Computation Ledger') ?></title>
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/components.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
<body>
    <div class="sidebar-overlay"></div>
    <div class="app-container">
        <!-- Persistent Scientific Navigation Sidebar -->
        <aside class="app-sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon-box">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v8"></path>
                        <path d="m4.93 10.93 1.41 1.41"></path>
                        <path d="M2 18h2"></path>
                        <path d="M20 18h2"></path>
                        <path d="m19.07 10.93-1.41 1.41"></path>
                        <path d="M22 22H2"></path>
                        <path d="m8 22 4-10 4 10"></path>
                    </svg>
                </div>
                <div class="brand-info">
                    <span class="brand-name">REPROLOG</span>
                    <span class="brand-tag">Scientific Ledger</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section-title">Core Operations</div>
                
                <a href="<?= url('/') ?>" class="nav-item <?= $currentPath === '/' ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    <span>Command Center</span>
                </a>

                <a href="<?= url('/experiments') ?>" class="nav-item <?= str_starts_with($currentPath, '/experiments') ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
                        <path d="M6 6h10"></path>
                        <path d="M6 10h10"></path>
                    </svg>
                    <span>Experiment Registry</span>
                </a>

                <div class="nav-section-title">Integrity & Audit</div>

                <a href="<?= url('/integrity') ?>" class="nav-item <?= str_starts_with($currentPath, '/integrity') ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Verification Center</span>
                </a>

                <a href="<?= url('/audit') ?>" class="nav-item <?= str_starts_with($currentPath, '/audit') ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Audit Trail</span>
                </a>

                <div class="nav-section-title">Reference</div>

                <a href="<?= url('/docs') ?>" class="nav-item <?= str_starts_with($currentPath, '/docs') ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>Documentation</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="ledger-status-pill">
                    <?php if ($latestRun && $latestRun['status'] === 'VERIFIED'): ?>
                        <span class="status-dot active"></span>
                        <span>Chain: Verified</span>
                    <?php elseif ($latestRun && $latestRun['status'] === 'VERIFICATION FAILED'): ?>
                        <span class="status-dot failed"></span>
                        <span>Chain: Compromised</span>
                    <?php else: ?>
                        <span class="status-dot"></span>
                        <span>Chain: Unchecked</span>
                    <?php endif; ?>
                </div>
                <div>Engine: SHA-256 Ledger v1.0</div>
            </div>
        </aside>

        <!-- Main Body -->
        <div class="app-main">
            <!-- Header -->
            <header class="app-header">
                <div class="header-left">
                    <button type="button" class="mobile-nav-toggle" aria-label="Toggle navigation">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div class="breadcrumb-trail">
                        <span>REPROLOG</span>
                        <span class="divider">/</span>
                        <span class="current"><?= e($breadcrumb ?? 'Scientific Ledger') ?></span>
                    </div>
                </div>

                <div class="header-actions">
                    <a href="<?= url('/experiments/create') ?>" class="btn btn-primary btn-sm">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>New Experiment</span>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <main class="app-body">
                <!-- Flash Alerts -->
                <?php foreach ($flashes as $flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <?php if ($flash['type'] === 'success'): ?>
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            <?php elseif ($flash['type'] === 'danger'): ?>
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            <?php else: ?>
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            <?php endif; ?>
                        </svg>
                        <div><?= e($flash['message']) ?></div>
                    </div>
                <?php endforeach; ?>

                <?= $content ?>
            </main>
        </div>
    </div>

    <!-- Reusable Canonical Payload Inspector Modal -->
    <div id="payload-inspector-modal" class="modal-backdrop">
        <div class="modal-window">
            <div class="modal-header">
                <span class="modal-title" id="inspector-modal-title">Canonical Ledger Payload</span>
                <button type="button" class="modal-close" onclick="closeModal('payload-inspector-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 10px; font-size: 12px; color: var(--text-secondary);">
                    Deterministic canonical representation used to compute the event's SHA-256 cryptographic hash:
                </div>
                <pre id="payload-code-block" class="code-inspector"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal('payload-inspector-modal')">Close</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= asset('js/app.js') ?>"></script>
    <script src="<?= asset('js/experiments.js') ?>"></script>
    <script src="<?= asset('js/integrity.js') ?>"></script>
</body>
</html>
