<?php
declare(strict_types=1);

namespace Reprolog\Services;

use Reprolog\Core\Database;
use Reprolog\Helpers\Security;
use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Models\VerificationRun;
use RuntimeException;

/**
 * Experiment management service with transactional state transitions
 * and automatic cryptographic ledger event recording.
 */
class ExperimentService
{
    /**
     * Creates a new experiment, records its initial version snapshot,
     * and appends an EXPERIMENT_CREATED event to the integrity ledger within a single transaction.
     */
    public static function createExperiment(array $data): array
    {
        $errors = ValidationService::validateExperiment($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        return Database::transaction(function () use ($data) {
            $now = gmdate('c');
            $year = gmdate('Y');
            $randomHex = strtoupper(bin2hex(random_bytes(3)));
            $uuid = 'EXP-' . $year . '-' . $randomHex;

            $slugBase = Security::sanitizeSlug($data['title']);
            $slug = $slugBase ?: strtolower($uuid);
            
            // Check uniqueness of slug
            $existingSlug = Experiment::findBySlug($slug);
            if ($existingSlug) {
                $slug .= '-' . strtolower(bin2hex(random_bytes(2)));
            }

            // Clean & encode complex fields
            $computationalConfig = $data['computational_config'] ?? '{}';
            if (is_array($computationalConfig)) {
                $computationalConfig = IntegrityService::canonicalJson($computationalConfig);
            }

            $parameters = $data['parameters'] ?? '[]';
            if (is_array($parameters)) {
                $parameters = IntegrityService::canonicalJson($parameters);
            }

            $numericalObservations = $data['numerical_observations'] ?? '[]';
            if (is_array($numericalObservations)) {
                $numericalObservations = IntegrityService::canonicalJson($numericalObservations);
            }

            $recordData = [
                'uuid' => $uuid,
                'title' => trim($data['title']),
                'slug' => $slug,
                'short_description' => trim($data['short_description'] ?? ''),
                'research_objective' => trim($data['research_objective'] ?? ''),
                'hypothesis' => trim($data['hypothesis'] ?? ''),
                'domain' => trim($data['domain']),
                'status' => $data['status'] ?? 'draft',

                // Provenance
                'dataset_name' => trim($data['dataset_name'] ?? ''),
                'dataset_version' => trim($data['dataset_version'] ?? ''),
                'dataset_source_url' => trim($data['dataset_source_url'] ?? ''),
                'dataset_description' => trim($data['dataset_description'] ?? ''),
                'dataset_file_path' => trim($data['dataset_file_path'] ?? ''),

                // Methodology
                'method_algorithm' => trim($data['method_algorithm'] ?? ''),
                'method_version' => trim($data['method_version'] ?? ''),
                'experimental_procedure' => trim($data['experimental_procedure'] ?? ''),
                'scientific_assumptions' => trim($data['scientific_assumptions'] ?? ''),
                'important_limitations' => trim($data['important_limitations'] ?? ''),

                // Computation
                'prog_language' => trim($data['prog_language'] ?? ''),
                'runtime_version' => trim($data['runtime_version'] ?? ''),
                'os_environment' => trim($data['os_environment'] ?? ''),
                'software_dependencies' => trim($data['software_dependencies'] ?? ''),
                'hardware_info' => trim($data['hardware_info'] ?? ''),
                'computational_config' => $computationalConfig,

                // Parameters & Results
                'parameters' => $parameters,
                'result_summary' => trim($data['result_summary'] ?? ''),
                'numerical_observations' => $numericalObservations,
                'interpretation' => trim($data['interpretation'] ?? ''),
                'results_limitations' => trim($data['results_limitations'] ?? ''),
                'research_notes' => trim($data['research_notes'] ?? ''),

                'version' => 1,
                'is_archived' => ($data['status'] ?? '') === 'archived' ? 1 : 0,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // 1. Insert experiment
            $id = Experiment::create($recordData);
            $recordData['id'] = $id;

            // 2. Save version snapshot
            Experiment::saveVersionSnapshot($id, 1, $recordData, 'Initial experiment registration');

            // 3. Append to integrity ledger
            $event = IntegrityService::recordEvent(
                'EXPERIMENT_CREATED',
                $id,
                $uuid,
                [
                    'action' => 'EXPERIMENT_CREATED',
                    'experiment_id' => $id,
                    'uuid' => $uuid,
                    'version' => 1,
                    'snapshot' => $recordData,
                ]
            );

            return [
                'success' => true,
                'id' => $id,
                'uuid' => $uuid,
                'slug' => $slug,
                'event_hash' => $event['current_event_hash'],
                'experiment' => $recordData,
            ];
        });
    }

    /**
     * Updates an experiment, increments its version number, preserves a version snapshot,
     * and appends an EXPERIMENT_UPDATED event within a transaction.
     */
    public static function updateExperiment(int $id, array $data, ?string $changeSummary = null): array
    {
        $existing = Experiment::findById($id);
        if (!$existing) {
            return ['success' => false, 'errors' => ['general' => 'Experiment record not found.']];
        }

        $errors = ValidationService::validateExperiment($data, true);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        return Database::transaction(function () use ($id, $existing, $data, $changeSummary) {
            $now = gmdate('c');
            $newVersion = (int)$existing['version'] + 1;

            $computationalConfig = $data['computational_config'] ?? $existing['computational_config'];
            if (is_array($computationalConfig)) {
                $computationalConfig = IntegrityService::canonicalJson($computationalConfig);
            }

            $parameters = $data['parameters'] ?? $existing['parameters'];
            if (is_array($parameters)) {
                $parameters = IntegrityService::canonicalJson($parameters);
            }

            $numericalObservations = $data['numerical_observations'] ?? $existing['numerical_observations'];
            if (is_array($numericalObservations)) {
                $numericalObservations = IntegrityService::canonicalJson($numericalObservations);
            }

            $status = $data['status'] ?? $existing['status'];
            $isArchived = ($status === 'archived') ? 1 : 0;

            $updateData = [
                'title' => trim($data['title']),
                'short_description' => trim($data['short_description'] ?? ''),
                'research_objective' => trim($data['research_objective'] ?? ''),
                'hypothesis' => trim($data['hypothesis'] ?? ''),
                'domain' => trim($data['domain']),
                'status' => $status,

                // Provenance
                'dataset_name' => trim($data['dataset_name'] ?? ''),
                'dataset_version' => trim($data['dataset_version'] ?? ''),
                'dataset_source_url' => trim($data['dataset_source_url'] ?? ''),
                'dataset_description' => trim($data['dataset_description'] ?? ''),
                'dataset_file_path' => trim($data['dataset_file_path'] ?? ''),

                // Methodology
                'method_algorithm' => trim($data['method_algorithm'] ?? ''),
                'method_version' => trim($data['method_version'] ?? ''),
                'experimental_procedure' => trim($data['experimental_procedure'] ?? ''),
                'scientific_assumptions' => trim($data['scientific_assumptions'] ?? ''),
                'important_limitations' => trim($data['important_limitations'] ?? ''),

                // Computation
                'prog_language' => trim($data['prog_language'] ?? ''),
                'runtime_version' => trim($data['runtime_version'] ?? ''),
                'os_environment' => trim($data['os_environment'] ?? ''),
                'software_dependencies' => trim($data['software_dependencies'] ?? ''),
                'hardware_info' => trim($data['hardware_info'] ?? ''),
                'computational_config' => $computationalConfig,

                // Parameters & Results
                'parameters' => $parameters,
                'result_summary' => trim($data['result_summary'] ?? ''),
                'numerical_observations' => $numericalObservations,
                'interpretation' => trim($data['interpretation'] ?? ''),
                'results_limitations' => trim($data['results_limitations'] ?? ''),
                'research_notes' => trim($data['research_notes'] ?? ''),

                'version' => $newVersion,
                'is_archived' => $isArchived,
                'updated_at' => $now,
            ];

            // 1. Update database
            Experiment::update($id, $updateData);

            // 2. Fetch fresh snapshot
            $freshExperiment = Experiment::findById($id);

            // 3. Save version snapshot
            $summary = $changeSummary ?: ("Updated metadata & parameters to v" . $newVersion);
            Experiment::saveVersionSnapshot($id, $newVersion, $freshExperiment, $summary);

            // 4. Record event
            $event = IntegrityService::recordEvent(
                'EXPERIMENT_UPDATED',
                $id,
                $existing['uuid'],
                [
                    'action' => 'EXPERIMENT_UPDATED',
                    'experiment_id' => $id,
                    'uuid' => $existing['uuid'],
                    'previous_version' => (int)$existing['version'],
                    'new_version' => $newVersion,
                    'change_summary' => $summary,
                    'snapshot' => $freshExperiment,
                ]
            );

            return [
                'success' => true,
                'id' => $id,
                'version' => $newVersion,
                'event_hash' => $event['current_event_hash'],
                'experiment' => $freshExperiment,
            ];
        });
    }

    /**
     * Updates an experiment's status and logs an EXPERIMENT_STATUS_CHANGED event.
     */
    public static function updateStatus(int $id, string $newStatus, ?string $reason = null): array
    {
        $existing = Experiment::findById($id);
        if (!$existing) {
            return ['success' => false, 'error' => 'Experiment not found.'];
        }

        $allowedStatuses = array_keys(app_config('statuses', []));
        if (!in_array($newStatus, $allowedStatuses, true)) {
            return ['success' => false, 'error' => 'Invalid status.'];
        }

        if ($existing['status'] === $newStatus) {
            return ['success' => true, 'id' => $id, 'status' => $newStatus];
        }

        return Database::transaction(function () use ($id, $existing, $newStatus, $reason) {
            $now = gmdate('c');
            $newVersion = (int)$existing['version'] + 1;
            $isArchived = ($newStatus === 'archived') ? 1 : 0;

            Experiment::update($id, [
                'status' => $newStatus,
                'is_archived' => $isArchived,
                'version' => $newVersion,
                'updated_at' => $now,
            ]);

            $fresh = Experiment::findById($id);
            $summary = "Status changed from {$existing['status']} to {$newStatus}" . ($reason ? ": {$reason}" : '');
            Experiment::saveVersionSnapshot($id, $newVersion, $fresh, $summary);

            $eventType = ($newStatus === 'archived') ? 'EXPERIMENT_ARCHIVED' : 'EXPERIMENT_STATUS_CHANGED';
            $event = IntegrityService::recordEvent(
                $eventType,
                $id,
                $existing['uuid'],
                [
                    'action' => $eventType,
                    'experiment_id' => $id,
                    'uuid' => $existing['uuid'],
                    'from_status' => $existing['status'],
                    'to_status' => $newStatus,
                    'reason' => $reason,
                    'version' => $newVersion,
                    'snapshot' => $fresh,
                ]
            );

            return [
                'success' => true,
                'id' => $id,
                'status' => $newStatus,
                'event_hash' => $event['current_event_hash'],
            ];
        });
    }

    /**
     * Retrieves an experiment with all related versions, integrity events,
     * and verification status.
     */
    public static function getExperimentWithHistory(int $id): ?array
    {
        $experiment = Experiment::findById($id);
        if (!$experiment) {
            return null;
        }

        $versions = Experiment::getVersions($id);
        $integrityEvents = IntegrityEvent::getExperimentEvents($id);
        $latestVerification = VerificationRun::latest('experiment', $id);

        return [
            'experiment' => $experiment,
            'versions' => $versions,
            'integrity_events' => $integrityEvents,
            'latest_verification' => $latestVerification,
        ];
    }
}
