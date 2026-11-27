<?php
declare(strict_types=1);

$this->layout('layouts/main', [
    'title' => 'Experiment Registry — REPROLOG',
    'breadcrumb' => 'Experiment Registry',
]);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <span>Experiment Registry</span>
        </h1>
        <p class="page-subtitle">Catalog of documented scientific workflows, methodologies, datasets, and verifiable records.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?= url('/export/catalog/csv') ?>" class="btn btn-secondary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span>Export Catalog (CSV)</span>
        </a>
        <a href="<?= url('/experiments/create') ?>" class="btn btn-primary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Register Experiment</span>
        </a>
    </div>
</div>

<!-- Search & Filtering Bar -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 14px 18px;">
        <form method="GET" action="<?= url('/experiments') ?>" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
            <div style="flex: 2; min-width: 220px;">
                <label class="form-label" style="margin-bottom: 4px;">Search Keyword</label>
                <input type="text" name="search" class="form-control" placeholder="Search by title, UUID, algorithm, or summary..." value="<?= e($search) ?>">
            </div>

            <div style="flex: 1; min-width: 140px;">
                <label class="form-label" style="margin-bottom: 4px;">Status</label>
                <select name="status" class="form-control">
                    <option value="all" <?= $selectedStatus === 'all' ? 'selected' : '' ?>>All Statuses (<?= (int)$statusCounts['total'] ?>)</option>
                    <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>>Draft (<?= (int)$statusCounts['draft'] ?>)</option>
                    <option value="in_progress" <?= $selectedStatus === 'in_progress' ? 'selected' : '' ?>>In Progress (<?= (int)$statusCounts['in_progress'] ?>)</option>
                    <option value="completed" <?= $selectedStatus === 'completed' ? 'selected' : '' ?>>Completed (<?= (int)$statusCounts['completed'] ?>)</option>
                    <option value="archived" <?= $selectedStatus === 'archived' ? 'selected' : '' ?>>Archived (<?= (int)$statusCounts['archived'] ?>)</option>
                </select>
            </div>

            <div style="flex: 1.5; min-width: 180px;">
                <label class="form-label" style="margin-bottom: 4px;">Scientific Domain</label>
                <select name="domain" class="form-control">
                    <option value="all">All Scientific Domains</option>
                    <?php foreach ($domains as $d): ?>
                        <option value="<?= e($d) ?>" <?= $selectedDomain === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="flex: 1; min-width: 120px;">
                <label class="form-label" style="margin-bottom: 4px;">Sort By</label>
                <select name="sort" class="form-control">
                    <option value="updated_at" <?= $sortBy === 'updated_at' ? 'selected' : '' ?>>Last Modified</option>
                    <option value="created_at" <?= $sortBy === 'created_at' ? 'selected' : '' ?>>Creation Date</option>
                    <option value="title" <?= $sortBy === 'title' ? 'selected' : '' ?>>Title (A-Z)</option>
                    <option value="version" <?= $sortBy === 'version' ? 'selected' : '' ?>>Version</option>
                </select>
            </div>

            <div style="display: flex; gap: 6px;">
                <button type="submit" class="btn btn-secondary" style="height: 38px;">Filter</button>
                <?php if ($search !== '' || $selectedStatus !== 'all' || $selectedDomain !== 'all'): ?>
                    <a href="<?= url('/experiments') ?>" class="btn btn-secondary" style="height: 38px;" title="Reset filters">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Experiments Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path>
            </svg>
            <span>Registered Experiments (<?= (int)$totalCount ?> total records)</span>
        </span>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php if (empty($experiments)): ?>
            <div class="empty-state">
                <svg class="empty-state-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <div class="empty-state-title">No Experiments Match Criteria</div>
                <p class="empty-state-text">No experiment records matched your selected search query or filters. Clear the filters or register a new research experiment.</p>
                <a href="<?= url('/experiments/create') ?>" class="btn btn-primary btn-sm">Register Experiment</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>UUID</th>
                            <th>Experiment Title</th>
                            <th>Domain & Algorithm</th>
                            <th>Status</th>
                            <th>Version</th>
                            <th>Dataset</th>
                            <th>Last Modified</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($experiments as $exp): ?>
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
                                    <?php if ($exp['short_description']): ?>
                                        <div style="font-size: 11.5px; color: var(--text-secondary); max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px;">
                                            <?= e($exp['short_description']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 500;"><?= e($exp['domain']) ?></div>
                                    <div style="font-size: 11px; color: var(--text-secondary); font-family: var(--font-mono); margin-top: 1px;">
                                        <?= e($exp['method_algorithm'] ?: 'Method unspecified') ?>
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
                                <td style="font-size: 12px;">
                                    <?php if ($exp['dataset_name']): ?>
                                        <span><?= e($exp['dataset_name']) ?></span>
                                        <?php if ($exp['dataset_version']): ?>
                                            <span style="color: var(--text-muted); font-size: 11px;">v<?= e($exp['dataset_version']) ?></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted);">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="mono" style="font-size: 11.5px; color: var(--text-secondary);">
                                    <?= format_date($exp['updated_at']) ?>
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="<?= url('/experiments/' . $exp['id']) ?>" class="btn btn-secondary btn-sm" title="View Detail & Provenance">View</a>
                                    <a href="<?= url('/experiments/' . $exp['id'] . '/edit') ?>" class="btn btn-secondary btn-sm" title="Edit Experiment">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <?php if ($totalPages > 1): ?>
                <div class="card-footer">
                    <span style="font-size: 12px; color: var(--text-secondary);">
                        Showing page <?= $currentPage ?> of <?= $totalPages ?> (<?= $totalCount ?> total records)
                    </span>
                    <div style="display: flex; gap: 6px;">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= url('/experiments?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))) ?>" class="btn btn-secondary btn-sm">&larr; Previous</a>
                        <?php endif; ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('/experiments?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))) ?>" class="btn btn-secondary btn-sm">Next &rarr;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
