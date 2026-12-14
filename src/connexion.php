<?php
/**
 * CONNEXION À LA BASE (le « tuyau » vers MySQL)
 *
 * Ce fichier crée UNE seule connexion PDO, rangée dans $pdo.
 * Le routeur la transmet ensuite aux contrôleurs, qui la prêtent aux modèles.
 */

// 1. Lire les accès secrets dans le fichier .env (hors du dossier public)
$env = parse_ini_file(__DIR__ . '/../.env');

// 2. Préparer l'adresse de la base, en utf8mb4 comme dans le MPD
$dsn = 'mysql:host=' . $env['DB_HOST'] . ';dbname=' . $env['DB_NAME'] . ';charset=utf8mb4';

// 3. Créer la connexion
try {
    $pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // une erreur SQL arrête le script
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en $ligne['colonne']
    ]);
} catch (PDOException $e) {
    // 4. On note le détail pour le développeur, mais on ne le montre jamais à l'utilisateur
    error_log($e->getMessage());
    die('Connexion à la base impossible.');
}
