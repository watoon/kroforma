<?php /** VUE : catalogue des fiches (wireframe : tableau desktop, cartes mobile). */ ?>
<div class="titre-page">
    <h1>Catalogue des fiches</h1>
    <a class="bouton bouton-principal" href="index.php?page=catalogue&action=ajouter">+ Ajouter une fiche</a>
</div>

<?php if (!$fiches): ?>
    <p class="discret">Votre catalogue est vide. Ajoutez votre première fiche.</p>
<?php else: ?>
<table class="tableau">
    <thead>
        <tr><th>Titre</th><th>Public visé</th><th>Durée</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($fiches as $fiche): ?>
        <tr>
            <!-- data-label : le nom de la colonne, affiché devant la valeur en mobile -->
            <td data-label="Titre"><strong><?= e($fiche->getTitreFiche()) ?></strong></td>
            <td data-label="Public visé"><?= e($fiche->getPublicVise()) ?></td>
            <td data-label="Durée"><?= heures($fiche->getDureeHeures()) ?></td>
            <td data-label="Statut">
                <?php if ($fiche->estActive()): ?>
                    <span class="badge badge-ACTIVE">Active</span>
                <?php else: ?>
                    <span class="badge badge-INACTIVE">Inactive</span>
                <?php endif; ?>
            </td>
            <td data-label="Actions" class="actions">
                <a class="bouton bouton-secondaire petit" href="index.php?page=catalogue&action=modifier&id=<?= $fiche->getId() ?>">Modifier</a>
                <!-- Changer l'état modifie des données : formulaire POST avec jeton CSRF, pas un simple lien -->
                <form method="post" action="index.php?page=catalogue&action=<?= $fiche->estActive() ? 'desactiver' : 'activer' ?>&id=<?= $fiche->getId() ?>">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton bouton-secondaire petit"><?= $fiche->estActive() ? 'Désactiver' : 'Activer' ?></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
