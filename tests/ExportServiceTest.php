<?php
declare(strict_types=1);

namespace Reprolog\Tests;

use Reprolog\Models\Experiment;
use Reprolog\Services\ExportService;
use Reprolog\Services\ExperimentService;

class ExportServiceTest
{
    public static function runAll(callable $assert): void
    {
        echo "\n--- Running ExportService Tests ---\n";

        // Create an experiment with special characters (commas, quotes, newlines)
        $exp = ExperimentService::createExperiment([
            'title' => 'Export Test: "Quoted Title", with commas and symbols & <tags>',
            'domain' => 'Other / Interdisciplinary',
            'status' => 'completed',
            'short_description' => "Line 1 of description,\nLine 2 with \"double quotes\" and 'single quotes'.",
            'parameters' => [
                ['name' => 'complex,param', 'value' => 'value with "quotes"', 'type' => 'string', 'unit' => 'm/s']
            ],
        ]);

        $expId = $exp['id'];

        // Test 1: JSON Export
        $json = ExportService::exportExperimentJson($expId);
        $assert('JSON export is not empty', strlen($json) > 0);

        $decoded = json_decode($json, true);
        $assert('JSON export decodes without errors', json_last_error() === JSON_ERROR_NONE);
        $assert('JSON export includes schema identifier', isset($decoded['$schema']));
        $assert('JSON export includes reprolog_metadata generator', isset($decoded['reprolog_metadata']['generator']));
        $assert('JSON export preserves experiment identity and UUID', $decoded['experiment']['identity']['uuid'] === $exp['uuid']);
        $assert('JSON export includes integrity ledger events', is_array($decoded['integrity_ledger']) && count($decoded['integrity_ledger']) >= 1);
        $assert('JSON export ledger block has SHA-256 current_event_hash', strlen($decoded['integrity_ledger'][0]['current_event_hash']) === 64);

        // Test 2: CSV Export
        $csv = ExportService::exportExperimentCsv($expId);
        $assert('CSV export is not empty', strlen($csv) > 0);

        // Verify CSV parsing
        $lines = explode("\n", trim($csv));
        $assert('CSV export has header line and data row', count($lines) >= 2);

        $header = str_getcsv($lines[0], ',', '"', "\\");
        $assert('CSV header contains Experiment ID and UUID', in_array('UUID', $header, true) && in_array('Experiment ID', $header, true));

        $dataRow = str_getcsv($lines[1], ',', '"', "\\");
        $uuidIndex = array_search('UUID', $header, true);
        $assert('CSV row correctly captures UUID', $dataRow[$uuidIndex] === $exp['uuid']);

        // Test 3: Catalog CSV Export
        $catalogCsv = ExportService::exportCatalogCsv();
        $assert('Catalog CSV export is not empty', strlen($catalogCsv) > 0);
        $catalogLines = explode("\n", trim($catalogCsv));
        $assert('Catalog CSV contains multiple experiments', count($catalogLines) >= 3);
    }
}
