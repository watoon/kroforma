<?php
/**
 * VUE : émargement d'une formation validée.
 * Use case : « Gérer l'émargement » (imprimer la feuille) et
 * « Clôturer une formation » qui inclut « Déposer la feuille signée ».
 *
 * Version simple : UNE feuille d'émargement pour toute la formation.
 *  1. Récapitulatif FIXE (non modifiable) : formation, objectifs, dates, stagiaires.
 *     Les convocations et la feuille ont été imprimées avant la validation (page de la formation) ;
 *  2. Un seul bouton « Déposer la feuille de présence » (la feuille signée par tous) ;
 *  3. Une fois la feuille déposée : « Clôturer la formation ».
 * Formation TERMINÉE : la feuille signée reste consultable, et on imprime les attestations.
 */
$active = $formation->getStatut() === 'ACTIVE';
$id     = $formation->getId();

// La feuille déposée (la même pour toutes les demi-journées) : on prend celle de la 1re session
$feuille        = null;
$sessionDeposee = null;
foreach ($sessions as $session) {
    if ($session->getFeuilleSignee($pdo)) {
        $feuille        = $session->getFeuilleSignee($pdo);
        $sessionDeposee = $session;
        break;
    }
}
?>
<div class="titre-page">
    <h1>Émargement · <?= e($formation->getTitre()) ?></h1>
    <span class="actions">
        <span class="badge badge-<?= e($formation->getStatut()) ?>"><?= libelle($formation->getStatut()) ?></span>
        <?php if ($formation->peutEtreRouverte($pdo)): ?>
            <!-- Tant qu'aucune feuille n'est déposée, on peut encore corriger la formation -->
            <form method="post" action="index.php?page=formations&action=rouvrir&id=<?= $id ?>">
                <?= champCsrf() ?>
                <button type="submit" class="bouton bouton-secondaire petit">Modifier la formation</button>
            </form>
        <?php endif; ?>
    </span>
</div>

<!-- 1. Récapitulatif FIXE de la formation (rien n'est modifiable ici) -->
<?php
// Les journées concernées : on regroupe les demi-journées par date
// (ex. « 08/12/2026 · matin et après-midi », « 09/12/2026 · matin »)
$jours = [];
foreach ($sessions as $session) {
    $jours[$session->getDateSession()][] = mb_strtolower(libelle($session->getCreneau()));
}
?>
<section class="carte">
    <h2>Récapitulatif de la formation</h2>
    <dl class="infos">
        <dt>Formation</dt><dd><?= e($formation->getTitre()) ?> (<?= heures($formation->getDureeHeures()) ?>)</dd>
        <dt>Objectifs</dt><dd><?= nl2br(e($formation->getObjectifs())) ?: '—' ?></dd>
        <dt>Client</dt><dd><?= e($formation->getNomClient($pdo)) ?: '—' ?></dd>
        <dt>Lieu</dt><dd><?= e($formation->getLieu()) ?: '—' ?></dd>
        <dt>Formateur</dt><dd><?= e($nomFormateur) ?></dd>
        <dt>Dates</dt>
        <dd>
            Du <?= dateFr($formation->getDateDebut()) ?> au <?= dateFr($formation->getDateFin()) ?>
            <ul class="liste-simple">
                <?php foreach ($jours as $date => $creneaux): ?>
                    <li><?= dateFr($date) ?> · <?= implode(' et ', $creneaux) ?></li>
                <?php endforeach; ?>
            </ul>
        </dd>
        <dt>Stagiaires</dt>
        <dd>
            <ul class="liste-simple">
                <?php foreach ($inscrits as $stagiaire): ?>
                    <li><strong><?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?></strong>
                        <?php if ($stagiaire->getNomSociete()): ?><span class="discret">· <?= e($stagiaire->getNomSociete()) ?></span><?php endif; ?></li>
                <?php endforeach; ?>
            </ul>
        </dd>
    </dl>
</section>

<!-- 2. La feuille de présence signée -->
<section class="carte">
    <h2>Feuille de présence signée</h2>
    <?php if ($feuille): ?>
        <div class="ligne-liste">
            <span>Déposée le <?= dateFr(substr($feuille->getDateDepot(), 0, 10)) ?></span>
            <span class="actions">
                <span class="badge badge-ACTIF">Déposée</span>
                <a class="bouton bouton-secondaire petit" href="index.php?page=sessions&action=telecharger&id=<?= $sessionDeposee->getId() ?>">Télécharger</a>
            </span>
        </div>
    <?php elseif ($active): ?>
        <!-- enctype obligatoire pour envoyer un fichier -->
        <form method="post" enctype="multipart/form-data" action="index.php?page=formations&action=deposerFeuille&id=<?= $id ?>">
            <?= champCsrf() ?>
            <label for="feuille">Scan ou photo de la feuille signée (PDF, JPG ou PNG, 5 Mo maximum)</label>
            <input type="file" id="feuille" name="feuille" class="champ-fichier" accept=".pdf,.jpg,.jpeg,.png" required>
            <!-- Aperçu du fichier choisi, rempli par js/apercu.js : on vérifie AVANT de déposer -->
            <div id="apercu" class="apercu" hidden></div>
            <button type="submit" class="bouton bouton-principal">Déposer la feuille de présence</button>
        </form>
    <?php endif; ?>
</section>

<!-- 3. Clôturer : possible une fois la feuille déposée -->
<?php if ($active): ?>
<section class="carte">
    <h2>Clôturer la formation</h2>
    <?php if (!$peutCloturer): ?>
        <p class="discret">Déposez d'abord la feuille de présence signée.</p>
    <?php endif; ?>
    <form method="post" action="index.php?page=formations&action=cloturer&id=<?= $id ?>">
        <?= champCsrf() ?>
        <button type="submit" class="bouton bouton-principal" <?= $peutCloturer ? '' : 'disabled' ?>>Clôturer la formation</button>
    </form>
</section>
<?php else: ?>
<!-- Formation terminée : attestations de fin de formation (une page par stagiaire) -->
<section class="carte">
    <h2>Attestations de fin de formation</h2>
    <p class="discret">Une attestation par stagiaire, qui certifie les demi-journées suivies. À remettre au stagiaire et à son employeur.</p>
    <a class="bouton bouton-principal" target="_blank" href="index.php?page=formations&action=imprimerAttestations&id=<?= $id ?>">Imprimer les attestations (PDF)</a>
</section>
<?php endif; ?>

<p><a href="index.php?page=formations&action=lister">← Retour aux formations</a></p>
<script src="js/apercu.js"></script>
