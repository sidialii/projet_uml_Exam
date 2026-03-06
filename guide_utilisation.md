# 🎓 Guide d'Utilisation — EduInscription

Ce document explique comment utiliser les différentes fonctionnalités de l'application selon votre rôle.

## 🚀 Accès Rapide
- **URL Racine** : `http://localhost/projet_uml/`
- **Compte Administrateur par défaut** :
  - **Email** : `admin@system.com`
  - **Mot de passe** : `Admin@1234`

---

## 🎭 Les Rôles Utilisateurs

### 1. Super Administrateur (SA)
Le SA est responsable de la configuration initiale du réseau.
- **Gestion des Établissements** : Créer les entités (Ex: Faculté des Sciences, École Polytechnique).
- **Assignation des Admins** : Nommer un utilisateur existant comme responsable d'un établissement.

### 2. Administrateur d'Établissement (AE)
L'AE gère le contenu académique de son établissement.
- **Catalogue interne** : Créer, modifier ou supprimer des formations.
- **Workflow de publication** : 
  1. Créer la formation (*Brouillon*).
  2. Publier la formation (Visible dans le catalogue).
  3. Ouvrir les inscriptions (Permet aux candidats de postuler).
- **Validation des dossiers** : Examiner les PDF reçus et changer le statut (En cours, Accepté, Refusé).

### 3. Coordinateur (CO)
Le Coordinateur aide l'AE dans la gestion opérationnelle.
- **Gestion des dates** : Peut modifier les périodes d'ouverture/fermeture des formations qui lui sont assignées.

### 4. Candidat (CA)
L'utilisateur final qui cherche une formation.
- **Consultation** : Parcourir les formations disponibles.
- **Candidature** : Déposer un dossier (formulaire + PDF).
- **Suivi** : Voir en temps réel si son dossier est validé.

---

## 🛠️ Maintenance & Sécurité
- **Uploads** : Les dossiers sont stockés dans `src/uploads/` (PDF uniquement).
- **Base de données** : Le schéma est optimisé pour MySQL avec des contraintes d'intégrité (InnoDB).
- **Design** : L'interface utilise le *Glassmorphism* pour un aspect moderne et premium.

---
*EduInscription — Système de Gestion de Modélisation UML*
