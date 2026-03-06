<?php $pageTitle = 'Gérer les Formations — EduInscription'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>📚 Formations — <?= htmlspecialchars($etablissement['nom']) ?></h1>
        <p>Gérez vos formations et les inscriptions</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('modalCreate')">+ Nouvelle Formation</button>
</div>

<div class="container">
    <?php if (empty($formations)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h2>Aucune formation</h2>
            <p>Créez votre première formation pour commencer.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper glass">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Formation</th>
                        <th>État</th>
                        <th>Inscriptions</th>
                        <th>Ouverture</th>
                        <th>Fermeture</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($formations as $f): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($f['libelle']) ?></strong>
                                <?php if ($f['coordinateur_nom']): ?>
                                    <br><small>👤 <?= htmlspecialchars($f['coordinateur_nom']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= strtolower($f['etat']) ?>">
                                    <?= $f['etat'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $f['inscriptionsOuvertes'] ? 'badge-open' : 'badge-closed' ?>">
                                    <?= $f['inscriptionsOuvertes'] ? 'Ouvertes' : 'Fermées' ?>
                                </span>
                            </td>
                            <td><?= $f['dateOuverture'] ? date('d/m/Y', strtotime($f['dateOuverture'])) : '—' ?></td>
                            <td><?= $f['dateFermeture'] ? date('d/m/Y', strtotime($f['dateFermeture'])) : '—' ?></td>
                            <td class="actions-cell">
                                <?php if ($f['etat'] !== 'Publiee'): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/index.php?action=publier_formation" style="display:inline">
                                        <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                        <button class="btn btn-sm btn-success">Publier</button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" action="<?= BASE_URL ?>/index.php?action=toggle_inscriptions" style="display:inline">
                                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                    <input type="hidden" name="ouvert" value="<?= $f['inscriptionsOuvertes'] ? '0' : '1' ?>">
                                    <button class="btn btn-sm <?= $f['inscriptionsOuvertes'] ? 'btn-warning' : 'btn-info' ?>">
                                        <?= $f['inscriptionsOuvertes'] ? 'Fermer' : 'Ouvrir' ?>
                                    </button>
                                </form>
                                <button class="btn btn-sm btn-outline" onclick='editFormation(<?= json_encode($f) ?>)'>Éditer</button>
                                <form method="POST" action="<?= BASE_URL ?>/index.php?action=delete_formation" style="display:inline"
                                      onsubmit="return confirm('Supprimer cette formation ?')">
                                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                    <button class="btn btn-sm btn-danger">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal : Créer Formation -->
<div id="modalCreate" class="modal-overlay" onclick="closeModal(event,'modalCreate')">
    <div class="modal-box glass">
        <h2>Nouvelle Formation</h2>
        <form method="POST" action="<?= BASE_URL ?>/index.php?action=create_formation">
            <?php include __DIR__ . '/form_fields.php'; ?>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModalById('modalCreate')">Annuler</button>
                <button type="submit" class="btn btn-primary">Créer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal : Éditer Formation -->
<div id="modalEdit" class="modal-overlay" onclick="closeModal(event,'modalEdit')">
    <div class="modal-box glass">
        <h2>Modifier Formation</h2>
        <form method="POST" action="<?= BASE_URL ?>/index.php?action=update_formation" id="editForm">
            <input type="hidden" name="id" id="edit_id">
            <?php include __DIR__ . '/form_fields.php'; ?>
            <div class="modal-group">
                <label>État</label>
                <select name="etat" id="edit_etat" class="form-select">
                    <option value="Brouillon">Brouillon</option>
                    <option value="Publiee">Publiée</option>
                    <option value="Archivee">Archivée</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModalById('modalEdit')">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
