<?php
declare(strict_types=1);

namespace Reprolog\Models;

use PDO;
use Reprolog\Core\Database;

/**
 * Experiment Model providing persistence, querying, and version snapshotting.
 */
class Experiment
{
    public static function findById(int $id): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM experiments WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::hydrate($row) : null;
    }

    public static function findByUuid(string $uuid): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM experiments WHERE uuid = :uuid LIMIT 1');
        $stmt->execute(['uuid' => $uuid]);
        $row = $stmt->fetch();
        return $row ? self::hydrate($row) : null;
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM experiments WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ? self::hydrate($row) : null;
    }

    public static function all(array $filters = [], string $sortBy = 'created_at', string $sortDir = 'DESC'): array
    {
        $pdo = Database::getPdo();
        $where = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(title LIKE :search OR uuid LIKE :search OR short_description LIKE :search OR method_algorithm LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $where[] = 'status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['domain']) && $filters['domain'] !== 'all') {
            $where[] = 'domain = :domain';
            $params['domain'] = $filters['domain'];
        }

        if (isset($filters['is_archived'])) {
            $where[] = 'is_archived = :is_archived';
            $params['is_archived'] = (int)$filters['is_archived'];
        }

        $sql = 'SELECT * FROM experiments';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        // Whitelist sort fields
        $allowedSort = ['created_at', 'updated_at', 'title', 'version', 'status'];
        $sortBy = in_array($sortBy, $allowedSort, true) ? $sortBy : 'created_at';
        $sortDir = strtoupper($sortDir) === 'ASC' ? 'ASC' : 'DESC';

        $sql .= " ORDER BY {$sortBy} {$sortDir}";

        if (isset($filters['limit'])) {
            $sql .= ' LIMIT ' . (int)$filters['limit'];
            if (isset($filters['offset'])) {
                $sql .= ' OFFSET ' . (int)$filters['offset'];
            }
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return array_map([self::class, 'hydrate'], $rows);
    }

    public static function count(array $filters = []): int
    {
        $pdo = Database::getPdo();
        $where = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(title LIKE :search OR uuid LIKE :search OR short_description LIKE :search OR method_algorithm LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $where[] = 'status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['domain']) && $filters['domain'] !== 'all') {
            $where[] = 'domain = :domain';
            $params['domain'] = $filters['domain'];
        }

        if (isset($filters['is_archived'])) {
            $where[] = 'is_archived = :is_archived';
            $params['is_archived'] = (int)$filters['is_archived'];
        }

        $sql = 'SELECT COUNT(*) FROM experiments';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function countByStatus(): array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->query('SELECT status, COUNT(*) as count FROM experiments GROUP BY status');
        $rows = $stmt->fetchAll();
        $result = [
            'total' => 0,
            'draft' => 0,
            'in_progress' => 0,
            'completed' => 0,
            'archived' => 0,
        ];

        foreach ($rows as $row) {
            $status = $row['status'];
            $count = (int)$row['count'];
            $result[$status] = $count;
            $result['total'] += $count;
        }

        return $result;
    }

    public static function recent(int $limit = 5): array
    {
        return self::all(['limit' => $limit], 'updated_at', 'DESC');
    }

    public static function create(array $data): int
    {
        $pdo = Database::getPdo();
        $fields = [
            'uuid', 'title', 'slug', 'short_description', 'research_objective',
            'hypothesis', 'domain', 'status', 'dataset_name', 'dataset_version',
            'dataset_source_url', 'dataset_description', 'dataset_file_path',
            'method_algorithm', 'method_version', 'experimental_procedure',
            'scientific_assumptions', 'important_limitations', 'prog_language',
            'runtime_version', 'os_environment', 'software_dependencies',
            'hardware_info', 'computational_config', 'parameters',
            'result_summary', 'numerical_observations', 'interpretation',
            'results_limitations', 'research_notes', 'version', 'is_archived',
            'created_at', 'updated_at'
        ];

        $insertFields = [];
        $placeholders = [];
        $values = [];

        foreach ($fields as $field) {
            $insertFields[] = $field;
            $placeholders[] = ':' . $field;
            $val = $data[$field] ?? null;

            if (is_array($val)) {
                $values[$field] = json_encode($val, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            } elseif ($val === null && in_array($field, ['computational_config'], true)) {
                $values[$field] = '{}';
            } elseif ($val === null && in_array($field, ['parameters', 'numerical_observations'], true)) {
                $values[$field] = '[]';
            } else {
                $values[$field] = $val;
            }
        }

        $sql = 'INSERT INTO experiments (' . implode(', ', $insertFields) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($values);

        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getPdo();
        $updatableFields = [
            'title', 'slug', 'short_description', 'research_objective',
            'hypothesis', 'domain', 'status', 'dataset_name', 'dataset_version',
            'dataset_source_url', 'dataset_description', 'dataset_file_path',
            'method_algorithm', 'method_version', 'experimental_procedure',
            'scientific_assumptions', 'important_limitations', 'prog_language',
            'runtime_version', 'os_environment', 'software_dependencies',
            'hardware_info', 'computational_config', 'parameters',
            'result_summary', 'numerical_observations', 'interpretation',
            'results_limitations', 'research_notes', 'version', 'is_archived',
            'updated_at'
        ];

        $set = [];
        $params = ['id' => $id];

        foreach ($updatableFields as $field) {
            if (array_key_exists($field, $data)) {
                $set[] = "{$field} = :{$field}";
                $val = $data[$field];
                if (is_array($val)) {
                    $params[$field] = json_encode($val, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                } else {
                    $params[$field] = $val;
                }
            }
        }

        if (empty($set)) {
            return false;
        }

        $sql = 'UPDATE experiments SET ' . implode(', ', $set) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public static function saveVersionSnapshot(int $experimentId, int $version, array $snapshot, ?string $changeSummary = null): int
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('INSERT INTO experiment_versions (experiment_id, version, snapshot, change_summary, created_at)
            VALUES (:experiment_id, :version, :snapshot, :change_summary, :created_at)');
        $stmt->execute([
            'experiment_id' => $experimentId,
            'version' => $version,
            'snapshot' => json_encode($snapshot, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'change_summary' => $changeSummary,
            'created_at' => gmdate('c'),
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function getVersions(int $experimentId): array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM experiment_versions WHERE experiment_id = :id ORDER BY version DESC');
        $stmt->execute(['id' => $experimentId]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['snapshot_data'] = json_decode($row['snapshot'], true) ?: [];
        }
        return $rows;
    }

    public static function getVersion(int $experimentId, int $version): ?array
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM experiment_versions WHERE experiment_id = :id AND version = :version LIMIT 1');
        $stmt->execute(['id' => $experimentId, 'version' => $version]);
        $row = $stmt->fetch();
        if ($row) {
            $row['snapshot_data'] = json_decode($row['snapshot'], true) ?: [];
            return $row;
        }
        return null;
    }

    private static function hydrate(array $row): array
    {
        // Decode JSON fields
        $row['computational_config_parsed'] = json_decode($row['computational_config'] ?? '{}', true) ?: [];
        $row['parameters_parsed'] = json_decode($row['parameters'] ?? '[]', true) ?: [];
        $row['numerical_observations_parsed'] = json_decode($row['numerical_observations'] ?? '[]', true) ?: [];
        return $row;
    }
}
