<?php
/**
 * MODÈLE : Module
 * Diagramme de classes : rediger(), modifier(), supprimer().
 * Composition : un module n'existe que dans sa formation.
 * Table : modules
 */
class Module
{
    private ?int $id;
    private int $formationId;
    private string $titre;
    private float $dureeHeures;
    private string $contenu;

    public function __construct(array $ligne)
    {
        $this->id          = isset($ligne['module_id']) ? (int) $ligne['module_id'] : null;
        $this->formationId = (int) $ligne['formation_id'];
        $this->titre       = $ligne['titre'];
        $this->dureeHeures = (float) $ligne['duree_heures'];
        $this->contenu     = $ligne['contenu'] ?? '';
    }

    public static function valider(array $donnees): array
    {
        $erreurs = [];
        if (trim($donnees['titre'] ?? '') === '') {
            $erreurs[] = 'Le titre du module est obligatoire.';
        }
        if ((float) ($donnees['duree_heures'] ?? 0) <= 0) {
            $erreurs[] = 'La durée du module doit être positive.';
        }
        // Qualiopi exige un programme détaillé : chaque module décrit son contenu pédagogique.
        if (trim($donnees['contenu'] ?? '') === '') {
            $erreurs[] = 'Le contenu pédagogique du module est obligatoire (exigence Qualiopi).';
        }
        return $erreurs;
    }

    public static function listerParFormation(PDO $pdo, int $formationId): array
    {
        $requete = $pdo->prepare('SELECT * FROM modules WHERE formation_id = ? ORDER BY module_id');
        $requete->execute([$formationId]);
        $modules = [];
        foreach ($requete->fetchAll() as $ligne) {
            $modules[] = new Module($ligne);
        }
        return $modules;
    }

    /** rediger() : enregistre le module (le « programme » de la formation). */
    public function rediger(PDO $pdo): void
    {
        $requete = $pdo->prepare('INSERT INTO modules (formation_id, titre, duree_heures, contenu) VALUES (?, ?, ?, ?)');
        $requete->execute([$this->formationId, $this->titre, $this->dureeHeures, $this->contenu]);
        $this->id = (int) $pdo->lastInsertId();
    }

    /** Va chercher un module d'une formation. */
    public static function trouver(PDO $pdo, int $moduleId, int $formationId): ?Module
    {
        $requete = $pdo->prepare('SELECT * FROM modules WHERE module_id = ? AND formation_id = ?');
        $requete->execute([$moduleId, $formationId]);
        $ligne = $requete->fetch();
        return $ligne ? new Module($ligne) : null;
    }

    /** modifier() */
    public function modifier(PDO $pdo, array $donnees): void
    {
        $this->titre       = $donnees['titre'];
        $this->dureeHeures = (float) $donnees['duree_heures'];
        $this->contenu     = $donnees['contenu'];
        $requete = $pdo->prepare('UPDATE modules SET titre = ?, duree_heures = ?, contenu = ? WHERE module_id = ?');
        $requete->execute([$this->titre, $this->dureeHeures, $this->contenu, $this->id]);
    }

    /** supprimer() : retire le module de sa formation. */
    public static function supprimer(PDO $pdo, int $moduleId, int $formationId): void
    {
        $requete = $pdo->prepare('DELETE FROM modules WHERE module_id = ? AND formation_id = ?');
        $requete->execute([$moduleId, $formationId]);
    }

    public function getId(): ?int           { return $this->id; }
    public function getTitre(): string      { return $this->titre; }
    public function getDureeHeures(): float { return $this->dureeHeures; }
    public function getContenu(): string    { return $this->contenu; }
}
