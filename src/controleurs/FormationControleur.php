<?php
/**
 * CONTRÔLEUR : formations.
 * Use case : « Gérer ses formations » +
 *   Créer une formation à dispenser (include : choisir la fiche, choisir le client,
 *   rédiger le programme, planifier les sessions → sélectionner les stagiaires),
 *   Clôturer une formation (include : déposer la feuille signée),
 *   Consulter les formations.
 */
class FormationControleur extends FormateurControleur
{
    /** Liste filtrable par statut (En préparation, Active, Terminée). */
    public function lister(): void
    {
        $statut = $_GET['statut'] ?? '';
        if (!in_array($statut, ['EN_PREPARATION', 'ACTIVE', 'TERMINEE'], true)) {
            $statut = '';
        }
        $formations = Formation::lister($this->pdo, $this->idFormateur(), $statut ?: null);
        $this->afficherVue('formations/liste', [
            'titrePage' => 'Formations', 'formations' => $formations, 'statut' => $statut, 'pdo' => $this->pdo,
            // &confirmer=1 : on affiche la fenêtre de confirmation de suppression
            'aSupprimer' => isset($_GET['confirmer'])
                ? Formation::consulter($this->pdo, $this->idDepuisUrl(), $this->idFormateur()) : null,
        ]);
    }

