<?php
declare(strict_types=1);

namespace Reprolog\Services;

use Reprolog\Core\Database;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Models\VerificationRun;
use RuntimeException;

/**
 * REPROLOG Cryptographic Integrity Engine
 * Implements deterministic canonical JSON serialization and SHA-256 hash chaining.
 */
class IntegrityService
{
    public const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    /**
     * Recursively normalizes data structures to ensure deterministic canonical representation.
     */
    public static function normalizeData(mixed $data): mixed
    {
        if (is_array($data)) {
            // Check if associative array or sequential list
            $isAssoc = false;
            $expectedKey = 0;
            foreach ($data as $k => $v) {
                if ($k !== $expectedKey) {
                    $isAssoc = true;
                    break;
                }
                $expectedKey++;
            }

            if ($isAssoc) {
                // Associative array: sort keys lexicographically
                ksort($data, SORT_STRING);
            }

            // Recursively normalize children
            foreach ($data as $k => $v) {
                $data[$k] = self::normalizeData($v);
            }
            return $data;
        }

        if (is_numeric($data) && is_float($data)) {
            // Standardize float string representation if whole number
            return (floor($data) === $data) ? (int)$data : $data;
        }

        return $data;
    }

    /**
     * Converts normalized data into deterministic canonical JSON string.
     */
    public static function canonicalJson(mixed $data): string
    {
        $normalized = self::normalizeData($data);
        $json = json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if ($json === false) {
            throw new RuntimeException('Canonical JSON serialization failed: ' . json_last_error_msg());
        }
        return $json;
    }

    /**
     * Builds canonical event data string for hash calculation.
     */
    public static function buildCanonicalEventData(
        int $sequenceNumber,
        string $eventType,
        string $relatedEntityType,
        ?string $relatedExperimentUuid,
        mixed $payload,
        string $previousHash,
        string $timestamp
    ): string {
        $payloadNormalized = is_string($payload) ? (json_decode($payload, true) ?: $payload) : $payload;

        $canonicalStructure = [
            'event_timestamp' => $timestamp,
            'event_type' => $eventType,
            'payload' => self::normalizeData($payloadNormalized),
            'previous_event_hash' => $previousHash,
            'related_entity_type' => $relatedEntityType,
            'related_experiment_uuid' => $relatedExperimentUuid,
            'sequence_number' => $sequenceNumber,
        ];

        return self::canonicalJson($canonicalStructure);
    }

    /**
     * Calculates SHA-256 hash for an event.
     */
    public static function calculateEventHash(
        int $sequenceNumber,
        string $eventType,
        string $relatedEntityType,
        ?string $relatedExperimentUuid,
        mixed $payload,
        string $previousHash,
        string $timestamp
    ): string {
        $canonicalData = self::buildCanonicalEventData(
            $sequenceNumber,
            $eventType,
            $relatedEntityType,
            $relatedExperimentUuid,
            $payload,
            $previousHash,
            $timestamp
        );

        return hash('sha256', $canonicalData);
    }

    /**
     * Records a new integrity event onto the append-only ledger.
     */
    public static function recordEvent(
        string $eventType,
        ?int $experimentId,
        ?string $experimentUuid,
        array $payload,
        string $relatedEntityType = 'experiment'
    ): array {
        $latest = IntegrityEvent::findLatest();
        $sequenceNumber = $latest ? ((int)$latest['sequence_number'] + 1) : 1;
        $previousHash = $latest ? $latest['current_event_hash'] : self::GENESIS_HASH;
        $timestamp = gmdate('c');

        $canonicalPayloadJson = self::canonicalJson($payload);

        $currentHash = self::calculateEventHash(
            $sequenceNumber,
            $eventType,
            $relatedEntityType,
            $experimentUuid,
            $canonicalPayloadJson,
            $previousHash,
            $timestamp
        );

        $eventData = [
            'sequence_number' => $sequenceNumber,
            'event_type' => $eventType,
            'related_entity_type' => $relatedEntityType,
            'related_experiment_id' => $experimentId,
            'related_experiment_uuid' => $experimentUuid,
            'event_payload' => $canonicalPayloadJson,
            'previous_event_hash' => $previousHash,
            'current_event_hash' => $currentHash,
            'event_timestamp' => $timestamp,
        ];

        $eventId = IntegrityEvent::create($eventData);
        $eventData['id'] = $eventId;

        return $eventData;
    }

