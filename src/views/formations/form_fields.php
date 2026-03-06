<div class="form-group">
    <label>Libellé *</label>
    <input type="text" name="libelle" id="edit_libelle" placeholder="Nom de la formation" required class="form-input">
</div>
<div class="form-group">
    <label>Description</label>
    <textarea name="description" id="edit_description" rows="3" placeholder="Description..." class="form-textarea"></textarea>
</div>
<div class="form-row">
    <div class="form-group">
        <label>Date d'ouverture</label>
        <input type="datetime-local" name="dateOuverture" id="edit_dateOuverture" class="form-input">
    </div>
    <div class="form-group">
        <label>Date de fermeture</label>
        <input type="datetime-local" name="dateFermeture" id="edit_dateFermeture" class="form-input">
    </div>
</div>
<div class="form-group">
    <label>Coordinateur</label>
    <select name="coordinateur_id" id="edit_coordinateur_id" class="form-select">
        <option value="">— Aucun —</option>
        <?php foreach ($coordinateurs as $u): ?>
            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nom']) ?> (<?= htmlspecialchars($u['roles']) ?>)</option>
        <?php endforeach; ?>
    </select>
</div>
