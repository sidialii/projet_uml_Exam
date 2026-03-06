<?php $pageTitle = 'Connexion — EduInscription'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-container">
    <div class="auth-card glass">
        <div class="auth-header">
            <div class="auth-icon">🔐</div>
            <h1>Connexion</h1>
            <p>Accédez à votre espace personnel</p>
        </div>

        <form action="<?= BASE_URL ?>/index.php?action=login" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-password">
                    <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Se connecter</button>
        </form>

        <div class="auth-footer">
            <p>Pas encore de compte ? <a href="<?= BASE_URL ?>/index.php?action=register">Créer un compte</a></p>
        </div>

        <div class="demo-credentials">
            <p><strong>Super Admin :</strong> admin@system.com / Admin@1234</p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