    /**
     * Verifies the global integrity ledger against all cryptographic constraints.
     */
    public static function verifyGlobalLedger(): array
    {
        $startTime = microtime(true);
        $events = IntegrityEvent::getChain(1);
        $examined = count($events);

        if ($examined === 0) {
            $durationMs = round((microtime(true) - $startTime) * 1000, 2);
            $result = [
                'status' => 'NOT YET VERIFIED',
                'scope' => 'global',
                'target_experiment_id' => null,
                'events_examined' => 0,
                'events_valid' => 0,
                'first_failure_event_id' => null,
                'failure_reason' => 'Ledger contains no recorded events.',
                'executed_at' => gmdate('c'),
                'execution_duration_ms' => $durationMs,
                'details' => ['message' => 'Empty ledger initialized.'],
            ];
            return $result;
        }

        $validCount = 0;
        $expectedPreviousHash = self::GENESIS_HASH;
        $firstFailure = null;

        foreach ($events as $index => $event) {
            $expectedSeq = $index + 1;
            $actualSeq = (int)$event['sequence_number'];

            // 1. Sequence Continuity Check
            if ($actualSeq !== $expectedSeq) {
                $firstFailure = [
                    'event_id' => (int)$event['id'],
                    'sequence_number' => $actualSeq,
                    'reason' => "Sequence discontinuity detected: expected sequence {$expectedSeq}, found {$actualSeq}.",
                ];
                break;
            }

            // 2. Genesis / Previous Hash Continuity Check
            if (!hash_equals($expectedPreviousHash, $event['previous_event_hash'])) {
                $firstFailure = [
                    'event_id' => (int)$event['id'],
                    'sequence_number' => $actualSeq,
                    'reason' => "Broken hash chain at sequence {$actualSeq}: recorded previous hash does not match expected predecessor hash.",
                    'expected' => $expectedPreviousHash,
                    'actual' => $event['previous_event_hash'],
                ];
                break;
            }

            // 3. Recalculate Current Event Hash
            $recalculatedHash = self::calculateEventHash(
                $actualSeq,
                $event['event_type'],
                $event['related_entity_type'],
                $event['related_experiment_uuid'],
                $event['event_payload'],
                $event['previous_event_hash'],
                $event['event_timestamp']
            );

            if (!hash_equals($recalculatedHash, $event['current_event_hash'])) {
                $firstFailure = [
                    'event_id' => (int)$event['id'],
                    'sequence_number' => $actualSeq,
                    'reason' => "Cryptographic hash mismatch at sequence {$actualSeq}: payload or metadata has been altered.",
                    'expected_hash' => $recalculatedHash,
                    'recorded_hash' => $event['current_event_hash'],
                ];
                break;
            }

            // Valid event
            $validCount++;
            $expectedPreviousHash = $event['current_event_hash'];
        }

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);
        $status = ($firstFailure === null && $validCount === $examined) ? 'VERIFIED' : 'VERIFICATION FAILED';

        $runData = [
            'scope' => 'global',
            'target_experiment_id' => null,
            'status' => $status,
            'events_examined' => $examined,
            'events_valid' => $validCount,
            'first_failure_event_id' => $firstFailure['event_id'] ?? null,
            'failure_reason' => $firstFailure['reason'] ?? null,
            'executed_at' => gmdate('c'),
            'execution_duration_ms' => $durationMs,
            'details' => [
                'first_failure' => $firstFailure,
                'last_verified_hash' => $expectedPreviousHash,
            ],
        ];

        // Record verification run into database
        VerificationRun::create($runData);

        return $runData;
    }

    /**
     * Verifies the integrity of an individual experiment's history within the global ledger.
     */
    public static function verifyExperiment(int $experimentId): array
    {
        $startTime = microtime(true);
        $expEvents = IntegrityEvent::getExperimentEvents($experimentId);
        $totalExpEvents = count($expEvents);

        if ($totalExpEvents === 0) {
            $durationMs = round((microtime(true) - $startTime) * 1000, 2);
            $runData = [
                'scope' => 'experiment',
                'target_experiment_id' => $experimentId,
                'status' => 'NOT YET VERIFIED',
                'events_examined' => 0,
                'events_valid' => 0,
                'first_failure_event_id' => null,
                'failure_reason' => 'No integrity events found for this experiment.',
                'executed_at' => gmdate('c'),
                'execution_duration_ms' => $durationMs,
                'details' => ['message' => 'No recorded events for experiment.'],
            ];
            return $runData;
        }

        // To verify an experiment's provenance, verify the global chain up to its latest event
        $latestExpSeq = (int)end($expEvents)['sequence_number'];
        $globalChain = IntegrityEvent::getChain(1, $latestExpSeq);

        $validCount = 0;
        $expectedPrevHash = self::GENESIS_HASH;
        $firstFailure = null;

        foreach ($globalChain as $idx => $event) {
            $expectedSeq = $idx + 1;
            $actualSeq = (int)$event['sequence_number'];

            if ($actualSeq !== $expectedSeq) {
                $firstFailure = [
                    'event_id' => (int)$event['id'],
                    'sequence_number' => $actualSeq,
                    'reason' => "Global sequence discontinuity before or at sequence {$actualSeq}.",
                ];
                break;
            }

            if (!hash_equals($expectedPrevHash, $event['previous_event_hash'])) {
                $firstFailure = [
                    'event_id' => (int)$event['id'],
                    'sequence_number' => $actualSeq,
                    'reason' => "Broken chain reference preceding sequence {$actualSeq}.",
                ];
                break;
            }

            $recomputed = self::calculateEventHash(
                $actualSeq,
                $event['event_type'],
                $event['related_entity_type'],
                $event['related_experiment_uuid'],
                $event['event_payload'],
                $event['previous_event_hash'],
                $event['event_timestamp']
            );

            if (!hash_equals($recomputed, $event['current_event_hash'])) {
                $firstFailure = [
                    'event_id' => (int)$event['id'],
                    'sequence_number' => $actualSeq,
                    'reason' => "Data tampering detected in event sequence {$actualSeq}.",
                ];
                break;
            }

            $validCount++;
            $expectedPrevHash = $event['current_event_hash'];
        }

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);
        $status = ($firstFailure === null) ? 'VERIFIED' : 'VERIFICATION FAILED';

        $runData = [
            'scope' => 'experiment',
            'target_experiment_id' => $experimentId,
            'status' => $status,
            'events_examined' => count($globalChain),
            'events_valid' => $validCount,
            'first_failure_event_id' => $firstFailure['event_id'] ?? null,
            'failure_reason' => $firstFailure['reason'] ?? null,
            'executed_at' => gmdate('c'),
            'execution_duration_ms' => $durationMs,
            'details' => [
                'experiment_events_count' => $totalExpEvents,
                'first_failure' => $firstFailure,
            ],
        ];

        VerificationRun::create($runData);

        return $runData;
    }
}
