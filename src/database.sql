-- ============================================================
--  Base de données : projet_uml
--  Basé sur le diagramme de classes UML
-- ============================================================
CREATE DATABASE IF NOT EXISTS projet_uml CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE projet_uml;

-- ------------------------------------------------------------
-- Table : roles
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table : utilisateurs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table pivot : utilisateur_roles  (Utilisateur 1..* -- 1..* Role)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateur_roles (
    utilisateur_id INT NOT NULL,
    role_id INT NOT NULL,
    PRIMARY KEY (utilisateur_id, role_id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id)        REFERENCES roles(id)        ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table : etablissements
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS etablissements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    code VARCHAR(50) NOT NULL UNIQUE,
    admin_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Table : formations  (Etablissement 1 *-- 0..* Formation)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(200) NOT NULL,
    description TEXT,
    etat ENUM('Brouillon','Publiee','Archivee') DEFAULT 'Brouillon',
    dateOuverture DATETIME NULL,
    dateFermeture DATETIME NULL,
    inscriptionsOuvertes TINYINT(1) DEFAULT 0,
    etablissement_id INT NOT NULL,
    coordinateur_id  INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (etablissement_id) REFERENCES etablissements(id) ON DELETE CASCADE,
    FOREIGN KEY (coordinateur_id)  REFERENCES utilisateurs(id)   ON DELETE SET NULL
);

-- ------------------------------------------------------------
-- Table : inscriptions  (Formation 1 -- 0..* Inscription)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dateDepot DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('Preinscription','Soumis','EnCours','Accepte','Refuse','Inscrit') DEFAULT 'Preinscription',
    dossierPDF VARCHAR(255) NULL,
    utilisateur_id INT NOT NULL,
    formation_id   INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)  ON DELETE CASCADE,
    FOREIGN KEY (formation_id)   REFERENCES formations(id)    ON DELETE CASCADE
);

-- ============================================================
--  Données initiales
-- ============================================================
INSERT IGNORE INTO roles (libelle) VALUES
    ('SuperAdmin'),
    ('AdminEtablissement'),
    ('Coordinateur'),
    ('Candidat');

-- Super Admin par défaut  (mot de passe : Admin@1234)
INSERT IGNORE INTO utilisateurs (id, nom, email, password) VALUES
    (1, 'Super Admin', 'admin@system.com',
     '$2y$10$E5J5eA/PfVmmXAkR3k0.nOQyjCn3OGT2rWO5MpNeEqj3wZQ./lGOu');

INSERT IGNORE INTO utilisateur_roles (utilisateur_id, role_id)
    SELECT 1, id FROM roles WHERE libelle = 'SuperAdmin';
