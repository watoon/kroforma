<?php
/**
 * CONTRÔLEUR DE BASE (classe abstraite)
 *
 * Tous les contrôleurs en héritent. Ils reçoivent la connexion $pdo
 * et disposent de la méthode afficherVue() pour choisir une vue.
 * Un contrôleur ne contient NI SQL (c'est le modèle) NI HTML (c'est la vue).
 */
abstract class Controleur
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Affiche une vue entourée de l'en-tête et du pied de page.
     * $donnees devient des variables utilisables dans la vue :
     * ['fiches' => …] donne $fiches dans la vue.
     */
    protected function afficherVue(string $vue, array $donnees = [], bool $avecMenu = true): void
    {
        extract($donnees);
        $message = lireMessage();
        require __DIR__ . '/../vues/haut.php';
        require __DIR__ . '/../vues/' . $vue . '.php';
        require __DIR__ . '/../vues/bas.php';
    }

    /** Les formulaires qui modifient des données arrivent en POST, avec le jeton CSRF. */
    protected function estEnvoye(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifierCsrf();
            return true;
        }
        return false;
    }

    /** Lit un nombre entier dans l'adresse (ex. &id=12). */
    protected function idDepuisUrl(string $nom = 'id'): int
    {
        return (int) ($_GET[$nom] ?? 0);
    }
}
