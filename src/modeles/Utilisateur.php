<?php
/**
 * MODÈLE : Utilisateur (classe ABSTRAITE)
 *
 * Diagramme de classes : classe mère de Formateur et Administrateur.
 * « abstract » = on ne peut pas faire new Utilisateur(). Un utilisateur
 * est forcément un Formateur ou un Administrateur.
 * Table : utilisateurs
 */
abstract class Utilisateur
{
    // Attributs « protected » (#) : visibles par la classe ET ses filles,
    // mais pas depuis l'extérieur (encapsulation).
    protected int $id;
    protected string $nom;
    protected string $prenom;
    protected string $email;
    protected string $motDePasse;          // toujours haché (bcrypt), jamais en clair
    protected string $role;
    protected string $statut;
    protected string $dateCreationCompte;

    /** Le constructeur RANGE les valeurs dans les attributs. */
    public function __construct(array $ligne)
    {
        $this->id                 = (int) $ligne['utilisateur_id'];
        $this->nom                = $ligne['nom'];
        $this->prenom             = $ligne['prenom'];
        $this->email              = $ligne['email'];
        $this->motDePasse         = $ligne['mot_de_passe'];
        $this->role               = $ligne['role'];
        $this->statut             = $ligne['statut'];
        $this->dateCreationCompte = $ligne['date_creation_compte'];
    }

    /**
     * Fabrique le bon objet à partir d'une ligne de la base :
     * un Administrateur si role = ADMIN, sinon un Formateur.
     */
    public static function depuisLigne(array $ligne): Utilisateur
    {
        return $ligne['role'] === 'ADMIN' ? new Administrateur($ligne) : new Formateur($ligne);
    }

    /** Va chercher un utilisateur par son email (requête préparée). */
    public static function trouverParEmail(PDO $pdo, string $email): ?Utilisateur
    {
        $requete = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $requete->execute([$email]);
        $ligne = $requete->fetch();
        return $ligne ? self::depuisLigne($ligne) : null;
    }

    /** Va chercher un utilisateur par son numéro. */
    public static function trouver(PDO $pdo, int $id): ?Utilisateur
    {
        $requete = $pdo->prepare('SELECT * FROM utilisateurs WHERE utilisateur_id = ?');
        $requete->execute([$id]);
        $ligne = $requete->fetch();
        return $ligne ? self::depuisLigne($ligne) : null;
    }

    /**
     * seConnecter(email, motDePasse): bool  (diagramme de classes)
     * Vérifie le mot de passe haché, puis le statut du compte.
     * Précondition du use case : inscription validée ET compte actif.
     */
    public function seConnecter(string $email, string $motDePasse): bool
    {
        if ($email !== $this->email || !password_verify($motDePasse, $this->motDePasse)) {
            return false;
        }
        if ($this->statut !== 'ACTIF') {
            return false;
        }
        session_regenerate_id(true);               // nouvel identifiant de session : sécurité
        $_SESSION['utilisateur_id'] = $this->id;
        $_SESSION['role']           = $this->role;
        $_SESSION['nom_complet']    = $this->prenom . ' ' . $this->nom;
        return true;
    }

    /** Compare un mot de passe saisi avec le mot de passe haché. */
    public function verifierMotDePasse(string $motDePasse): bool
    {
        return password_verify($motDePasse, $this->motDePasse);
    }

    /** seDeconnecter(): void — vide la session. */
    public function seDeconnecter(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /** gererProfil(): met à jour nom, prénom et email. */
    public function gererProfil(PDO $pdo, string $nom, string $prenom, string $email): void
    {
        $this->nom    = $nom;
        $this->prenom = $prenom;
        $this->email  = $email;
        $requete = $pdo->prepare('UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE utilisateur_id = ?');
        $requete->execute([$this->nom, $this->prenom, $this->email, $this->id]);
        $_SESSION['nom_complet'] = $this->prenom . ' ' . $this->nom;
    }

    /** Change le statut (utilisé par l'administrateur). */
    public function changerStatut(PDO $pdo, string $statut): void
    {
        $this->statut = $statut;
        $requete = $pdo->prepare('UPDATE utilisateurs SET statut = ? WHERE utilisateur_id = ?');
        $requete->execute([$this->statut, $this->id]);
    }

    // Accesseurs (getters) : seule façon de LIRE les attributs depuis l'extérieur
    public function getId(): int                 { return $this->id; }
    public function getNom(): string             { return $this->nom; }
    public function getPrenom(): string          { return $this->prenom; }
    public function getEmail(): string           { return $this->email; }
    public function getRole(): string            { return $this->role; }
    public function getStatut(): string          { return $this->statut; }
    public function getDateCreationCompte(): string { return $this->dateCreationCompte; }
}
