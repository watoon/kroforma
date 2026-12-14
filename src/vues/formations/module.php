<?php /** VUE : modifier un module. */ ?>
<h1>Modifier un module</h1>
<p class="discret">Formation : <?= e($formation->getTitre()) ?></p>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <form method="post" action="index.php?page=formations&action=modifierModule&id=<?= $formation->getId() ?>&module=<?= $module->getId() ?>">
        <?= champCsrf() ?>
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?= e($donnees['titre']) ?>" required>
        <label for="duree_heures">Durée en heures (<?= heures($maximum) ?> maximum)</label>
        <input type="number" id="duree_heures" name="duree_heures" step="0.5" min="0.5" max="<?= $maximum ?>" value="<?= e((string) $donnees['duree_heures']) ?>" required>
        <label for="contenu">Contenu pédagogique (obligatoire, Qualiopi)</label>
        <textarea id="contenu" name="contenu" rows="4" required placeholder="Objectifs du module, notions abordées, exercices…"><?= e($donnees['contenu']) ?></textarea>
        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Enregistrer</button>
        </div>
    </form>
</section>
