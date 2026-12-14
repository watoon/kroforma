<?php
/**
 * MODÈLE : Visiteur
 *
 * Diagramme de classes : aucun attribut, car un visiteur n'est pas
 * enregistré en base. Sa seule méthode, demanderCompte(), CRÉE un
 * Formateur : c'est la dépendance « create » du diagramme.
 */
class Visiteur
{
    /**
     * demanderCompte() : crée un compte formateur EN_ATTENTE.
     * Le mot de passe est haché avec bcrypt avant d'être enregistré.
     * Renvoie null si l'email est déjà utilisé.
     */
    public function demanderCompte(PDO $pdo, string $nom, string $prenom, string $email, string $motDePasse): ?Formateur
    {
        if (Utilisateur::trouverParEmail($pdo, $email)) {
            return null;                                   // email déjà pris
        }
        $hache = password_hash($motDePasse, PASSWORD_BCRYPT);
        // role et statut ne sont pas envoyés : la base met les valeurs
        // par défaut, FORMATEUR et EN_ATTENTE (comme dans le MPD).
        $requete = $pdo->prepare('INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)');
        $requete->execute([$nom, $prenom, $email, $hache]);

        return Utilisateur::trouver($pdo, (int) $pdo->lastInsertId());
    }
}
