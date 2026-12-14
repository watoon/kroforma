<?php
/**
 * OUTILS COMMUNS
 * Petites fonctions utilisées partout : sécurité, messages, redirections.
 */

/**
 * Affiche un texte sans risque (protection contre les failles XSS).
 * À utiliser dans les VUES pour toute donnée saisie par un utilisateur.
 */
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

/** Redirige vers une autre page puis arrête le script. */
function rediriger(string $page, string $action = 'lister', array $params = []): void
{
    $url = 'index.php?page=' . $page . '&action=' . $action;
    foreach ($params as $cle => $valeur) {
        $url .= '&' . $cle . '=' . urlencode((string) $valeur);
    }
    header('Location: ' . $url);
    exit;
}

/** Garde un message (succès ou erreur) pour l'afficher sur la page suivante. */
function message(string $type, string $texte): void
{
    $_SESSION['message'] = ['type' => $type, 'texte' => $texte];
}

/** Récupère le message à afficher, puis l'efface. */
function lireMessage(): ?array
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

/**
 * JETON CSRF : un code secret glissé dans chaque formulaire.
 * Il prouve que le formulaire vient bien de Kroforma, et pas d'un autre site.
 */
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Champ caché à placer dans chaque formulaire. */
function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jetonCsrf() . '">';
}

/** Vérifie le jeton à la réception d'un formulaire. */
function verifierCsrf(): void
{
    if (!hash_equals(jetonCsrf(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Formulaire invalide. Rechargez la page et recommencez.');
    }
}

/**
 * Vérifie que l'utilisateur est connecté, avec le bon rôle.
 * C'est la note « Précondition : être connecté » du use case.
 */
function exigerConnexion(string $role): void
{
    // Pas connecté du tout : retour à la connexion
    if (!isset($_SESSION['utilisateur_id'])) {
        message('erreur', 'Veuillez vous connecter.');
        rediriger('connexion', 'connexion');
    }
    // Connecté, mais pas avec le bon rôle : retour à son propre accueil
    if ($_SESSION['role'] !== $role) {
        message('erreur', 'Accès réservé.');
        $_SESSION['role'] === 'ADMIN' ? rediriger('admin', 'utilisateurs') : rediriger('accueil', 'afficher');
    }
}

/**
 * Les valeurs de la base (ex. EN_ATTENTE) restent techniques.
 * Ce tableau les traduit en texte lisible pour l'écran (ex. « En attente »).
 */
function libelle(string $valeur): string
{
    $libelles = [
        'EN_ATTENTE' => 'En attente', 'ACTIF' => 'Actif', 'BLOQUE' => 'Bloqué', 'REFUSE' => 'Refusé',
        'EN_PREPARATION' => 'En préparation', 'ACTIVE' => 'Active', 'TERMINEE' => 'Terminée',
        'MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi',
    ];
    return $libelles[$valeur] ?? $valeur;
}

/** Affiche une date AAAA-MM-JJ au format français JJ/MM/AAAA. */
function dateFr(?string $date): string
{
    return $date ? date('d/m/Y', strtotime($date)) : '';
}

/** Affiche une durée : 14.0 devient « 14 h », 3.5 devient « 3,5 h ». */
function heures($duree): string
{
    return str_replace('.', ',', (string) (float) $duree) . ' h';
}

/**
 * Pastille d'état placée à droite du titre d'une étape :
 * coche verte = étape terminée, sens interdit rouge = étape à compléter.
 * Le texte caché (title + aria-label) sert aux lecteurs d'écran (accessibilité).
 */
function pastille(bool $fait): string
{
    if ($fait) {
        return '<span class="pastille pastille-ok" title="Étape terminée" aria-label="Étape terminée">✓</span>';
    }
    return '<span class="pastille pastille-ko" title="Étape à compléter" aria-label="Étape à compléter"></span>';
}
