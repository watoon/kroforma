<?php
// ============================================================
// KRÖFORMA — auth/logout.php
// Déconnexion du formateur — destruction complète de la session
// ============================================================
 
// Démarrage de la session pour pouvoir la manipuler
session_start();
 
// Suppression de toutes les variables stockées en session
// $_SESSION devient un tableau vide après cette opération
session_unset();
 
// Destruction complète de la session côté serveur
// L'ID de session devient invalide — impossible de le réutiliser
session_destroy();
 
// Suppression du cookie de session dans le navigateur
// Sans cette étape, le cookie reste mais pointe vers une session détruite
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
 
// Redirection vers la page de connexion après déconnexion
header('Location: login.php');
exit;
 