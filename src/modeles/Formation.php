<?php
/**
 * MODÈLE : Formation (la classe centrale)
 * Diagramme de classes : creer(), choisirFicheCatalogue(f), choisirClient(c),
 * planifierSession(), totalHeuresModules(): float, consulter(), cloturer(): bool.
 * Table : formations
 *
 * Cycle de vie (énumération StatutFormation) :
 *   EN_PREPARATION : on construit programme et sessions, on peut tout corriger ;
 *   → ACTIVE  : bouton « Valider » (programme et planning complets, au moins 1 stagiaire) ;
 *   → TERMINEE : clôture, seulement quand la feuille signée est déposée.
 */
class Formation
{
    // Une session = une demi-journée de 3,5 h (une journée de formation = 7 h)
    public const HEURES_PAR_SESSION = 3.5;

    private ?int $id;
    private int $utilisateurId;
    private ?int $clientId;
    private ?int $ficheCatalogueId;
    private string $titre;
    private string $objectifs;
    private string $publicVise;
    private float $dureeHeures;
    private ?string $dateDebut;
    private ?string $dateFin;
    private string $lieu;
    private string $statut;
    private string $evaluation;
    private string $coordonneesClient;

    public function __construct(array $ligne)
    {
        $this->id                = isset($ligne['formation_id']) ? (int) $ligne['formation_id'] : null;
        $this->utilisateurId     = (int) $ligne['utilisateur_id'];
        $this->clientId          = !empty($ligne['client_id']) ? (int) $ligne['client_id'] : null;
        $this->ficheCatalogueId  = !empty($ligne['fiche_catalogue_id']) ? (int) $ligne['fiche_catalogue_id'] : null;
        $this->titre             = $ligne['titre'] ?? '';
        $this->objectifs         = $ligne['objectifs'] ?? '';
        $this->publicVise        = $ligne['public_vise'] ?? '';
        $this->dureeHeures       = (float) ($ligne['duree_heures'] ?? 0);
        $this->dateDebut         = ($ligne['date_debut'] ?? '') ?: null;
        $this->dateFin           = ($ligne['date_fin'] ?? '') ?: null;
        $this->lieu              = $ligne['lieu'] ?? '';
        $this->statut            = $ligne['statut'] ?? 'EN_PREPARATION';
        $this->evaluation        = $ligne['evaluation'] ?? '';
        $this->coordonneesClient = $ligne['coordonnees_client'] ?? '';
    }

    public static function valider(array $donnees): array
    {
        $erreurs = [];
        if ($donnees['mode'] === 'catalogue') {
            // Formation issue du catalogue : la fiche donne titre, objectifs, public et durée
            if (empty($donnees['fiche_catalogue_id'])) {
                $erreurs[] = 'Choisissez une fiche du catalogue.';
            }
        } else {
            // Formation sur mesure (0 fiche catalogue) : le formateur saisit tout
            if (trim($donnees['titre']) === '') {
                $erreurs[] = 'Le titre est obligatoire.';
            }
            if ((float) $donnees['duree_heures'] < 1) {
                $erreurs[] = "La durée doit être d'au moins 1 heure.";
            }
        }
        if (!empty($donnees['date_debut']) && !empty($donnees['date_fin']) && $donnees['date_fin'] < $donnees['date_debut']) {
            $erreurs[] = 'La date de fin doit être après la date de début.';
        }
        return $erreurs;
    }

    /** Liste des formations d'un formateur, filtrée par statut si besoin. */
    public static function lister(PDO $pdo, int $utilisateurId, ?string $statut = null): array
    {
        $sql = 'SELECT * FROM formations WHERE utilisateur_id = ?';
        $parametres = [$utilisateurId];
        if ($statut) {
            $sql .= ' AND statut = ?';
            $parametres[] = $statut;
        }
        $requete = $pdo->prepare($sql . ' ORDER BY date_debut DESC, formation_id DESC');
        $requete->execute($parametres);
        $formations = [];
        foreach ($requete->fetchAll() as $ligne) {
            $formations[] = new Formation($ligne);
        }
        return $formations;
    }

