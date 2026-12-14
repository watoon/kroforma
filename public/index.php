<?php
/**
 * ROUTEUR : la SEULE porte d'entrée de l'application.
 *
 * Toutes les adresses passent par ce fichier, par exemple :
 *   index.php?page=catalogue&action=ajouter
 * « page » choisit le CONTRÔLEUR, « action » choisit sa MÉTHODE.
 *
 * Trajet MVC : clic → routeur → contrôleur → modèle (MySQL) → objet
 *              → contrôleur → vue → page affichée.
 */

session_start();                                   // pour savoir qui est connecté

// DOMPDF (installé avec la commande « composer install »)
if (is_file(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
}
require __DIR__ . '/../src/connexion.php';         // crée $pdo, le tuyau vers MySQL
require __DIR__ . '/../src/outils.php';            // fonctions communes

/**
 * Chargement automatique des classes : quand le code utilise « Formation »,
 * PHP va chercher src/modeles/Formation.php (ou src/controleurs/...) tout seul.
 * Ça évite d'écrire un require pour chaque classe.
 */
spl_autoload_register(function (string $classe) {
    foreach (['modeles', 'controleurs'] as $dossier) {
        $fichier = __DIR__ . '/../src/' . $dossier . '/' . $classe . '.php';
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

/**
 * La table de routage : pour chaque page, son contrôleur
 * et la liste des actions AUTORISÉES. Une action absente de
 * cette liste est refusée : on ne peut pas appeler n'importe quoi.
 */
$routes = [
    'connexion'  => ['ConnexionControleur', ['connexion', 'deconnexion', 'inscription']],
    'accueil'    => ['AccueilControleur',   ['afficher']],
    'profil'     => ['ProfilControleur',    ['afficher']],
    'aide'       => ['AideControleur',      ['afficher']],
    'legal'      => ['LegalControleur',     ['mentions', 'confidentialite']],
    'catalogue'  => ['CatalogueControleur', ['lister', 'ajouter', 'modifier', 'desactiver', 'activer']],
    'clients'    => ['ClientControleur',    ['lister', 'ajouter', 'modifier']],
    'formations' => ['FormationControleur', ['lister', 'creer', 'afficher', 'supprimer', 'validerFormation','rouvrir', 'emargement',
                                             'ajouterModule', 'modifierModule',
                                             'supprimerModule', 'planifierSession', 'modifier', 'modifierSession',
                                             'supprimerSession', 'imprimerFeuille','imprimerConvocations','imprimerAttestations',
                                             'deposerFeuille', 'cloturer']],
    'sessions'   => ['SessionControleur',   ['telecharger']],
    'stagiaires' => ['StagiaireControleur', ['lister', 'ajouter', 'modifier', 'historique']],
    'admin'      => ['AdminControleur',     ['utilisateurs', 'valider', 'refuser', 'activer', 'desactiver', 'supprimer']],
];

// 1. Lire la page et l'action demandées (avec une valeur par défaut)
$page   = $_GET['page']   ?? 'connexion';
$action = $_GET['action'] ?? 'connexion';

// 2. Refuser ce qui n'est pas prévu
if (!isset($routes[$page]) || !in_array($action, $routes[$page][1], true)) {
    http_response_code(404);
    die('Page introuvable.');
}

// 3. Créer le contrôleur (en lui passant la connexion) et appeler l'action
$nomControleur = $routes[$page][0];
$controleur    = new $nomControleur($pdo);
$controleur->$action();
