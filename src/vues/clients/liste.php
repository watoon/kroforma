<?php /** VUE : liste des clients, avec recherche. */ ?>
<div class="titre-page">
    <h1>Clients</h1>
    <a class="bouton bouton-principal" href="index.php?page=clients&action=ajouter">+ Ajouter un client</a>
</div>

<form method="get" action="index.php" class="recherche">
    <input type="hidden" name="page" value="clients">
    <input type="hidden" name="action" value="lister">
    <label for="recherche">Rechercher un client</label>
    <div class="ligne-recherche">
        <input type="search" id="recherche" name="recherche" value="<?= e($recherche) ?>" placeholder="Nom, SIREN ou ville">
        <button type="submit" class="bouton bouton-secondaire">Rechercher</button>
        <?php if ($recherche !== ''): ?>
            <!-- Retour à la liste complète, visible seulement pendant une recherche -->
            <a class="bouton bouton-secondaire" href="index.php?page=clients&action=lister">Effacer la recherche</a>
        <?php endif; ?>
    </div>
</form>

<?php if (!$clients): ?>
    <p class="discret">Aucun client.</p>
<?php else: ?>
<table class="tableau">
    <thead>
        <tr><th>Nom</th><th>SIREN</th><th>Contact</th><th>Email</th><th>Ville</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($clients as $client): ?>
        <tr>
            <td data-label="Nom"><strong><?= e($client->getNom()) ?></strong></td>
            <td data-label="SIREN" class="mono"><?= e($client->getSiren()) ?></td>
            <td data-label="Contact"><?= e($client->getContact()) ?></td>
            <td data-label="Email"><?= e($client->getEmail()) ?></td>
            <td data-label="Ville"><?= e($client->getVille()) ?></td>
            <td data-label="Actions" class="actions">
                <a class="bouton bouton-secondaire petit" href="index.php?page=clients&action=modifier&id=<?= $client->getId() ?>">Modifier</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
