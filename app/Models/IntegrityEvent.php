<?php
declare(strict_types=1);

namespace Reprolog\Models;

use PDO;
use Reprolog\Core\Database;

/**
 * Append-only Integrity Event ledger model.
 */
class IntegrityEvent
{
    public static function findLatest(): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->query('SELECT * FROM integrity_events ORDER BY sequence_number DESC LIMIT 1');
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM integrity_events WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findBySequence(int $seq): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM integrity_events WHERE sequence_number = :seq LIMIT 1');
        $stmt->execute(['seq' => $seq]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(int $limit = 50, int $offset = 0, ?string $type = null, ?int $experimentId = null): array
    {
        $pdo = Database::getPdo();
        $where = [];
        $params = [];

        if ($type !== null && $type !== 'all') {
            $where[] = 'e.event_type = :type';
            $params['type'] = $type;
        }

        if ($experimentId !== null) {
            $where[] = 'e.related_experiment_id = :exp_id';
            $params['exp_id'] = $experimentId;
        }

        $sql = 'SELECT e.*, exp.title as experiment_title, exp.uuid as experiment_uuid
                FROM integrity_events e
                LEFT JOIN experiments exp ON e.related_experiment_id = exp.id';

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY e.sequence_number DESC LIMIT :limit OFFSET :offset';
        $stmt = $pdo->prepare($sql);

        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function count(?string $type = null, ?int $experimentId = null): int
    {
        $pdo = Database::getPdo();
        $where = [];
        $params = [];

        if ($type !== null && $type !== 'all') {
            $where[] = 'event_type = :type';
            $params['type'] = $type;
        }

        if ($experimentId !== null) {
            $where[] = 'related_experiment_id = :exp_id';
            $params['exp_id'] = $experimentId;
        }

        $sql = 'SELECT COUNT(*) FROM integrity_events';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function getChain(int $fromSeq = 1, ?int $toSeq = null): array
    {
        $pdo = Database::getPdo();
        $sql = 'SELECT * FROM integrity_events WHERE sequence_number >= :fromSeq';
        $params = ['fromSeq' => $fromSeq];

        if ($toSeq !== null) {
            $sql .= ' AND sequence_number <= :toSeq';
            $params['toSeq'] = $toSeq;
        }

        $sql .= ' ORDER BY sequence_number ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getExperimentEvents(int $experimentId): array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM integrity_events WHERE related_experiment_id = :id ORDER BY sequence_number ASC');
        $stmt->execute(['id' => $experimentId]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('INSERT INTO integrity_events (
            sequence_number, event_type, related_entity_type, related_experiment_id,
            related_experiment_uuid, event_payload, previous_event_hash,
            current_event_hash, event_timestamp
        ) VALUES (
            :sequence_number, :event_type, :related_entity_type, :related_experiment_id,
            :related_experiment_uuid, :event_payload, :previous_event_hash,
            :current_event_hash, :event_timestamp
        )');

        $payload = is_array($data['event_payload'])
            ? json_encode($data['event_payload'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            : $data['event_payload'];

        $stmt->execute([
            'sequence_number' => $data['sequence_number'],
            'event_type' => $data['event_type'],
            'related_entity_type' => $data['related_entity_type'] ?? 'experiment',
            'related_experiment_id' => $data['related_experiment_id'] ?? null,
            'related_experiment_uuid' => $data['related_experiment_uuid'] ?? null,
            'event_payload' => $payload,
            'previous_event_hash' => $data['previous_event_hash'],
            'current_event_hash' => $data['current_event_hash'],
            'event_timestamp' => $data['event_timestamp'],
        ]);

        return (int)$pdo->lastInsertId();
    }
}
