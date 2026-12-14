<?php /** VUE : formulaire d'ajout ou de modification d'une fiche. */ ?>
<h1><?= e($titrePage) ?></h1>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <!-- novalidate : on laisse le SERVEUR vérifier, pour appliquer les règles du diagramme de séquence -->
    <form method="post" action="index.php?page=catalogue&action=<?= $action ?>" novalidate>
        <?= champCsrf() ?>
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?= e($donnees['titre']) ?>">

        <label for="objectifs">Objectifs</label>
        <textarea id="objectifs" name="objectifs" rows="4"><?= e($donnees['objectifs']) ?></textarea>

        <label for="public_vise">Public visé</label>
        <input type="text" id="public_vise" name="public_vise" value="<?= e($donnees['public_vise']) ?>">

        <label for="duree_heures">Durée en heures</label>
        <input type="number" id="duree_heures" name="duree_heures" step="0.5" min="0" value="<?= e((string) $donnees['duree_heures']) ?>">

        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=catalogue&action=lister">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Enregistrer</button>
        </div>
    </form>
</section>
