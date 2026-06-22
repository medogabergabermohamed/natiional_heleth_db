<?php
/**
 * Model — abstract base class providing shared CRUD logic for every
 * data entity (Hospital, MedicalRecord, Prescription, Appointment).
 * (Demonstrates: Abstraction.)
 *
 * Note: {$this->table} is NEVER user input — it is a hard-coded class
 * property set inside each subclass's own constructor, so interpolating
 * it into SQL here carries no injection risk. All actual values passed
 * by callers still go through bound parameters.
 */
abstract class Model
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(string $orderBy = 'id DESC'): array
    {
        $orderBy = preg_replace('/[^a-zA-Z0-9_ ]/', '', $orderBy); // guard against misuse
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy}");
        return $stmt->fetchAll();
    }

    public function insert(array $data): int
    {
        $columns      = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $setSql = implode(', ', array_map(fn($col) => "{$col} = :{$col}", array_keys($data)));
        $data['__id'] = $id;
        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$setSql} WHERE id = :__id");
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
