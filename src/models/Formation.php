<?php
require_once __DIR__ . '/Model.php';

// ============================================================
//  Model : Formation
// ============================================================
class Formation extends Model {
    protected string $table = 'formations';

    /** Crée une formation */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO formations
                (libelle, description, etat, dateOuverture, dateFermeture, inscriptionsOuvertes, etablissement_id, coordinateur_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['libelle'],
            $data['description'],
            $data['etat'] ?? 'Brouillon',
            $data['dateOuverture'] ?? null,
            $data['dateFermeture'] ?? null,
            $data['inscriptionsOuvertes'] ?? 0,
            $data['etablissement_id'],
            $data['coordinateur_id'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Met à jour une formation */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE formations SET
                libelle = ?, description = ?, etat = ?,
                dateOuverture = ?, dateFermeture = ?, inscriptionsOuvertes = ?,
                coordinateur_id = ?, updated_at = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([
            $data['libelle'],
            $data['description'],
            $data['etat'],
            $data['dateOuverture'] ?? null,
            $data['dateFermeture'] ?? null,
            $data['inscriptionsOuvertes'] ?? 0,
            $data['coordinateur_id'] ?? null,
            $id,
        ]);
    }

    /** Publie une formation */
    public function publier(int $id): bool {
        $stmt = $this->db->prepare(
            "UPDATE formations SET etat = 'Publiee', updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    /** Ouvre / ferme les inscriptions */
    public function toggleInscriptions(int $id, bool $ouvert): bool {
        $stmt = $this->db->prepare(
            "UPDATE formations SET inscriptionsOuvertes = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([(int)$ouvert, $id]);
    }

    /** Catalogue public (publiées + ouvertes) */
    public function catalogue(): array {
        $stmt = $this->db->query(
            "SELECT f.*, e.nom AS etablissement_nom, u.nom AS coordinateur_nom
             FROM formations f
             JOIN etablissements e ON e.id = f.etablissement_id
             LEFT JOIN utilisateurs u ON u.id = f.coordinateur_id
             WHERE f.etat = 'Publiee' AND f.inscriptionsOuvertes = 1
             ORDER BY f.libelle"
        );
        return $stmt->fetchAll();
    }

    /** Formations d'un établissement */
    public function byEtablissement(int $etablissementId): array {
        $stmt = $this->db->prepare(
            "SELECT f.*, u.nom AS coordinateur_nom
             FROM formations f
             LEFT JOIN utilisateurs u ON u.id = f.coordinateur_id
             WHERE f.etablissement_id = ?
             ORDER BY f.created_at DESC"
        );
        $stmt->execute([$etablissementId]);
        return $stmt->fetchAll();
    }

    /** Formation avec détails complets */
    public function findWithDetails(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT f.*, e.nom AS etablissement_nom, u.nom AS coordinateur_nom
             FROM formations f
             JOIN etablissements e ON e.id = f.etablissement_id
             LEFT JOIN utilisateurs u ON u.id = f.coordinateur_id
             WHERE f.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Fermeture automatique des formations dont la date est dépassée */
    public function fermerExpirées(): int {
        $stmt = $this->db->prepare(
            "UPDATE formations
             SET inscriptionsOuvertes = 0, updated_at = NOW()
             WHERE inscriptionsOuvertes = 1
               AND dateFermeture IS NOT NULL
               AND dateFermeture < NOW()"
        );
        $stmt->execute();
        return $stmt->rowCount();
    }
}
