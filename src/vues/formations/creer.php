<?php
/**
 * VUE : créer une formation.
 * Deux façons de faire (diagramme de classes : une formation est issue de 0 ou 1 fiche) :
 *   - à partir du catalogue : la fiche donne le titre, les objectifs, le public et la durée ;
 *   - sur mesure : pas de fiche, le formateur saisit lui-même ces informations.
 * Le CSS (:has) affiche seulement la partie qui correspond au choix, sans JavaScript.
 */
$surMesure = $donnees['mode'] === 'sur_mesure';
?>
<h1>Créer une formation</h1>
<section class="carte carte-moyenne">
    <?php require __DIR__ . '/../partiels/erreurs.php'; ?>

    <form method="post" action="index.php?page=formations&action=creer" class="formulaire-formation">
        <?= champCsrf() ?>

        <fieldset class="creneaux">
            <legend>Type de formation</legend>
            <label class="case"><input type="radio" name="mode" value="catalogue" <?= $surMesure ? '' : 'checked' ?>> À partir du catalogue</label>
            <label class="case"><input type="radio" name="mode" value="sur_mesure" <?= $surMesure ? 'checked' : '' ?>> Sur mesure</label>
        </fieldset>

        <!-- Partie « catalogue » -->
        <div class="partie-catalogue">
            <label for="fiche_catalogue_id">Formation du catalogue</label>
            <?php if (!$fiches): ?>
                <p class="discret">Aucune fiche active. <a href="index.php?page=catalogue&action=ajouter">Ajouter une fiche</a> ou choisir « Sur mesure ».</p>
            <?php else: ?>
                <select id="fiche_catalogue_id" name="fiche_catalogue_id">
                    <option value="">— Choisir une fiche —</option>
                    <?php foreach ($fiches as $fiche): ?>
                        <option value="<?= $fiche->getId() ?>" <?= (string) $fiche->getId() === (string) $donnees['fiche_catalogue_id'] ? 'selected' : '' ?>>
                            <?= e($fiche->getTitreFiche()) ?> (<?= heures($fiche->getDureeHeures()) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="discret">Le titre, les objectifs, le public visé et la durée sont repris de la fiche.</p>
            <?php endif; ?>
        </div>

        <!-- Partie « sur mesure » -->
        <div class="partie-sur-mesure">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= e($donnees['titre']) ?>">

            <label for="objectifs">Objectifs</label>
            <textarea id="objectifs" name="objectifs" rows="3"><?= e($donnees['objectifs']) ?></textarea>

            <div class="deux-colonnes">
                <div>
                    <label for="public_vise">Public visé</label>
                    <input type="text" id="public_vise" name="public_vise" value="<?= e($donnees['public_vise']) ?>">
                </div>
                <div>
                    <label for="duree_heures">Durée en heures</label>
                    <input type="number" id="duree_heures" name="duree_heures" step="0.5" min="1" value="<?= e((string) $donnees['duree_heures']) ?>">
                </div>
            </div>
        </div>

        <label for="client_id">Client (facultatif)</label>
        <select id="client_id" name="client_id">
            <option value="">— Aucun client pour l'instant —</option>
            <?php foreach ($clients as $client): ?>
                <option value="<?= $client->getId() ?>" <?= (string) $client->getId() === (string) $donnees['client_id'] ? 'selected' : '' ?>>
                    <?= e($client->getNom()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="deux-colonnes">
            <div>
                <label for="date_debut">Date de début</label>
                <input type="date" id="date_debut" name="date_debut" value="<?= e($donnees['date_debut']) ?>">
            </div>
            <div>
                <label for="date_fin">Date de fin</label>
                <input type="date" id="date_fin" name="date_fin" value="<?= e($donnees['date_fin']) ?>">
            </div>
        </div>

        <label for="lieu">Lieu</label>
        <input type="text" id="lieu" name="lieu" value="<?= e($donnees['lieu']) ?>">

        <label for="coordonnees_client">Contact sur place (facultatif)</label>
        <textarea id="coordonnees_client" name="coordonnees_client" rows="2"><?= e($donnees['coordonnees_client']) ?></textarea>

        <div class="boutons">
            <a class="bouton bouton-secondaire" href="index.php?page=formations&action=lister">Annuler</a>
            <button type="submit" class="bouton bouton-principal">Créer la formation</button>
        </div>
    </form>
</section>
