<?php
// ============================================================
// KROFORMA — auth/login.php
// Page de connexion du formateur
// ============================================================

// Démarrage de la session utilisateur
session_start();

// Redirection vers le dashboard si déjà connecté
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard/index.php');
    exit;
}

// Inclusion du fichier de connexion à la base de données
require '../connexion.php';

// Initialisation des variables d'erreur et de données
$erreur = '';
$email  = '';

// Traitement du formulaire si soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des données du formulaire
    $email        = trim($_POST['email'] ?? '');
    $mot_de_passe = trim($_POST['mot_de_passe'] ?? '');

    // Vérification que les champs ne sont pas vides
    if (empty($email) || empty($mot_de_passe)) {
        $erreur = "Veuillez remplir tous les champs.";

    } else {

        // Recherche de l'utilisateur en base de données par son email
        // Requête préparée PDO — protection contre les injections SQL (OWASP)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Vérification du mot de passe avec Argon2id
        // password_verify détecte automatiquement l'algorithme utilisé
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {

            // Régénération de l'ID de session — protection contre le vol de session
            session_regenerate_id(true);

            // Stockage des informations de l'utilisateur en session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];

            // Redirection vers le tableau de bord après connexion réussie
            header('Location: ../dashboard/index.php');
            exit;

        } else {
            // Message d'erreur générique — ne pas préciser lequel est incorrect
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon et icône mobile -->
    <link rel="icon" type="image/png" href="../assets/img/logo_kroforma_180x180.png">
    <link rel="apple-touch-icon" href="../assets/img/logo_kroforma_180x180.png">
    <title>Connexion — Kroforma</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Kroforma personnalisations -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Page login — fond gris clair de la charte — centrage via .login-page -->
    <div class="login-page">

        <!-- Carte blanche du formulaire -->
        <div class="login-card">

            <!-- Logo et titre Kroforma -->
            <div class="login-brand">
                <img src="../assets/img/logo_kroforma_180x180.png" alt="Logo Kroforma">
                <h1>Kroforma</h1>
                <p>La formation, structurée et tracée.</p>
            </div>

            <!-- Affichage du message d'erreur Bootstrap si présent -->
            <?php if ($erreur): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?php echo htmlspecialchars($erreur); ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire de connexion -->
            <form method="POST" action="">

                <!-- Champ email — classes Bootstrap form-control -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        placeholder="votre@email.com"
                        required
                        autofocus
                    >
                </div>

                <!-- Champ mot de passe — classes Bootstrap form-control -->
                <div class="mb-4">
                    <label for="mot_de_passe" class="form-label">Mot de passe</label>
                    <input
                        type="password"
                        class="form-control"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Votre mot de passe"
                        required
                    >
                </div>

                <!-- Bouton soumission — w-100 Bootstrap pour pleine largeur -->
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Se connecter
                </button>

            </form>

            <!-- Lien mot de passe perdu — redirige vers forgot_password.php -->
            <div class="login-footer-link mt-3">
                <a href="forgot_password.php">
                    <i class="bi bi-key me-1"></i>Mot de passe perdu ?
                </a>
            </div>

            <!-- Lien vers l'inscription -->
            <div class="login-footer-link mt-2">
                Pas encore de compte ?
                <a href="register.php">Créer un compte</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap 5 JS — nécessaire pour les composants interactifs -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>