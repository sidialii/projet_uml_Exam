<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'EduInscription' ?></title>
    <meta name="description" content="Plateforme de gestion des inscriptions aux formations.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-icon">🎓</span>
        <span class="brand-name">EduInscription</span>
    </div>
    <div class="nav-links">
        <a href="<?= BASE_URL ?>/index.php?action=catalogue" class="nav-link">Catalogue</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= BASE_URL ?>/index.php?action=dashboard" class="nav-link">Tableau de bord</a>
            <a href="<?= BASE_URL ?>/index.php?action=mes_inscriptions" class="nav-link">Mes Inscriptions</a>
            <?php if (in_array('AdminEtablissement', $_SESSION['user_roles'] ?? [])): ?>
                <a href="<?= BASE_URL ?>/index.php?action=formations" class="nav-link">Formations</a>
                <a href="<?= BASE_URL ?>/index.php?action=validation" class="nav-link">Validation</a>
            <?php endif; ?>
            <?php if (in_array('SuperAdmin', $_SESSION['user_roles'] ?? [])): ?>
                <a href="<?= BASE_URL ?>/index.php?action=etablissements" class="nav-link">Établissements</a>
            <?php endif; ?>
            <div class="nav-user">
                <span class="user-avatar"><?= strtoupper(substr($_SESSION['user_nom'], 0, 1)) ?></span>
                <span class="user-name"><?= htmlspecialchars($_SESSION['user_nom']) ?></span>
                <a href="<?= BASE_URL ?>/index.php?action=logout" class="btn-logout">Déconnexion</a>
            </div>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/index.php?action=login"    class="btn-nav btn-outline">Connexion</a>
            <a href="<?= BASE_URL ?>/index.php?action=register" class="btn-nav btn-primary">S'inscrire</a>
        <?php endif; ?>
    </div>
</nav>

<main class="main-content">
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <span>✅</span> <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <span>❌</span> <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
