<?php
/**
 * MODÈLE : FicheCatalogue
 * Diagramme de classes : ajouter(), modifier(), desactiver(), activer().
 * Diagramme de séquence « AjouterFiche » : voir valider() et ajouter().
 * Table : fiches_catalogue
 *
 * Remarque : l'attribut s'appelle titreFiche (diagramme de classes),
 * la colonne s'appelle titre (MPD). Le constructeur fait le lien.
 */
class FicheCatalogue
{
    private ?int $id;
    private int $utilisateurId;
    private string $titreFiche;
    private string $objectifs;
    private string $publicVise;
    private float $dureeHeures;
    private bool $actif;

    public function __construct(array $ligne)
    {
        $this->id            = isset($ligne['fiche_catalogue_id']) ? (int) $ligne['fiche_catalogue_id'] : null;
        $this->utilisateurId = (int) $ligne['utilisateur_id'];
        $this->titreFiche    = $ligne['titre'];
        $this->objectifs     = $ligne['objectifs'] ?? '';
        $this->publicVise    = $ligne['public_vise'] ?? '';
        $this->dureeHeures   = (float) $ligne['duree_heures'];
        $this->actif         = isset($ligne['actif']) ? (bool) $ligne['actif'] : true;
    }

    /**
     * Les règles du bloc « alt » du diagramme de séquence :
     *   [titre vide]                → « Le titre est obligatoire »
     *   [durée inférieure à 1 heure] → « La durée doit être d'au moins 1 heure »
     */
    public static function valider(array $donnees): array
    {
        $erreurs = [];
        if (trim($donnees['titre'] ?? '') === '') {
            $erreurs[] = 'Le titre est obligatoire';
        } elseif ((float) ($donnees['duree_heures'] ?? 0) < 1) {
            $erreurs[] = "La durée doit être d'au moins 1 heure";
        }
        return $erreurs;
    }

    /** Liste des fiches d'un formateur (actives seulement si demandé). */
    public static function lister(PDO $pdo, int $utilisateurId, bool $activesSeulement = false): array
    {
        $sql = 'SELECT * FROM fiches_catalogue WHERE utilisateur_id = ?';
        if ($activesSeulement) {
            $sql .= ' AND actif = 1';
        }
        $requete = $pdo->prepare($sql . ' ORDER BY titre');
        $requete->execute([$utilisateurId]);
        $fiches = [];
        foreach ($requete->fetchAll() as $ligne) {
            $fiches[] = new FicheCatalogue($ligne);
        }
        return $fiches;
    }

    /** Va chercher une fiche du formateur connecté. */
    public static function trouver(PDO $pdo, int $id, int $utilisateurId): ?FicheCatalogue
    {
        $requete = $pdo->prepare('SELECT * FROM fiches_catalogue WHERE fiche_catalogue_id = ? AND utilisateur_id = ?');
        $requete->execute([$id, $utilisateurId]);
        $ligne = $requete->fetch();
        return $ligne ? new FicheCatalogue($ligne) : null;
    }

    /** ajouter() : « enregistrer la fiche (active) » du diagramme de séquence. */
    public function ajouter(PDO $pdo): void
    {
        $requete = $pdo->prepare(
            'INSERT INTO fiches_catalogue (utilisateur_id, titre, objectifs, public_vise, duree_heures, actif)
             VALUES (?, ?, ?, ?, ?, 1)'
        );
        $requete->execute([$this->utilisateurId, $this->titreFiche, $this->objectifs, $this->publicVise, $this->dureeHeures]);
        $this->id    = (int) $pdo->lastInsertId();
        $this->actif = true;
    }

    /** modifier() */
    public function modifier(PDO $pdo, array $donnees): void
    {
        $this->titreFiche  = $donnees['titre'];
        $this->objectifs   = $donnees['objectifs'];
        $this->publicVise  = $donnees['public_vise'];
        $this->dureeHeures = (float) $donnees['duree_heures'];
        $requete = $pdo->prepare(
            'UPDATE fiches_catalogue SET titre = ?, objectifs = ?, public_vise = ?, duree_heures = ? WHERE fiche_catalogue_id = ?'
        );
        $requete->execute([$this->titreFiche, $this->objectifs, $this->publicVise, $this->dureeHeures, $this->id]);
    }

    /** desactiver() : la fiche n'est plus proposée, mais elle n'est pas supprimée. */
    public function desactiver(PDO $pdo): void
    {
        $this->changerEtat($pdo, false);
    }

    /** activer() : la fiche est de nouveau proposée. */
    public function activer(PDO $pdo): void
    {
        $this->changerEtat($pdo, true);
    }

    /** Méthode privée : le code commun à activer() et desactiver(). */
    private function changerEtat(PDO $pdo, bool $actif): void
    {
        $this->actif = $actif;
        $requete = $pdo->prepare('UPDATE fiches_catalogue SET actif = ? WHERE fiche_catalogue_id = ?');
        $requete->execute([$this->actif ? 1 : 0, $this->id]);
    }

    public function getId(): ?int           { return $this->id; }
    public function getTitreFiche(): string { return $this->titreFiche; }
    public function getObjectifs(): string  { return $this->objectifs; }
    public function getPublicVise(): string { return $this->publicVise; }
    public function getDureeHeures(): float { return $this->dureeHeures; }
    public function estActive(): bool       { return $this->actif; }
}
