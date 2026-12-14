<?php
/**
 * CONTRÔLEUR : tableau de bord du formateur.
 * Wireframe : Prochaines sessions, Formations en cours,
 *             Feuilles signées à déposer, Formations terminées (attestations), Raccourcis.
 */
class AccueilControleur extends FormateurControleur
{
    public function afficher(): void
    {
        $prochainesSessions = [];
        $formationsActives  = Formation::lister($this->pdo, $this->idFormateur(), 'ACTIVE');

        foreach ($formationsActives as $formation) {
            foreach (Session::listerParFormation($this->pdo, $formation->getId()) as $session) {
                if ($session->getDateSession() >= date('Y-m-d')) {
                    $prochainesSessions[] = ['session' => $session, 'formation' => $formation];
                }
            }
        }
        // Tri par date (la plus proche en premier), puis on garde les 5 premières
        usort($prochainesSessions, function ($a, $b) {
            return strcmp($a['session']->getDateSession(), $b['session']->getDateSession());
        });

        // Feuilles à déposer : une ligne par FORMATION validée, DÉJÀ COMMENCÉE,
        // qui a encore des sessions sans feuille (une formation à venir n'a rien à déposer)
        $feuillesADeposer = [];
        foreach ($formationsActives as $formation) {
            $manquantes = $formation->feuillesManquantes($this->pdo);
            if ($manquantes > 0 && $formation->getDateDebut() <= date('Y-m-d')) {
                $feuillesADeposer[] = ['formation' => $formation, 'manquantes' => $manquantes, 'client' => $formation->getNomClient($this->pdo)];
            }
        }

        $this->afficherVue('accueil/tableau-de-bord', [
            'titrePage'          => 'Tableau de bord',
            'prochainesSessions' => array_slice($prochainesSessions, 0, 5),
            'formationsActives'  => $formationsActives,
            'aValider'           => Formation::lister($this->pdo, $this->idFormateur(), 'EN_PREPARATION'),
            'feuillesADeposer'   => $feuillesADeposer,
            // Les 5 dernières formations terminées : accès direct aux attestations
            'terminees'          => array_slice(Formation::lister($this->pdo, $this->idFormateur(), 'TERMINEE'), 0, 5),
            'prenom'             => $this->formateur->getPrenom(),
        ]);
    }
}
