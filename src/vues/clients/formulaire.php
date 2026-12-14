<?php /** VUE : formulaire client (enregistrer ou modifier). */ ?>
<h1><?= e($titrePage) ?></h1>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <form method="post" action="index.php?page=clients&action=<?= $action ?>">
        <?= champCsrf() ?>
        <label for="nom">Nom de l'entreprise</label>
        <input type="text" id="nom" name="nom" value="<?= e($donnees['nom']) ?>" required>

        <div class="deux-colonnes">
            <div>
                <label for="siren">SIREN (9 chiffres)</label>
                <input type="text" id="siren" name="siren" value="<?= e($donnees['siren']) ?>" maxlength="9" inputmode="numeric">
            </div>
            <div>
                <label for="contact">Contact</label>
                <input type="text" id="contact" name="contact" value="<?= e($donnees['contact']) ?>">
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($donnees['email']) ?>">
            </div>
            <div>
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" value="<?= e($donnees['telephone']) ?>">
            </div>
        </div>

        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" value="<?= e($donnees['adresse']) ?>">

        <div class="deux-colonnes">
            <div>
                <label for="code_postal">Code postal</label>
                <input type="text" id="code_postal" name="code_postal" value="<?= e($donnees['code_postal']) ?>" maxlength="5" inputmode="numeric">
            </div>
            <div>
                <label for="ville">Ville</label>
                <input type="text" id="ville" name="ville" value="<?= e($donnees['ville']) ?>">
            </div>
        </div>

        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=clients&action=lister">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Enregistrer</button>
        </div>
    </form>
</section>
