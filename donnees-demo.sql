-- =====================================================================
-- KROFORMA · Données de démonstration (fictives)
-- À importer UNE SEULE FOIS, APRÈS kroforma.sql, dans la base « kroforma ».
-- phpMyAdmin : sélectionner la base kroforma > Importer > donnees-demo.sql.
--
-- Tout est inventé : entreprises, personnes, SIREN.
-- Les adresses utilisent des rues et codes postaux réels de Lyon, Villeurbanne
-- et Grenoble, mais aucune entreprise réelle n'y est visée.
-- Les e-mails finissent par « .example » (domaine réservé, jamais attribué) et
-- les téléphones utilisent les plages réservées à la fiction par l'ARCEP
-- (04 65 71 xx xx et 06 39 98 xx xx) : aucun risque de joindre quelqu'un.
--
-- Les données sont rattachées à la formatrice de démonstration Claire Martin.
-- =====================================================================
SET NAMES utf8mb4;

-- La formatrice : on récupère son numéro au lieu de l'écrire en dur
SET @formateur = (SELECT utilisateur_id FROM utilisateurs WHERE email = 'claire.martin@exemple.fr');

-- ---------------------------------------------------------------------
-- 1. Clients
-- ---------------------------------------------------------------------
-- Le client déjà présent reçoit une adresse complète
UPDATE clients SET telephone = '04 65 71 00 12', adresse = '24 rue Victor Hugo', code_postal = '69002'
WHERE nom = 'Boulangeries Lefranc' AND utilisateur_id = @formateur;

INSERT INTO clients (utilisateur_id, nom, siren, contact, email, telephone, adresse, code_postal, ville) VALUES
(@formateur, 'Menuiserie Vasseur', '914275380', 'Thomas Vasseur', 'contact@menuiserie-vasseur.example', '04 65 71 00 27', '8 avenue Jean Jaurès', '69007', 'Lyon'),
(@formateur, 'Cabinet Garnier Expertise Comptable', '897341562', 'Nathalie Garnier', 'n.garnier@cabinet-garnier.example', '04 65 71 00 35', '15 cours Lafayette', '69003', 'Lyon'),
(@formateur, 'Transports Rambert', '853920147', 'Julien Rambert', 'j.rambert@transports-rambert.example', '04 65 71 00 48', '42 route de Vienne', '69008', 'Lyon'),
(@formateur, 'Résidence Les Tilleuls', '922648315', 'Isabelle Perrin', 'direction@residence-tilleuls.example', '04 65 71 00 56', '3 rue Jean Moulin', '69100', 'Villeurbanne'),
(@formateur, 'Imprimerie Dauphin', '879513264', 'Marc Dauphin', 'marc.dauphin@imprimerie-dauphin.example', '04 65 71 00 63', '5 rue Félix Poulat', '38000', 'Grenoble');

