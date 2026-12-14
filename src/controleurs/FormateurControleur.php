<?php
/**
 * Base des contrôleurs réservés au FORMATEUR.
 * Le constructeur applique la précondition du use case :
 * « le formateur doit être connecté pour accéder à ses fonctionnalités ».
 */
abstract class FormateurControleur extends Controleur
{
    protected Formateur $formateur;     // le formateur connecté

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        exigerConnexion('FORMATEUR');
        $formateur = Utilisateur::trouver($pdo, $_SESSION['utilisateur_id']);

        // Si l'administrateur a bloqué ou supprimé le compte entre-temps,
        // la session est fermée immédiatement.
        if (!$formateur instanceof Formateur || $formateur->getStatut() !== 'ACTIF') {
            $_SESSION = [];
            message('erreur', "Votre compte n'est plus actif.");
            rediriger('connexion', 'connexion');
        }
        $this->formateur = $formateur;
    }

    /** Raccourci : le numéro du formateur connecté. */
    protected function idFormateur(): int
    {
        return $this->formateur->getId();
    }
}
