<?php
/**
 * MODÈLE : FeuilleSignee
 * Diagramme de classes : deposer().
 * C'est la PREUVE signée (scan ou photo), conservée pour un contrôle Qualiopi.
 * Composition : 0 ou 1 feuille par session (UNIQUE sur session_id).
 * Table : feuilles_signees
 *
 * Les fichiers sont rangés dans stockage/feuilles/, HORS du dossier public :
 * personne ne peut les ouvrir avec une simple adresse (données personnelles).
 */
class FeuilleSignee
{
    // Types de fichiers acceptés et taille maximale (5 Mo)
    private const TYPES_ACCEPTES = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
    private const TAILLE_MAX = 5 * 1024 * 1024;

    private int $id;
    private int $sessionId;
    private string $nomFichier;
    private string $cheminFichier;
    private string $dateDepot;

    public function __construct(array $ligne)
    {
        $this->id            = (int) $ligne['feuille_signee_id'];
        $this->sessionId     = (int) $ligne['session_id'];
        $this->nomFichier    = $ligne['nom_fichier'];
        $this->cheminFichier = $ligne['chemin_fichier'];
        $this->dateDepot     = $ligne['date_depot'];
    }

    public static function trouverParSession(PDO $pdo, int $sessionId): ?FeuilleSignee
    {
        $requete = $pdo->prepare('SELECT * FROM feuilles_signees WHERE session_id = ?');
        $requete->execute([$sessionId]);
        $ligne = $requete->fetch();
        return $ligne ? new FeuilleSignee($ligne) : null;
    }

    /**
     * deposer() : vérifie le fichier envoyé, le range UNE fois sur le disque,
     * puis l'enregistre pour chaque session qu'il couvre (une seule feuille
     * signée peut regrouper toutes les demi-journées de la formation).
     * Renvoie un message d'erreur, ou null si tout va bien.
     */
    public static function deposer(PDO $pdo, array $sessionIds, array $fichier): ?string
    {
        if (!$sessionIds) {
            return 'La feuille de présence est déjà déposée.';
        }
        if (($fichier['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return 'Aucun fichier reçu.';
        }
        if ($fichier['size'] > self::TAILLE_MAX) {
            return 'Le fichier dépasse 5 Mo.';
        }
        // On vérifie le VRAI type du fichier, pas seulement son extension
        $type = mime_content_type($fichier['tmp_name']);
        if (!isset(self::TYPES_ACCEPTES[$type])) {
            return 'Formats acceptés : PDF, JPG ou PNG.';
        }

        // Nom de fichier aléatoire : impossible à deviner, pas de caractères dangereux
        $nomStocke = 'feuille-' . bin2hex(random_bytes(8)) . '.' . self::TYPES_ACCEPTES[$type];
        if (!move_uploaded_file($fichier['tmp_name'], self::dossier() . $nomStocke)) {
            return "Le fichier n'a pas pu être enregistré.";
        }

        foreach ($sessionIds as $sessionId) {
            // Si une feuille existait déjà pour cette session, on la remplace
            $ancienne = self::trouverParSession($pdo, $sessionId);
            if ($ancienne) {
                $requete = $pdo->prepare('DELETE FROM feuilles_signees WHERE session_id = ?');
                $requete->execute([$sessionId]);
                self::supprimerFichierSiInutile($pdo, $ancienne->getCheminFichier());
            }
            $requete = $pdo->prepare('INSERT INTO feuilles_signees (session_id, nom_fichier, chemin_fichier) VALUES (?, ?, ?)');
            $requete->execute([$sessionId, basename($fichier['name']), $nomStocke]);
        }
        return null;
    }

    /** Le dossier de rangement des fichiers (hors du dossier public). */
    public static function dossier(): string
    {
        return __DIR__ . '/../../stockage/feuilles/';
    }

    /** Efface un fichier du disque seulement si plus aucune session ne l'utilise. */
    private static function supprimerFichierSiInutile(PDO $pdo, string $chemin): void
    {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM feuilles_signees WHERE chemin_fichier = ?');
        $requete->execute([$chemin]);
        if ($requete->fetchColumn() == 0 && is_file(self::dossier() . $chemin)) {
            unlink(self::dossier() . $chemin);
        }
    }

    public function getId(): int               { return $this->id; }
    public function getNomFichier(): string    { return $this->nomFichier; }
    public function getCheminFichier(): string { return $this->cheminFichier; }
    public function getDateDepot(): string     { return $this->dateDepot; }
}
