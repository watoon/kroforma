<?php /** VUE : profil du formateur. */ ?>
<h1>Mon profil</h1>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <form method="post" action="index.php?page=profil&action=afficher">
        <?= champCsrf() ?>
        <div class="deux-colonnes">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= e($formateur->getNom()) ?>" required>
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= e($formateur->getPrenom()) ?>" required>
            </div>
        </div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($formateur->getEmail()) ?>" required>
        <p class="discret">Compte créé le <?= dateFr($formateur->getDateCreationCompte()) ?> · Statut : <?= libelle($formateur->getStatut()) ?></p>
        <button type="submit" class="bouton bouton-principal">Enregistrer</button>
    </form>
</section>
