<?php
/**
 * VUE PDF : feuille d'émargement VIERGE pour toute la formation.
 * Une ligne par stagiaire, une colonne par session (demi-journée) avec une case de signature.
 * Plus de 6 sessions : on continue sur une nouvelle page.
 * DOMPDF comprend un CSS simple : on reste sur des tableaux.
 * Variables reçues : $formation, $pages (sessions par paquets de 6), $stagiaires, $attendus, $nomFormateur, $pdo
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
<?php require __DIR__ . '/polices.php'; ?>
    body   { font-family: 'Roboto', 'DejaVu Sans', sans-serif; font-size: 9pt; color: #13282B; }
    h1     { color: #09676C; font-size: 15pt; margin: 0 0 4px; }
    .bandeau { height: 5px; background: #09676C; margin-bottom: 10px; }
    .infos { margin-bottom: 10px; }
    .infos td { padding: 1px 16px 1px 0; }
    table.emargement { width: 100%; border-collapse: collapse; }
    .emargement th, .emargement td { border: 1px solid #9AA5A7; padding: 4px; text-align: center; }
    .emargement th { background: #E6F2F2; font-size: 8pt; }
    .emargement td.nom { text-align: left; width: 22%; }
    .emargement td.case { height: 34px; }
    .emargement td.absent { background: #ECEEEF; color: #5B6B6E; }
    .formateur td { height: 40px; }
    .pied  { margin-top: 8px; font-size: 7.5pt; color: #5B6B6E; }
    .saut  { page-break-after: always; }
</style>
</head>
<body>
<?php foreach ($pages as $numero => $sessionsPage): ?>
    <div class="bandeau"></div>
    <h1>Feuille d'émargement · <?= e($formation->getTitre()) ?></h1>
    <table class="infos">
        <tr>
            <td><strong>Formation :</strong> <?= e($formation->getTitre()) ?> (<?= heures($formation->getDureeHeures()) ?>)</td>
            <td><strong>Dates :</strong> du <?= dateFr($formation->getDateDebut()) ?> au <?= dateFr($formation->getDateFin()) ?></td>
        </tr>
        <tr>
            <td><strong>Formateur :</strong> <?= e($nomFormateur) ?></td>
            <td><strong>Lieu :</strong> <?= e($formation->getLieu()) ?></td>
        </tr>
        <tr>
            <td><strong>Client :</strong> <?= e($formation->getNomClient($pdo)) ?: '—' ?></td>
            <td></td>
        </tr>
    </table>

    <table class="emargement">
        <tr>
            <th>Stagiaire</th>
            <?php foreach ($sessionsPage as $session): ?>
                <th><?= dateFr($session->getDateSession()) ?><br><?= libelle($session->getCreneau()) ?></th>
            <?php endforeach; ?>
        </tr>
        <?php foreach ($stagiaires as $stagiaire): ?>
            <tr>
                <td class="nom">
                    <strong><?= e($stagiaire->getNom()) ?></strong> <?= e($stagiaire->getPrenom()) ?><br>
                    <?= e($stagiaire->getNomSociete()) ?>
                </td>
                <?php foreach ($sessionsPage as $session): ?>
                    <?php if (in_array($stagiaire->getId(), $attendus[$session->getId()], true)): ?>
                        <td class="case"></td>
                    <?php else: ?>
                        <td class="case absent">non concerné</td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        <tr class="formateur">
            <td class="nom"><strong>Signature du formateur</strong></td>
            <?php foreach ($sessionsPage as $session): ?>
                <td></td>
            <?php endforeach; ?>
        </tr>
    </table>

    <p class="pied">
        Kroforma · Feuille <?= $numero + 1 ?> / <?= count($pages) ?> · Document à conserver (preuve de présence, Qualiopi).
    </p>
    <?php if ($numero < count($pages) - 1): ?><div class="saut"></div><?php endif; ?>
<?php endforeach; ?>
</body>
</html>
