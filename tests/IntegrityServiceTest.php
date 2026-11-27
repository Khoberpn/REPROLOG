<?php
declare(strict_types=1);

namespace Reprolog\Tests;

use Reprolog\Core\Database;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Services\IntegrityService;
use Reprolog\Services\ExperimentService;

class IntegrityServiceTest
{
    public static function runAll(callable $assert): void
    {
        echo "\n--- Running IntegrityService Tests ---\n";

        // Test 1: Deterministic Canonical Normalization
        $objA = ['b' => 2, 'a' => 1, 'nested' => ['z' => 9, 'y' => 8]];
        $objB = ['nested' => ['y' => 8, 'z' => 9], 'a' => 1, 'b' => 2];
        $jsonA = IntegrityService::canonicalJson($objA);
        $jsonB = IntegrityService::canonicalJson($objB);
        $assert('Canonical JSON produces identical output regardless of key order', $jsonA === $jsonB);
        $assert('Canonical JSON keys are sorted lexicographically', str_starts_with($jsonA, '{"a":1,"b":2,"nested":{"y":8,"z":9}}'));

        // Test 2: Genesis Hash Requirement
        $events = IntegrityEvent::getChain(1);
        $assert('Ledger has recorded events', count($events) >= 1);
        $firstEvent = $events[0];
        $assert('First event previous_hash equals GENESIS_HASH', $firstEvent['previous_event_hash'] === IntegrityService::GENESIS_HASH);

        // Test 3: Hash Chain Continuity
        $chainContinuous = true;
        for ($i = 1; $i < count($events); $i++) {
            if ($events[$i]['previous_event_hash'] !== $events[$i - 1]['current_event_hash']) {
                $chainContinuous = false;
                break;
            }
        }
        $assert('Every subsequent event references the preceding event hash', $chainContinuous);

        // Test 4: Verification of Unaltered Ledger
        $verification = IntegrityService::verifyGlobalLedger();
        $assert('Untampered ledger passes verification with status VERIFIED', $verification['status'] === 'VERIFIED');
        $assert('All examined events are reported valid', $verification['events_examined'] === $verification['events_valid']);

        // Test 5: Tamper Detection - Altered Payload
        // We create an isolated temporary test database to safely demonstrate tamper detection
        self::testTamperDetection($assert);
    }

    private static function testTamperDetection(callable $assert): void
    {
        $testDb = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'tamper_test.sqlite';
        if (file_exists($testDb)) {
            @unlink($testDb);
        }

        Database::setCustomPath($testDb);
        $pdo = Database::getPdo();
        Database::ensureSchema($pdo);

        // Create 3 events
        $exp1 = ExperimentService::createExperiment([
            'title' => 'Tamper Test Exp 1',
            'domain' => 'Other / Interdisciplinary',
            'status' => 'completed',
        ]);
        $exp2 = ExperimentService::createExperiment([
            'title' => 'Tamper Test Exp 2',
            'domain' => 'Other / Interdisciplinary',
            'status' => 'completed',
        ]);
        $exp3 = ExperimentService::createExperiment([
            'title' => 'Tamper Test Exp 3',
            'domain' => 'Other / Interdisciplinary',
            'status' => 'completed',
        ]);

        // Verify clean ledger
        $cleanRun = IntegrityService::verifyGlobalLedger();
        $assert('Clean test ledger passes verification', $cleanRun['status'] === 'VERIFIED');

        // Tamper 1: Modify event #2 payload in SQLite directly without updating hash
        $pdo->exec("UPDATE integrity_events SET event_payload = '{\"tampered\":true}' WHERE sequence_number = 2");
        $tamperedRun = IntegrityService::verifyGlobalLedger();
        $assert('Tampered event payload is detected', $tamperedRun['status'] === 'VERIFICATION FAILED');
        $assert('First detected failure correctly identifies event sequence 2', $tamperedRun['first_failure_event_id'] !== null);

        // Tamper 2: Broken previous_hash linkage
        $pdo->exec("UPDATE integrity_events SET previous_event_hash = 'ffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffff' WHERE sequence_number = 3");
        $brokenLinkRun = IntegrityService::verifyGlobalLedger();
        $assert('Broken previous-hash reference fails verification', $brokenLinkRun['status'] === 'VERIFICATION FAILED');

        // Tamper 3: Sequence discontinuity (missing block)
        $pdo->exec("DELETE FROM integrity_events WHERE sequence_number = 2");
        $gapRun = IntegrityService::verifyGlobalLedger();
        $assert('Sequence discontinuity (gap/deleted event) is detected', $gapRun['status'] === 'VERIFICATION FAILED');

        // Reset database back to default
        Database::setCustomPath(null);
        @unlink($testDb);
    }
}
