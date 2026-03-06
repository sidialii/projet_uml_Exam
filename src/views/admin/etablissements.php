<?php $pageTitle = 'Gestion des Établissements — EduInscription'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-content">
        <h1>🏛️ Établissements</h1>
        <p>Gérez les établissements et leurs administrateurs</p>
    </div>
    <button class="btn btn-primary" onclick="openModal('modalCreate')">+ Nouvel Établissement</button>
</div>

<div class="container">
    <?php if (empty($etablissements)): ?>
        <div class="empty-state">
            <div class="empty-icon">🏛️</div>
            <h2>Aucun établissement</h2>
        </div>
    <?php else: ?>
        <div class="table-wrapper glass">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Code</th>
                        <th>Admin</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($etablissements as $e): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($e['nom']) ?></strong></td>
                            <td><code class="code-tag"><?= htmlspecialchars($e['code']) ?></code></td>
                            <td>
                                <?php if ($e['admin_nom']): ?>
                                    <?= htmlspecialchars($e['admin_nom']) ?><br>
                                    <small><?= htmlspecialchars($e['admin_email']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">Non assigné</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($e['created_at'])) ?></td>
                            <td class="actions-cell">
                                <button class="btn btn-sm btn-outline" onclick='editEtab(<?= json_encode($e) ?>)'>Éditer</button>
                                <form method="POST" action="<?= BASE_URL ?>/index.php?action=delete_etablissement" style="display:inline"
                                      onsubmit="return confirm('Supprimer cet établissement ?')">
                                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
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

<!-- Modal : Créer Établissement -->
<div id="modalCreate" class="modal-overlay" onclick="closeModal(event,'modalCreate')">
    <div class="modal-box glass">
        <h2>Nouvel Établissement</h2>
        <form method="POST" action="<?= BASE_URL ?>/index.php?action=create_etablissement">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" placeholder="Nom de l'établissement" required class="form-input">
            </div>
            <div class="form-group">
                <label>Code *</label>
                <input type="text" name="code" placeholder="ETB001" required class="form-input">
            </div>
            <div class="form-group">
                <label>Admin assigné</label>
                <select name="admin_id" class="form-select">
                    <option value="">— Choisir un utilisateur —</option>
                    <?php foreach ($utilisateurs as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nom']) ?> — <?= htmlspecialchars($u['email']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModalById('modalCreate')">Annuler</button>
                <button type="submit" class="btn btn-primary">Créer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal : Éditer Établissement -->
<div id="modalEdit" class="modal-overlay" onclick="closeModal(event,'modalEdit')">
    <div class="modal-box glass">
        <h2>Modifier l'Établissement</h2>
        <form method="POST" action="<?= BASE_URL ?>/index.php?action=update_etablissement">
            <input type="hidden" name="id" id="etab_id">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" id="etab_nom" required class="form-input">
            </div>
            <div class="form-group">
                <label>Code *</label>
                <input type="text" name="code" id="etab_code" required class="form-input">
            </div>
            <div class="form-group">
                <label>Admin assigné</label>
                <select name="admin_id" id="etab_admin" class="form-select">
                    <option value="">— Aucun —</option>
                    <?php foreach ($utilisateurs as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nom']) ?> — <?= htmlspecialchars($u['email']) ?></option>
                    <?php endforeach; ?>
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
