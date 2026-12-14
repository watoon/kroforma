<?php
// ============================================================
// KROFORMA — auth/reset_password.php
// Page de réinitialisation du mot de passe
//
// Flux :
//   1. L'utilisateur arrive via le lien reçu (token en GET)
//   2. Le token est vérifié en base de données + expiration
//   3. Si valide → formulaire de nouveau mot de passe affiché
//   4. Après soumission → mot de passe haché (Argon2id) + token supprimé
//   5. L'utilisateur est redirigé vers login.php
// ============================================================

// Démarrage de la session utilisateur
session_start();

// Redirection vers le dashboard si déjà connecté
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard/index.php');
    exit;
}

// Inclusion du fichier de connexion PDO à la base de données
require '../connexion.php';

// Récupération et nettoyage du token passé dans l'URL (?token=xxx)
$token   = trim($_GET['token'] ?? '');
$message = '';
$type    = '';   // 'success' ou 'danger' — classe Bootstrap alert
$valide  = false; // Indique si le token est valide → affiche le formulaire

// ============================================================
// Vérification du token
// ============================================================
if (empty($token)) {
    // Aucun token fourni dans l'URL
    $message = "Lien de réinitialisation invalide ou manquant.";
    $type    = 'danger';

} else {

    // Recherche du token en base — vérifie également qu'il n'est pas expiré
    // NOW() est une fonction MySQL qui retourne l'heure actuelle du serveur
    $stmt = $pdo->prepare("
        SELECT * FROM password_resets
        WHERE token = ? AND expires_at > NOW()
    ");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if (!$reset) {
        // Token introuvable ou expiré (durée de vie : 1 heure)
        $message = "Ce lien de réinitialisation est invalide ou a expiré. Veuillez en demander un nouveau.";
        $type    = 'danger';
    } else {
        // Token valide — le formulaire peut être affiché
        $valide = true;
    }
}

// ============================================================
// Traitement du formulaire de nouveau mot de passe (POST)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valide) {

    // Récupération des deux champs du formulaire
    $nouveau = trim($_POST['mot_de_passe']  ?? '');
    $confirm = trim($_POST['confirmation']   ?? '');

    // Validation : longueur minimale de 8 caractères (bonne pratique OWASP)
    if (strlen($nouveau) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
        $type    = 'danger';

    // Validation : les deux champs doivent correspondre
    } elseif ($nouveau !== $confirm) {
        $message = "Les deux mots de passe ne correspondent pas.";
        $type    = 'danger';

    } else {

        // Hachage du nouveau mot de passe avec Argon2id — algorithme recommandé par OWASP
        // Plus résistant aux attaques GPU que bcrypt
        $hash = password_hash($nouveau, PASSWORD_ARGON2ID);

        // Mise à jour du mot de passe en base de données
        // Requête préparée PDO — protection contre les injections SQL
        $stmt = $pdo->prepare("UPDATE users SET mot_de_passe = ? WHERE email = ?");
        $stmt->execute([$hash, $reset['email']]);

        // Suppression du token — usage unique, ne peut plus être réutilisé
        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);

        // Message de confirmation affiché avant la redirection
        $message = "Mot de passe modifié avec succès !";
        $type    = 'success';
        $valide  = false; // On masque le formulaire après le changement réussi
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
    <title>Nouveau mot de passe — Kroforma</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Kroforma personnalisations -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Fond gris clair de la charte — même mise en page que login.php -->
    <div class="login-page">

        <!-- Carte blanche du formulaire -->
        <div class="login-card">

            <!-- Logo et titre Kroforma -->
            <div class="login-brand">
                <img src="../assets/img/logo_kroforma_180x180.png" alt="Logo Kroforma">
                <h1>Kroforma</h1>
                <p>Choisissez un nouveau mot de passe</p>
            </div>

            <!-- Affichage du message de retour (succès ou erreur) -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $type; ?> d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-<?php echo $type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($type === 'success'): ?>
                <!-- Succès : bouton de redirection vers login -->
                <a href="login.php" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Se connecter avec le nouveau mot de passe
                </a>

            <?php elseif ($valide): ?>
                <!-- Formulaire de saisie du nouveau mot de passe — affiché si token valide -->
                <form method="POST" action="?token=<?php echo htmlspecialchars($token); ?>">

                    <!-- Champ nouveau mot de passe -->
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Nouveau mot de passe</label>
                        <input
                            type="password"
                            class="form-control"
                            id="mot_de_passe"
                            name="mot_de_passe"
                            placeholder="Minimum 8 caractères"
                            minlength="8"
                            required
                            autofocus
                        >
                        <!-- Indication sur la longueur minimale requise -->
                        <div class="form-text">Au moins 8 caractères.</div>
                    </div>

                    <!-- Champ confirmation du mot de passe -->
                    <div class="mb-4">
                        <label for="confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input
                            type="password"
                            class="form-control"
                            id="confirmation"
                            name="confirmation"
                            placeholder="Répétez le mot de passe"
                            minlength="8"
                            required
                        >
                    </div>

                    <!-- Bouton de soumission — pleine largeur Bootstrap -->
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-shield-lock me-2"></i>
                        Enregistrer le nouveau mot de passe
                    </button>

                </form>

            <?php else: ?>
                <!-- Token invalide ou expiré — lien vers la demande d'un nouveau lien -->
                <a href="forgot_password.php" class="btn btn-primary w-100">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Demander un nouveau lien
                </a>
            <?php endif; ?>

            <!-- Lien retour vers la page de connexion -->
            <div class="login-footer-link mt-3">
                <a href="login.php">
                    <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
                </a>
            </div>

        </div>
    </div>

    <!-- Bootstrap 5 JS — nécessaire pour les composants interactifs -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
