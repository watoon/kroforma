<?php
// ============================================================
// KROFORMA — auth/register.php
// Page d'inscription d'un nouveau formateur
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

// Initialisation des variables
$erreur  = '';
$succes  = '';
$nom     = '';
$email   = '';

// Traitement du formulaire si soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des données du formulaire
    $nom          = trim($_POST['nom'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $mot_de_passe = trim($_POST['mot_de_passe'] ?? '');
    $confirmation = trim($_POST['confirmation'] ?? '');

    // Vérification que tous les champs sont remplis
    if (empty($nom) || empty($email) || empty($mot_de_passe) || empty($confirmation)) {
        $erreur = "Veuillez remplir tous les champs.";

    // Vérification du format de l'email
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";

    // Vérification de la longueur minimale du mot de passe
    // Nouveau — validation renforcée du mot de passe
    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*[!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~])(.{8,})$/', $mot_de_passe)) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères, une majuscule et un caractère spécial (!@#$%...).";

    // Vérification que les deux mots de passe sont identiques
    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = "Les mots de passe ne correspondent pas.";

    } else {

        // Vérification que l'email n'est pas déjà utilisé en base de données
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cette adresse email est déjà utilisée.";

        } else {

            // Hachage du mot de passe avec Argon2id — recommandé OWASP
            $hash = password_hash($mot_de_passe, PASSWORD_ARGON2ID);

            // Insertion du nouveau formateur en base de données
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $hash]);

            // Redirection vers login après inscription réussie
            $succes = "Compte créé avec succès. Redirection en cours...";
            header('Refresh: 2; URL=login.php');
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
    <title>Créer un compte — Kroforma</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Kroforma personnalisations -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Page register — même fond gris clair que login -->
    <div class="login-page">

        <!-- Carte blanche du formulaire — élargie à 33.75rem pour register -->
        <div class="login-card login-card--wide">

            <!-- Logo et titre -->
            <div class="login-brand">
                <img src="../assets/img/logo_kroforma_180x180.png" alt="Logo Kroforma">
                <h1>Kroforma</h1>
                <p>Créer votre compte formateur</p>
            </div>

            <!-- Message d'erreur Bootstrap -->
            <?php if ($erreur): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?php echo htmlspecialchars($erreur); ?>
                </div>
            <?php endif; ?>

            <!-- Message de succès Bootstrap -->
            <?php if ($succes): ?>
                <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <?php echo htmlspecialchars($succes); ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire d'inscription -->
            <form method="POST" action="">

                <!-- Champ nom complet -->
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom complet</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nom"
                        name="nom"
                        value="<?php echo htmlspecialchars($nom); ?>"
                        placeholder="Prénom Nom"
                        required
                        autofocus
                    >
                </div>

                <!-- Champ email -->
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
                    >
                </div>

                <!-- Champ mot de passe -->
                <div class="mb-3">
                    <label for="mot_de_passe" class="form-label">Mot de passe</label>
                    <input
                        type="password"
                        class="form-control"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="8 caractères minimum"
                        required
                    >
                    <!-- Indication de force du mot de passe -->
                    <div class="form-text"> Au moins 8 caractères, une majuscule et un caractère spécial (!@#$%...).</div>
                </div>

                <!-- Champ confirmation mot de passe -->
                <div class="mb-4">
                    <label for="confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        class="form-control"
                        id="confirmation"
                        name="confirmation"
                        placeholder="Répétez votre mot de passe"
                        required
                    >
                </div>

                <!-- Bouton soumission — pleine largeur Bootstrap -->
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    Créer mon compte
                </button>

            </form>

            <!-- Lien vers la connexion -->
            <div class="login-footer-link mt-3">
                Déjà un compte ?
                <a href="login.php">Se connecter</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>