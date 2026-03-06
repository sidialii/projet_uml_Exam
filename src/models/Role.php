<?php
require_once __DIR__ . '/Model.php';

// ============================================================
//  Model : Role
// ============================================================
class Role extends Model {
    protected string $table = 'roles';

    public function findByLibelle(string $libelle): array|false {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE libelle = ?");
        $stmt->execute([$libelle]);
        return $stmt->fetch();
    }
}
