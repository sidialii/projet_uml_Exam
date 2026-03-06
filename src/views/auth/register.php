<?php $pageTitle = "S'inscrire — EduInscription"; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-container">
    <div class="auth-card glass">
        <div class="auth-header">
            <div class="auth-icon">✨</div>
            <h1>Créer un compte</h1>
            <p>Rejoignez la plateforme EduInscription</p>
        </div>

        <form action="<?= BASE_URL ?>/index.php?action=register" method="POST" class="auth-form">
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required>
            </div>
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-password">
                    <input type="password" id="password" name="password" placeholder="••••••••" required minlength="8">
                    <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">👁</button>
                </div>
            </div>
            <div class="form-group">
                <label for="confirm">Confirmer le mot de passe</label>
                <div class="input-password">
                    <input type="password" id="confirm" name="confirm" placeholder="••••••••" required>
                    <button type="button" class="toggle-pass" onclick="togglePassword('confirm', this)">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Créer mon compte</button>
        </form>

        <div class="auth-footer">
            <p>Déjà inscrit ? <a href="<?= BASE_URL ?>/index.php?action=login">Se connecter</a></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
