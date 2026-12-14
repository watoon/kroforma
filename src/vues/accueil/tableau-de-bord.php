<?php /** VUE : tableau de bord formateur (4 blocs du wireframe + les formations terminées). */ ?>
<h1>Bonjour <?= e($prenom) ?></h1>

<div class="grille-2">
    <section class="carte">
        <h2>Prochaines sessions</h2>
        <?php if (!$prochainesSessions): ?>
            <p class="discret">Aucune session à venir.</p>
        <?php endif; ?>
        <?php foreach ($prochainesSessions as $ligne): ?>
            <div class="ligne-liste">
                <span><?= dateFr($ligne['session']->getDateSession()) ?> · <?= libelle($ligne['session']->getCreneau()) ?></span>
                <a href="index.php?page=formations&action=afficher&id=<?= $ligne['formation']->getId() ?>"><?= e($ligne['formation']->getTitre()) ?></a>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="carte">
        <h2>Formations en cours</h2>
        <?php if (!$formationsActives && !$aValider): ?>
            <p class="discret">Aucune formation en cours.</p>
        <?php endif; ?>
        <?php foreach ($aValider as $formation): ?>
            <div class="ligne-liste">
                <a href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>"><?= e($formation->getTitre()) ?></a>
                <span class="badge badge-EN_PREPARATION">À valider</span>
            </div>
        <?php endforeach; ?>
        <?php foreach ($formationsActives as $formation): ?>
            <div class="ligne-liste">
                <a href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>"><?= e($formation->getTitre()) ?></a>
                <span class="badge badge-ACTIVE"><?= libelle($formation->getStatut()) ?></span>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="carte">
        <h2>Feuilles signées à déposer</h2>
        <?php if (!$feuillesADeposer): ?>
            <p class="discret">Aucune feuille en attente.</p>
        <?php endif; ?>
        <?php foreach ($feuillesADeposer as $ligne): ?>
            <!-- Une ligne par formation : un clic mène à sa page d'émargement -->
            <div class="ligne-liste">
                <span><?= e($ligne['formation']->getTitre()) ?>
                    <span class="discret">· <?= e($ligne['client']) ?> · du <?= dateFr($ligne['formation']->getDateDebut()) ?> · feuille signée à déposer</span></span>
                <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=emargement&id=<?= $ligne['formation']->getId() ?>">Déposer la feuille de présence</a>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="carte">
        <h2>Formations terminées</h2>
        <?php if (!$terminees): ?>
            <p class="discret">Aucune formation terminée pour l'instant.</p>
        <?php endif; ?>
        <?php foreach ($terminees as $formation): ?>
            <!-- Formation clôturée : on peut imprimer les attestations de fin de formation -->
            <div class="ligne-liste">
                <span><?= e($formation->getTitre()) ?>
                    <span class="discret">· terminée le <?= dateFr($formation->getDateFin()) ?></span></span>
                <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=emargement&id=<?= $formation->getId() ?>">Attestations</a>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="carte">
        <h2>Raccourcis</h2>
        <a class="bouton bouton-secondaire bouton-large" href="index.php?page=catalogue&action=ajouter">Ajouter une fiche</a>
        <a class="bouton bouton-principal bouton-large" href="index.php?page=formations&action=creer">Créer une formation</a>
        <a class="bouton bouton-secondaire bouton-large" href="index.php?page=stagiaires&action=ajouter">Ajouter un stagiaire</a>
    </section>
</div>
