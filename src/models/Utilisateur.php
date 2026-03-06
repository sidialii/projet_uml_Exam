<?php
require_once __DIR__ . '/Model.php';

// ============================================================
//  Model : Utilisateur
// ============================================================
class Utilisateur extends Model {
    protected string $table = 'utilisateurs';

    /** Crée un utilisateur */
    public function create(string $nom, string $email, string $password): int {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)"
        );
        $stmt->execute([$nom, $email, $hash]);
        return (int) $this->db->lastInsertId();
    }

    /** Met à jour le profil */
    public function update(int $id, string $nom, string $email): bool {
        $stmt = $this->db->prepare(
            "UPDATE utilisateurs SET nom = ?, email = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$nom, $email, $id]);
    }

    /** Trouve par email */
    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /** Vérifie le mot de passe */
    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    /** Retourne les rôles d'un utilisateur */
    public function getRoles(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT r.libelle FROM roles r
             JOIN utilisateur_roles ur ON ur.role_id = r.id
             WHERE ur.utilisateur_id = ?"
        );
        $stmt->execute([$userId]);
        return array_column($stmt->fetchAll(), 'libelle');
    }

    /** Assigne un rôle à un utilisateur */
    public function assignRole(int $userId, int $roleId): bool {
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO utilisateur_roles (utilisateur_id, role_id) VALUES (?, ?)"
        );
        return $stmt->execute([$userId, $roleId]);
    }

    /** Vérifie si l'utilisateur possède un rôle */
    public function hasRole(int $userId, string $roleName): bool {
        $roles = $this->getRoles($userId);
        return in_array($roleName, $roles, true);
    }

    /** Tous les utilisateurs avec leurs rôles */
    public function allWithRoles(): array {
        $stmt = $this->db->query(
            "SELECT u.*, GROUP_CONCAT(r.libelle SEPARATOR ', ') AS roles
             FROM utilisateurs u
             LEFT JOIN utilisateur_roles ur ON ur.utilisateur_id = u.id
             LEFT JOIN roles r ON r.id = ur.role_id
             GROUP BY u.id
             ORDER BY u.created_at DESC"
        );
        return $stmt->fetchAll();
    }
}
