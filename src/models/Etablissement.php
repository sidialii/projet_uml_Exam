<?php
require_once __DIR__ . '/Model.php';

// ============================================================
//  Model : Etablissement
// ============================================================
class Etablissement extends Model {
    protected string $table = 'etablissements';

    /** Crée un établissement */
    public function create(string $nom, string $code, ?int $adminId): int {
        $stmt = $this->db->prepare(
            "INSERT INTO etablissements (nom, code, admin_id) VALUES (?, ?, ?)"
        );
        $stmt->execute([$nom, $code, $adminId]);
        return (int) $this->db->lastInsertId();
    }

    /** Met à jour un établissement */
    public function update(int $id, string $nom, string $code, ?int $adminId): bool {
        $stmt = $this->db->prepare(
            "UPDATE etablissements SET nom = ?, code = ?, admin_id = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$nom, $code, $adminId, $id]);
    }

    /** Tous les établissements avec l'admin */
    public function allWithAdmin(): array {
        $stmt = $this->db->query(
            "SELECT e.*, u.nom AS admin_nom, u.email AS admin_email
             FROM etablissements e
             LEFT JOIN utilisateurs u ON u.id = e.admin_id
             ORDER BY e.nom"
        );
        return $stmt->fetchAll();
    }

    /** Etablissement d'un admin */
    public function findByAdmin(int $adminId): array|false {
        $stmt = $this->db->prepare("SELECT * FROM etablissements WHERE admin_id = ?");
        $stmt->execute([$adminId]);
        return $stmt->fetch();
    }
}
