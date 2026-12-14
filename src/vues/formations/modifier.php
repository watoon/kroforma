<?php
/**
 * VUE : modifier une formation.
 * Formation du catalogue : titre, objectifs, public et durée restent ceux de la fiche.
 * Formation sur mesure : ces champs sont modifiables.
 */
?>
<h1>Modifier la formation</h1>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>
    <form method="post" action="index.php?page=formations&action=modifier&id=<?= $formation->getId() ?>">
        <?= champCsrf() ?>

        <?php if ($formation->estSurMesure()): ?>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= e($donnees['titre']) ?>" required>
            <label for="objectifs">Objectifs</label>
            <textarea id="objectifs" name="objectifs" rows="3"><?= e($donnees['objectifs']) ?></textarea>
            <div class="deux-colonnes">
                <div>
                    <label for="public_vise">Public visé</label>
                    <input type="text" id="public_vise" name="public_vise" value="<?= e($donnees['public_vise']) ?>">
                </div>
                <div>
                    <label for="duree_heures">Durée en heures</label>
                    <input type="number" id="duree_heures" name="duree_heures" step="0.5" min="1" value="<?= e((string) $donnees['duree_heures']) ?>" required>
                </div>
            </div>
        <?php else: ?>
            <p class="discret">
                Formation issue du catalogue : « <?= e($formation->getTitre()) ?> », <?= heures($formation->getDureeHeures()) ?>.
                Le titre, les objectifs, le public et la durée viennent de la fiche.
            </p>
        <?php endif; ?>

        <label for="client_id">Client (facultatif)</label>
        <select id="client_id" name="client_id">
            <option value="">— Aucun client —</option>
            <?php foreach ($clients as $client): ?>
                <option value="<?= $client->getId() ?>" <?= (string) $client->getId() === (string) $donnees['client_id'] ? 'selected' : '' ?>>
                    <?= e($client->getNom()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="deux-colonnes">
            <div>
                <label for="date_debut">Date de début</label>
                <input type="date" id="date_debut" name="date_debut" value="<?= e((string) $donnees['date_debut']) ?>">
            </div>
            <div>
                <label for="date_fin">Date de fin</label>
                <input type="date" id="date_fin" name="date_fin" value="<?= e((string) $donnees['date_fin']) ?>">
            </div>
        </div>

        <label for="lieu">Lieu</label>
        <input type="text" id="lieu" name="lieu" value="<?= e($donnees['lieu']) ?>">

        <label for="coordonnees_client">Contact sur place (facultatif)</label>
        <textarea id="coordonnees_client" name="coordonnees_client" rows="2"><?= e($donnees['coordonnees_client']) ?></textarea>

        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Enregistrer</button>
        </div>
    </form>
</section>
