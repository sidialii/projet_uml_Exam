<?php
// ============================================================
//  Model de base — méthodes communes CRUD
// ============================================================
require_once __DIR__ . '/../config/database.php';

abstract class Model {
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct() {
        $this->db = getDB();
    }

    /** Retourne tous les enregistrements */
    public function all(): array {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    /** Trouve un enregistrement par son ID */
    public function find(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Supprime un enregistrement par son ID */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
        return $stmt->execute([$id]);
    }

    /** Dernière ID insérée */
    public function lastInsertId(): string {
        return $this->db->lastInsertId();
    }
}
