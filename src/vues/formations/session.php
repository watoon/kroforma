<?php /** VUE : modifier la date ou le créneau d'une session. */ ?>
<h1>Modifier une session</h1>
<p class="discret">Formation : <?= e($formation->getTitre()) ?></p>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <form method="post" action="index.php?page=formations&action=modifierSession&id=<?= $formation->getId() ?>&session=<?= $session->getId() ?>">
        <?= champCsrf() ?>
        <label for="date_session">Date</label>
        <input type="date" id="date_session" name="date_session" value="<?= e($donnees['date_session']) ?>" required
               min="<?= e($formation->getDateDebut()) ?>" max="<?= e($formation->getDateFin()) ?>">
        <fieldset class="creneaux">
            <legend>Créneau</legend>
            <label class="case"><input type="radio" name="creneau" value="MATIN" <?= $donnees['creneau'] === 'MATIN' ? 'checked' : '' ?>> Matin</label>
            <label class="case"><input type="radio" name="creneau" value="APRES_MIDI" <?= $donnees['creneau'] === 'APRES_MIDI' ? 'checked' : '' ?>> Après-midi</label>
        </fieldset>
        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Enregistrer</button>
        </div>
    </form>
</section>
