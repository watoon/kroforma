<?php
/**
 * OUTILS COMMUNS
 * Petites fonctions utilisées partout : sécurité, messages, redirections, affichage.
 * Ce fichier est chargé une seule fois, au démarrage, par le routeur public/index.php
 * (require) : toutes les vues et tous les contrôleurs peuvent donc s'en servir.
 */

/**
 * e() = « échapper » : affiche un texte sans risque (protection contre la faille XSS).
 * À utiliser dans les VUES pour toute donnée saisie par un utilisateur.
 * Exemple : un titre « <script>…</script> » s'affiche comme du texte, il ne s'exécute pas.
 * Ce n'est pas une fonction de PHP : c'est un raccourci écrit pour Kroforma.
 *
 * Ce que dit la première ligne :
 *   ?string $texte : la fonction reçoit un texte, ou rien du tout (null, grâce au « ? »)
 *   : string       : elle renvoie toujours un texte (le texte protégé)
 */
function e(?string $texte): string
{
    // htmlspecialchars (fonction de PHP) transforme < > & " ' en texte inoffensif
    // $texte ?? '' : si $texte vaut null, on utilise un texte vide (pas d'erreur)
    // ENT_QUOTES : protège aussi les guillemets simples et doubles
    // 'UTF-8'   : garde les accents corrects
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * rediriger() : envoie le navigateur vers une autre page, puis arrête le script.
 * Exemple : rediriger('catalogue', 'lister') → index.php?page=catalogue&action=lister
 *
 * Ce que dit la première ligne :
 *   string $page             : le nom de la page à ouvrir (ex. 'catalogue')
 *   string $action = 'lister' : l'action ; si on ne la donne pas, c'est 'lister' par défaut
 *   array $params = []       : un tableau de paramètres en plus (ex. ['id' => 3]) ; vide par défaut
 *   : void                   : la fonction ne renvoie rien (elle change de page)
 */
function rediriger(string $page, string $action = 'lister', array $params = []): void
{
    $url = 'index.php?page=' . $page . '&action=' . $action;   // l'adresse de base
    foreach ($params as $cle => $valeur) {                      // paramètres en plus (ex. id=3)
        $url .= '&' . $cle . '=' . urlencode((string) $valeur); // urlencode : rend la valeur sûre dans une adresse
    }
    header('Location: ' . $url);                                // demande au navigateur d'aller à cette adresse
    exit;                                                       // arrête le script : rien ne s'exécute après
}

/**
 * message() : garde un message (succès ou erreur) pour l'afficher sur la page suivante.
 * Exemple : message('succes', 'Fiche ajoutée au catalogue');
 *
 * Ce que dit la première ligne :
 *   string $type  : le type de message, 'succes' ou 'erreur' (donne la couleur du bandeau)
 *   string $texte : le texte à afficher
 *   : void        : la fonction ne renvoie rien (elle range le message dans la session)
 */
function message(string $type, string $texte): void
{
    $_SESSION['message'] = ['type' => $type, 'texte' => $texte]; // rangé dans la session, il survit à la redirection
}

/**
 * lireMessage() : récupère le message à afficher, puis l'efface (il ne s'affiche qu'une fois).
 *
 * Ce que dit la première ligne :
 *   ()      : la fonction ne reçoit rien
 *   : ?array : elle renvoie un tableau (type + texte), ou null s'il n'y a pas de message
 */
function lireMessage(): ?array
{
    $message = $_SESSION['message'] ?? null;   // le message s'il existe, sinon null
    unset($_SESSION['message']);               // on l'efface de la session
    return $message;                           // la vue l'affiche (bandeau vert ou rouge)
}

/**
 * JETON CSRF : un code secret glissé dans chaque formulaire.
 * Il prouve que le formulaire vient bien de Kroforma, et pas d'un site piégé.
 * jetonCsrf() : fabrique le code une seule fois par session, puis le renvoie.
 *
 * Ce que dit la première ligne :
 *   ()       : la fonction ne reçoit rien
 *   : string : elle renvoie le jeton (un texte de 64 caractères)
 */
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {                        // pas encore de jeton pour cette session ?
        $_SESSION['csrf'] = bin2hex(random_bytes(32));     // 32 octets au hasard → 64 caractères, impossibles à deviner
    }
    return $_SESSION['csrf'];                              // le jeton est gardé côté serveur, dans la session
}

/**
 * champCsrf() : le champ caché à placer dans chaque formulaire (il contient le jeton).
 * Exemple dans une vue : <?= champCsrf() ?>
 *
 * Ce que dit la première ligne :
 *   ()       : la fonction ne reçoit rien
 *   : string : elle renvoie le code HTML du champ caché
 */
function champCsrf(): string
{
    // type="hidden" : invisible pour l'utilisateur, mais envoyé avec le formulaire
    return '<input type="hidden" name="csrf" value="' . jetonCsrf() . '">';
}

