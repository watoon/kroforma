<?php
/**
 * CONTRÔLEUR : connexion, déconnexion, demande de compte.
 * Use case : « Se connecter » (Formateur, Administrateur) et
 *            « Demander un compte » (Visiteur).
 */
class ConnexionControleur extends Controleur
{
    /** Formulaire de connexion. */
    public function connexion(): void
    {
        // Déjà connecté ? On va directement à son accueil.
        if (isset($_SESSION['role'])) {
            $_SESSION['role'] === 'ADMIN' ? rediriger('admin', 'utilisateurs') : rediriger('accueil', 'afficher');
        }

        $erreur = null;
        $email  = '';
        if ($this->estEnvoye()) {
            $email       = trim($_POST['email'] ?? '');
            $motDePasse  = $_POST['mot_de_passe'] ?? '';
            $utilisateur = Utilisateur::trouverParEmail($this->pdo, $email);   // le modèle cherche

            if ($utilisateur && $utilisateur->seConnecter($email, $motDePasse)) {
                $utilisateur->getRole() === 'ADMIN' ? rediriger('admin', 'utilisateurs') : rediriger('accueil', 'afficher');
            }

            // Message précis selon le statut, mais SEULEMENT si le mot de passe est bon :
            // on ne dit jamais à un inconnu si un email existe dans la base.
            if ($utilisateur && $utilisateur->verifierMotDePasse($motDePasse)) {
                $erreur = match ($utilisateur->getStatut()) {
                    'EN_ATTENTE' => "Votre compte est en attente de validation par un administrateur.",
                    'REFUSE'     => "Votre demande de compte a été refusée.",
                    default      => "Votre compte est désactivé. Contactez l'administrateur.",
                };
            } else {
                $erreur = 'Email ou mot de passe incorrect.';
            }
        }
        $this->afficherVue('connexion/connexion', ['erreur' => $erreur, 'email' => $email], false);
    }

    /** Déconnexion, puis retour à la connexion. */
    public function deconnexion(): void
    {
        if (isset($_SESSION['utilisateur_id'])) {
            $utilisateur = Utilisateur::trouver($this->pdo, $_SESSION['utilisateur_id']);
            $utilisateur?->seDeconnecter();
        }
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();                 // nouvelle session vide pour le message
        }
        message('succes', 'Vous êtes déconnecté.');
        rediriger('connexion', 'connexion');
    }

    /** Demande de compte (Visiteur → Formateur EN_ATTENTE). */
    public function inscription(): void
    {
        $erreurs = [];
        $donnees = ['nom' => '', 'prenom' => '', 'email' => ''];
        $envoye  = false;

        if ($this->estEnvoye()) {
            $donnees = [
                'nom'    => trim($_POST['nom'] ?? ''),
                'prenom' => trim($_POST['prenom'] ?? ''),
                'email'  => trim($_POST['email'] ?? ''),
            ];
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            // Vérifications avant d'enregistrer
            if ($donnees['nom'] === '' || $donnees['prenom'] === '') {
                $erreurs[] = 'Le nom et le prénom sont obligatoires.';
            }
            if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = "L'email n'est pas valide.";
            }
            if (strlen($motDePasse) < 8) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            if (empty($_POST['rgpd'])) {
                $erreurs[] = 'Vous devez accepter la politique de confidentialité.';
            }

            if (!$erreurs) {
                $visiteur  = new Visiteur();
                $formateur = $visiteur->demanderCompte($this->pdo, $donnees['nom'], $donnees['prenom'], $donnees['email'], $motDePasse);
                if ($formateur) {
                    $envoye = true;
                } else {
                    $erreurs[] = 'Un compte existe déjà avec cet email.';
                }
            }
        }
        $this->afficherVue('connexion/inscription', ['erreurs' => $erreurs, 'donnees' => $donnees, 'envoye' => $envoye], false);
    }
}
