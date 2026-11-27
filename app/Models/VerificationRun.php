<?php
declare(strict_types=1);

namespace Reprolog\Models;

use Reprolog\Core\Database;

/**
 * Verification Run log model.
 */
class VerificationRun
{
    public static function latest(?string $scope = null, ?int $experimentId = null): ?array
    {
        $pdo = Database::getPdo();
        $where = [];
        $params = [];

        if ($scope !== null) {
            $where[] = 'scope = :scope';
            $params['scope'] = $scope;
        }

        if ($experimentId !== null) {
            $where[] = 'target_experiment_id = :exp_id';
            $params['exp_id'] = $experimentId;
        }

        $sql = 'SELECT * FROM verification_runs';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY id DESC LIMIT 1';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function recent(int $limit = 10): array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT v.*, exp.title as experiment_title, exp.uuid as experiment_uuid
            FROM verification_runs v
            LEFT JOIN experiments exp ON v.target_experiment_id = exp.id
            ORDER BY v.id DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('INSERT INTO verification_runs (
            scope, target_experiment_id, status, events_examined, events_valid,
            first_failure_event_id, failure_reason, executed_at,
            execution_duration_ms, details
        ) VALUES (
            :scope, :target_experiment_id, :status, :events_examined, :events_valid,
            :first_failure_event_id, :failure_reason, :executed_at,
            :execution_duration_ms, :details
        )');

        $stmt->execute([
            'scope' => $data['scope'] ?? 'global',
            'target_experiment_id' => $data['target_experiment_id'] ?? null,
            'status' => $data['status'],
            'events_examined' => $data['events_examined'] ?? 0,
            'events_valid' => $data['events_valid'] ?? 0,
            'first_failure_event_id' => $data['first_failure_event_id'] ?? null,
            'failure_reason' => $data['failure_reason'] ?? null,
            'executed_at' => $data['executed_at'] ?? gmdate('c'),
            'execution_duration_ms' => $data['execution_duration_ms'] ?? 0.0,
            'details' => isset($data['details']) && is_array($data['details'])
                ? json_encode($data['details'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : ($data['details'] ?? null),
        ]);

        return (int)$pdo->lastInsertId();
    }
}
