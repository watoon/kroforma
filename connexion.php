<?php
// ============================================================
// KRÖFORMA — connexion.php
// Fichier de connexion à la base de données via PDO
// Inclus sur chaque page avec : require 'connexion.php';
// ============================================================
 
// Chargement des variables d'environnement depuis le fichier .env
// Le fichier .env contient les identifiants de connexion — jamais dans le code
$env = parse_ini_file(__DIR__ . '/.env');
 
// Définition des variables de connexion à partir du fichier .env
$host    = $env['DB_HOST'];   // Serveur — localhost en développement
$dbname  = $env['DB_NAME'];   // Nom de la base de données — kroforma
$user    = $env['DB_USER'];   // Utilisateur MySQL — root sur XAMPP
$pass    = $env['DB_PASS'];   // Mot de passe MySQL — vide sur XAMPP local
 
// Construction du DSN (Data Source Name) — chaîne de connexion PDO
// utf8mb4 garantit la compatibilité avec les caractères spéciaux et emojis
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
 
// Options PDO — configuration du comportement de la connexion
$options = [
    // Activation des exceptions PDO — les erreurs SQL déclenchent une exception
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
 
    // Retour des résultats sous forme de tableau associatif par défaut
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
 
    // Désactivation de l'émulation des requêtes préparées — sécurité renforcée
    PDO::ATTR_EMULATE_PREPARES   => false,
];
 
// Tentative de connexion à la base de données
// En cas d'échec, affichage d'un message d'erreur et arrêt du script
try {
    // Création de l'objet PDO — connexion effective à MySQL
    $pdo = new PDO($dsn, $user, $pass, $options);
 
} catch (PDOException $e) {
    // Affichage d'un message d'erreur générique — ne pas exposer les détails en production
    die("Erreur de connexion à la base de données. Veuillez réessayer plus tard.");
}
 