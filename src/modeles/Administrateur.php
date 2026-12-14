<?php
/**
 * MODÈLE : Administrateur (hérite de Utilisateur)
 *
 * Diagramme de classes : chaque méthode reçoit le formateur concerné
 * en paramètre (f: Formateur). Le typage garantit qu'on ne peut
 * donner qu'un objet Formateur.
 */
class Administrateur extends Utilisateur
{
    /**
     * gererUtilisateurs() : la liste des formateurs,
     * éventuellement filtrée par statut (En attente, Actif…).
     */
    public function gererUtilisateurs(PDO $pdo, ?string $statut = null): array
    {
        if ($statut) {
            $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE role = 'FORMATEUR' AND statut = ? ORDER BY date_creation_compte DESC");
            $requete->execute([$statut]);
        } else {
            $requete = $pdo->query("SELECT * FROM utilisateurs WHERE role = 'FORMATEUR' ORDER BY date_creation_compte DESC");
        }
        $formateurs = [];
        foreach ($requete->fetchAll() as $ligne) {
            $formateurs[] = new Formateur($ligne);   // une ligne => un objet
        }
        return $formateurs;
    }

    /** validerInscription(f) : EN_ATTENTE → ACTIF (première validation). */
    public function validerInscription(PDO $pdo, Formateur $f): void
    {
        $f->changerStatut($pdo, 'ACTIF');
    }

    /** refuserInscription(f) : EN_ATTENTE → REFUSE. */
    public function refuserInscription(PDO $pdo, Formateur $f): void
    {
        $f->changerStatut($pdo, 'REFUSE');
    }

    /** desactiverFormateur(f) : ACTIF → BLOQUE. Rien n'est effacé. */
    public function desactiverFormateur(PDO $pdo, Formateur $f): void
    {
        $f->changerStatut($pdo, 'BLOQUE');
    }

    /** activerFormateur(f) : BLOQUE → ACTIF (réactivation). */
    public function activerFormateur(PDO $pdo, Formateur $f): void
    {
        $f->changerStatut($pdo, 'ACTIF');
    }

    /**
     * supprimerFormateur(f) : suppression DÉFINITIVE (droit à l'effacement, RGPD).
     * À cause des ON DELETE CASCADE du MPD, ses clients, fiches, formations,
     * stagiaires et feuilles signées sont aussi supprimés.
     * C'est pourquoi l'écran demande une confirmation et conseille
     * de désactiver plutôt le compte.
     */
    public function supprimerFormateur(PDO $pdo, Formateur $f): void
    {
        // On efface d'abord les fichiers des feuilles signées sur le disque
        $requete = $pdo->prepare(
            'SELECT fs.chemin_fichier FROM feuilles_signees fs
             JOIN sessions s ON s.session_id = fs.session_id
             JOIN formations fo ON fo.formation_id = s.formation_id
             WHERE fo.utilisateur_id = ?'
        );
        $requete->execute([$f->getId()]);
        foreach ($requete->fetchAll() as $ligne) {
            $chemin = __DIR__ . '/../../stockage/feuilles/' . $ligne['chemin_fichier'];
            if (is_file($chemin)) {
                unlink($chemin);
            }
        }
        // Puis la ligne de l'utilisateur : la base supprime le reste en cascade
        $requete = $pdo->prepare('DELETE FROM utilisateurs WHERE utilisateur_id = ?');
        $requete->execute([$f->getId()]);
    }
}