    /** consulter() : va chercher une formation du formateur connecté. */
    public static function consulter(PDO $pdo, int $id, int $utilisateurId): ?Formation
    {
        $requete = $pdo->prepare('SELECT * FROM formations WHERE formation_id = ? AND utilisateur_id = ?');
        $requete->execute([$id, $utilisateurId]);
        $ligne = $requete->fetch();
        return $ligne ? new Formation($ligne) : null;
    }

    /**
     * choisirFicheCatalogue(f: FicheCatalogue) : la formation reprend
     * le titre, les objectifs, le public et la durée de la fiche.
     */
    public function choisirFicheCatalogue(FicheCatalogue $f): void
    {
        $this->ficheCatalogueId = $f->getId();
        $this->titre            = $f->getTitreFiche();
        $this->objectifs        = $f->getObjectifs();
        $this->publicVise       = $f->getPublicVise();
        $this->dureeHeures      = $f->getDureeHeures();
    }

    /** choisirClient(c: Client) : relie la formation à son client (0..1). */
    public function choisirClient(Client $c): void
    {
        $this->clientId = $c->getId();
        if ($this->coordonneesClient === '') {
            $this->coordonneesClient = trim($c->getContact() . ' ' . $c->getEmail() . ' ' . $c->getTelephone());
        }
    }

    /** creer() : enregistre la formation, toujours EN_PREPARATION au départ. */
    public function creer(PDO $pdo): void
    {
        $requete = $pdo->prepare(
            'INSERT INTO formations (utilisateur_id, client_id, fiche_catalogue_id, titre, objectifs, public_vise,
             duree_heures, date_debut, date_fin, lieu, coordonnees_client)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([$this->utilisateurId, $this->clientId, $this->ficheCatalogueId, $this->titre,
                           $this->objectifs, $this->publicVise, $this->dureeHeures, $this->dateDebut,
                           $this->dateFin, $this->lieu, $this->coordonneesClient]);
        $this->id = (int) $pdo->lastInsertId();
    }

    /**
     * planifierSession() : crée une session et inscrit les stagiaires choisis.
     * Chaque stagiaire choisi reçoit une Inscription (date d'inscription = aujourd'hui).
     */
    public function planifierSession(PDO $pdo, string $date, string $creneau, array $stagiaireIds): Session
    {
        foreach ($stagiaireIds as $stagiaireId) {
            Inscription::creer($pdo, $this->id, (int) $stagiaireId);
        }
        $session = new Session(['formation_id' => $this->id, 'date_session' => $date, 'creneau' => $creneau]);
        $session->planifier($pdo, $stagiaireIds);
        return $session;
    }

    /** Ajoute un module au programme (« Rédiger le programme »). */
    public function ajouterModule(PDO $pdo, Module $module): void
    {
        $module->rediger($pdo);
    }

    /** totalHeuresModules(): float — la somme des durées des modules. */
    public function totalHeuresModules(PDO $pdo): float
    {
        $requete = $pdo->prepare('SELECT COALESCE(SUM(duree_heures), 0) FROM modules WHERE formation_id = ?');
        $requete->execute([$this->id]);
        return (float) $requete->fetchColumn();
    }

    /** Heures qu'il reste à programmer : durée prévue - total des modules. */
    public function heuresRestantes(PDO $pdo): float
    {
        return max(0, $this->dureeHeures - $this->totalHeuresModules($pdo));
    }

    /** Nombre de demi-journées nécessaires : 14 h / 3,5 h = 4 sessions. */
    public function sessionsPrevues(): int
    {
        return (int) ceil($this->dureeHeures / self::HEURES_PAR_SESSION);
    }

    /** Sessions qu'il reste à planifier. */
    public function sessionsRestantes(PDO $pdo): int
    {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM sessions WHERE formation_id = ?');
        $requete->execute([$this->id]);
        return max(0, $this->sessionsPrevues() - (int) $requete->fetchColumn());
    }

