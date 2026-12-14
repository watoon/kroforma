<?php
/**
 * MODÈLE : Session (une demi-journée de formation)
 * Diagramme de classes : planifier(), gererEmargement().
 * L'impression se fait pour TOUTE la formation : voir Formation::imprimerFeuille().
 * Composition : une session n'existe que dans sa formation.
 * Table : sessions (+ presences pour les stagiaires attendus)
 */
class Session
{
    private ?int $id;
    private int $formationId;
    private string $dateSession;
    private string $creneau;          // MATIN ou APRES_MIDI (énumération Creneau)

    public function __construct(array $ligne)
    {
        $this->id          = isset($ligne['session_id']) ? (int) $ligne['session_id'] : null;
        $this->formationId = (int) $ligne['formation_id'];
        $this->dateSession = $ligne['date_session'];
        $this->creneau     = $ligne['creneau'];
    }

    public static function listerParFormation(PDO $pdo, int $formationId): array
    {
        $requete = $pdo->prepare('SELECT * FROM sessions WHERE formation_id = ? ORDER BY date_session, creneau');
        $requete->execute([$formationId]);
        $sessions = [];
        foreach ($requete->fetchAll() as $ligne) {
            $sessions[] = new Session($ligne);
        }
        return $sessions;
    }

    /**
     * Va chercher une session, en vérifiant qu'elle appartient bien
     * à une formation du formateur connecté (jointure sur formations).
     */
    public static function trouver(PDO $pdo, int $id, int $utilisateurId): ?Session
    {
        $requete = $pdo->prepare(
            'SELECT s.* FROM sessions s JOIN formations f ON f.formation_id = s.formation_id
             WHERE s.session_id = ? AND f.utilisateur_id = ?'
        );
        $requete->execute([$id, $utilisateurId]);
        $ligne = $requete->fetch();
        return $ligne ? new Session($ligne) : null;
    }

    /** Vrai si cette formation a déjà une session à cette date et ce créneau. */
    public static function existe(PDO $pdo, int $formationId, string $date, string $creneau): bool
    {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM sessions WHERE formation_id = ? AND date_session = ? AND creneau = ?');
        $requete->execute([$formationId, $date, $creneau]);
        return $requete->fetchColumn() > 0;
    }

    /**
     * planifier() : enregistre la session, puis les stagiaires sélectionnés
     * (use case : « Planifier les sessions » inclut « Sélectionner les stagiaires »).
     */
    public function planifier(PDO $pdo, array $stagiaireIds): void
    {
        $requete = $pdo->prepare('INSERT INTO sessions (formation_id, date_session, creneau) VALUES (?, ?, ?)');
        $requete->execute([$this->formationId, $this->dateSession, $this->creneau]);
        $this->id = (int) $pdo->lastInsertId();

        $requete = $pdo->prepare('INSERT IGNORE INTO presences (session_id, stagiaire_id) VALUES (?, ?)');
        foreach ($stagiaireIds as $stagiaireId) {
            $requete->execute([$this->id, (int) $stagiaireId]);
        }
    }

    /** gererEmargement() : les numéros des stagiaires attendus à cette session. */
    public function gererEmargement(PDO $pdo): array
    {
        $requete = $pdo->prepare('SELECT stagiaire_id FROM presences WHERE session_id = ?');
        $requete->execute([$this->id]);
        return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
    }

    /** Change la date et le créneau de la session (erreur de saisie). */
    public function modifier(PDO $pdo, string $date, string $creneau): void
    {
        $this->dateSession = $date;
        $this->creneau     = $creneau;
        $requete = $pdo->prepare('UPDATE sessions SET date_session = ?, creneau = ? WHERE session_id = ?');
        $requete->execute([$this->dateSession, $this->creneau, $this->id]);
    }

    /** Supprime la session ; ses présences partent avec (ON DELETE CASCADE). */
    public function supprimer(PDO $pdo): void
    {
        $requete = $pdo->prepare('DELETE FROM sessions WHERE session_id = ?');
        $requete->execute([$this->id]);
    }

    /** La feuille signée déposée pour cette session (ou null). */
    public function getFeuilleSignee(PDO $pdo): ?FeuilleSignee
    {
        return FeuilleSignee::trouverParSession($pdo, $this->id);
    }

    public function getId(): ?int           { return $this->id; }
    public function getFormationId(): int   { return $this->formationId; }
    public function getDateSession(): string { return $this->dateSession; }
    public function getCreneau(): string    { return $this->creneau; }
}
