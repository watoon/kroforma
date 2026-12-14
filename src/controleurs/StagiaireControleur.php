<?php
/**
 * CONTRÔLEUR : stagiaires.
 * Use case : « Gérer ses stagiaires » + Enregistrer, Modifier, Rechercher.
 * Diagramme de classes : consulterHistorique().
 */
class StagiaireControleur extends FormateurControleur
{
    /** Liste, ou résultat de recherche si un texte est saisi. */
    public function lister(): void
    {
        $recherche  = trim($_GET['recherche'] ?? '');
        $stagiaires = $recherche === ''
            ? $this->formateur->gererStagiaires($this->pdo)
            : $this->formateur->rechercherStagiaire($this->pdo, $recherche);

        $this->afficherVue('stagiaires/liste', [
            'titrePage' => 'Stagiaires', 'stagiaires' => $stagiaires, 'recherche' => $recherche,
        ]);
    }

    public function ajouter(): void
    {
        $erreurs = [];
        $donnees = ['nom' => '', 'prenom' => '', 'nom_societe' => '', 'email' => '', 'rgpd' => ''];
        if ($this->estEnvoye()) {
            $donnees = $this->lireFormulaire();
            $erreurs = Stagiaire::valider($donnees);
            if (!$erreurs) {
                $stagiaire = new Stagiaire($donnees + ['utilisateur_id' => $this->idFormateur()]);
                $stagiaire->ajouter($this->pdo);
                message('succes', 'Stagiaire enregistré.');
                rediriger('stagiaires', 'lister');
            }
        }
        $this->afficherVue('stagiaires/formulaire', [
            'titrePage' => 'Ajouter un stagiaire', 'donnees' => $donnees, 'erreurs' => $erreurs, 'action' => 'ajouter',
            'clients'   => Client::lister($this->pdo, $this->idFormateur()),   // suggestions pour « Société »
        ]);
    }

    public function modifier(): void
    {
        $stagiaire = $this->stagiaireOuRetour();
        $erreurs = [];
        $donnees = [
            'nom' => $stagiaire->getNom(), 'prenom' => $stagiaire->getPrenom(),
            'nom_societe' => $stagiaire->getNomSociete(), 'email' => $stagiaire->getEmail(),
            'rgpd' => $stagiaire->aDonneRgpd() ? '1' : '',
        ];
        if ($this->estEnvoye()) {
            $donnees = $this->lireFormulaire();
            $donnees['rgpd'] = '1';            // le consentement a déjà été donné à l'enregistrement
            $erreurs = Stagiaire::valider($donnees);
            if (!$erreurs) {
                $stagiaire->modifier($this->pdo, $donnees);
                message('succes', 'Stagiaire modifié.');
                rediriger('stagiaires', 'lister');
            }
        }
        $this->afficherVue('stagiaires/formulaire', [
            'titrePage' => 'Modifier un stagiaire', 'donnees' => $donnees, 'erreurs' => $erreurs,
            'clients'   => Client::lister($this->pdo, $this->idFormateur()),   // suggestions pour « Société »
            'action' => 'modifier&id=' . $stagiaire->getId(),
        ]);
    }

    /** consulterHistorique() : formations suivies et dates d'inscription. */
    public function historique(): void
    {
        $stagiaire = $this->stagiaireOuRetour();
        $this->afficherVue('stagiaires/historique', [
            'titrePage'  => 'Historique',
            'stagiaire'  => $stagiaire,
            'historique' => $stagiaire->consulterHistorique($this->pdo),
        ]);
    }

    private function lireFormulaire(): array
    {
        return [
            'nom'         => trim($_POST['nom'] ?? ''),
            'prenom'      => trim($_POST['prenom'] ?? ''),
            'nom_societe' => trim($_POST['nom_societe'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'rgpd'        => isset($_POST['rgpd']) ? '1' : '',
        ];
    }

    private function stagiaireOuRetour(): Stagiaire
    {
        $stagiaire = Stagiaire::trouver($this->pdo, $this->idDepuisUrl(), $this->idFormateur());
        if (!$stagiaire) {
            message('erreur', 'Stagiaire introuvable.');
            rediriger('stagiaires', 'lister');
        }
        return $stagiaire;
    }
}
