<?php
// ============================================================
//  setup.php — Installation initiale de la base de données
//  Accéder via : http://localhost/projet_uml/src/setup.php
//  ⚠️  Supprimer ce fichier après installation !
// ============================================================
require_once __DIR__ . '/config/database.php';

$messages = [];
$errors   = [];

try {
    $pdo = getDB();

    // 1. Créer les tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS roles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            libelle VARCHAR(50) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = '✅ Table <code>roles</code> prête.';

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = '✅ Table <code>utilisateurs</code> prête.';

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateur_roles (
            utilisateur_id INT NOT NULL,
            role_id INT NOT NULL,
            PRIMARY KEY (utilisateur_id, role_id),
            FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
            FOREIGN KEY (role_id)        REFERENCES roles(id)        ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = '✅ Table <code>utilisateur_roles</code> prête.';

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS etablissements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(200) NOT NULL,
            code VARCHAR(50) NOT NULL UNIQUE,
            admin_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (admin_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = '✅ Table <code>etablissements</code> prête.';

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS formations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            libelle VARCHAR(200) NOT NULL,
            description TEXT,
            etat ENUM('Brouillon','Publiee','Archivee') DEFAULT 'Brouillon',
            dateOuverture DATETIME NULL,
            dateFermeture DATETIME NULL,
            inscriptionsOuvertes TINYINT(1) DEFAULT 0,
            etablissement_id INT NOT NULL,
            coordinateur_id  INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (etablissement_id) REFERENCES etablissements(id) ON DELETE CASCADE,
            FOREIGN KEY (coordinateur_id)  REFERENCES utilisateurs(id)   ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = '✅ Table <code>formations</code> prête.';

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS inscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            dateDepot DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            statut ENUM('Preinscription','Soumis','EnCours','Accepte','Refuse','Inscrit') DEFAULT 'Preinscription',
            dossierPDF VARCHAR(255) NULL,
            utilisateur_id INT NOT NULL,
            formation_id   INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)  ON DELETE CASCADE,
            FOREIGN KEY (formation_id)   REFERENCES formations(id)    ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $messages[] = '✅ Table <code>inscriptions</code> prête.';

    // 2. Insérer les rôles
    $roles = ['SuperAdmin', 'AdminEtablissement', 'Coordinateur', 'Candidat'];
    foreach ($roles as $r) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO roles (libelle) VALUES (?)");
        $stmt->execute([$r]);
    }
    $messages[] = '✅ Rôles insérés : ' . implode(', ', $roles);

    // 3. Créer le Super Admin avec un hash PHP correct
    $adminEmail    = 'admin@system.com';
    $adminPassword = 'Admin@1234';
    $adminHash     = password_hash($adminPassword, PASSWORD_BCRYPT);

    // Vérifie si l'admin existe déjà
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$adminEmail]);
    $existing = $stmt->fetch();

    if ($existing) {
        // Met à jour le hash
        $stmt = $pdo->prepare("UPDATE utilisateurs SET password = ? WHERE email = ?");
        $stmt->execute([$adminHash, $adminEmail]);
        $adminId = $existing['id'];
        $messages[] = '✅ Mot de passe du Super Admin mis à jour.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)");
        $stmt->execute(['Super Admin', $adminEmail, $adminHash]);
        $adminId = (int) $pdo->lastInsertId();
        $messages[] = '✅ Super Admin créé.';
    }

    // Assigne le rôle SuperAdmin
    $stmt = $pdo->prepare("SELECT id FROM roles WHERE libelle = 'SuperAdmin'");
    $stmt->execute();
    $roleId = $stmt->fetchColumn();
    $stmt = $pdo->prepare("INSERT IGNORE INTO utilisateur_roles (utilisateur_id, role_id) VALUES (?, ?)");
    $stmt->execute([$adminId, $roleId]);
    $messages[] = '✅ Rôle SuperAdmin assigné.';

    // Vérification finale
    $hashTest = password_verify($adminPassword, $adminHash);
    $messages[] = $hashTest
        ? '✅ Vérification hash : OK'
        : '❌ Vérification hash : ÉCHEC';

} catch (PDOException $e) {
    $errors[] = '❌ Erreur BD : ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Setup — EduInscription</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #0f1117; color: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .card { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08); border-radius: 16px; padding: 2.5rem; max-width: 600px; width: 100%; }
        h1 { font-size: 1.6rem; margin-bottom: .4rem; }
        p.sub { color: #64748b; margin-bottom: 1.5rem; font-size: .9rem; }
        .msg { padding: .6rem 1rem; border-radius: 8px; margin-bottom: .5rem; font-size: .88rem; }
        .msg.ok  { background: rgba(16,185,129,.15); color: #6ee7b7; border: 1px solid rgba(16,185,129,.25); }
        .msg.err { background: rgba(239,68,68,.15);  color: #fca5a5; border: 1px solid rgba(239,68,68,.25); }
        .credentials { margin-top: 1.5rem; padding: 1.25rem; background: rgba(99,102,241,.12); border: 1px solid rgba(99,102,241,.25); border-radius: 10px; }
        .credentials h2 { font-size: 1rem; margin-bottom: .75rem; color: #818cf8; }
        .cred-row { display: flex; justify-content: space-between; padding: .4rem 0; border-bottom: 1px solid rgba(255,255,255,.05); font-size: .88rem; }
        .cred-row:last-child { border-bottom: none; }
        .cred-label { color: #94a3b8; }
        .cred-value { font-weight: 600; font-family: monospace; color: #f1f5f9; }
        .btn { display: inline-block; margin-top: 1.5rem; padding: .7rem 1.4rem; background: #6366f1; color: #fff; border-radius: 8px; font-weight: 600; text-decoration: none; font-size: .9rem; transition: background .2s; }
        .btn:hover { background: #4f46e5; }
        .warn { margin-top: 1rem; padding: .75rem 1rem; background: rgba(245,158,11,.12); border: 1px solid rgba(245,158,11,.25); border-radius: 8px; color: #fcd34d; font-size: .82rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>🛠️ Installation EduInscription</h1>
    <p class="sub">Initialisation de la base de données</p>

    <?php foreach ($messages as $m): ?>
        <div class="msg ok"><?= $m ?></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $e): ?>
        <div class="msg err"><?= $e ?></div>
    <?php endforeach; ?>

    <?php if (empty($errors)): ?>
    <div class="credentials">
        <h2>🔐 Identifiants Super Admin</h2>
        <div class="cred-row"><span class="cred-label">Email</span><span class="cred-value">admin@system.com</span></div>
        <div class="cred-row"><span class="cred-label">Mot de passe</span><span class="cred-value">Admin@1234</span></div>
    </div>
    <a href="index.php?action=login" class="btn">→ Aller à la connexion</a>
    <div class="warn">⚠️ Supprimez ce fichier <code>setup.php</code> après installation pour des raisons de sécurité.</div>
    <?php endif; ?>
</div>
</body>
</html>
