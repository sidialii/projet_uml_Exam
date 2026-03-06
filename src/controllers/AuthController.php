<?php
// ============================================================
//  Contrôleur Authentification
// ============================================================
require_once __DIR__ . '/../models/Utilisateur.php';
require_once __DIR__ . '/../models/Role.php';

class AuthController {
    private Utilisateur $userModel;
    private Role $roleModel;

    public function __construct() {
        $this->userModel = new Utilisateur();
        $this->roleModel = new Role();
    }

    /** Affiche le formulaire de connexion */
    public function showLogin(): void {
        require __DIR__ . '/../views/auth/login.php';
    }

    /** Traite la connexion */
    public function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $_SESSION['error'] = 'Veuillez remplir tous les champs.';
            header('Location: ' . BASE_URL . '/index.php?action=login');
            exit;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['error'] = 'Email ou mot de passe incorrect.';
            header('Location: ' . BASE_URL . '/index.php?action=login');
            exit;
        }

        // Initialise la session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_nom']  = $user['nom'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_roles'] = $this->userModel->getRoles($user['id']);

        header('Location: ' . BASE_URL . '/index.php?action=dashboard');
        exit;
    }

    /** Affiche le formulaire d'inscription */
    public function showRegister(): void {
        require __DIR__ . '/../views/auth/register.php';
    }

    /** Traite l'inscription d'un candidat */
    public function register(): void {
        $nom      = trim($_POST['nom'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        if (!$nom || !$email || !$password) {
            $_SESSION['error'] = 'Tous les champs sont obligatoires.';
            header('Location: ' . BASE_URL . '/index.php?action=register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Les mots de passe ne correspondent pas.';
            header('Location: ' . BASE_URL . '/index.php?action=register');
            exit;
        }

        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Cet email est déjà utilisé.';
            header('Location: ' . BASE_URL . '/index.php?action=register');
            exit;
        }

        $userId = $this->userModel->create($nom, $email, $password);
        $role   = $this->roleModel->findByLibelle('Candidat');
        if ($role) {
            $this->userModel->assignRole($userId, $role['id']);
        }

        $_SESSION['success'] = 'Compte créé ! Vous pouvez maintenant vous connecter.';
        header('Location: ' . BASE_URL . '/index.php?action=login');
        exit;
    }

    /** Déconnexion */
    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?action=login');
        exit;
    }
}
