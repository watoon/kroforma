<?php
/**
 * MODÈLE : Client
 * Diagramme de classes : enregistrer(), modifier().
 * Composition : un client appartient à un formateur (utilisateur_id).
 * Table : clients
 */
class Client
{
    private ?int $id;
    private int $utilisateurId;
    private string $nom;
    private string $siren;
    private string $contact;
    private string $email;
    private string $telephone;
    private string $adresse;
    private string $codePostal;
    private string $ville;

    /** Le constructeur range une ligne (de la base ou du formulaire). */
    public function __construct(array $ligne)
    {
        $this->id            = isset($ligne['client_id']) ? (int) $ligne['client_id'] : null;
        $this->utilisateurId = (int) $ligne['utilisateur_id'];
        $this->nom           = $ligne['nom'];
        $this->siren         = $ligne['siren'] ?? '';
        $this->contact       = $ligne['contact'] ?? '';
        $this->email         = $ligne['email'] ?? '';
        $this->telephone     = $ligne['telephone'] ?? '';
        $this->adresse       = $ligne['adresse'] ?? '';
        $this->codePostal    = $ligne['code_postal'] ?? '';
        $this->ville         = $ligne['ville'] ?? '';
    }

    /** Vérifie les données saisies. Renvoie la liste des erreurs. */
    public static function valider(array $donnees): array
    {
        $erreurs = [];
        if (trim($donnees['nom'] ?? '') === '') {
            $erreurs[] = 'Le nom du client est obligatoire.';
        }
        if (($donnees['siren'] ?? '') !== '' && !preg_match('/^\d{9}$/', $donnees['siren'])) {
            $erreurs[] = 'Le SIREN doit contenir 9 chiffres.';
        }
        if (($donnees['code_postal'] ?? '') !== '' && !preg_match('/^\d{5}$/', $donnees['code_postal'])) {
            $erreurs[] = 'Le code postal doit contenir 5 chiffres.';
        }
        if (($donnees['email'] ?? '') !== '' && !filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'email n'est pas valide.";
        }
        return $erreurs;
    }

    /** Liste des clients d'un formateur. */
    public static function lister(PDO $pdo, int $utilisateurId, string $recherche = ''): array
    {
        $requete = $pdo->prepare(
            'SELECT * FROM clients WHERE utilisateur_id = ?
             AND (nom LIKE ? OR siren LIKE ? OR ville LIKE ?) ORDER BY nom'
        );
        $motif = '%' . $recherche . '%';
        $requete->execute([$utilisateurId, $motif, $motif, $motif]);
        $clients = [];
        foreach ($requete->fetchAll() as $ligne) {
            $clients[] = new Client($ligne);
        }
        return $clients;
    }

    /**
     * Va chercher UN client. On vérifie aussi utilisateur_id :
     * un formateur ne peut jamais ouvrir le client d'un autre formateur.
     */
    public static function trouver(PDO $pdo, int $id, int $utilisateurId): ?Client
    {
        $requete = $pdo->prepare('SELECT * FROM clients WHERE client_id = ? AND utilisateur_id = ?');
        $requete->execute([$id, $utilisateurId]);
        $ligne = $requete->fetch();
        return $ligne ? new Client($ligne) : null;
    }

    /** enregistrer() : INSERT dans la table clients. */
    public function enregistrer(PDO $pdo): void
    {
        $requete = $pdo->prepare(
            'INSERT INTO clients (utilisateur_id, nom, siren, contact, email, telephone, adresse, code_postal, ville)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([$this->utilisateurId, $this->nom, $this->siren, $this->contact, $this->email,
                           $this->telephone, $this->adresse, $this->codePostal, $this->ville]);
        $this->id = (int) $pdo->lastInsertId();
    }

    /** modifier() : met à jour l'objet, puis la base. */
    public function modifier(PDO $pdo, array $donnees): void
    {
        $this->nom        = $donnees['nom'];
        $this->siren      = $donnees['siren'];
        $this->contact    = $donnees['contact'];
        $this->email      = $donnees['email'];
        $this->telephone  = $donnees['telephone'];
        $this->adresse    = $donnees['adresse'];
        $this->codePostal = $donnees['code_postal'];
        $this->ville      = $donnees['ville'];
        $requete = $pdo->prepare(
            'UPDATE clients SET nom = ?, siren = ?, contact = ?, email = ?, telephone = ?, adresse = ?,
             code_postal = ?, ville = ? WHERE client_id = ?'
        );
        $requete->execute([$this->nom, $this->siren, $this->contact, $this->email, $this->telephone,
                           $this->adresse, $this->codePostal, $this->ville, $this->id]);
    }

    public function getId(): ?int          { return $this->id; }
    public function getNom(): string       { return $this->nom; }
    public function getSiren(): string     { return $this->siren; }
    public function getContact(): string   { return $this->contact; }
    public function getEmail(): string     { return $this->email; }
    public function getTelephone(): string { return $this->telephone; }
    public function getAdresse(): string   { return $this->adresse; }
    public function getCodePostal(): string { return $this->codePostal; }
    public function getVille(): string     { return $this->ville; }
}
