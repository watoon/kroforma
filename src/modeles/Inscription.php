<?php
/**
 * MODÈLE : Inscription (classe d'association Formation <-> Stagiaire)
 *
 * Comme la fiche d'emprunt d'une bibliothèque : la date d'inscription
 * n'appartient ni au stagiaire, ni à la formation, mais au LIEN.
 * Table : inscriptions, clé primaire composée (formation_id, stagiaire_id) : pas de doublon
 */
class Inscription
{
    /**
     * Inscrit un stagiaire à une formation.
     * INSERT IGNORE : s'il est déjà inscrit, la clé primaire composée
     * empêche le doublon et la requête ne fait rien.
     */
    public static function creer(PDO $pdo, int $formationId, int $stagiaireId): void
    {
        $requete = $pdo->prepare('INSERT IGNORE INTO inscriptions (formation_id, stagiaire_id) VALUES (?, ?)');
        $requete->execute([$formationId, $stagiaireId]);
    }
}
