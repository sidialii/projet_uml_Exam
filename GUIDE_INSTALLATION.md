# 🛠️ Guide d'Installation — EduInscription

Ce guide est destiné à l'administrateur système pour installer l'application sur un serveur local (WampServer, XAMPP) pour la première fois.

---

## 📋 Pré-requis
- **Serveur Web** : WampServer (recommandé), XAMPP ou Laragon.
- **PHP** : Version 8.0 ou supérieure.
- **MySQL/MariaDB** : Version 5.7 ou supérieure.

---

## 🚀 Étape 1 : Préparation de la Base de Données
1. Lancez **WampServer**.
2. Ouvrez **phpMyAdmin** (`http://localhost/phpmyadmin/`).
3. Cliquez sur l'onglet **"Nouvelle base de données"**.
4. Nommez la base : `projet_uml`.
5. Choisissez l'interclassement : `utf8mb4_unicode_ci`.

---

## ⚙️ Étape 2 : Installation Automatisée (Recommandé)
Nous avons inclus un script qui configure tout pour vous (tables + compte admin).
1. Ouvrez votre navigateur.
2. Accédez à l'URL suivante :
   `http://localhost/projet_uml/src/setup.php`
3. Le script va afficher des messages de succès pour chaque table créée.
4. **Important** : Une fois terminé, supprimez le fichier `src/setup.php` pour sécuriser votre installation.

---

## 💾 Étape 2 (Alternative) : Importation Manuelle
Si vous préférez le faire manuellement :
1. Dans phpMyAdmin, sélectionnez la base `projet_uml`.
2. Cliquez sur l'onglet **"Importer"**.
3. Choisissez le fichier : `src/database.sql`.
4. Cliquez sur **"Exécuter"**.

---

## 🔐 Étape 3 : Première Connexion
1. Accédez à l'application : `http://localhost/projet_uml/`.
2. Cliquez sur le bouton "Connexion" en haut à droite.
3. Utilisez les identifiants de secours suivants :
   - **Email** : `admin@system.com`
   - **Mot de passe** : `Admin@1234`

---

## 📁 Étape 4 : Permissions des Dossiers
Assurez-vous que le serveur a les droits d'écriture sur le dossier suivant pour permettre l'upload des fichiers PDF :
`c:\wamp64\www\projet_uml\src\uploads\`

---

## 🔧 Étape 5 : Configuration (Si nécessaire)
Si vos identifiants MySQL sont différents de ceux par défaut (`root` sans mot de passe), modifiez le fichier :
`src/config/database.php`

```php
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');
```

---
*Félicitations ! Votre application est maintenant opérationnelle.*
