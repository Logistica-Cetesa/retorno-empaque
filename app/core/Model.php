<?php
// ============================================================
// app/core/Model.php  –  Modelo base PDO
// ============================================================

abstract class Model
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function findAll(string $where = '', array $params = [], string $order = ''): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($where)
            $sql .= " WHERE $where";
        if ($order)
            $sql .= " ORDER BY $order";
        return $this->query($sql, $params)->fetchAll();
    }

    public function findOne(string $where, array $params): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE $where LIMIT 1";
        $row = $this->query($sql, $params)->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        return $this->findOne('id = ?', [$id]);
    }

    public function insert(array $data): int
    {
        $cols = implode(', ', array_map(fn($c) => "`$c`", array_keys($data)));
        $plh = implode(', ', array_fill(0, count($data), '?'));
        $this->query("INSERT INTO `{$this->table}` ($cols) VALUES ($plh)", array_values($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = $id;
        $this->query("UPDATE `{$this->table}` SET $set WHERE id = ?", $params);
        return true;
    }

    public function delete(int $id): bool
    {
        $this->query("DELETE FROM `{$this->table}` WHERE id = ?", [$id]);
        return true;
    }

    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}`";
        if ($where)
            $sql .= " WHERE $where";
        return (int) $this->query($sql, $params)->fetchColumn();
    }
}
