<?php
declare(strict_types=1);

namespace Reprolog\Controllers;

use Reprolog\Core\Request;
use Reprolog\Core\Response;
use Reprolog\Models\Experiment;
use Reprolog\Services\ExportService;

/**
 * Experiment Export Controller
 */
class ExportController
{
    public function exportJson(Request $request, array $params): Response
    {
        $id = (int)($params['id'] ?? 0);
        $exp = Experiment::findById($id);

        if (!$exp) {
            flash('danger', 'Experiment not found.');
            redirect('/experiments');
        }

        $json = ExportService::exportExperimentJson($id);
        $filename = "reprolog-{$exp['uuid']}-export-" . gmdate('YmdHis') . '.json';

        return (new Response())->download($json, $filename, 'application/json');
    }

    public function exportCsv(Request $request, array $params): Response
    {
        $id = (int)($params['id'] ?? 0);
        $exp = Experiment::findById($id);

        if (!$exp) {
            flash('danger', 'Experiment not found.');
            redirect('/experiments');
        }

        $csv = ExportService::exportExperimentCsv($id);
        $filename = "reprolog-{$exp['uuid']}-tabular-" . gmdate('YmdHis') . '.csv';

        return (new Response())->download($csv, $filename, 'text/csv');
    }

    public function exportCatalogCsv(Request $request): Response
    {
        $status = $request->query('status');
        $domain = $request->query('domain');

        $filters = [];
        if ($status && $status !== 'all') {
            $filters['status'] = $status;
        }
        if ($domain && $domain !== 'all') {
            $filters['domain'] = $domain;
        }

        $csv = ExportService::exportCatalogCsv($filters);
        $filename = 'reprolog-experiments-catalog-' . gmdate('YmdHis') . '.csv';

        return (new Response())->download($csv, $filename, 'text/csv');
    }
}
