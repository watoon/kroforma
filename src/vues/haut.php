<?php
/**
 * VUE : en-tête commun (structure du zoning).
 * Logo | Utilisateur + Déconnexion, menu latéral (menu burger en mobile),
 * fil d'ariane, puis le contenu de la page.
 */
$pageActive = $_GET['page'] ?? '';
$estAdmin   = ($_SESSION['role'] ?? '') === 'ADMIN';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage ?? 'Kroforma') ?> – Kroforma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Roboto+Mono&display=swap" rel="stylesheet">
    <!-- ?v= change à chaque modification du fichier : le navigateur recharge toujours la dernière version -->
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../../public/css/style.css') ?>">
</head>
<body>

<?php if (!$avecMenu): ?>
    <!-- Écrans visiteur : pas de menu, juste le logo centré -->
    <main class="page-visiteur<?= !empty($pageLarge) ? ' page-visiteur-large' : '' ?>">
        <img src="img/logo.png" alt="Logo Kroforma" class="logo-centre">
<?php else: ?>
    <!-- Case à cocher invisible : elle ouvre et ferme le menu burger en mobile, sans JavaScript -->
    <input type="checkbox" id="menu-burger" class="menu-burger-case">

    <header class="entete">
        <label for="menu-burger" class="bouton-burger" aria-label="Ouvrir le menu">☰</label>
        <a href="index.php" class="marque"><img src="img/logo.png" alt="" width="32" height="32"> Kroforma</a>
        <div class="utilisateur">
            <span><?= e($_SESSION['nom_complet'] ?? '') ?></span>
            <a href="index.php?page=connexion&action=deconnexion">Déconnexion</a>
        </div>
    </header>

    <div class="mise-en-page">
        <nav class="menu-lateral" aria-label="Menu principal">
            <label for="menu-burger" class="lien-mobile fermer-menu">✕ Fermer le menu</label>
            <?php if ($estAdmin): ?>
                <a href="index.php?page=admin&action=utilisateurs" class="actif">Gestion des utilisateurs</a>
            <?php else: ?>
                <a href="index.php?page=accueil&action=afficher"    class="<?= $pageActive === 'accueil' ? 'actif' : '' ?>">Tableau de bord</a>
                <a href="index.php?page=catalogue&action=lister"    class="<?= $pageActive === 'catalogue' ? 'actif' : '' ?>">Catalogue</a>
                <a href="index.php?page=clients&action=lister"      class="<?= $pageActive === 'clients' ? 'actif' : '' ?>">Clients</a>
                <a href="index.php?page=formations&action=lister"   class="<?= in_array($pageActive, ['formations', 'sessions'], true) ? 'actif' : '' ?>">Formations</a>
                <a href="index.php?page=stagiaires&action=lister"   class="<?= $pageActive === 'stagiaires' ? 'actif' : '' ?>">Stagiaires</a>
                <a href="index.php?page=profil&action=afficher"     class="<?= $pageActive === 'profil' ? 'actif' : '' ?>">Profil</a>
                <a href="index.php?page=aide&action=afficher"       class="<?= $pageActive === 'aide' ? 'actif' : '' ?>">Aide</a>
            <?php endif; ?>
            <a href="index.php?page=connexion&action=deconnexion" class="lien-mobile">Déconnexion</a>
        </nav>

        <main class="contenu">
            <p class="fil-ariane">
                <a href="index.php">Accueil</a> › <?= e($titrePage ?? '') ?>
            </p>
<?php endif; ?>

<?php if ($message): ?>
    <!-- Message de succès ou d'erreur venant de la page précédente -->
    <div class="message message-<?= e($message['type']) ?>" role="status"><?= e($message['texte']) ?></div>
<?php endif; ?>