-- ---------------------------------------------------------------------
-- 2. Fiches du catalogue (en plus d'« Initiation à Excel » et « Prise de parole »)
-- ---------------------------------------------------------------------
INSERT INTO fiches_catalogue (utilisateur_id, titre, objectifs, public_vise, duree_heures) VALUES
(@formateur, 'Excel perfectionnement : tableaux croisés dynamiques',
 'Analyser des données avec les tableaux croisés dynamiques, les fonctions RECHERCHEX et SI imbriquées.',
 'Utilisateurs réguliers d''Excel', 14),
(@formateur, 'Gestion du temps et des priorités',
 'Identifier ses « voleurs de temps », hiérarchiser ses tâches et planifier sa semaine.',
 'Tout salarié', 7),
(@formateur, 'Accueil client et relation téléphonique',
 'Accueillir avec professionnalisme, au comptoir comme au téléphone, et gérer un client mécontent.',
 'Personnel d''accueil et commerciaux', 7),
(@formateur, 'Word : documents professionnels',
 'Mettre en forme des courriers et rapports : styles, sommaire automatique, publipostage.',
 'Assistants et secrétaires', 14);

-- ---------------------------------------------------------------------
-- 3. Stagiaires (nom de leur société = un client ci-dessus), RGPD accepté
-- ---------------------------------------------------------------------
INSERT INTO stagiaires (utilisateur_id, nom, prenom, nom_societe, email, rgpd) VALUES
(@formateur, 'Roussel',   'Camille',  'Cabinet Garnier Expertise Comptable', 'camille.roussel@cabinet-garnier.example', 1),
(@formateur, 'Benoît',    'Antoine',  'Cabinet Garnier Expertise Comptable', 'antoine.benoit@cabinet-garnier.example', 1),
(@formateur, 'Lambert',   'Sophie',   'Cabinet Garnier Expertise Comptable', 'sophie.lambert@cabinet-garnier.example', 1),
(@formateur, 'Fontaine',  'Hugo',     'Menuiserie Vasseur',                  'hugo.fontaine@menuiserie-vasseur.example', 1),
(@formateur, 'Marchand',  'Élodie',   'Menuiserie Vasseur',                  'elodie.marchand@menuiserie-vasseur.example', 1),
(@formateur, 'Girard',    'Kevin',    'Menuiserie Vasseur',                  'kevin.girard@menuiserie-vasseur.example', 1),
(@formateur, 'Carpentier','Laura',    'Menuiserie Vasseur',                  'laura.carpentier@menuiserie-vasseur.example', 1),
(@formateur, 'Mercier',   'Nicolas',  'Transports Rambert',                  'nicolas.mercier@transports-rambert.example', 1),
(@formateur, 'Bonnet',    'Aurélie',  'Transports Rambert',                  'aurelie.bonnet@transports-rambert.example', 1),
(@formateur, 'Chevalier', 'Mehdi',    'Transports Rambert',                  'mehdi.chevalier@transports-rambert.example', 1),
(@formateur, 'Gauthier',  'Manon',    'Résidence Les Tilleuls',              'manon.gauthier@residence-tilleuls.example', 1),
(@formateur, 'Renaud',    'Sandrine', 'Résidence Les Tilleuls',              'sandrine.renaud@residence-tilleuls.example', 1),
(@formateur, 'Faure',     'Lucas',    'Imprimerie Dauphin',                  'lucas.faure@imprimerie-dauphin.example', 1),
(@formateur, 'Lefranc',   'Pauline',  'Boulangeries Lefranc',                'pauline.lefranc@lefranc.example', 1),
(@formateur, 'Da Silva',  'Bruno',    'Boulangeries Lefranc',                'bruno.dasilva@lefranc.example', 1);

-- ---------------------------------------------------------------------
-- 4. Formations
-- Chaque formation : INSERT, puis on garde son numéro (LAST_INSERT_ID)
-- pour ajouter ses modules, ses sessions, ses inscriptions et ses présences.
-- ---------------------------------------------------------------------

-- A. ACTIVE, sessions passées : feuille signée à déposer (visible au tableau de bord)
INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise, duree_heures,
                        date_debut, date_fin, lieu, statut, coordonnees_client)
SELECT @formateur, c.client_id, f.fiche_catalogue_id, f.titre, f.objectifs, f.public_vise, f.duree_heures,
       '2026-12-03', '2026-12-03', '15 cours Lafayette, 69003 Lyon (salle de réunion du cabinet)', 'ACTIVE',
       'Nathalie Garnier · 04 65 71 00 35'
FROM clients c, fiches_catalogue f
WHERE c.nom = 'Cabinet Garnier Expertise Comptable' AND c.utilisateur_id = @formateur
  AND f.titre = 'Prise de parole en public' AND f.utilisateur_id = @formateur LIMIT 1;
SET @fa = LAST_INSERT_ID();
INSERT INTO modules (formation_id, titre, duree_heures, contenu) VALUES
(@fa, 'Se préparer à prendre la parole', 3.5, 'Gérer le trac : respiration et ancrage.\nStructurer un message en 3 idées clés.\nExercice : présentation de 2 minutes filmée.'),
(@fa, 'Captiver son auditoire', 3.5, 'Voix, regard et gestuelle.\nRépondre aux questions difficiles.\nMise en situation : présentation d''un dossier client.');
INSERT INTO sessions (formation_id, date_session, creneau) VALUES
(@fa, '2026-12-03', 'MATIN'), (@fa, '2026-12-03', 'APRES_MIDI');
INSERT INTO inscriptions (formation_id, stagiaire_id, date_inscription)
SELECT @fa, stagiaire_id, '2026-11-20 10:00:00' FROM stagiaires
WHERE utilisateur_id = @formateur AND nom_societe = 'Cabinet Garnier Expertise Comptable';
INSERT INTO presences (session_id, stagiaire_id)
SELECT s.session_id, i.stagiaire_id FROM sessions s JOIN inscriptions i ON i.formation_id = s.formation_id
WHERE s.formation_id = @fa;

