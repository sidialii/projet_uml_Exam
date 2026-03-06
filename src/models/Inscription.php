<?php
require_once __DIR__ . '/Model.php';

// ============================================================
//  Model : Inscription
// ============================================================
class Inscription extends Model {
    protected string $table = 'inscriptions';

    /** Crée une préinscription */
    public function create(int $utilisateurId, int $formationId): int {
        // Vérifie si déjà inscrit
        if ($this->dejaInscrit($utilisateurId, $formationId)) {
            throw new RuntimeException("Vous êtes déjà inscrit à cette formation.");
        }
        $stmt = $this->db->prepare(
            "INSERT INTO inscriptions (utilisateur_id, formation_id, statut, dateDepot)
             VALUES (?, ?, 'Preinscription', NOW())"
        );
        $stmt->execute([$utilisateurId, $formationId]);
        return (int) $this->db->lastInsertId();
    }

    /** Vérifie si déjà inscrit */
    public function dejaInscrit(int $utilisateurId, int $formationId): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?"
        );
        $stmt->execute([$utilisateurId, $formationId]);
        return (bool) $stmt->fetch();
    }

    /** Soumet un dossier (upload PDF) */
    public function soumettre(int $id, string $dossierPDF): bool {
        $stmt = $this->db->prepare(
            "UPDATE inscriptions SET statut = 'Soumis', dossierPDF = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$dossierPDF, $id]);
    }

    /** Change le statut d'une inscription */
    public function changerStatut(int $id, string $statut): bool {
        $allowed = ['Preinscription','Soumis','EnCours','Accepte','Refuse','Inscrit'];
        if (!in_array($statut, $allowed, true)) {
            throw new InvalidArgumentException("Statut invalide : $statut");
        }
        $stmt = $this->db->prepare(
            "UPDATE inscriptions SET statut = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$statut, $id]);
    }

    /** Inscriptions d'un candidat */
    public function byCandidat(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT i.*, f.libelle AS formation_libelle, e.nom AS etablissement_nom
             FROM inscriptions i
             JOIN formations f ON f.id = i.formation_id
             JOIN etablissements e ON e.id = f.etablissement_id
             WHERE i.utilisateur_id = ?
             ORDER BY i.dateDepot DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Inscriptions d'une formation (pour l'admin) */
    public function byFormation(int $formationId): array {
        $stmt = $this->db->prepare(
            "SELECT i.*, u.nom AS candidat_nom, u.email AS candidat_email
             FROM inscriptions i
             JOIN utilisateurs u ON u.id = i.utilisateur_id
             WHERE i.formation_id = ?
             ORDER BY i.dateDepot DESC"
        );
        $stmt->execute([$formationId]);
        return $stmt->fetchAll();
    }

    /** Toutes les inscriptions pour un établissement */
    public function byEtablissement(int $etablissementId): array {
        $stmt = $this->db->prepare(
            "SELECT i.*, u.nom AS candidat_nom, u.email AS candidat_email,
                    f.libelle AS formation_libelle
             FROM inscriptions i
             JOIN utilisateurs u ON u.id = i.utilisateur_id
             JOIN formations f ON f.id = i.formation_id
             WHERE f.etablissement_id = ?
             ORDER BY i.dateDepot DESC"
        );
        $stmt->execute([$etablissementId]);
        return $stmt->fetchAll();
    }

    /** Statistiques globales */
    public function stats(): array {
        $stmt = $this->db->query(
            "SELECT statut, COUNT(*) AS total FROM inscriptions GROUP BY statut"
        );
        return $stmt->fetchAll();
    }
}