/**
 * verifierCsrf() : à la réception d'un formulaire, compare le jeton reçu avec celui de la session.
 *
 * Ce que dit la première ligne :
 *   ()     : la fonction ne reçoit rien (elle lit le formulaire envoyé, $_POST)
 *   : void : elle ne renvoie rien ; si le jeton est faux, elle arrête tout
 */
function verifierCsrf(): void
{
    // hash_equals : comparaison sûre des deux codes ; $_POST['csrf'] ?? '' = le jeton reçu, ou vide
    if (!hash_equals(jetonCsrf(), $_POST['csrf'] ?? '')) {
        http_response_code(400);                                  // code d'erreur HTTP « requête invalide »
        die('Formulaire invalide. Rechargez la page et recommencez.'); // le formulaire est refusé
    }
}

/**
 * exigerConnexion() : vérifie que l'utilisateur est connecté, avec le bon rôle.
 * C'est la note « Précondition : être connecté » du diagramme de cas d'utilisation.
 * Exemple : exigerConnexion('FORMATEUR') en haut de chaque page de l'espace formateur.
 *
 * Ce que dit la première ligne :
 *   string $role : le rôle demandé, 'FORMATEUR' ou 'ADMIN'
 *   : void       : la fonction ne renvoie rien ; si l'accès est refusé, elle redirige
 */
function exigerConnexion(string $role): void
{
    // Pas connecté du tout (aucun identifiant dans la session) : retour à la connexion
    if (!isset($_SESSION['utilisateur_id'])) {
        message('erreur', 'Veuillez vous connecter.');
        rediriger('connexion', 'connexion');
    }
    // Connecté, mais pas avec le bon rôle : retour à son propre accueil
    if ($_SESSION['role'] !== $role) {
        message('erreur', 'Accès réservé.');
        // un administrateur repart vers sa gestion des utilisateurs, un formateur vers son tableau de bord
        $_SESSION['role'] === 'ADMIN' ? rediriger('admin', 'utilisateurs') : rediriger('accueil', 'afficher');
    }
}

/**
 * libelle() : les valeurs de la base (ex. EN_ATTENTE) restent techniques.
 * Ce tableau les traduit en texte lisible pour l'écran (ex. « En attente »).
 *
 * Ce que dit la première ligne :
 *   string $valeur : la valeur venant de la base (ex. 'EN_ATTENTE')
 *   : string       : elle renvoie le texte lisible (ex. 'En attente')
 */
function libelle(string $valeur): string
{
    $libelles = [
        'EN_ATTENTE' => 'En attente', 'ACTIF' => 'Actif', 'BLOQUE' => 'Bloqué', 'REFUSE' => 'Refusé', // statuts d'un compte
        'EN_PREPARATION' => 'En préparation', 'ACTIVE' => 'Active', 'TERMINEE' => 'Terminée',          // statuts d'une formation
        'MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi',                                               // créneaux d'une session
    ];
    return $libelles[$valeur] ?? $valeur;   // la traduction si elle existe, sinon la valeur telle quelle
}

/**
 * dateFr() : affiche une date AAAA-MM-JJ (format de la base) au format français JJ/MM/AAAA.
 * Exemple : dateFr('2027-01-12') → '12/01/2027'
 *
 * Ce que dit la première ligne :
 *   ?string $date : une date, ou rien du tout (null)
 *   : string      : elle renvoie la date en français, ou un texte vide
 */
function dateFr(?string $date): string
{
    // strtotime lit la date ; date('d/m/Y', …) la réécrit en jour/mois/année ; pas de date → texte vide
    return $date ? date('d/m/Y', strtotime($date)) : '';
}

/**
 * heures() : affiche une durée : 14.0 devient « 14 h », 3.5 devient « 3,5 h ».
 *
 * Ce que dit la première ligne :
 *   $duree   : la durée en heures (pas de type imposé : un nombre ou un texte venant de la base)
 *   : string : elle renvoie la durée écrite en français, avec « h »
 */
function heures($duree): string
{
    // (float) enlève les zéros inutiles ; str_replace remplace le point par une virgule (écriture française)
    return str_replace('.', ',', (string) (float) $duree) . ' h';
}

/**
 * pastille() : pastille d'état placée à droite du titre d'une étape :
 * coche verte = étape terminée, sens interdit rouge = étape à compléter.
 * Le texte caché (title + aria-label) sert aux lecteurs d'écran (accessibilité).
 *
 * Ce que dit la première ligne :
 *   bool $fait : vrai (true) si l'étape est terminée, faux (false) sinon
 *   : string   : elle renvoie le code HTML de la pastille
 */
function pastille(bool $fait): string
{
    if ($fait) {   // étape terminée : coche verte
        return '<span class="pastille pastille-ok" title="Étape terminée" aria-label="Étape terminée">✓</span>';
    }
    // étape à compléter : sens interdit rouge (dessiné en CSS)
    return '<span class="pastille pastille-ko" title="Étape à compléter" aria-label="Étape à compléter"></span>';
}
