<?php
// ============================================================
//  Contrôleur Etablissement (Super Admin)
// ============================================================
require_once __DIR__ . '/../models/Etablissement.php';
require_once __DIR__ . '/../models/Utilisateur.php';
require_once __DIR__ . '/../models/Role.php';

class EtablissementController {
    private Etablissement $etablissementModel;
    private Utilisateur   $userModel;
    private Role          $roleModel;

    public function __construct() {
        $this->etablissementModel = new Etablissement();
        $this->userModel          = new Utilisateur();
        $this->roleModel          = new Role();
    }

    public function index(): void {
        $etablissements = $this->etablissementModel->allWithAdmin();
        $utilisateurs   = $this->userModel->allWithRoles();
        require __DIR__ . '/../views/admin/etablissements.php';
    }

    public function create(): void {
        $nom     = trim($_POST['nom'] ?? '');
        $code    = trim($_POST['code'] ?? '');
        $adminId = $_POST['admin_id'] ? (int)$_POST['admin_id'] : null;

        if (!$nom || !$code) {
            $_SESSION['error'] = 'Nom et code sont obligatoires.';
            header('Location: ' . BASE_URL . '/index.php?action=etablissements');
            exit;
        }

        try {
            $etablissementId = $this->etablissementModel->create($nom, $code, $adminId);

            // Si un admin est assigné, on lui donne le rôle AdminEtablissement
            if ($adminId) {
                $role = $this->roleModel->findByLibelle('AdminEtablissement');
                if ($role) {
                    $this->userModel->assignRole($adminId, $role['id']);
                }
            }

            $_SESSION['success'] = "Établissement « $nom » créé avec succès.";
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Code établissement déjà existant.';
        }

        header('Location: ' . BASE_URL . '/index.php?action=etablissements');
        exit;
    }

    public function update(): void {
        $id      = (int)($_POST['id'] ?? 0);
        $nom     = trim($_POST['nom'] ?? '');
        $code    = trim($_POST['code'] ?? '');
        $adminId = $_POST['admin_id'] ? (int)$_POST['admin_id'] : null;

        $this->etablissementModel->update($id, $nom, $code, $adminId);
        $_SESSION['success'] = 'Établissement mis à jour.';
        header('Location: ' . BASE_URL . '/index.php?action=etablissements');
        exit;
    }

    public function delete(): void {
        $id = (int)($_POST['id'] ?? 0);
        $this->etablissementModel->delete($id);
        $_SESSION['success'] = 'Établissement supprimé.';
        header('Location: ' . BASE_URL . '/index.php?action=etablissements');
        exit;
    }
}
