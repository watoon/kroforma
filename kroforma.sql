-- =====================================================================
-- KROFORMA : script de création de la base de données (MySQL)
-- Ce script traduit le MPD : mêmes tables, mêmes colonnes, mêmes types.
-- Moteur InnoDB (gère les clés étrangères), encodage utf8mb4 (accents).
-- =====================================================================

SET NAMES utf8mb4;   -- les accents du script sont lus correctement

DROP DATABASE IF EXISTS kroforma;
CREATE DATABASE kroforma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kroforma;

-- ---------------------------------------------------------------------
-- utilisateurs : formateurs ET administrateurs (classe abstraite
-- Utilisateur). La colonne role fait la différence.
-- ---------------------------------------------------------------------
CREATE TABLE utilisateurs (
    utilisateur_id       INT AUTO_INCREMENT PRIMARY KEY,
    nom                  VARCHAR(100) NOT NULL,
    prenom               VARCHAR(100) NOT NULL,
    email                VARCHAR(190) NOT NULL UNIQUE,
    mot_de_passe         VARCHAR(255) NOT NULL,              -- haché avec bcrypt
    role                 ENUM('FORMATEUR','ADMIN') NOT NULL DEFAULT 'FORMATEUR',
    statut               ENUM('EN_ATTENTE','ACTIF','BLOQUE','REFUSE') NOT NULL DEFAULT 'EN_ATTENTE',
    date_creation_compte DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- clients : appartiennent à un formateur (composition => CASCADE)
-- ---------------------------------------------------------------------
CREATE TABLE clients (
    client_id      INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    nom            VARCHAR(150) NOT NULL,
    siren          CHAR(9),
    contact        VARCHAR(150),
    email          VARCHAR(190),
    telephone      VARCHAR(30),
    adresse        VARCHAR(255),
    code_postal    CHAR(5),
    ville          VARCHAR(100),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(utilisateur_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- fiches_catalogue : le catalogue du formateur
-- ---------------------------------------------------------------------
CREATE TABLE fiches_catalogue (
    fiche_catalogue_id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id     INT NOT NULL,
    titre              VARCHAR(200) NOT NULL,
    objectifs          TEXT,
    public_vise        VARCHAR(255),
    duree_heures       DECIMAL(4,1) NOT NULL DEFAULT 7,
    actif              TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(utilisateur_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- formations : la classe centrale
-- client et fiche sont facultatifs (0..1) => NULL + ON DELETE SET NULL
-- ---------------------------------------------------------------------
CREATE TABLE formations (
    formation_id       INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id     INT NOT NULL,
    client_id          INT NULL,
    fiche_catalogue_id INT NULL,
    titre              VARCHAR(200) NOT NULL,
    objectifs          TEXT,
    public_vise        VARCHAR(255),
    duree_heures       DECIMAL(4,1) NOT NULL DEFAULT 7,
    date_debut         DATE,
    date_fin           DATE,
    lieu               VARCHAR(255),
    statut             ENUM('EN_PREPARATION','ACTIVE','TERMINEE') NOT NULL DEFAULT 'EN_PREPARATION',
    evaluation         TEXT,
    coordonnees_client TEXT,
    FOREIGN KEY (utilisateur_id)     REFERENCES utilisateurs(utilisateur_id)         ON DELETE CASCADE,
    FOREIGN KEY (client_id)          REFERENCES clients(client_id)                   ON DELETE SET NULL,
    FOREIGN KEY (fiche_catalogue_id) REFERENCES fiches_catalogue(fiche_catalogue_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- modules : composent une formation (composition)
-- ---------------------------------------------------------------------
CREATE TABLE modules (
    module_id    INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    titre        VARCHAR(200) NOT NULL,
    duree_heures DECIMAL(4,1) NOT NULL,
    contenu      TEXT NOT NULL,   -- contenu pédagogique : obligatoire (Qualiopi)
    FOREIGN KEY (formation_id) REFERENCES formations(formation_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- sessions : planifiées pour une formation (composition)
-- ---------------------------------------------------------------------
CREATE TABLE sessions (
    session_id   INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    date_session DATE NOT NULL,
    creneau      ENUM('MATIN','APRES_MIDI') NOT NULL,
    FOREIGN KEY (formation_id) REFERENCES formations(formation_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- stagiaires : enregistrés par un formateur
-- ---------------------------------------------------------------------
CREATE TABLE stagiaires (
    stagiaire_id   INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    nom            VARCHAR(100) NOT NULL,
    prenom         VARCHAR(100) NOT NULL,
    nom_societe    VARCHAR(150),
    email          VARCHAR(190),
    rgpd           TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(utilisateur_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- inscriptions : table d'association Formation <-> Stagiaire (many to many)
-- Clé primaire COMPOSÉE des deux clés étrangères : pas d'id à part,
-- et un stagiaire ne peut être inscrit qu'une fois à la même formation.
-- La date d'inscription appartient au LIEN.
-- ---------------------------------------------------------------------
CREATE TABLE inscriptions (
    formation_id     INT NOT NULL,
    stagiaire_id     INT NOT NULL,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (formation_id, stagiaire_id),
    FOREIGN KEY (formation_id) REFERENCES formations(formation_id) ON DELETE CASCADE,
    FOREIGN KEY (stagiaire_id) REFERENCES stagiaires(stagiaire_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- presences : table d'association Session <-> Stagiaire (« assister »)
-- Clé primaire COMPOSÉE des deux clés étrangères, comme inscriptions.
-- ---------------------------------------------------------------------
CREATE TABLE presences (
    session_id   INT NOT NULL,
    stagiaire_id INT NOT NULL,
    PRIMARY KEY (session_id, stagiaire_id),
    FOREIGN KEY (session_id)   REFERENCES sessions(session_id)     ON DELETE CASCADE,
    FOREIGN KEY (stagiaire_id) REFERENCES stagiaires(stagiaire_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- feuilles_signees : 0 ou 1 feuille par session (UNIQUE sur session_id)
-- ---------------------------------------------------------------------
CREATE TABLE feuilles_signees (
    feuille_signee_id INT AUTO_INCREMENT PRIMARY KEY,
    session_id        INT NOT NULL UNIQUE,
    nom_fichier       VARCHAR(255) NOT NULL,
    chemin_fichier    VARCHAR(255) NOT NULL,
    date_depot        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES sessions(session_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
-- Données de démonstration
-- Comptes (mots de passe hachés avec bcrypt, jamais en clair) :
--   admin@kroforma.fr      / Admin2026!
--   claire.martin@exemple.fr / Formateur2026!
-- =====================================================================
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut) VALUES
('Kroforma', 'Administrateur', 'admin@kroforma.fr',
 '$2y$10$aSFwn0zcjcurlqpcwkPyFesBmwxKew6HniQymhEYG4wEhubGE29l6', 'ADMIN', 'ACTIF'),
('Martin', 'Claire', 'claire.martin@exemple.fr',
 '$2y$10$XJSowjqj2bF.YGVI5Qv/l.rlzBymStKDFqww5Gn4tlERUeBNCAI5y', 'FORMATEUR', 'ACTIF');

INSERT INTO clients (utilisateur_id, nom, siren, contact, email, ville) VALUES
(2, 'Boulangeries Lefranc', '123456789', 'Paul Lefranc', 'contact@lefranc.example', 'Lyon');

INSERT INTO fiches_catalogue (utilisateur_id, titre, objectifs, public_vise, duree_heures) VALUES
(2, 'Initiation à Excel', 'Maîtriser les bases du tableur.', 'Salariés débutants', 14),
(2, 'Prise de parole en public', 'Gagner en aisance à l''oral.', 'Managers de proximité', 7);
