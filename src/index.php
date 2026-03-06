<?php
// ============================================================
//  Point d'entrée principal — Router
// ============================================================
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/EtablissementController.php';
require_once __DIR__ . '/controllers/FormationController.php';
require_once __DIR__ . '/controllers/InscriptionController.php';

// ---------- Helpers ----------
function isLogged(): bool  { return !empty($_SESSION['user_id']); }
function hasRole(string $r): bool { return in_array($r, $_SESSION['user_roles'] ?? [], true); }
function requireAuth(): void { if (!isLogged()) { header('Location: ' . BASE_URL . '/index.php?action=login'); exit; } }
function requireRole(string $r): void {
    requireAuth();
    if (!hasRole($r)) { $_SESSION['error'] = 'Accès refusé.'; header('Location: ' . BASE_URL . '/index.php?action=dashboard'); exit; }
}

/**
 * Retourne un libellé lisible pour chaque statut d'inscription.
 * Utilisé dans les vues.
 */
function statutLabel(string $s): string {
    return match($s) {
        'Preinscription' => '🕐 Préinscription',
        'Soumis'         => '📤 Soumis',
        'EnCours'        => '🔍 En cours',
        'Accepte'        => '✅ Accepté',
        'Refuse'         => '❌ Refusé',
        'Inscrit'        => '🎓 Inscrit',
        default          => $s,
    };
}

// ---------- Routing ----------
$action = $_GET['action'] ?? 'catalogue';
$method = $_SERVER['REQUEST_METHOD'];

$auth          = new AuthController();
$etablCtrl     = new EtablissementController();
$formationCtrl = new FormationController();
$inscCtrl      = new InscriptionController();

match (true) {

    // ---- Auth ----
    $action === 'login'    && $method === 'GET'  => $auth->showLogin(),
    $action === 'login'    && $method === 'POST' => $auth->login(),
    $action === 'register' && $method === 'GET'  => $auth->showRegister(),
    $action === 'register' && $method === 'POST' => $auth->register(),
    $action === 'logout'                          => $auth->logout(),

    // ---- Catalogue (public) ----
    $action === 'catalogue'           => $formationCtrl->catalogue(),

    // ---- Dashboard (connecté) ----
    $action === 'dashboard'           => (function() {
        requireAuth();
        require __DIR__ . '/views/dashboard.php';
    })(),

    // ---- Établissements (SuperAdmin) ----
    $action === 'etablissements'            => (function() use ($etablCtrl) { requireRole('SuperAdmin'); $etablCtrl->index();  })(),
    $action === 'create_etablissement'      => (function() use ($etablCtrl) { requireRole('SuperAdmin'); $etablCtrl->create(); })(),
    $action === 'update_etablissement'      => (function() use ($etablCtrl) { requireRole('SuperAdmin'); $etablCtrl->update(); })(),
    $action === 'delete_etablissement'      => (function() use ($etablCtrl) { requireRole('SuperAdmin'); $etablCtrl->delete(); })(),

    // ---- Formations (Admin Établissement) ----
    $action === 'formations'                => (function() use ($formationCtrl) { requireRole('AdminEtablissement'); $formationCtrl->manage();             })(),
    $action === 'create_formation'          => (function() use ($formationCtrl) { requireRole('AdminEtablissement'); $formationCtrl->create();             })(),
    $action === 'update_formation'          => (function() use ($formationCtrl) { requireRole('AdminEtablissement'); $formationCtrl->update();             })(),
    $action === 'delete_formation'          => (function() use ($formationCtrl) { requireRole('AdminEtablissement'); $formationCtrl->delete();             })(),
    $action === 'publier_formation'         => (function() use ($formationCtrl) { requireRole('AdminEtablissement'); $formationCtrl->publier();            })(),
    $action === 'toggle_inscriptions'       => (function() use ($formationCtrl) { requireRole('AdminEtablissement'); $formationCtrl->toggleInscriptions(); })(),

    // ---- Inscriptions (Candidat) ----
    $action === 'deposer'                   => (function() use ($inscCtrl) { requireRole('Candidat'); $inscCtrl->deposer();          })(),
    $action === 'soumettre'                 => (function() use ($inscCtrl) { requireRole('Candidat'); $inscCtrl->soumettre();        })(),
    $action === 'mes_inscriptions'          => (function() use ($inscCtrl) { requireAuth();           $inscCtrl->mesInscriptions();  })(),

    // ---- Validation (Admin Établissement) ----
    $action === 'validation'                => (function() use ($inscCtrl) { requireRole('AdminEtablissement'); $inscCtrl->validation();    })(),
    $action === 'changer_statut'            => (function() use ($inscCtrl) { requireRole('AdminEtablissement'); $inscCtrl->changerStatut(); })(),

    // ---- Fallback ----
    default => (function() use ($formationCtrl) { $formationCtrl->catalogue(); })(),
};
