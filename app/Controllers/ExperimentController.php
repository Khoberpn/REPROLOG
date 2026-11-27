<?php
declare(strict_types=1);

namespace Reprolog\Controllers;

use Reprolog\Core\Request;
use Reprolog\Core\Response;
use Reprolog\Core\View;
use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Models\VerificationRun;
use Reprolog\Services\ExperimentService;
use Reprolog\Services\IntegrityService;

/**
 * Experiment Registry Controller
 */
class ExperimentController
{
    public function index(Request $request): string
    {
        $search = trim((string)$request->query('search', ''));
        $status = trim((string)$request->query('status', 'all'));
        $domain = trim((string)$request->query('domain', 'all'));
        $sortBy = trim((string)$request->query('sort', 'updated_at'));
        $sortDir = trim((string)$request->query('dir', 'desc'));
        $page = max(1, (int)$request->query('page', 1));
        $perPage = app_config('pagination.default_per_page', 15);
        $offset = ($page - 1) * $perPage;

        $filters = [
            'search' => $search,
            'status' => $status,
            'domain' => $domain,
            'limit' => $perPage,
            'offset' => $offset,
        ];

        $experiments = Experiment::all($filters, $sortBy, $sortDir);
        $totalCount = Experiment::count($filters);
        $totalPages = max(1, (int)ceil($totalCount / $perPage));

        $statusCounts = Experiment::countByStatus();

        return View::render('experiments/index', [
            'title' => 'Experiment Registry — REPROLOG',
            'experiments' => $experiments,
            'totalCount' => $totalCount,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'search' => $search,
            'selectedStatus' => $status,
            'selectedDomain' => $domain,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'statusCounts' => $statusCounts,
            'domains' => app_config('domains', []),
            'statuses' => app_config('statuses', []),
        ]);
    }

