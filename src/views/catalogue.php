<?php $pageTitle = 'Catalogue des Formations — EduInscription'; ?>
<?php require __DIR__ . '/layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>🎓 Catalogue des Formations</h1>
        <p>Découvrez toutes les formations disponibles et inscrivez-vous dès maintenant</p>
    </div>
</div>

<div class="container">
    <?php if (empty($formations)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h2>Aucune formation disponible</h2>
            <p>Il n'y a actuellement aucune formation ouverte aux inscriptions.</p>
        </div>
    <?php else: ?>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 Rechercher une formation..." class="search-input" oninput="filterCards()">
        </div>

        <div class="cards-grid" id="formationsGrid">
            <?php foreach ($formations as $f): ?>
                <div class="card glass formation-card" data-search="<?= strtolower(htmlspecialchars($f['libelle'] . ' ' . $f['etablissement_nom'])) ?>">
                    <div class="card-badge badge-open">Inscriptions ouvertes</div>
                    <div class="card-icon">📚</div>
                    <h3 class="card-title"><?= htmlspecialchars($f['libelle']) ?></h3>
                    <p class="card-meta">🏛️ <?= htmlspecialchars($f['etablissement_nom']) ?></p>
                    <?php if ($f['coordinateur_nom']): ?>
                        <p class="card-meta">👤 <?= htmlspecialchars($f['coordinateur_nom']) ?></p>
                    <?php endif; ?>
                    <?php if ($f['description']): ?>
                        <p class="card-text"><?= nl2br(htmlspecialchars(substr($f['description'], 0, 150))) ?>...</p>
                    <?php endif; ?>
                    <div class="card-dates">
                        <?php if ($f['dateFermeture']): ?>
                            <span class="date-tag">⏰ Fermeture : <?= date('d/m/Y', strtotime($f['dateFermeture'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-actions">
                        <?php if (isset($_SESSION['user_id']) && in_array('Candidat', $_SESSION['user_roles'] ?? [])): ?>
                            <a href="<?= BASE_URL ?>/index.php?action=deposer&formation_id=<?= $f['id'] ?>" class="btn btn-primary">
                                S'inscrire →
                            </a>
                        <?php elseif (!isset($_SESSION['user_id'])): ?>
                            <a href="<?= BASE_URL ?>/index.php?action=register" class="btn btn-outline">
                                Créer un compte
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