    /**
     * Ce qu'il manque pour pouvoir VALIDER la formation (liste vide = prête).
     * Règle des cardinalités 1,n : la base ne peut pas l'imposer,
     * c'est l'application qui le vérifie, ici.
     */
    public function elementsManquants(PDO $pdo): array
    {
        $manques = [];
        if ($this->heuresRestantes($pdo) > 0) {
            $manques[] = 'Programme incomplet : il reste ' . heures($this->heuresRestantes($pdo)) . ' à programmer.';
        }
        if ($this->sessionsRestantes($pdo) > 0) {
            $manques[] = 'Planning incomplet : il reste ' . $this->sessionsRestantes($pdo) . ' demi-journée(s) à planifier.';
        }
        // Qualiopi : chaque module doit avoir un contenu pédagogique (cas d'anciens modules restés vides).
        $requete = $pdo->prepare("SELECT COUNT(*) FROM modules WHERE formation_id = ? AND TRIM(COALESCE(contenu, '')) = ''");
        $requete->execute([$this->id]);
        $sansContenu = (int) $requete->fetchColumn();
        if ($sansContenu > 0) {
            $manques[] = $sansContenu . ' module(s) sans contenu pédagogique : cliquez sur « Modifier » pour le compléter.';
        }
        $requete = $pdo->prepare('SELECT COUNT(*) FROM inscriptions WHERE formation_id = ?');
        $requete->execute([$this->id]);
        if ($requete->fetchColumn() == 0) {
            $manques[] = 'Aucun stagiaire inscrit.';
        }
        return $manques;
    }

    /**
     * validerFormation(): bool — la formation est prête : EN_PREPARATION → ACTIVE.
     * Ensuite, programme et sessions sont figés ; place à l'émargement.
     */
    public function validerFormation(PDO $pdo): bool
    {
        if ($this->statut !== 'EN_PREPARATION' || $this->elementsManquants($pdo)) {
            return false;
        }
        $this->changerStatut($pdo, 'ACTIVE');
        return true;
    }

    /** Supprime une formation créée par erreur (seulement en préparation). */
    public function supprimer(PDO $pdo): bool
    {
        if ($this->statut !== 'EN_PREPARATION') {
            return false;
        }
        // modules, sessions, inscriptions et présences partent en cascade (compositions)
        $requete = $pdo->prepare('DELETE FROM formations WHERE formation_id = ?');
        $requete->execute([$this->id]);
        return true;
    }

    /** Nombre de sessions qui n'ont pas encore leur feuille signée. */
    public function feuillesManquantes(PDO $pdo): int
    {
        $requete = $pdo->prepare(
            'SELECT COUNT(*) FROM sessions s LEFT JOIN feuilles_signees fs ON fs.session_id = s.session_id
             WHERE s.formation_id = ? AND fs.feuille_signee_id IS NULL'
        );
        $requete->execute([$this->id]);
        return (int) $requete->fetchColumn();
    }

    /**
     * Modifier les informations générales : dates, lieu, client, contact.
     * Pour une formation sur mesure, aussi titre, objectifs, public et durée.
     * Une formation du catalogue garde le titre et la durée de sa fiche.
     */
    public function modifier(PDO $pdo, array $donnees, ?Client $client): void
    {
        $this->dateDebut         = $donnees['date_debut'] ?: null;
        $this->dateFin           = $donnees['date_fin'] ?: null;
        $this->lieu              = $donnees['lieu'];
        $this->coordonneesClient = $donnees['coordonnees_client'];
        $this->clientId          = $client ? $client->getId() : null;
        if ($this->estSurMesure()) {
            $this->titre       = $donnees['titre'];
            $this->objectifs   = $donnees['objectifs'];
            $this->publicVise  = $donnees['public_vise'];
            $this->dureeHeures = (float) $donnees['duree_heures'];
        }
        $requete = $pdo->prepare(
            'UPDATE formations SET client_id = ?, titre = ?, objectifs = ?, public_vise = ?, duree_heures = ?,
             date_debut = ?, date_fin = ?, lieu = ?, coordonnees_client = ? WHERE formation_id = ?'
        );
        $requete->execute([$this->clientId, $this->titre, $this->objectifs, $this->publicVise, $this->dureeHeures,
                           $this->dateDebut, $this->dateFin, $this->lieu, $this->coordonneesClient, $this->id]);
    }

