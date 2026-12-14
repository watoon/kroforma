<?php /** VUE : demande de compte (wireframe « Formulaire inscription »). */ ?>
<section class="carte carte-etroite">
    <h1>Demande de compte</h1>

    <?php if ($envoye): ?>
        <div class="message message-succes" role="status">
            <strong>Demande envoyée</strong><br>
            Votre compte est en attente de validation par un administrateur.
        </div>
        <p class="centre"><a href="index.php?page=connexion&action=connexion">Retour à la connexion</a></p>
    <?php else: ?>
        <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
        <form method="post" action="index.php?page=connexion&action=inscription">
            <?= champCsrf() ?>
            <div class="deux-colonnes">
                <div>
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= e($donnees['nom']) ?>" required>
                </div>
                <div>
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= e($donnees['prenom']) ?>" required>
                </div>
            </div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($donnees['email']) ?>" placeholder="nom@exemple.fr" required>

            <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

            <label class="case">
                <input type="checkbox" name="rgpd" value="1" required>
                J'accepte la politique de confidentialité
            </label>
            <!-- Consentement ÉCLAIRÉ : le visiteur peut lire le texte avant de cocher (nouvel onglet, le formulaire reste rempli) -->
            <p class="discret"><a href="index.php?page=legal&action=confidentialite" target="_blank" rel="noopener">Lire la politique de confidentialité</a> (nouvel onglet)</p>

            <button type="submit" class="bouton bouton-principal bouton-large">Envoyer la demande</button>
        </form>
        <p class="centre"><a href="index.php?page=connexion&action=connexion">Déjà un compte ? Se connecter</a></p>
    <?php endif; ?>
</section>
