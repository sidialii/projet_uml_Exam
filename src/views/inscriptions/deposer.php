<?php $pageTitle = 'Déposer un Dossier — EduInscription'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>📋 Déposer un Dossier</h1>
        <p>Inscrivez-vous à la formation ci-dessous</p>
    </div>
</div>

<div class="container">
    <div class="form-card glass">
        <div class="formation-info">
            <h2><?= htmlspecialchars($formation['libelle']) ?></h2>
            <p class="meta">🏛️ <?= htmlspecialchars($formation['etablissement_nom']) ?></p>
            <?php if ($formation['description']): ?>
                <p class="description"><?= nl2br(htmlspecialchars($formation['description'])) ?></p>
            <?php endif; ?>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Ouverture</span>
                    <span class="info-value"><?= $formation['dateOuverture'] ? date('d/m/Y H:i', strtotime($formation['dateOuverture'])) : '—' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fermeture</span>
                    <span class="info-value"><?= $formation['dateFermeture'] ? date('d/m/Y H:i', strtotime($formation['dateFermeture'])) : '—' ?></span>
                </div>
            </div>
        </div>

        <hr class="divider">

        <form action="<?= BASE_URL ?>/index.php?action=soumettre" method="POST" enctype="multipart/form-data" class="inscription-form">
            <input type="hidden" name="formation_id" value="<?= $formation['id'] ?>">

            <div class="form-group">
                <label for="dossierPDF">📎 Dossier de candidature (PDF)</label>
                <div class="file-upload-area" id="dropZone">
                    <input type="file" id="dossierPDF" name="dossierPDF" accept=".pdf" class="file-input" onchange="updateFileName(this)">
                    <div class="file-upload-content">
                        <div class="upload-icon">📄</div>
                        <p id="fileLabel">Glissez votre PDF ici ou <strong>cliquez pour parcourir</strong></p>
                        <p class="upload-hint">Format PDF uniquement</p>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= BASE_URL ?>/index.php?action=catalogue" class="btn btn-outline">← Retour</a>
                <button type="submit" class="btn btn-primary">Soumettre mon dossier 🚀</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
