<?php /** VUE : formulaire de connexion (wireframe « Formulaire connexion »). */ ?>
<section class="carte carte-etroite">
    <h1>Connexion</h1>
    <?php if ($erreur): ?>
        <div class="message message-erreur" role="alert"><?= e($erreur) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?page=connexion&action=connexion">
        <?= champCsrf() ?>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="nom@exemple.fr" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>

        <button type="submit" class="bouton bouton-principal bouton-large">Se connecter</button>
    </form>
    <p class="centre"><a href="index.php?page=connexion&action=inscription">Demander un compte</a></p>
</section>