    /** Vrai si une session tomberait en dehors des dates indiquées. */
    public function aDesSessionsHorsDates(PDO $pdo, ?string $debut, ?string $fin): bool
    {
        foreach (Session::listerParFormation($pdo, $this->id) as $session) {
            if (($debut && $session->getDateSession() < $debut) || ($fin && $session->getDateSession() > $fin)) {
                return true;
            }
        }
        return false;
    }

    /** Retire un module du programme. */
    public function supprimerModule(PDO $pdo, int $moduleId): void
    {
        Module::supprimer($pdo, $moduleId, $this->id);
    }

    /** Retire une session (et ses présences, en cascade). */
    public function supprimerSession(PDO $pdo, Session $session): void
    {
        $session->supprimer($pdo);
    }

    /**
     * cloturer(): bool — use case « Clôturer une formation » inclut
     * « Déposer la feuille signée » : impossible tant qu'une session
     * n'a pas sa feuille. Renvoie true si la clôture a réussi.
     */
    public function cloturer(PDO $pdo): bool
    {
        if ($this->statut !== 'ACTIVE' || !$this->peutEtreCloturee($pdo)) {
            return false;
        }
        $this->changerStatut($pdo, 'TERMINEE');
        return true;
    }

    /**
     * Une formation validée peut repasser « En préparation » pour être corrigée,
     * TANT QU'AUCUNE feuille signée n'a été déposée : une fois une preuve de présence
     * déposée, le programme et les sessions doivent rester tels qu'ils ont été signés.
     */
    public function peutEtreRouverte(PDO $pdo): bool
    {
        if ($this->statut !== 'ACTIVE') {
            return false;
        }
        $requete = $pdo->prepare(
            'SELECT COUNT(*) FROM feuilles_signees fs JOIN sessions s ON s.session_id = fs.session_id
             WHERE s.formation_id = ?'
        );
        $requete->execute([$this->id]);
        return $requete->fetchColumn() == 0;
    }

    /** rouvrir(): ACTIVE → EN_PREPARATION, seulement si aucune feuille n'est déposée. */
    public function rouvrir(PDO $pdo): bool
    {
        if (!$this->peutEtreRouverte($pdo)) {
            return false;
        }
        $this->changerStatut($pdo, 'EN_PREPARATION');
        return true;
    }

    /** Vrai si la formation a des sessions et qu'elles ont toutes leur feuille signée. */
    public function peutEtreCloturee(PDO $pdo): bool
    {
        $requete = $pdo->prepare(
            'SELECT COUNT(*) AS nb_sessions, COUNT(fs.feuille_signee_id) AS nb_feuilles
             FROM sessions s LEFT JOIN feuilles_signees fs ON fs.session_id = s.session_id
             WHERE s.formation_id = ?'
        );
        $requete->execute([$this->id]);
        $compte = $requete->fetch();
        return $compte['nb_sessions'] > 0 && $compte['nb_sessions'] == $compte['nb_feuilles'];
    }

    private function changerStatut(PDO $pdo, string $statut): void
    {
        $this->statut = $statut;
        $requete = $pdo->prepare('UPDATE formations SET statut = ? WHERE formation_id = ?');
        $requete->execute([$this->statut, $this->id]);
    }

    /**
     * imprimerFeuille(): PDF — UNE feuille d'émargement pour toute la formation :
     * une ligne par stagiaire inscrit, une colonne par session (demi-journée).
     * Le HTML vient d'une vue (vues/pdf/feuille.php), DOMPDF le transforme en PDF.
     * Cette feuille vierge n'est pas stockée : on la régénère à chaque fois.
     */
    public function imprimerFeuille(PDO $pdo, string $nomFormateur): string
    {
        $formation  = $this;
        $sessions   = Session::listerParFormation($pdo, $this->id);
        $stagiaires = Stagiaire::listerParFormation($pdo, $this->id);
        $attendus   = $this->stagiairesAttendus($pdo, $sessions);
        $pages      = array_chunk($sessions, 6);           // 6 demi-journées maximum par page

        ob_start();                                        // on « capture » le HTML de la vue
        require __DIR__ . '/../vues/pdf/feuille.php';
        return $this->genererPdf(ob_get_clean(), 'landscape'); // paysage : place pour les colonnes
    }