    public function create(Request $request): string
    {
        return View::render('experiments/create', [
            'title' => 'Register New Experiment — REPROLOG',
            'domains' => app_config('domains', []),
            'statuses' => app_config('statuses', []),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(Request $request): mixed
    {
        $data = $request->all();

        // Handle structured parameters matrix if sent as individual arrays
        if (isset($data['param_names']) && is_array($data['param_names'])) {
            $params = [];
            foreach ($data['param_names'] as $i => $name) {
                $name = trim($name);
                if ($name !== '') {
                    $params[] = [
                        'name' => $name,
                        'value' => $data['param_values'][$i] ?? '',
                        'type' => $data['param_types'][$i] ?? 'string',
                        'unit' => $data['param_units'][$i] ?? '',
                        'description' => $data['param_descriptions'][$i] ?? '',
                    ];
                }
            }
            $data['parameters'] = IntegrityService::canonicalJson($params);
        }

        // Handle numerical observations if sent as key-value pairs
        if (isset($data['metric_names']) && is_array($data['metric_names'])) {
            $metrics = [];
            foreach ($data['metric_names'] as $i => $metric) {
                $metric = trim($metric);
                if ($metric !== '') {
                    $metrics[] = [
                        'metric' => $metric,
                        'value' => $data['metric_values'][$i] ?? '',
                        'baseline' => $data['metric_baselines'][$i] ?? '',
                        'unit' => $data['metric_units'][$i] ?? '',
                        'notes' => $data['metric_notes'][$i] ?? '',
                    ];
                }
            }
            $data['numerical_observations'] = IntegrityService::canonicalJson($metrics);
        }

        // Handle structured computational config
        if (isset($data['config_keys']) && is_array($data['config_keys'])) {
            $config = [];
            foreach ($data['config_keys'] as $i => $key) {
                $key = trim($key);
                if ($key !== '') {
                    $config[$key] = $data['config_vals'][$i] ?? '';
                }
            }
            if (!empty($config)) {
                $data['computational_config'] = IntegrityService::canonicalJson($config);
            }
        }

        $result = ExperimentService::createExperiment($data);

        if (!$result['success']) {
            if ($request->isAjax()) {
                return (new Response())->json(['success' => false, 'errors' => $result['errors']], 422);
            }

            flash('danger', 'Please correct the validation errors below.');
            return View::render('experiments/create', [
                'title' => 'Register New Experiment — REPROLOG',
                'domains' => app_config('domains', []),
                'statuses' => app_config('statuses', []),
                'errors' => $result['errors'],
                'old' => $data,
            ]);
        }

        flash('success', "Experiment {$result['uuid']} successfully registered and anchored to the integrity ledger.");

        if ($request->isAjax()) {
            return (new Response())->json([
                'success' => true,
                'redirect' => url('/experiments/' . $result['id']),
            ]);
        }

        redirect('/experiments/' . $result['id']);
    }

    public function show(Request $request, array $params): string
    {
        $id = (int)($params['id'] ?? 0);
        $experimentData = ExperimentService::getExperimentWithHistory($id);

        if (!$experimentData) {
            flash('danger', 'Experiment not found.');
            redirect('/experiments');
        }

        $exp = $experimentData['experiment'];
        $versions = $experimentData['versions'];
        $integrityEvents = $experimentData['integrity_events'];
        $latestVerification = $experimentData['latest_verification'];

        return View::render('experiments/show', [
            'title' => e($exp['title']) . ' (' . $exp['uuid'] . ') — REPROLOG',
            'exp' => $exp,
            'versions' => $versions,
            'integrityEvents' => $integrityEvents,
            'latestVerification' => $latestVerification,
            'statuses' => app_config('statuses', []),
        ]);
    }

    public function edit(Request $request, array $params): string
    {
        $id = (int)($params['id'] ?? 0);
        $exp = Experiment::findById($id);

        if (!$exp) {
            flash('danger', 'Experiment not found.');
            redirect('/experiments');
        }

        return View::render('experiments/edit', [
            'title' => 'Edit ' . $exp['uuid'] . ' — REPROLOG',
            'exp' => $exp,
            'domains' => app_config('domains', []),
            'statuses' => app_config('statuses', []),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function update(Request $request, array $params): mixed
    {
        $id = (int)($params['id'] ?? 0);
        $data = $request->all();
        $changeSummary = trim((string)($data['change_summary'] ?? ''));

        // Handle structured parameters matrix
        if (isset($data['param_names']) && is_array($data['param_names'])) {
            $paramsList = [];
            foreach ($data['param_names'] as $i => $name) {
                $name = trim($name);
                if ($name !== '') {
                    $paramsList[] = [
                        'name' => $name,
                        'value' => $data['param_values'][$i] ?? '',
                        'type' => $data['param_types'][$i] ?? 'string',
                        'unit' => $data['param_units'][$i] ?? '',
                        'description' => $data['param_descriptions'][$i] ?? '',
                    ];
                }
            }
            $data['parameters'] = IntegrityService::canonicalJson($paramsList);
        }

        // Handle numerical observations
        if (isset($data['metric_names']) && is_array($data['metric_names'])) {
            $metrics = [];
            foreach ($data['metric_names'] as $i => $metric) {
                $metric = trim($metric);
                if ($metric !== '') {
                    $metrics[] = [
                        'metric' => $metric,
                        'value' => $data['metric_values'][$i] ?? '',
                        'baseline' => $data['metric_baselines'][$i] ?? '',
                        'unit' => $data['metric_units'][$i] ?? '',
                        'notes' => $data['metric_notes'][$i] ?? '',
                    ];
                }
            }
            $data['numerical_observations'] = IntegrityService::canonicalJson($metrics);
        }

        // Handle structured computational config
        if (isset($data['config_keys']) && is_array($data['config_keys'])) {
            $config = [];
            foreach ($data['config_keys'] as $i => $key) {
                $key = trim($key);
                if ($key !== '') {
                    $config[$key] = $data['config_vals'][$i] ?? '';
                }
            }
            if (!empty($config)) {
                $data['computational_config'] = IntegrityService::canonicalJson($config);
            }
        }

        $result = ExperimentService::updateExperiment($id, $data, $changeSummary);

        if (!$result['success']) {
            if ($request->isAjax()) {
                return (new Response())->json(['success' => false, 'errors' => $result['errors']], 422);
            }

            flash('danger', 'Please correct the validation errors below.');
            $exp = Experiment::findById($id);
            return View::render('experiments/edit', [
                'title' => 'Edit ' . $exp['uuid'] . ' — REPROLOG',
                'exp' => $exp,
                'domains' => app_config('domains', []),
                'statuses' => app_config('statuses', []),
                'errors' => $result['errors'],
                'old' => $data,
            ]);
        }

        flash('success', "Experiment updated to version {$result['version']} and new hash block appended.");

        if ($request->isAjax()) {
            return (new Response())->json([
                'success' => true,
                'redirect' => url('/experiments/' . $id),
            ]);
        }

        redirect('/experiments/' . $id);
    }

    public function updateStatus(Request $request, array $params): mixed
    {
        $id = (int)($params['id'] ?? 0);
        $status = trim((string)$request->input('status', ''));
        $reason = trim((string)$request->input('reason', ''));

        $result = ExperimentService::updateStatus($id, $status, $reason);

        if (!$result['success']) {
            if ($request->isAjax()) {
                return (new Response())->json(['success' => false, 'error' => $result['error']], 400);
            }
            flash('danger', $result['error']);
        } else {
            if ($request->isAjax()) {
                return (new Response())->json(['success' => true, 'status' => $status]);
            }
            flash('success', "Status updated to {$status}.");
        }

        redirect('/experiments/' . $id);
    }

    public function archive(Request $request, array $params): mixed
    {
        $id = (int)($params['id'] ?? 0);
        $reason = trim((string)$request->input('reason', 'Experiment archived by researcher'));

        $result = ExperimentService::updateStatus($id, 'archived', $reason);

        if ($result['success']) {
            flash('success', 'Experiment has been moved to the scientific archive.');
        } else {
            flash('danger', 'Failed to archive experiment: ' . ($result['error'] ?? 'Unknown error'));
        }

        redirect('/experiments/' . $id);
    }

    public function version(Request $request, array $params): string
    {
        $id = (int)($params['id'] ?? 0);
        $ver = (int)($params['version'] ?? 1);

        $exp = Experiment::findById($id);
        $versionData = Experiment::getVersion($id, $ver);

        if (!$exp || !$versionData) {
            flash('danger', 'Historical version not found.');
            redirect('/experiments/' . $id);
        }

        return View::render('experiments/version', [
            'title' => "Version {$ver} Snapshot — {$exp['uuid']}",
            'exp' => $exp,
            'versionData' => $versionData,
            'snapshot' => $versionData['snapshot_data'],
        ]);
    }
}
