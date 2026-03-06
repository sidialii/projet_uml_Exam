<?php $pageTitle = 'Mes Inscriptions — EduInscription'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>📋 Mes Inscriptions</h1>
        <p>Suivez l'état de vos dossiers de candidature</p>
    </div>
    <a href="<?= BASE_URL ?>/index.php?action=catalogue" class="btn btn-outline">+ Nouvelle Inscription</a>
</div>

<div class="container">
    <?php if (empty($inscriptions)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h2>Aucune inscription</h2>
            <p>Parcourez le catalogue pour vous inscrire à une formation.</p>
            <a href="<?= BASE_URL ?>/index.php?action=catalogue" class="btn btn-primary">Voir le catalogue</a>
        </div>
    <?php else: ?>
        <div class="cards-list">
            <?php foreach ($inscriptions as $i): ?>
                <div class="insc-card glass">
                    <div class="insc-header">
                        <div>
                            <h3><?= htmlspecialchars($i['formation_libelle']) ?></h3>
                            <p class="meta">🏛️ <?= htmlspecialchars($i['etablissement_nom']) ?></p>
                        </div>
                        <span class="statut-badge statut-<?= strtolower($i['statut']) ?>">
                            <?= statutLabel($i['statut']) ?>
                        </span>
                    </div>
                    <div class="insc-footer">
                        <span class="date">📅 Déposé le : <?= date('d/m/Y H:i', strtotime($i['dateDepot'])) ?></span>
                        <?php if ($i['dossierPDF']): ?>
                            <a href="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($i['dossierPDF']) ?>" target="_blank" class="btn btn-sm btn-outline">📄 Mon dossier</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
