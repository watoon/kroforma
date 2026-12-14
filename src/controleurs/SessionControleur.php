<?php
/**
 * CONTRÔLEUR : feuille signée d'une session.
 * L'impression et le dépôt se font pour toute la formation (FormationControleur).
 * Ici, on permet seulement de TÉLÉCHARGER la feuille signée déposée.
 */
class SessionControleur extends FormateurControleur
{
    /**
     * Télécharger la feuille signée. Le fichier est hors du dossier public :
     * il passe obligatoirement par ici, donc par la vérification de connexion.
     */
    public function telecharger(): void
    {
        $session = Session::trouver($this->pdo, $this->idDepuisUrl(), $this->idFormateur());
        $feuille = $session ? $session->getFeuilleSignee($this->pdo) : null;
        $chemin  = $feuille ? FeuilleSignee::dossier() . $feuille->getCheminFichier() : '';
        if (!$feuille || !is_file($chemin)) {
            message('erreur', 'Aucune feuille signée pour cette session.');
            rediriger('formations', 'lister');
        }
        header('Content-Type: ' . mime_content_type($chemin));
        header('Content-Disposition: attachment; filename="' . basename($feuille->getNomFichier()) . '"');
        readfile($chemin);
    }
}
