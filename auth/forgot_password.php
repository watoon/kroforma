<?php
// ============================================================
// KRÖFORMA — auth/forgot_password.php
// Page de demande de réinitialisation du mot de passe
//
// Flux :
//   1. L'utilisateur saisit son adresse email
//   2. Un token unique (64 caractères) est généré et stocké en BDD
//   3. Un lien de réinitialisation est affiché (mode démo XAMPP)
//      → En production, ce lien serait envoyé par email (PHPMailer)
//   4. Le token expire automatiquement après 1 heure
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

// ============================================================
// Création automatique de la table password_resets si absente
// Permet de ne pas avoir à exécuter un SQL manuellement
// ============================================================
$pdo->exec("
    CREATE TABLE IF NOT EXISTS password_resets (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        email      VARCHAR(255)  NOT NULL,
        token      VARCHAR(64)   NOT NULL UNIQUE,
        expires_at DATETIME      NOT NULL,
        created_at DATETIME      DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_token (token),
        INDEX idx_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Initialisation des variables de retour
$message   = '';
$type      = '';     // 'success' ou 'danger' — classe Bootstrap alert
$lien_demo = '';     // Lien affiché à l'écran en remplacement de l'email

// ============================================================
// Traitement du formulaire (méthode POST uniquement)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage de l'email saisi
    $email = trim($_POST['email'] ?? '');

    // Validation basique du format email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Veuillez saisir une adresse email valide.";
        $type    = 'danger';

    } else {

        // Recherche de l'utilisateur en base de données
        // Requête préparée PDO — protection contre les injections SQL
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Si l'utilisateur existe, on génère un token de réinitialisation
        if ($user) {

            // Génération d'un token cryptographiquement sécurisé — 32 octets → 64 caractères hex
            // random_bytes() utilise le générateur pseudo-aléatoire de l'OS (CSPRNG)
            $token = bin2hex(random_bytes(32));

            // Calcul de la date d'expiration — 1 heure à partir de maintenant
            $expires_at = date('Y-m-d H:i:s', time() + 3600);

            // Suppression des anciens tokens pour cet email (nettoyage — un token à la fois)
            $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
            $stmt->execute([$email]);

            // Insertion du nouveau token en base de données
            $stmt = $pdo->prepare("
                INSERT INTO password_resets (email, token, expires_at)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$email, $token, $expires_at]);

            // Construction du lien de réinitialisation
            $lien_demo = "http://localhost/kroforma/auth/reset_password.php?token=" . $token;

            // --------------------------------------------------
            // EN PRODUCTION — remplacer ce bloc par un envoi email
            // Exemple avec PHPMailer :
            //   $mail = new PHPMailer();
            //   $mail->setFrom('noreply@kroforma.fr');
            //   $mail->addAddress($email);
            //   $mail->Subject = 'Réinitialisation de votre mot de passe Kröforma';
            //   $mail->Body = "Cliquez ici : " . $lien_demo;
            //   $mail->send();
            // --------------------------------------------------
        }

        // Message générique — ne JAMAIS indiquer si l'email existe ou non
        // Cela évite l'énumération des comptes (OWASP A01)
        $message = "Si cette adresse email est enregistrée, un lien de réinitialisation a été généré ci-dessous.";
        $type    = 'success';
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
    <title>Mot de passe perdu — Kröforma</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Kröforma personnalisations -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Fond dégradé teal — même mise en page que login.php -->
    <div class="login-page">

        <!-- Carte blanche du formulaire -->
        <div class="login-card">

            <!-- Logo et titre Kröforma -->
            <div class="login-brand">
                <img src="../assets/img/logo_kroforma_180x180.png" alt="Logo Kröforma">
                <h1>Kröforma</h1>
                <p>Réinitialisation du mot de passe</p>
            </div>

            <!-- Affichage du message de retour (succès ou erreur) -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $type; ?> d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-<?php echo $type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($lien_demo): ?>
                <!-- ================================================
                     BLOC DÉMO — affiché uniquement en local (XAMPP)
                     En production, ce lien serait envoyé par email
                     et ce bloc HTML serait supprimé
                     ================================================ -->
                <div class="alert alert-warning" role="alert">
                    <strong><i class="bi bi-envelope me-1"></i> Mode démo (XAMPP) :</strong><br>
                    En production, ce lien serait envoyé par email.<br>
                    <a href="<?php echo htmlspecialchars($lien_demo); ?>" class="d-block mt-2 text-break fw-semibold">
                        <i class="bi bi-link-45deg me-1"></i>
                        <?php echo htmlspecialchars($lien_demo); ?>
                    </a>
                    <small class="text-muted">Expire dans 1 heure.</small>
                </div>
            <?php endif; ?>

            <!-- Formulaire de saisie de l'email — affiché uniquement si pas encore soumis -->
            <?php if (!$lien_demo): ?>
                <form method="POST" action="">

                    <!-- Instruction utilisateur -->
                    <p class="text-muted mb-3" style="font-size: 0.875rem;">
                        Saisissez votre adresse email. Vous recevrez un lien pour choisir un nouveau mot de passe.
                    </p>

                    <!-- Champ email -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Adresse email</label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="votre@email.com"
                            required
                            autofocus
                        >
                    </div>

                    <!-- Bouton d'envoi — pleine largeur Bootstrap -->
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send me-2"></i>
                        Envoyer le lien de réinitialisation
                    </button>

                </form>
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
