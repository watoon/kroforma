<?php
/**
 * CONTRÔLEUR : profil du formateur.
 * Use case : « Gérer son profil » → méthode gererProfil() héritée d'Utilisateur.
 */
class ProfilControleur extends FormateurControleur
{
    public function afficher(): void
    {
        $erreurs = [];
        if ($this->estEnvoye()) {
            $nom    = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email  = trim($_POST['email'] ?? '');

            if ($nom === '' || $prenom === '') {
                $erreurs[] = 'Le nom et le prénom sont obligatoires.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = "L'email n'est pas valide.";
            }
            $autre = Utilisateur::trouverParEmail($this->pdo, $email);
            if ($autre && $autre->getId() !== $this->idFormateur()) {
                $erreurs[] = 'Cet email est déjà utilisé.';
            }
            if (!$erreurs) {
                $this->formateur->gererProfil($this->pdo, $nom, $prenom, $email);
                message('succes', 'Profil mis à jour.');
                rediriger('profil', 'afficher');
            }
        }
        $this->afficherVue('profil/profil', ['titrePage' => 'Mon profil', 'formateur' => $this->formateur, 'erreurs' => $erreurs]);
    }
}
