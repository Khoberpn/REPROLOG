<?php
declare(strict_types=1);

namespace Reprolog\Tests;

use Reprolog\Core\Database;
use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Services\ExperimentService;
use Reprolog\Services\ValidationService;

class ExperimentServiceTest
{
    public static function runAll(callable $assert): void
    {
        echo "\n--- Running ExperimentService Tests ---\n";

        // Test 1: Validation
        $emptyTitleErrors = ValidationService::validateExperiment(['title' => '']);
        $assert('Empty title fails validation', isset($emptyTitleErrors['title']));

        $invalidDomainErrors = ValidationService::validateExperiment(['title' => 'Valid Title', 'domain' => 'Fictional Science 101']);
        $assert('Unrecognized domain fails validation', isset($invalidDomainErrors['domain']));

        // Test 2: Experiment Creation
        $creation = ExperimentService::createExperiment([
            'title' => 'Unit Test Experiment Alpha',
            'domain' => 'Applied Mathematics & Numerical Analysis',
            'status' => 'draft',
            'short_description' => 'A test case for verifying creation logic.',
            'hypothesis' => 'Unit testing establishes code reliability.',
            'parameters' => [
                ['name' => 'tolerance', 'value' => '1e-6', 'type' => 'float', 'unit' => '']
            ],
        ]);

        $assert('Experiment creation returns success', $creation['success'] === true);
        $assert('Experiment has valid UUID starting with EXP-', str_starts_with($creation['uuid'], 'EXP-'));
        $expId = $creation['id'];

        // Test 3: Retrieval
        $fetched = Experiment::findById($expId);
        $assert('Created experiment can be retrieved by ID', $fetched !== null && $fetched['title'] === 'Unit Test Experiment Alpha');
        $assert('Parsed parameters array has 1 element', count($fetched['parameters_parsed']) === 1);
        $assert('Initial version is 1', (int)$fetched['version'] === 1);

        // Test 4: Version Snapshot on Update
        $updateResult = ExperimentService::updateExperiment($expId, [
            'title' => 'Unit Test Experiment Alpha (Updated)',
            'domain' => 'Applied Mathematics & Numerical Analysis',
            'status' => 'in_progress',
        ], 'Adjusted title and moved to in_progress');

        $assert('Update returns success', $updateResult['success'] === true);
        $assert('Version incremented to 2', $updateResult['version'] === 2);

        $versions = Experiment::getVersions($expId);
        $assert('Experiment has exactly 2 version snapshots', count($versions) === 2);
        $assert('Latest version snapshot has change summary', $versions[0]['change_summary'] === 'Adjusted title and moved to in_progress');

        // Test 5: Status Change & Archival
        $archiveResult = ExperimentService::updateStatus($expId, 'archived', 'Archiving completed unit test');
        $assert('Archival returns success', $archiveResult['success'] === true);
        $assert('Status changed to archived', $archiveResult['status'] === 'archived');

        $archivedExp = Experiment::findById($expId);
        $assert('Database flag is_archived is set to 1', (int)$archivedExp['is_archived'] === 1);

        // Test 6: Search & Filtering
        $searchMatch = Experiment::all(['search' => 'Alpha']);
        $assert('Search by keyword Alpha returns created experiment', count($searchMatch) >= 1);

        $statusFilter = Experiment::all(['status' => 'archived']);
        $assert('Status filter archived includes the experiment', count($statusFilter) >= 1);
    }
}