    /**
     * imprimerConvocations(): PDF — une convocation par stagiaire (une page chacun),
     * à remettre ou à envoyer AVANT la formation (exigence Qualiopi : informer le stagiaire).
     * Elle reprend : dates et créneaux du stagiaire, lieu, formateur, objectifs et programme.
     */
    public function imprimerConvocations(PDO $pdo, string $nomFormateur, string $emailFormateur): string
    {
        $formation  = $this;
        $sessions   = Session::listerParFormation($pdo, $this->id);
        $stagiaires = Stagiaire::listerParFormation($pdo, $this->id);
        $attendus   = $this->stagiairesAttendus($pdo, $sessions);
        $modules    = Module::listerParFormation($pdo, $this->id);

        ob_start();
        require __DIR__ . '/../vues/pdf/convocation.php';
        return $this->genererPdf(ob_get_clean(), 'portrait');
    }

    /**
     * imprimerAttestations(): PDF — une attestation de fin de formation par stagiaire,
     * seulement pour une formation TERMINÉE (feuille signée déposée).
     * Elle atteste les demi-journées prévues pour le stagiaire, prouvées par la feuille signée.
     */
    public function imprimerAttestations(PDO $pdo, string $nomFormateur): string
    {
        $formation  = $this;
        $sessions   = Session::listerParFormation($pdo, $this->id);
        $stagiaires = Stagiaire::listerParFormation($pdo, $this->id);
        $attendus   = $this->stagiairesAttendus($pdo, $sessions);

        ob_start();
        require __DIR__ . '/../vues/pdf/attestation.php';
        return $this->genererPdf(ob_get_clean(), 'portrait');
    }

    /** Pour chaque session : les numéros des stagiaires attendus [session => [stagiaires]]. */
    private function stagiairesAttendus(PDO $pdo, array $sessions): array
    {
        $attendus = [];
        foreach ($sessions as $session) {
            $attendus[$session->getId()] = $session->gererEmargement($pdo);
        }
        return $attendus;
    }

    /**
     * Transforme du HTML en PDF A4 avec DOMPDF.
     * Options : DOMPDF n'a le droit de lire des fichiers que dans le dossier polices/ (chroot, sécurité),
     * et range sa copie de travail des polices (Roboto) dans stockage/polices/.
     */
    private function genererPdf(string $html, string $orientation): string
    {
        $racine  = dirname(__DIR__, 2);                       // dossier du projet kroforma/
        $options = new \Dompdf\Options();
        $options->setChroot(realpath($racine . '/polices'));
        if (!is_dir($racine . '/stockage/polices')) {          // dossier absent : on le crée
            mkdir($racine . '/stockage/polices', 0775, true);
        }
        $options->setFontCache($racine . '/stockage/polices');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $orientation);
        $dompdf->render();
        return $dompdf->output();
    }

    /** Le nom du client, pour l'affichage (ou chaîne vide). */
    public function getNomClient(PDO $pdo): string
    {
        if (!$this->clientId) {
            return '';
        }
        $requete = $pdo->prepare('SELECT nom FROM clients WHERE client_id = ?');
        $requete->execute([$this->clientId]);
        return (string) $requete->fetchColumn();
    }

    public function getId(): ?int                 { return $this->id; }
    public function getTitre(): string            { return $this->titre; }
    public function estSurMesure(): bool          { return $this->ficheCatalogueId === null; }
    public function getClientId(): ?int           { return $this->clientId; }
    public function getObjectifs(): string        { return $this->objectifs; }
    public function getPublicVise(): string       { return $this->publicVise; }
    public function getDureeHeures(): float       { return $this->dureeHeures; }
    public function getDateDebut(): ?string       { return $this->dateDebut; }
    public function getDateFin(): ?string         { return $this->dateFin; }
    public function getLieu(): string             { return $this->lieu; }
    public function getStatut(): string           { return $this->statut; }
    public function getCoordonneesClient(): string { return $this->coordonneesClient; }
}
