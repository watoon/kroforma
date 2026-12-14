<?php /** VUE : liste des stagiaires, avec la recherche (rechercherStagiaire). */ ?>
<div class="titre-page">
    <h1>Stagiaires</h1>
    <a class="bouton bouton-principal" href="index.php?page=stagiaires&action=ajouter">+ Ajouter un stagiaire</a>
</div>

<form method="get" action="index.php" class="recherche">
    <input type="hidden" name="page" value="stagiaires">
    <input type="hidden" name="action" value="lister">
    <label for="recherche">Rechercher un stagiaire</label>
    <div class="ligne-recherche">
        <input type="search" id="recherche" name="recherche" value="<?= e($recherche) ?>" placeholder="Nom, prénom ou société">
        <button type="submit" class="bouton bouton-secondaire">Rechercher</button>
        <?php if ($recherche !== ''): ?>
            <!-- Retour à la liste complète, visible seulement pendant une recherche -->
            <a class="bouton bouton-secondaire" href="index.php?page=stagiaires&action=lister">Effacer la recherche</a>
        <?php endif; ?>
    </div>
</form>

<?php if (!$stagiaires): ?>
    <p class="discret">Aucun stagiaire trouvé.</p>
<?php else: ?>
<table class="tableau">
    <thead>
        <tr><th>Nom</th><th>Société</th><th>Email</th><th>RGPD</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($stagiaires as $stagiaire): ?>
        <tr>
            <td data-label="Nom"><strong><?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?></strong></td>
            <td data-label="Société"><?= e($stagiaire->getNomSociete()) ?></td>
            <td data-label="Email"><?= e($stagiaire->getEmail()) ?></td>
            <td data-label="RGPD"><?= $stagiaire->aDonneRgpd() ? 'Consentement donné' : 'Non' ?></td>
            <td data-label="Actions" class="actions">
                <a class="bouton bouton-secondaire petit" href="index.php?page=stagiaires&action=modifier&id=<?= $stagiaire->getId() ?>">Modifier</a>
                <a class="bouton bouton-secondaire petit" href="index.php?page=stagiaires&action=historique&id=<?= $stagiaire->getId() ?>">Historique</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
