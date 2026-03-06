<?php
// ============================================================
//  Contrôleur Formation
// ============================================================
require_once __DIR__ . '/../models/Formation.php';
require_once __DIR__ . '/../models/Etablissement.php';
require_once __DIR__ . '/../models/Utilisateur.php';

class FormationController {
    private Formation     $formationModel;
    private Etablissement $etablissementModel;
    private Utilisateur   $userModel;

    public function __construct() {
        $this->formationModel     = new Formation();
        $this->etablissementModel = new Etablissement();
        $this->userModel          = new Utilisateur();
    }

    /** Catalogue public */
    public function catalogue(): void {
        // Fermer automatiquement les formations expirées
        $this->formationModel->fermerExpirées();
        $formations = $this->formationModel->catalogue();
        require __DIR__ . '/../views/catalogue.php';
    }

    /** Gérer les formations d'un établissement */
    public function manage(): void {
        $userId           = $_SESSION['user_id'];
        $etablissement    = $this->etablissementModel->findByAdmin($userId);
        if (!$etablissement) {
            $_SESSION['error'] = 'Aucun établissement assigné.';
            header('Location: ' . BASE_URL . '/index.php?action=dashboard');
            exit;
        }
        $formations       = $this->formationModel->byEtablissement($etablissement['id']);
        $coordinateurs    = $this->userModel->allWithRoles();
        require __DIR__ . '/../views/formations/manage.php';
    }

    /** Crée une formation */
    public function create(): void {
        $userId        = $_SESSION['user_id'];
        $etablissement = $this->etablissementModel->findByAdmin($userId);
        if (!$etablissement) { $this->redirectError('Aucun établissement assigné.'); return; }

        $data = [
            'libelle'             => trim($_POST['libelle'] ?? ''),
            'description'         => trim($_POST['description'] ?? ''),
            'etat'                => 'Brouillon',
            'dateOuverture'       => $_POST['dateOuverture'] ?: null,
            'dateFermeture'       => $_POST['dateFermeture'] ?: null,
            'inscriptionsOuvertes'=> 0,
            'etablissement_id'    => $etablissement['id'],
            'coordinateur_id'     => $_POST['coordinateur_id'] ?: null,
        ];

        if (!$data['libelle']) { $this->redirectError('Le libellé est obligatoire.'); return; }

        $this->formationModel->create($data);
        $_SESSION['success'] = "Formation « {$data['libelle']} » créée.";
        header('Location: ' . BASE_URL . '/index.php?action=formations');
        exit;
    }

    /** Met à jour une formation */
    public function update(): void {
        $id   = (int)($_POST['id'] ?? 0);
        $data = [
            'libelle'             => trim($_POST['libelle'] ?? ''),
            'description'         => trim($_POST['description'] ?? ''),
            'etat'                => $_POST['etat'] ?? 'Brouillon',
            'dateOuverture'       => $_POST['dateOuverture'] ?: null,
            'dateFermeture'       => $_POST['dateFermeture'] ?: null,
            'inscriptionsOuvertes'=> (int)isset($_POST['inscriptionsOuvertes']),
            'coordinateur_id'     => $_POST['coordinateur_id'] ?: null,
        ];
        $this->formationModel->update($id, $data);
        $_SESSION['success'] = 'Formation mise à jour.';
        header('Location: ' . BASE_URL . '/index.php?action=formations');
        exit;
    }

    /** Publie une formation */
    public function publier(): void {
        $id = (int)($_POST['id'] ?? 0);
        $this->formationModel->publier($id);
        $_SESSION['success'] = 'Formation publiée.';
        header('Location: ' . BASE_URL . '/index.php?action=formations');
        exit;
    }

    /** Ouvre/Ferme les inscriptions */
    public function toggleInscriptions(): void {
        $id     = (int)($_POST['id'] ?? 0);
        $ouvert = (bool)($_POST['ouvert'] ?? false);
        $this->formationModel->toggleInscriptions($id, $ouvert);
        $_SESSION['success'] = $ouvert ? 'Inscriptions ouvertes.' : 'Inscriptions fermées.';
        header('Location: ' . BASE_URL . '/index.php?action=formations');
        exit;
    }

    /** Supprime une formation */
    public function delete(): void {
        $id = (int)($_POST['id'] ?? 0);
        $this->formationModel->delete($id);
        $_SESSION['success'] = 'Formation supprimée.';
        header('Location: ' . BASE_URL . '/index.php?action=formations');
        exit;
    }

    private function redirectError(string $msg): void {
        $_SESSION['error'] = $msg;
        header('Location: ' . BASE_URL . '/index.php?action=formations');
        exit;
    }
}
