<?php $pageTitle = 'Validation des Dossiers — EduInscription'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>✅ Validation des Dossiers</h1>
        <p>Gérez les candidatures de votre établissement</p>
    </div>
</div>

<div class="container">
    <!-- Filtres par statut -->
    <div class="filter-bar">
        <button class="filter-btn active" data-filter="all">Tous (<?= count($inscriptions) ?>)</button>
        <?php
        $statuts = array_count_values(array_column($inscriptions, 'statut'));
        foreach ($statuts as $s => $count):
        ?>
            <button class="filter-btn" data-filter="<?= strtolower($s) ?>"><?= $s ?> (<?= $count ?>)</button>
        <?php endforeach; ?>
    </div>

    <?php if (empty($inscriptions)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h2>Aucun dossier reçu</h2>
        </div>
    <?php else: ?>
        <div class="table-wrapper glass">
            <table class="data-table" id="validationTable">
                <thead>
                    <tr>
                        <th>Candidat</th>
                        <th>Formation</th>
                        <th>Date dépôt</th>
                        <th>Dossier</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inscriptions as $i): ?>
                        <tr data-statut="<?= strtolower($i['statut']) ?>">
                            <td>
                                <strong><?= htmlspecialchars($i['candidat_nom']) ?></strong><br>
                                <small><?= htmlspecialchars($i['candidat_email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($i['formation_libelle']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($i['dateDepot'])) ?></td>
                            <td>
                                <?php if ($i['dossierPDF']): ?>
                                    <a href="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($i['dossierPDF']) ?>" target="_blank" class="btn btn-sm btn-outline">📄 Voir</a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="statut-badge statut-<?= strtolower($i['statut']) ?>">
                                    <?= statutLabel($i['statut']) ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <form method="POST" action="<?= BASE_URL ?>/index.php?action=changer_statut" style="display:flex;gap:4px;flex-wrap:wrap">
                                    <input type="hidden" name="id" value="<?= $i['id'] ?>">
                                    <?php if ($i['statut'] === 'Soumis'): ?>
                                        <button name="statut" value="EnCours" class="btn btn-sm btn-info">En revue</button>
                                    <?php endif; ?>
                                    <?php if (in_array($i['statut'], ['Soumis','EnCours'])): ?>
                                        <button name="statut" value="Accepte" class="btn btn-sm btn-success">Accepter</button>
                                        <button name="statut" value="Refuse" class="btn btn-sm btn-danger">Refuser</button>
                                    <?php endif; ?>
                                    <?php if ($i['statut'] === 'Accepte'): ?>
                                        <button name="statut" value="Inscrit" class="btn btn-sm btn-primary">Inscrire</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
