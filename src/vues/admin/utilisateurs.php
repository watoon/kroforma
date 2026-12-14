<?php
/**
 * VUE : gestion des utilisateurs (wireframe « Accueil administration – confirmation »).
 * Les boutons proposés dépendent du statut du formateur.
 * « Supprimer » ouvre d'abord la fenêtre de confirmation (paramètre &confirmer).
 */
?>
<h1>Gestion des utilisateurs</h1>

<nav class="filtres" aria-label="Filtrer par statut">
    <?php foreach (['' => 'Tous', 'EN_ATTENTE' => 'En attente', 'ACTIF' => 'Actif', 'BLOQUE' => 'Bloqué', 'REFUSE' => 'Refusé'] as $valeur => $texte): ?>
        <a href="index.php?page=admin&action=utilisateurs&statut=<?= $valeur ?>" class="filtre <?= $statut === $valeur ? 'actif' : '' ?>"><?= $texte ?></a>
    <?php endforeach; ?>
</nav>

<?php if (!$formateurs): ?>
    <p class="discret">Aucun formateur.</p>
<?php else: ?>
<table class="tableau">
    <thead><tr><th>Nom</th><th>Email</th><th>Date de création</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($formateurs as $f): ?>
        <?php
        // Les actions possibles selon le statut actuel
        $actions = match ($f->getStatut()) {
            'EN_ATTENTE' => ['valider' => 'Valider', 'refuser' => 'Refuser'],
            'ACTIF'      => ['desactiver' => 'Désactiver'],
            'BLOQUE'     => ['activer' => 'Activer'],
            default      => [],
        };
        ?>
        <tr>
            <td data-label="Nom"><strong><?= e($f->getPrenom() . ' ' . $f->getNom()) ?></strong></td>
            <td data-label="Email"><?= e($f->getEmail()) ?></td>
            <td data-label="Créé le"><?= dateFr($f->getDateCreationCompte()) ?></td>
            <td data-label="Statut"><span class="badge badge-<?= e($f->getStatut()) ?>"><?= libelle($f->getStatut()) ?></span></td>
            <td data-label="Actions" class="actions">
                <?php foreach ($actions as $action => $texte): ?>
                    <form method="post" action="index.php?page=admin&action=<?= $action ?>&id=<?= $f->getId() ?>">
                        <?= champCsrf() ?>
                        <button type="submit" class="bouton bouton-secondaire petit"><?= $texte ?></button>
                    </form>
                <?php endforeach; ?>
                <a class="bouton bouton-danger petit" href="index.php?page=admin&action=utilisateurs&statut=<?= e($statut) ?>&confirmer=1&id=<?= $f->getId() ?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php if ($aSupprimer): ?>
    <!-- FENÊTRE DE CONFIRMATION : suppression définitive (droit à l'effacement, RGPD) -->
    <div class="fond-modal">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="titre-modal">
            <h2 id="titre-modal">Supprimer ce formateur ?</h2>
            <p><strong><?= e($aSupprimer->getPrenom() . ' ' . $aSupprimer->getNom()) ?></strong></p>
            <p>Cette action est définitive : ses clients, fiches, formations, stagiaires et feuilles signées
               seront aussi supprimés. Désactivez plutôt le compte si vous souhaitez le conserver.</p>
            <div class="boutons">
                <a class="bouton bouton-secondaire" href="index.php?page=admin&action=utilisateurs&statut=<?= e($statut) ?>">Annuler</a>
                <form method="post" action="index.php?page=admin&action=supprimer&id=<?= $aSupprimer->getId() ?>">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton bouton-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
