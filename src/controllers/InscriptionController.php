<?php
// ============================================================
//  Contrôleur Inscription
// ============================================================
require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../models/Formation.php';
require_once __DIR__ . '/../models/Etablissement.php';

class InscriptionController {
    private Inscription   $inscriptionModel;
    private Formation     $formationModel;
    private Etablissement $etablissementModel;

    public function __construct() {
        $this->inscriptionModel   = new Inscription();
        $this->formationModel     = new Formation();
        $this->etablissementModel = new Etablissement();
    }

    /** Vue : déposer un dossier */
    public function deposer(): void {
        $formationId = (int)($_GET['formation_id'] ?? 0);
        $formation   = $this->formationModel->findWithDetails($formationId);
        if (!$formation) {
            $_SESSION['error'] = 'Formation introuvable.';
            header('Location: ' . BASE_URL . '/index.php?action=catalogue');
            exit;
        }
        require __DIR__ . '/../views/inscriptions/deposer.php';
    }

    /** Traite le dépôt de dossier */
    public function soumettre(): void {
        $userId      = $_SESSION['user_id'];
        $formationId = (int)($_POST['formation_id'] ?? 0);

        try {
            $inscriptionId = $this->inscriptionModel->create($userId, $formationId);

            // Gestion du PDF uploadé
            $dossierPDF = null;
            if (!empty($_FILES['dossierPDF']['name'])) {
                $ext = strtolower(pathinfo($_FILES['dossierPDF']['name'], PATHINFO_EXTENSION));
                if ($ext !== 'pdf') {
                    throw new RuntimeException('Seuls les fichiers PDF sont acceptés.');
                }
                $filename = 'dossier_' . $inscriptionId . '_' . time() . '.pdf';
                $dest     = UPLOAD_DIR . $filename;
                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0755, true);
                }
                move_uploaded_file($_FILES['dossierPDF']['tmp_name'], $dest);
                $dossierPDF = $filename;
                $this->inscriptionModel->soumettre($inscriptionId, $dossierPDF);
            }

            $_SESSION['success'] = 'Votre dossier a été soumis avec succès !';
        } catch (RuntimeException $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/index.php?action=mes_inscriptions');
        exit;
    }

    /** Mes inscriptions (Candidat) */
    public function mesInscriptions(): void {
        $userId       = $_SESSION['user_id'];
        $inscriptions = $this->inscriptionModel->byCandidat($userId);
        require __DIR__ . '/../views/inscriptions/mes_inscriptions.php';
    }

    /** Validation des dossiers (Admin Établissement) */
    public function validation(): void {
        $userId        = $_SESSION['user_id'];
        $etablissement = $this->etablissementModel->findByAdmin($userId);
        if (!$etablissement) {
            $_SESSION['error'] = 'Accès refusé.';
            header('Location: ' . BASE_URL . '/index.php?action=dashboard');
            exit;
        }
        $inscriptions = $this->inscriptionModel->byEtablissement($etablissement['id']);
        require __DIR__ . '/../views/inscriptions/validation.php';
    }

    /** Change le statut d'une inscription */
    public function changerStatut(): void {
        $id     = (int)($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        try {
            $this->inscriptionModel->changerStatut($id, $statut);
            $_SESSION['success'] = "Statut mis à jour : $statut";
        } catch (InvalidArgumentException $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        header('Location: ' . BASE_URL . '/index.php?action=validation');
        exit;
    }
}
