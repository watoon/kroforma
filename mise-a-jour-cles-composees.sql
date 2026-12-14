-- =====================================================================
-- KROFORMA · Mise à jour : clés primaires COMPOSÉES pour les tables
-- d'association « inscriptions » et « presences » (plus d'id à part).
-- À importer UNE SEULE FOIS dans la base « kroforma » déjà installée :
-- phpMyAdmin > base kroforma > Importer > mise-a-jour-cles-composees.sql
-- Inutile après une installation neuve avec kroforma.sql.
-- Vos données sont conservées : seule la colonne id est retirée.
-- =====================================================================

-- inscriptions : (formation_id, stagiaire_id) devient la clé primaire
ALTER TABLE inscriptions MODIFY inscription_id INT NOT NULL;   -- retire l'AUTO_INCREMENT
ALTER TABLE inscriptions
    DROP PRIMARY KEY,
    DROP COLUMN inscription_id,
    ADD PRIMARY KEY (formation_id, stagiaire_id);
ALTER TABLE inscriptions DROP INDEX formation_id;              -- l'ancien UNIQUE, devenu inutile

-- presences : (session_id, stagiaire_id) devient la clé primaire
ALTER TABLE presences MODIFY presence_id INT NOT NULL;
ALTER TABLE presences
    DROP PRIMARY KEY,
    DROP COLUMN presence_id,
    ADD PRIMARY KEY (session_id, stagiaire_id);
ALTER TABLE presences DROP INDEX session_id;
