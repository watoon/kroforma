<?php
/**
 * CONTRÔLEUR : catalogue des fiches.
 * Use case : « Gérer son catalogue » + extends Ajouter, Modifier,
 *            Désactiver et Activer une fiche.
 * Diagramme de séquence « AjouterFiche » : voir ajouter().
 */
class CatalogueControleur extends FormateurControleur
{
    public function lister(): void
    {
        $this->afficherVue('catalogue/liste', [
            'titrePage' => 'Catalogue des fiches',
            'fiches'    => $this->formateur->gererCatalogue($this->pdo),
        ]);
    }

    /**
     * Ajouter une fiche = le diagramme de séquence :
     * 1. gererCatalogue() → le formulaire s'affiche
     * 2. ajouter(titreFiche, objectifs, publicVise, dureeHeures)
     * 3. alt [titre vide] / [durée < 1 h] / [tout est correct]
     */
    public function ajouter(): void
    {
        $erreurs = [];
        $donnees = ['titre' => '', 'objectifs' => '', 'public_vise' => '', 'duree_heures' => '7'];

        if ($this->estEnvoye()) {
            $donnees = $this->lireFormulaire();
            $erreurs = FicheCatalogue::valider($donnees);           // les règles du « alt »
            if (!$erreurs) {
                $fiche = new FicheCatalogue($donnees + ['utilisateur_id' => $this->idFormateur()]);
                $fiche->ajouter($this->pdo);                          // « enregistrer la fiche (active) »
                message('succes', 'Fiche ajoutée au catalogue');
                rediriger('catalogue', 'lister');
            }
        }
        $this->afficherVue('catalogue/formulaire', [
            'titrePage' => 'Ajouter une fiche', 'donnees' => $donnees, 'erreurs' => $erreurs, 'action' => 'ajouter',
        ]);
    }

    public function modifier(): void
    {
        $fiche = $this->ficheOuRetour();
        $erreurs = [];
        $donnees = [
            'titre' => $fiche->getTitreFiche(), 'objectifs' => $fiche->getObjectifs(),
            'public_vise' => $fiche->getPublicVise(), 'duree_heures' => $fiche->getDureeHeures(),
        ];
        if ($this->estEnvoye()) {
            $donnees = $this->lireFormulaire();
            $erreurs = FicheCatalogue::valider($donnees);
            if (!$erreurs) {
                $fiche->modifier($this->pdo, $donnees);
                message('succes', 'Fiche modifiée.');
                rediriger('catalogue', 'lister');
            }
        }
        $this->afficherVue('catalogue/formulaire', [
            'titrePage' => 'Modifier une fiche', 'donnees' => $donnees, 'erreurs' => $erreurs,
            'action' => 'modifier&id=' . $fiche->getId(),
        ]);
    }

    public function desactiver(): void
    {
        if ($this->estEnvoye()) {
            $this->ficheOuRetour()->desactiver($this->pdo);
            message('succes', 'Fiche désactivée.');
        }
        rediriger('catalogue', 'lister');
    }

    public function activer(): void
    {
        if ($this->estEnvoye()) {
            $this->ficheOuRetour()->activer($this->pdo);
            message('succes', 'Fiche activée.');
        }
        rediriger('catalogue', 'lister');
    }

    /** Lit les champs du formulaire. */
    private function lireFormulaire(): array
    {
        return [
            'titre'        => trim($_POST['titre'] ?? ''),
            'objectifs'    => trim($_POST['objectifs'] ?? ''),
            'public_vise'  => trim($_POST['public_vise'] ?? ''),
            'duree_heures' => str_replace(',', '.', $_POST['duree_heures'] ?? '0'),
        ];
    }

    /** Trouve la fiche demandée dans l'adresse, ou revient à la liste. */
    private function ficheOuRetour(): FicheCatalogue
    {
        $fiche = FicheCatalogue::trouver($this->pdo, $this->idDepuisUrl(), $this->idFormateur());
        if (!$fiche) {
            message('erreur', 'Fiche introuvable.');
            rediriger('catalogue', 'lister');
        }
        return $fiche;
    }
}
