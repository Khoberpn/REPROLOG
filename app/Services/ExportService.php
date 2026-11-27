<?php
declare(strict_types=1);

namespace Reprolog\Services;

use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;
use RuntimeException;

/**
 * Scientific data export service generating structured JSON archives
 * and RFC 4180-compliant CSV datasets.
 */
class ExportService
{
    /**
     * Generates a comprehensive, verifiable JSON export for an experiment.
     */
    public static function exportExperimentJson(int $experimentId): string
    {
        $exp = Experiment::findById($experimentId);
        if (!$exp) {
            throw new RuntimeException("Experiment #{$experimentId} not found for export.");
        }

        $versions = Experiment::getVersions($experimentId);
        $events = IntegrityEvent::getExperimentEvents($experimentId);

        $payload = [
            '$schema' => 'https://reprolog.scientific-standards.org/schemas/v1/experiment-ledger.json',
            'reprolog_metadata' => [
                'generator' => 'REPROLOG - Reproducible Experiment & Computation Ledger',
                'version' => app_config('version', '1.0.0'),
                'exported_at' => gmdate('c'),
                'export_format' => 'JSON-Archive-v1',
            ],
            'experiment' => [
                'identity' => [
                    'id' => $exp['id'],
                    'uuid' => $exp['uuid'],
                    'title' => $exp['title'],
                    'slug' => $exp['slug'],
                    'domain' => $exp['domain'],
                    'status' => $exp['status'],
                    'version' => $exp['version'],
                    'created_at' => $exp['created_at'],
                    'updated_at' => $exp['updated_at'],
                ],
                'research_context' => [
                    'short_description' => $exp['short_description'],
                    'research_objective' => $exp['research_objective'],
                    'hypothesis' => $exp['hypothesis'],
                ],
                'dataset_provenance' => [
                    'name' => $exp['dataset_name'],
                    'version' => $exp['dataset_version'],
                    'source_url' => $exp['dataset_source_url'],
                    'description' => $exp['dataset_description'],
                    'file_path' => $exp['dataset_file_path'],
                ],
                'methodology' => [
                    'method_algorithm' => $exp['method_algorithm'],
                    'method_version' => $exp['method_version'],
                    'experimental_procedure' => $exp['experimental_procedure'],
                    'scientific_assumptions' => $exp['scientific_assumptions'],
                    'important_limitations' => $exp['important_limitations'],
                ],
                'computational_configuration' => [
                    'programming_language' => $exp['prog_language'],
                    'runtime_version' => $exp['runtime_version'],
                    'os_environment' => $exp['os_environment'],
                    'software_dependencies' => $exp['software_dependencies'],
                    'hardware_info' => $exp['hardware_info'],
                    'structured_config' => $exp['computational_config_parsed'],
                ],
                'parameters' => $exp['parameters_parsed'],
                'results_and_observations' => [
                    'summary' => $exp['result_summary'],
                    'numerical_observations' => $exp['numerical_observations_parsed'],
                    'interpretation' => $exp['interpretation'],
                    'limitations' => $exp['results_limitations'],
                    'research_notes' => $exp['research_notes'],
                ],
            ],
            'version_history' => array_map(function ($v) {
                return [
                    'version' => $v['version'],
                    'change_summary' => $v['change_summary'],
                    'created_at' => $v['created_at'],
                    'snapshot' => $v['snapshot_data'],
                ];
            }, $versions),
            'integrity_ledger' => array_map(function ($ev) {
                return [
                    'sequence_number' => $ev['sequence_number'],
                    'event_type' => $ev['event_type'],
                    'previous_event_hash' => $ev['previous_event_hash'],
                    'current_event_hash' => $ev['current_event_hash'],
                    'event_timestamp' => $ev['event_timestamp'],
                    'payload' => json_decode($ev['event_payload'], true) ?: $ev['event_payload'],
                ];
            }, $events),
        ];

        return json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}';
    }

    /**
     * Generates an RFC 4180-compliant CSV representation of an experiment.
     */
    public static function exportExperimentCsv(int $experimentId): string
    {
        $exp = Experiment::findById($experimentId);
        if (!$exp) {
            throw new RuntimeException("Experiment #{$experimentId} not found for export.");
        }

        $events = IntegrityEvent::getExperimentEvents($experimentId);
        $latestHash = !empty($events) ? end($events)['current_event_hash'] : 'N/A';

        $output = fopen('php://temp', 'r+');

        // Header
        fputcsv($output, [
            'Experiment ID',
            'UUID',
            'Title',
            'Domain',
            'Status',
            'Version',
            'Hypothesis',
            'Dataset Name',
            'Dataset Version',
            'Method/Algorithm',
            'Language & Runtime',
            'Operating System',
            'Parameters Count',
            'Result Summary',
            'Latest Integrity Hash',
            'Created At',
            'Updated At',
        ], ',', '"', "\\");

        $paramCount = count($exp['parameters_parsed']);
        $langRuntime = trim(($exp['prog_language'] ?? '') . ' ' . ($exp['runtime_version'] ?? ''));

        fputcsv($output, [
            $exp['id'],
            $exp['uuid'],
            $exp['title'],
            $exp['domain'],
            $exp['status'],
            $exp['version'],
            $exp['hypothesis'] ?? '',
            $exp['dataset_name'] ?? '',
            $exp['dataset_version'] ?? '',
            $exp['method_algorithm'] ?? '',
            $langRuntime,
            $exp['os_environment'] ?? '',
            $paramCount,
            $exp['result_summary'] ?? '',
            $latestHash,
            $exp['created_at'],
            $exp['updated_at'],
        ], ',', '"', "\\");

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }

    /**
     * Generates a batch CSV catalog of all experiments matching filters.
     */
    public static function exportCatalogCsv(array $filters = []): string
    {
        $experiments = Experiment::all($filters);

        $output = fopen('php://temp', 'r+');

        fputcsv($output, [
            'UUID',
            'Title',
            'Domain',
            'Status',
            'Version',
            'Method/Algorithm',
            'Dataset',
            'Runtime',
            'Result Summary',
            'Created At',
            'Updated At',
        ], ',', '"', "\\");

        foreach ($experiments as $exp) {
            fputcsv($output, [
                $exp['uuid'],
                $exp['title'],
                $exp['domain'],
                $exp['status'],
                $exp['version'],
                $exp['method_algorithm'] ?? '',
                $exp['dataset_name'] ? ($exp['dataset_name'] . ($exp['dataset_version'] ? ' v' . $exp['dataset_version'] : '')) : '',
                trim(($exp['prog_language'] ?? '') . ' ' . ($exp['runtime_version'] ?? '')),
                $exp['result_summary'] ?? '',
                $exp['created_at'],
                $exp['updated_at'],
            ], ',', '"', "\\");
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }
}
