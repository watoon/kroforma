<?php /** VUE : liste des formations, filtrée par statut. */ ?>
<div class="titre-page">
    <h1>Formations</h1>
    <a class="bouton bouton-principal" href="index.php?page=formations&action=creer">+ Créer une formation</a>
</div>

<nav class="filtres" aria-label="Filtrer par statut">
    <?php foreach (['' => 'Toutes', 'EN_PREPARATION' => 'En préparation', 'ACTIVE' => 'Active', 'TERMINEE' => 'Terminée'] as $valeur => $texte): ?>
        <a href="index.php?page=formations&action=lister&statut=<?= $valeur ?>" class="filtre <?= $statut === $valeur ? 'actif' : '' ?>"><?= $texte ?></a>
    <?php endforeach; ?>
</nav>

<?php if (!$formations): ?>
    <p class="discret">Aucune formation.</p>
<?php else: ?>
<table class="tableau">
    <thead><tr><th>Titre</th><th>Client</th><th>Dates</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($formations as $formation): ?>
        <tr>
            <td data-label="Titre"><strong><?= e($formation->getTitre()) ?></strong></td>
            <td data-label="Client"><?= e($formation->getNomClient($pdo)) ?: '—' ?></td>
            <td data-label="Dates"><?= dateFr($formation->getDateDebut()) ?> → <?= dateFr($formation->getDateFin()) ?></td>
            <td data-label="Statut"><span class="badge badge-<?= e($formation->getStatut()) ?>"><?= libelle($formation->getStatut()) ?></span></td>
            <td data-label="Actions" class="actions">
                <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>">Consulter</a>
                <?php if ($formation->getStatut() === 'EN_PREPARATION'): ?>
                    <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=modifier&id=<?= $formation->getId() ?>">Modifier</a>
                    <a class="bouton bouton-danger petit" href="index.php?page=formations&action=lister&statut=<?= e($statut) ?>&confirmer=1&id=<?= $formation->getId() ?>">Supprimer</a>
                <?php else: ?>
                    <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=emargement&id=<?= $formation->getId() ?>"><?= $formation->getStatut() === 'TERMINEE' ? 'Attestations' : 'Émargement' ?></a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php if ($aSupprimer && $aSupprimer->getStatut() === 'EN_PREPARATION'): ?>
    <!-- FENÊTRE DE CONFIRMATION : la suppression efface aussi programme, sessions et inscriptions -->
    <div class="fond-modal">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="titre-modal">
            <h2 id="titre-modal">Supprimer cette formation ?</h2>
            <p><strong><?= e($aSupprimer->getTitre()) ?></strong>
               · <?= dateFr($aSupprimer->getDateDebut()) ?> → <?= dateFr($aSupprimer->getDateFin()) ?></p>
            <p>Son programme, ses sessions et les inscriptions des stagiaires seront aussi supprimés.</p>
            <div class="boutons">
                <a class="bouton bouton-secondaire" href="index.php?page=formations&action=lister&statut=<?= e($statut) ?>">Annuler</a>
                <form method="post" action="index.php?page=formations&action=supprimer&id=<?= $aSupprimer->getId() ?>">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton bouton-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
