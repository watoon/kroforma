<?php
/**
 * CONTRÔLEUR : administration.
 * Use case : « Gérer les utilisateurs » + Valider, Refuser une inscription,
 *            Activer, Désactiver, Supprimer un formateur.
 * Le routeur appelle par exemple valider() ; le contrôleur va chercher
 * le formateur, puis le tend à la méthode de l'Administrateur (f: Formateur).
 */
class AdminControleur extends Controleur
{
    private Administrateur $admin;     // l'administrateur connecté

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        exigerConnexion('ADMIN');      // réservé à l'administrateur
        $this->admin = Utilisateur::trouver($pdo, $_SESSION['utilisateur_id']);
    }

    /** gererUtilisateurs() : liste des formateurs, filtrable par statut. */
    public function utilisateurs(): void
    {
        $statut = $_GET['statut'] ?? '';
        if (!in_array($statut, ['EN_ATTENTE', 'ACTIF', 'BLOQUE', 'REFUSE'], true)) {
            $statut = '';
        }
        $this->afficherVue('admin/utilisateurs', [
            'titrePage'  => 'Gestion des utilisateurs',
            'formateurs' => $this->admin->gererUtilisateurs($this->pdo, $statut ?: null),
            'statut'     => $statut,
            'aSupprimer' => isset($_GET['confirmer']) ? $this->formateurDepuisUrl() : null,  // fenêtre de confirmation
        ], true);
    }

    /*
     * Les 5 actions suivent toutes le même schéma :
     * 1. trouver le formateur demandé (formulaire envoyé + id dans l'adresse) ;
     * 2. le TENDRE à la méthode de l'administrateur (paramètre f: Formateur) ;
     * 3. afficher un message et revenir à la liste.
     */

    public function valider(): void
    {
        $f = $this->formateurPourAction();
        if ($f) {
            $this->admin->validerInscription($this->pdo, $f);
            message('succes', 'Inscription validée.');
        }
        rediriger('admin', 'utilisateurs');
    }

    public function refuser(): void
    {
        $f = $this->formateurPourAction();
        if ($f) {
            $this->admin->refuserInscription($this->pdo, $f);
            message('succes', 'Inscription refusée.');
        }
        rediriger('admin', 'utilisateurs');
    }

    public function activer(): void
    {
        $f = $this->formateurPourAction();
        if ($f) {
            $this->admin->activerFormateur($this->pdo, $f);
            message('succes', 'Formateur activé.');
        }
        rediriger('admin', 'utilisateurs');
    }

    public function desactiver(): void
    {
        $f = $this->formateurPourAction();
        if ($f) {
            $this->admin->desactiverFormateur($this->pdo, $f);
            message('succes', 'Formateur désactivé.');
        }
        rediriger('admin', 'utilisateurs');
    }

    /** Suppression : n'arrive ici qu'après la fenêtre de confirmation. */
    public function supprimer(): void
    {
        $f = $this->formateurPourAction();
        if ($f) {
            $this->admin->supprimerFormateur($this->pdo, $f);
            message('succes', 'Formateur supprimé.');
        }
        rediriger('admin', 'utilisateurs');
    }

    /** Vérifie le formulaire (POST + jeton CSRF) et renvoie le formateur concerné. */
    private function formateurPourAction(): ?Formateur
    {
        if (!$this->estEnvoye()) {
            return null;
        }
        $formateur = $this->formateurDepuisUrl();
        if (!$formateur) {
            message('erreur', 'Formateur introuvable.');
        }
        return $formateur;
    }

    /** Le formateur indiqué dans l'adresse (&id=…), seulement s'il est bien formateur. */
    private function formateurDepuisUrl(): ?Formateur
    {
        $utilisateur = Utilisateur::trouver($this->pdo, $this->idDepuisUrl());
        return $utilisateur instanceof Formateur ? $utilisateur : null;
    }
}
