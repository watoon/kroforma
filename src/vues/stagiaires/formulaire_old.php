<?php /** VUE : formulaire stagiaire (enregistrer ou modifier). */ ?>
<h1><?= e($titrePage) ?></h1>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <form method="post" action="index.php?page=stagiaires&action=<?= $action ?>">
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
        <label for="nom_societe">Société</label>
        <input type="text" id="nom_societe" name="nom_societe" value="<?= e($donnees['nom_societe']) ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($donnees['email']) ?>">

        <?php if ($action === 'ajouter'): ?>
            <label class="case">
                <input type="checkbox" name="rgpd" value="1" <?= $donnees['rgpd'] ? 'checked' : '' ?>>
                Le stagiaire consent au traitement de ses données personnelles (RGPD)
            </label>
        <?php else: ?>
            <p class="discret">Consentement RGPD : donné.</p>
        <?php endif; ?>

        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=stagiaires&action=lister">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Enregistrer</button>
        </div>
    </form>
</section>