    /** Supprimer une formation créée par erreur (seulement en préparation, après confirmation). */
    public function supprimer(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye()) {
            $formation->supprimer($this->pdo)
                ? message('succes', 'Formation supprimée.')
                : message('erreur', 'Une formation validée ne peut plus être supprimée.');
        }
        rediriger('formations', 'lister');
    }

    /** « Valider la formation » : programme et planning complets → ACTIVE. */
    public function validerFormation(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye()) {
            if ($formation->validerFormation($this->pdo)) {
                message('succes', 'Formation validée. Vous pouvez imprimer la feuille d\'émargement, puis déposer la feuille signée.');
            } else {
                message('erreur', 'Formation incomplète : ' . implode(' ', $formation->elementsManquants($this->pdo)));
            }
        }
        rediriger('formations', 'afficher', ['id' => $formation->getId()]);
    }

    /**
     * Repasser une formation validée « En préparation » pour la corriger.
     * Refusé dès qu'une feuille signée a été déposée (la preuve de présence ne doit plus bouger).
     */
    public function rouvrir(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye()) {
            if ($formation->rouvrir($this->pdo)) {
                message('succes', 'La formation est repassée en préparation : vous pouvez la modifier, puis la valider à nouveau.');
            } else {
                message('erreur', 'Modification impossible : une feuille signée a déjà été déposée.');
            }
        }
        rediriger('formations', 'afficher', ['id' => $formation->getId()]);
    }

    /**
     * Page ÉMARGEMENT d'une formation validée : imprimer la feuille,
     * déposer la feuille signée, puis clôturer.
     */
    public function emargement(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($formation->getStatut() === 'EN_PREPARATION') {
            message('erreur', 'Validez d\'abord la formation.');
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        $this->afficherVue('formations/emargement', [
            'titrePage'    => 'Émargement',
            'formation'    => $formation,
            'sessions'     => Session::listerParFormation($this->pdo, $formation->getId()),
            'peutCloturer' => $formation->peutEtreCloturee($this->pdo),
            'nomFormateur' => $this->formateur->getPrenom() . ' ' . $this->formateur->getNom(),
            'inscrits'     => Stagiaire::listerParFormation($this->pdo, $formation->getId()),
            'pdo'          => $this->pdo,
        ]);
    }

    /**
     * Création d'une formation, de deux façons (multiplicité 0..1 vers FicheCatalogue) :
     *  - « À partir du catalogue » : tout vient de la fiche, durée comprise (non modifiable) ;
     *  - « Sur mesure » : aucune fiche, le formateur saisit titre, objectifs, public et durée.
     */
    public function creer(): void
    {
        $erreurs = [];
        $donnees = [
            'mode' => 'catalogue', 'fiche_catalogue_id' => '',
            'titre' => '', 'objectifs' => '', 'public_vise' => '', 'duree_heures' => '',
            'client_id' => '', 'date_debut' => '', 'date_fin' => '', 'lieu' => '', 'coordonnees_client' => '',
        ];

        if ($this->estEnvoye()) {
            $donnees = array_map('trim', array_intersect_key($_POST, $donnees)) + $donnees;
            $donnees['mode'] = $donnees['mode'] === 'sur_mesure' ? 'sur_mesure' : 'catalogue';
            $donnees['duree_heures'] = str_replace(',', '.', $donnees['duree_heures']);
            $erreurs = Formation::valider($donnees);

            $fiche = null;
            if ($donnees['mode'] === 'catalogue' && !$erreurs) {
                $fiche = FicheCatalogue::trouver($this->pdo, (int) $donnees['fiche_catalogue_id'], $this->idFormateur());
                if (!$fiche || !$fiche->estActive()) {
                    $erreurs[] = 'Cette fiche est introuvable ou inactive.';
                }
            }
            $client = $donnees['client_id'] ? Client::trouver($this->pdo, (int) $donnees['client_id'], $this->idFormateur()) : null;

            if (!$erreurs) {
                // En mode catalogue, on ne garde pas ce qui aurait été saisi dans les champs « sur mesure »
                if ($fiche) {
                    $donnees['titre'] = $donnees['objectifs'] = $donnees['public_vise'] = '';
                    $donnees['duree_heures'] = 0;
                }
                $formation = new Formation(['fiche_catalogue_id' => null] + $donnees + ['utilisateur_id' => $this->idFormateur()]);
                if ($fiche) {
                    $formation->choisirFicheCatalogue($fiche);  // include « Choisir une formation du catalogue »
                }
                if ($client) {
                    $formation->choisirClient($client);         // include « Choisir le client »
                }
                $formation->creer($this->pdo);
                message('succes', 'Formation créée. Ajoutez maintenant le programme et les sessions.');
                rediriger('formations', 'afficher', ['id' => $formation->getId()]);
            }
        }
        $this->afficherVue('formations/creer', [
            'titrePage' => 'Créer une formation',
            'donnees'   => $donnees,
            'erreurs'   => $erreurs,
            'fiches'    => FicheCatalogue::lister($this->pdo, $this->idFormateur(), true),   // fiches actives seulement
            'clients'   => Client::lister($this->pdo, $this->idFormateur()),
        ]);
    }

    /** Détail d'une formation : programme, sessions, stagiaires, clôture. */
    public function afficher(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        $this->afficherDetail($formation);
    }

    /** Modifier les informations générales (dates, lieu, client…) en cas d'erreur. */
    public function modifier(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if (!$this->estModifiable($formation)) {
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        $erreurs = [];
        $donnees = [
            'mode' => $formation->estSurMesure() ? 'sur_mesure' : 'catalogue', 'fiche_catalogue_id' => 'x',
            'titre' => $formation->getTitre(), 'objectifs' => $formation->getObjectifs(),
            'public_vise' => $formation->getPublicVise(), 'duree_heures' => $formation->getDureeHeures(),
            'client_id' => $formation->getClientId(), 'date_debut' => $formation->getDateDebut(),
            'date_fin' => $formation->getDateFin(), 'lieu' => $formation->getLieu(),
            'coordonnees_client' => $formation->getCoordonneesClient(),
        ];

        if ($this->estEnvoye()) {
            foreach (['titre', 'objectifs', 'public_vise', 'duree_heures', 'client_id', 'date_debut', 'date_fin', 'lieu', 'coordonnees_client'] as $champ) {
                $donnees[$champ] = trim($_POST[$champ] ?? '');
            }
            $donnees['duree_heures'] = str_replace(',', '.', $donnees['duree_heures']);
            $erreurs = Formation::valider($donnees);
            if (!$erreurs && $formation->aDesSessionsHorsDates($this->pdo, $donnees['date_debut'] ?: null, $donnees['date_fin'] ?: null)) {
                $erreurs[] = 'Des sessions sont planifiées en dehors de ces dates : modifiez-les ou supprimez-les d\'abord.';
            }
            if (!$erreurs && $formation->estSurMesure() && (float) $donnees['duree_heures'] < $formation->totalHeuresModules($this->pdo)) {
                $erreurs[] = 'La durée ne peut pas être inférieure au programme déjà rédigé (' . heures($formation->totalHeuresModules($this->pdo)) . ').';
            }
            if (!$erreurs) {
                $client = $donnees['client_id'] ? Client::trouver($this->pdo, (int) $donnees['client_id'], $this->idFormateur()) : null;
                $formation->modifier($this->pdo, $donnees, $client);
                message('succes', 'Formation modifiée.');
                rediriger('formations', 'afficher', ['id' => $formation->getId()]);
            }
        }
        $this->afficherVue('formations/modifier', [
            'titrePage' => 'Modifier la formation', 'formation' => $formation, 'donnees' => $donnees,
            'erreurs' => $erreurs, 'clients' => Client::lister($this->pdo, $this->idFormateur()),
        ]);
    }

    /** Modifier la date ou le créneau d'une session (si aucune feuille signée n'est déposée). */
    public function modifierSession(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        $session   = $this->sessionModifiable($formation);
        $erreurs   = [];
        $donnees   = ['date_session' => $session->getDateSession(), 'creneau' => $session->getCreneau()];

        if ($this->estEnvoye()) {
            $donnees = ['date_session' => $_POST['date_session'] ?? '', 'creneau' => $_POST['creneau'] ?? ''];
            if (!strtotime($donnees['date_session'])) {
                $erreurs[] = 'Indiquez une date valide.';
            } elseif (!in_array($donnees['creneau'], ['MATIN', 'APRES_MIDI'], true)) {
                $erreurs[] = 'Choisissez un créneau.';
            } elseif (($formation->getDateDebut() && $donnees['date_session'] < $formation->getDateDebut())
                   || ($formation->getDateFin() && $donnees['date_session'] > $formation->getDateFin())) {
                $erreurs[] = 'La date doit être comprise entre le ' . dateFr($formation->getDateDebut())
                           . ' et le ' . dateFr($formation->getDateFin()) . '.';
            } elseif (($donnees['date_session'] !== $session->getDateSession() || $donnees['creneau'] !== $session->getCreneau())
                   && Session::existe($this->pdo, $formation->getId(), $donnees['date_session'], $donnees['creneau'])) {
                $erreurs[] = 'Une session existe déjà à cette date et à ce créneau.';
            }
            if (!$erreurs) {
                $session->modifier($this->pdo, $donnees['date_session'], $donnees['creneau']);
                message('succes', 'Session modifiée.');
                rediriger('formations', 'afficher', ['id' => $formation->getId()]);
            }
        }
        $this->afficherVue('formations/session', [
            'titrePage' => 'Modifier une session', 'formation' => $formation, 'session' => $session,
            'donnees' => $donnees, 'erreurs' => $erreurs,
        ]);
    }

    /** Supprimer une session planifiée par erreur. */
    public function supprimerSession(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye()) {
            $formation->supprimerSession($this->pdo, $this->sessionModifiable($formation));
            message('succes', 'Session supprimée.');
        }
        rediriger('formations', 'afficher', ['id' => $formation->getId()]);
    }

    /**
     * La session demandée, si on a le droit de la changer :
     * seulement tant que la formation est en préparation.
     */
    private function sessionModifiable(Formation $formation): Session
    {
        $session = Session::trouver($this->pdo, $this->idDepuisUrl('session'), $this->idFormateur());
        if (!$session || $session->getFormationId() !== $formation->getId()) {
            message('erreur', 'Session introuvable.');
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        if (!$this->estModifiable($formation)) {
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        return $session;
    }

    /** include « Rédiger le programme » : ajoute un module. */
    public function ajouterModule(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye() && $this->estModifiable($formation)) {
            $donnees = $this->lireModule();
            $erreurs = Module::valider($donnees);
            // Le programme ne doit pas dépasser la durée prévue de la formation
            if (!$erreurs && (float) $donnees['duree_heures'] > $formation->heuresRestantes($this->pdo)) {
                $erreurs[] = 'Le programme dépasserait la durée prévue (' . heures($formation->getDureeHeures())
                           . ') : il reste ' . heures($formation->heuresRestantes($this->pdo)) . ' à programmer.';
            }
            if ($erreurs) {
                message('erreur', implode(' ', $erreurs));
            } else {
                $formation->ajouterModule($this->pdo, new Module($donnees + ['formation_id' => $formation->getId()]));
                message('succes', 'Module ajouté au programme.');
            }
        }
        rediriger('formations', 'afficher', ['id' => $formation->getId()]);
    }

    public function modifierModule(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        $module    = Module::trouver($this->pdo, $this->idDepuisUrl('module'), $formation->getId());
        if (!$module || !$this->estModifiable($formation)) {
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        $erreurs = [];
        $donnees = ['titre' => $module->getTitre(), 'duree_heures' => $module->getDureeHeures(), 'contenu' => $module->getContenu()];
        if ($this->estEnvoye()) {
            $donnees = $this->lireModule();
            $erreurs = Module::valider($donnees);
            // Heures disponibles = heures restantes + la durée actuelle de CE module
            $disponible = $formation->heuresRestantes($this->pdo) + $module->getDureeHeures();
            if (!$erreurs && (float) $donnees['duree_heures'] > $disponible) {
                $erreurs[] = 'Le programme dépasserait la durée prévue (' . heures($formation->getDureeHeures())
                           . ') : ce module peut durer au maximum ' . heures($disponible) . '.';
            }
            if (!$erreurs) {
                $module->modifier($this->pdo, $donnees);
                message('succes', 'Module modifié.');
                rediriger('formations', 'afficher', ['id' => $formation->getId()]);
            }
        }
        $this->afficherVue('formations/module', [
            'titrePage' => 'Modifier un module', 'formation' => $formation, 'module' => $module,
            'maximum'   => $formation->heuresRestantes($this->pdo) + $module->getDureeHeures(),
            'donnees' => $donnees, 'erreurs' => $erreurs,
        ]);
    }

    public function supprimerModule(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye() && $this->estModifiable($formation)) {
            $formation->supprimerModule($this->pdo, $this->idDepuisUrl('module'));
            message('succes', 'Module supprimé.');
        }
        rediriger('formations', 'afficher', ['id' => $formation->getId()]);
    }

    /** include « Planifier les sessions » → include « Sélectionner les stagiaires ». */
    public function planifierSession(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye() && $this->estModifiable($formation)) {
            $date     = $_POST['date_session'] ?? '';
            // On ne garde que les créneaux qui existent dans l'énumération Creneau
            $creneaux = array_intersect(['MATIN', 'APRES_MIDI'], $_POST['creneaux'] ?? []);
            // On ne garde que des stagiaires qui appartiennent bien au formateur connecté
            $choisis = [];
            foreach ($_POST['stagiaires'] ?? [] as $id) {
                if (Stagiaire::trouver($this->pdo, (int) $id, $this->idFormateur())) {
                    $choisis[] = (int) $id;
                }
            }

            if (!strtotime($date)) {
                message('erreur', 'Indiquez une date valide.');
            } elseif (!$creneaux) {
                message('erreur', 'Cochez au moins un créneau : matin, après-midi, ou les deux.');
            } elseif (!$choisis) {
                message('erreur', 'Sélectionnez au moins un stagiaire.');
            } elseif (($formation->getDateDebut() && $date < $formation->getDateDebut())
                   || ($formation->getDateFin() && $date > $formation->getDateFin())) {
                message('erreur', 'La date doit être comprise entre le ' . dateFr($formation->getDateDebut())
                                . ' et le ' . dateFr($formation->getDateFin()) . '.');
            } elseif (count($creneaux) > $formation->sessionsRestantes($this->pdo)) {
                message('erreur', 'Trop de sessions : la durée de ' . heures($formation->getDureeHeures())
                                . ' correspond à ' . $formation->sessionsPrevues() . ' demi-journées, il en reste '
                                . $formation->sessionsRestantes($this->pdo) . ' à planifier.');
            } else {
                // Une session par créneau coché (journée complète = 2 sessions, 2 feuilles à signer)
                $creees = 0;
                foreach ($creneaux as $creneau) {
                    if (Session::existe($this->pdo, $formation->getId(), $date, $creneau)) {
                        continue;                       // déjà planifiée : on ne crée pas de doublon
                    }
                    $formation->planifierSession($this->pdo, $date, $creneau, $choisis);
                    $creees++;
                }
                if ($creees === 0) {
                    message('erreur', 'Cette session est déjà planifiée.');
                } elseif ($creees === 1) {
                    message('succes', 'Session planifiée.');
                } else {
                    message('succes', 'Journée complète planifiée : une session le matin et une l\'après-midi.');
                }
            }
        }
        rediriger('formations', 'afficher', ['id' => $formation->getId()]);
    }

    /**
     * Use case « Gérer l'émargement » (extend : Imprimer les feuilles) :
     * UNE feuille vierge pour toute la formation, une colonne par session.
     */
    public function imprimerFeuille(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());

        // Sécurité : si DOMPDF n'est pas installé, on prévient au lieu de planter
        if (!class_exists(\Dompdf\Dompdf::class)) {
            message('erreur', 'Le générateur de PDF n\'est pas installé (lancez « composer install »).');
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        // Le formateur : celui qui est connecté (son nom figure sur le document)
        $nomFormateur = $this->formateur->getPrenom() . ' ' . $this->formateur->getNom();
        $pdf = $formation->imprimerFeuille($this->pdo, $nomFormateur);

        header('Content-Type: application/pdf');
        // Nom du fichier : « Emargement - Initiation a Excel.pdf » (sans accents ni caractères spéciaux)
        $titre = iconv('UTF-8', 'ASCII//TRANSLIT', $formation->getTitre());
        $titre = trim(preg_replace('/[^A-Za-z0-9 -]/', '', $titre));
        header('Content-Disposition: inline; filename="Emargement - ' . $titre . '.pdf"');
        echo $pdf;
    }

    /**
     * Imprimer les convocations : un PDF avec une page par stagiaire (tous, ou ceux cochés).
     * Le formateur l'imprime ou l'envoie par e-mail aux stagiaires avant la formation.
     */
    public function imprimerConvocations(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if (!class_exists(\Dompdf\Dompdf::class)) {
            message('erreur', 'Le générateur de PDF n\'est pas installé (lancez « composer install »).');
            rediriger('formations', 'afficher', ['id' => $formation->getId()]);
        }
        // Le formateur : celui qui est connecté (son nom figure sur le document)
        $nomFormateur = $this->formateur->getPrenom() . ' ' . $this->formateur->getNom();
        $pdf = $formation->imprimerConvocations($this->pdo, $nomFormateur, $this->formateur->getEmail());

        header('Content-Type: application/pdf');
        $titre = iconv('UTF-8', 'ASCII//TRANSLIT', $formation->getTitre());
        $titre = trim(preg_replace('/[^A-Za-z0-9 -]/', '', $titre));
        header('Content-Disposition: inline; filename="Convocations - ' . $titre . '.pdf"');
        echo $pdf;
    }

    /**
     * Attestations de fin de formation : seulement quand la formation est TERMINÉE,
     * c'est-à-dire quand la feuille signée prouve la présence des stagiaires.
     */
    public function imprimerAttestations(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($formation->getStatut() !== 'TERMINEE') {
            message('erreur', 'Les attestations sont disponibles une fois la formation clôturée.');
            rediriger('formations', 'emargement', ['id' => $formation->getId()]);
        }
        if (!class_exists(\Dompdf\Dompdf::class)) {
            message('erreur', 'Le générateur de PDF n\'est pas installé (lancez « composer install »).');
            rediriger('formations', 'emargement', ['id' => $formation->getId()]);
        }
        $nomFormateur = $this->formateur->getPrenom() . ' ' . $this->formateur->getNom();   // le formateur connecté
        $pdf = $formation->imprimerAttestations($this->pdo, $nomFormateur);

        header('Content-Type: application/pdf');
        $titre = iconv('UTF-8', 'ASCII//TRANSLIT', $formation->getTitre());
        $titre = trim(preg_replace('/[^A-Za-z0-9 -]/', '', $titre));
        header('Content-Disposition: inline; filename="Attestations - ' . $titre . '.pdf"');
        echo $pdf;
    }

    /**
     * Use case « Déposer la feuille signée » : le scan signé est déposé une fois,
     * et enregistré pour chaque session encore « À déposer » (la feuille les couvre toutes).
     */
    public function deposerFeuille(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye() && $formation->getStatut() === 'ACTIVE') {
            // Une seule feuille pour toute la formation : elle couvre toutes les sessions
            // qui n'ont pas encore de feuille déposée (rien à choisir).
            $sessionIds = [];
            foreach (Session::listerParFormation($this->pdo, $formation->getId()) as $session) {
                if (!$session->getFeuilleSignee($this->pdo)) {
                    $sessionIds[] = $session->getId();
                }
            }
            $erreur = FeuilleSignee::deposer($this->pdo, $sessionIds, $_FILES['feuille'] ?? []);
            $erreur ? message('erreur', $erreur) : message('succes', 'Feuille de présence déposée. Vous pouvez clôturer la formation.');
        }
        rediriger('formations', 'emargement', ['id' => $formation->getId()]);
    }

    /** Clôturer : possible seulement si la feuille signée est déposée. */
    public function cloturer(): void
    {
        $formation = $this->formationOuRetour($this->idDepuisUrl());
        if ($this->estEnvoye()) {
            if ($formation->cloturer($this->pdo)) {
                message('succes', 'Formation clôturée.');
            } else {
                message('erreur', 'Impossible de clôturer : déposez d\'abord la feuille signée de chaque session.');
            }
        }
        rediriger('formations', 'emargement', ['id' => $formation->getId()]);
    }

    // ----- Méthodes privées (outils du contrôleur) -----

    private function afficherDetail(Formation $formation): void
    {
        $sessions = Session::listerParFormation($this->pdo, $formation->getId());
        // Pour le filtre « Société » : la liste des sociétés des stagiaires, sans doublon, triée
        $tousStagiaires = Stagiaire::lister($this->pdo, $this->idFormateur());
        $societes = [];
        foreach ($tousStagiaires as $stagiaire) {
            if ($stagiaire->getNomSociete() !== '') {
                $societes[] = $stagiaire->getNomSociete();
            }
        }
        $societes = array_unique($societes);
        sort($societes);
        $this->afficherVue('formations/detail', [
            'titrePage'      => $formation->getTitre(),
            'formation'      => $formation,
            'nomClient'      => $formation->getNomClient($this->pdo),
            'nomFormateur'   => $this->formateur->getPrenom() . ' ' . $this->formateur->getNom(),   // le formateur connecté
            'modules'        => Module::listerParFormation($this->pdo, $formation->getId()),
            'totalHeures'    => $formation->totalHeuresModules($this->pdo),
            'heuresRestantes' => $formation->heuresRestantes($this->pdo),
            'sessionsRestantes' => $formation->sessionsRestantes($this->pdo),
            'sessions'       => $sessions,
            'inscrits'       => Stagiaire::listerParFormation($this->pdo, $formation->getId()),
            'tousStagiaires' => $tousStagiaires,
            'societes'       => $societes,
            'manques'        => $formation->elementsManquants($this->pdo),
            'pdo'            => $this->pdo,
        ]);
    }

    private function lireModule(): array
    {
        return [
            'titre'        => trim($_POST['titre'] ?? ''),
            'duree_heures' => str_replace(',', '.', $_POST['duree_heures'] ?? '0'),
            'contenu'      => trim($_POST['contenu'] ?? ''),
        ];
    }

    /** On ne construit et ne corrige une formation que tant qu'elle est EN PRÉPARATION. */
    private function estModifiable(Formation $formation): bool
    {
        if ($formation->getStatut() !== 'EN_PREPARATION') {
            message('erreur', 'Cette formation est validée : son programme et ses sessions ne sont plus modifiables.');
            return false;
        }
        return true;
    }

    private function formationOuRetour(int $id): Formation
    {
        $formation = Formation::consulter($this->pdo, $id, $this->idFormateur());
        if (!$formation) {
            message('erreur', 'Formation introuvable.');
            rediriger('formations', 'lister');
        }
        return $formation;
    }
}