-- B. ACTIVE, 2 jours complets : 4 demi-journées à déposer
INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise, duree_heures,
                        date_debut, date_fin, lieu, statut, coordonnees_client)
SELECT @formateur, c.client_id, f.fiche_catalogue_id, f.titre, f.objectifs, f.public_vise, f.duree_heures,
       '2026-12-08', '2026-12-09', '8 avenue Jean Jaurès, 69007 Lyon (bureau de l''atelier)', 'ACTIVE',
       'Thomas Vasseur · 04 65 71 00 27'
FROM clients c, fiches_catalogue f
WHERE c.nom = 'Menuiserie Vasseur' AND c.utilisateur_id = @formateur
  AND f.titre = 'Initiation à Excel' AND f.utilisateur_id = @formateur LIMIT 1;
SET @fb = LAST_INSERT_ID();
INSERT INTO modules (formation_id, titre, duree_heures, contenu) VALUES
(@fb, 'Découvrir Excel', 3.5, 'Interface, classeurs et feuilles.\nSaisir et mettre en forme des données.\nExercice : liste des fournisseurs de l''atelier.'),
(@fb, 'Calculer avec les formules', 3.5, 'Opérations, SOMME, MOYENNE, références relatives et absolues.\nExercice : calcul d''un devis de menuiserie.'),
(@fb, 'Organiser ses données', 3.5, 'Trier, filtrer, mise en forme conditionnelle.\nExercice : suivi des commandes clients.'),
(@fb, 'Présenter avec des graphiques', 3.5, 'Créer et personnaliser un graphique, mise en page et impression.\nÉvaluation finale : QCM et cas pratique.');
INSERT INTO sessions (formation_id, date_session, creneau) VALUES
(@fb, '2026-12-08', 'MATIN'), (@fb, '2026-12-08', 'APRES_MIDI'),
(@fb, '2026-12-09', 'MATIN'), (@fb, '2026-12-09', 'APRES_MIDI');
INSERT INTO inscriptions (formation_id, stagiaire_id, date_inscription)
SELECT @fb, stagiaire_id, '2026-11-25 14:30:00' FROM stagiaires
WHERE utilisateur_id = @formateur AND nom_societe = 'Menuiserie Vasseur';
INSERT INTO presences (session_id, stagiaire_id)
SELECT s.session_id, i.stagiaire_id FROM sessions s JOIN inscriptions i ON i.formation_id = s.formation_id
WHERE s.formation_id = @fb;

-- C. ACTIVE, à venir (visible dans « Prochaines sessions »)
INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise, duree_heures,
                        date_debut, date_fin, lieu, statut, coordonnees_client)
SELECT @formateur, c.client_id, f.fiche_catalogue_id, f.titre, f.objectifs, f.public_vise, f.duree_heures,
       '2027-01-12', '2027-01-12', '42 route de Vienne, 69008 Lyon (salle de pause, 1er étage)', 'ACTIVE',
       'Julien Rambert · 04 65 71 00 48'
FROM clients c, fiches_catalogue f
WHERE c.nom = 'Transports Rambert' AND c.utilisateur_id = @formateur
  AND f.titre = 'Gestion du temps et des priorités' AND f.utilisateur_id = @formateur LIMIT 1;
SET @fc = LAST_INSERT_ID();
INSERT INTO modules (formation_id, titre, duree_heures, contenu) VALUES
(@fc, 'Faire le point sur son temps', 3.5, 'Autodiagnostic : où passe mon temps ?\nLes voleurs de temps : interruptions, réunions, e-mails.'),
(@fc, 'Prioriser et planifier', 3.5, 'Matrice urgent / important.\nPlanifier sa semaine et protéger ses plages de travail.\nPlan d''action personnel.');
INSERT INTO sessions (formation_id, date_session, creneau) VALUES
(@fc, '2027-01-12', 'MATIN'), (@fc, '2027-01-12', 'APRES_MIDI');
INSERT INTO inscriptions (formation_id, stagiaire_id, date_inscription)
SELECT @fc, stagiaire_id, '2026-12-02 09:15:00' FROM stagiaires
WHERE utilisateur_id = @formateur AND nom_societe = 'Transports Rambert';
INSERT INTO presences (session_id, stagiaire_id)
SELECT s.session_id, i.stagiaire_id FROM sessions s JOIN inscriptions i ON i.formation_id = s.formation_id
WHERE s.formation_id = @fc;

