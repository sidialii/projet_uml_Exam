<?php $pageTitle = 'Tableau de bord — EduInscription'; ?>
<?php require __DIR__ . '/layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>👋 Bonjour, <?= htmlspecialchars($_SESSION['user_nom']) ?></h1>
        <p>Rôles : <?= implode(', ', array_map('htmlspecialchars', $_SESSION['user_roles'] ?? ['Candidat'])) ?></p>
    </div>
</div>

<div class="container">
    <div class="dashboard-grid">

        <!-- Carte Catalogue -->
        <a href="<?= BASE_URL ?>/index.php?action=catalogue" class="dash-card glass">
            <div class="dash-icon">🎓</div>
            <h3>Catalogue</h3>
            <p>Parcourir les formations disponibles</p>
        </a>

        <?php if (in_array('Candidat', $_SESSION['user_roles'] ?? [])): ?>
        <a href="<?= BASE_URL ?>/index.php?action=mes_inscriptions" class="dash-card glass">
            <div class="dash-icon">📋</div>
            <h3>Mes Inscriptions</h3>
            <p>Suivre l'état de mes dossiers</p>
        </a>
        <?php endif; ?>

        <?php if (in_array('AdminEtablissement', $_SESSION['user_roles'] ?? [])): ?>
        <a href="<?= BASE_URL ?>/index.php?action=formations" class="dash-card glass">
            <div class="dash-icon">📚</div>
            <h3>Gérer Formations</h3>
            <p>Créer, modifier et publier des formations</p>
        </a>
        <a href="<?= BASE_URL ?>/index.php?action=validation" class="dash-card glass">
            <div class="dash-icon">✅</div>
            <h3>Valider Dossiers</h3>
            <p>Accepter ou rejeter les candidatures</p>
        </a>
        <?php endif; ?>

        <?php if (in_array('SuperAdmin', $_SESSION['user_roles'] ?? [])): ?>
        <a href="<?= BASE_URL ?>/index.php?action=etablissements" class="dash-card glass">
            <div class="dash-icon">🏛️</div>
            <h3>Établissements</h3>
            <p>Gérer les établissements et leurs admins</p>
        </a>
        <?php endif; ?>

    </div>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
