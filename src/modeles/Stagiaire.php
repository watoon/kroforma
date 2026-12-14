<?php
/**
 * MODÈLE : Stagiaire
 * Diagramme de classes : ajouter(), modifier(), consulterHistorique().
 * rgpd : consentement au traitement des données (oui / non).
 * Table : stagiaires
 */
class Stagiaire
{
    private ?int $id;
    private int $utilisateurId;
    private string $nom;
    private string $prenom;
    private string $nomSociete;
    private string $email;
    private bool $rgpd;

    public function __construct(array $ligne)
    {
        $this->id            = isset($ligne['stagiaire_id']) ? (int) $ligne['stagiaire_id'] : null;
        $this->utilisateurId = (int) $ligne['utilisateur_id'];
        $this->nom           = $ligne['nom'];
        $this->prenom        = $ligne['prenom'];
        $this->nomSociete    = $ligne['nom_societe'] ?? '';
        $this->email         = $ligne['email'] ?? '';
        $this->rgpd          = !empty($ligne['rgpd']);
    }

    public static function valider(array $donnees): array
    {
        $erreurs = [];
        if (trim($donnees['nom'] ?? '') === '' || trim($donnees['prenom'] ?? '') === '') {
            $erreurs[] = 'Le nom et le prénom sont obligatoires.';
        }
        if (($donnees['email'] ?? '') !== '' && !filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'email n'est pas valide.";
        }
        if (empty($donnees['rgpd'])) {
            $erreurs[] = 'Le consentement RGPD du stagiaire est obligatoire.';
        }
        return $erreurs;
    }

    /** Transforme des lignes de la base en objets Stagiaire. */
    private static function enObjets(array $lignes): array
    {
        $stagiaires = [];
        foreach ($lignes as $ligne) {
            $stagiaires[] = new Stagiaire($ligne);
        }
        return $stagiaires;
    }

    public static function lister(PDO $pdo, int $utilisateurId): array
    {
        $requete = $pdo->prepare('SELECT * FROM stagiaires WHERE utilisateur_id = ? ORDER BY nom, prenom');
        $requete->execute([$utilisateurId]);
        return self::enObjets($requete->fetchAll());
    }

    /** Recherche avec LIKE : le texte peut être dans le nom, le prénom ou la société. */
    public static function rechercher(PDO $pdo, int $utilisateurId, string $texte): array
    {
        $requete = $pdo->prepare(
            'SELECT * FROM stagiaires WHERE utilisateur_id = ?
             AND (nom LIKE ? OR prenom LIKE ? OR nom_societe LIKE ?) ORDER BY nom, prenom'
        );
        $motif = '%' . $texte . '%';
        $requete->execute([$utilisateurId, $motif, $motif, $motif]);
        return self::enObjets($requete->fetchAll());
    }

    public static function trouver(PDO $pdo, int $id, int $utilisateurId): ?Stagiaire
    {
        $requete = $pdo->prepare('SELECT * FROM stagiaires WHERE stagiaire_id = ? AND utilisateur_id = ?');
        $requete->execute([$id, $utilisateurId]);
        $ligne = $requete->fetch();
        return $ligne ? new Stagiaire($ligne) : null;
    }

    /** Les stagiaires inscrits à une formation (via la table inscriptions). */
    public static function listerParFormation(PDO $pdo, int $formationId): array
    {
        $requete = $pdo->prepare(
            'SELECT s.* FROM stagiaires s JOIN inscriptions i ON i.stagiaire_id = s.stagiaire_id
             WHERE i.formation_id = ? ORDER BY s.nom, s.prenom'
        );
        $requete->execute([$formationId]);
        return self::enObjets($requete->fetchAll());
    }

    public function ajouter(PDO $pdo): void
    {
        $requete = $pdo->prepare(
            'INSERT INTO stagiaires (utilisateur_id, nom, prenom, nom_societe, email, rgpd) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([$this->utilisateurId, $this->nom, $this->prenom, $this->nomSociete, $this->email, $this->rgpd ? 1 : 0]);
        $this->id = (int) $pdo->lastInsertId();
    }

    public function modifier(PDO $pdo, array $donnees): void
    {
        $this->nom        = $donnees['nom'];
        $this->prenom     = $donnees['prenom'];
        $this->nomSociete = $donnees['nom_societe'];
        $this->email      = $donnees['email'];
        $requete = $pdo->prepare('UPDATE stagiaires SET nom = ?, prenom = ?, nom_societe = ?, email = ? WHERE stagiaire_id = ?');
        $requete->execute([$this->nom, $this->prenom, $this->nomSociete, $this->email, $this->id]);
    }

    /**
     * consulterHistorique() : les formations suivies, avec la date d'inscription.
     * La date vient de la classe d'association Inscription.
     */
    public function consulterHistorique(PDO $pdo): array
    {
        $requete = $pdo->prepare(
            'SELECT f.formation_id, f.titre, f.statut, f.date_debut, i.date_inscription
             FROM inscriptions i JOIN formations f ON f.formation_id = i.formation_id
             WHERE i.stagiaire_id = ? ORDER BY i.date_inscription DESC'
        );
        $requete->execute([$this->id]);
        return $requete->fetchAll();
    }

    public function getId(): ?int           { return $this->id; }
    public function getNom(): string        { return $this->nom; }
    public function getPrenom(): string     { return $this->prenom; }
    public function getNomSociete(): string { return $this->nomSociete; }
    public function getEmail(): string      { return $this->email; }
    public function aDonneRgpd(): bool      { return $this->rgpd; }
}