-- D. EN PRÉPARATION : programme complet, 1 session sur 2 planifiée (étape 2 à finir)
INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise, duree_heures,
                        date_debut, date_fin, lieu, statut, coordonnees_client)
SELECT @formateur, c.client_id, f.fiche_catalogue_id, f.titre, f.objectifs, f.public_vise, f.duree_heures,
       '2027-01-19', '2027-01-20', '3 rue Jean Moulin, 69100 Villeurbanne (salle d''animation)', 'EN_PREPARATION',
       'Isabelle Perrin · 04 65 71 00 56'
FROM clients c, fiches_catalogue f
WHERE c.nom = 'Résidence Les Tilleuls' AND c.utilisateur_id = @formateur
  AND f.titre = 'Accueil client et relation téléphonique' AND f.utilisateur_id = @formateur LIMIT 1;
SET @fd = LAST_INSERT_ID();
INSERT INTO modules (formation_id, titre, duree_heures, contenu) VALUES
(@fd, 'Accueillir au comptoir', 3.5, 'Les 4 × 20 de l''accueil.\nPosture, sourire, reformulation.\nJeux de rôle : accueil d''une famille de résident.'),
(@fd, 'Le téléphone et les situations difficiles', 3.5, 'Décrocher, filtrer, prendre un message.\nGérer un appelant mécontent : la méthode CRAC.\nMises en situation enregistrées.');
INSERT INTO sessions (formation_id, date_session, creneau) VALUES (@fd, '2027-01-19', 'MATIN');
INSERT INTO inscriptions (formation_id, stagiaire_id, date_inscription)
SELECT @fd, stagiaire_id, '2026-12-09 16:00:00' FROM stagiaires
WHERE utilisateur_id = @formateur AND nom_societe = 'Résidence Les Tilleuls';
INSERT INTO presences (session_id, stagiaire_id)
SELECT s.session_id, i.stagiaire_id FROM sessions s JOIN inscriptions i ON i.formation_id = s.formation_id
WHERE s.formation_id = @fd;

-- E. EN PRÉPARATION : vient d'être créée, tout reste à faire
INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise, duree_heures,
                        date_debut, date_fin, lieu, statut, coordonnees_client)
SELECT @formateur, c.client_id, f.fiche_catalogue_id, f.titre, f.objectifs, f.public_vise, f.duree_heures,
       '2027-02-04', '2027-02-05', '5 rue Félix Poulat, 38000 Grenoble', 'EN_PREPARATION',
       'Marc Dauphin · 04 65 71 00 63'
FROM clients c, fiches_catalogue f
WHERE c.nom = 'Imprimerie Dauphin' AND c.utilisateur_id = @formateur
  AND f.titre = 'Excel perfectionnement : tableaux croisés dynamiques' AND f.utilisateur_id = @formateur LIMIT 1;

-- F. EN PRÉPARATION, SUR MESURE (pas de fiche catalogue) : programme fait, sessions à planifier
INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise, duree_heures,
                        date_debut, date_fin, lieu, statut, coordonnees_client)
SELECT @formateur, c.client_id, NULL, 'Logiciel de caisse et suivi des stocks',
       'Encaisser, clôturer la caisse et suivre les stocks de matières premières avec le logiciel du magasin.',
       'Vendeuses et responsables de boutique', 7,
       '2027-01-26', '2027-01-26', '24 rue Victor Hugo, 69002 Lyon (boutique)', 'EN_PREPARATION',
       'Paul Lefranc · 04 65 71 00 12'
FROM clients c
WHERE c.nom = 'Boulangeries Lefranc' AND c.utilisateur_id = @formateur LIMIT 1;
SET @ff = LAST_INSERT_ID();
INSERT INTO modules (formation_id, titre, duree_heures, contenu) VALUES
(@ff, 'Encaisser et clôturer la caisse', 3.5, 'Ventes, remises, moyens de paiement.\nClôture journalière et ticket Z.\nExercice sur la caisse de formation.'),
(@ff, 'Suivre les stocks', 3.5, 'Entrées de marchandises, inventaire, alertes de stock bas.\nCas pratique : inventaire de fin de mois.');
