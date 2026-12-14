<?php
/**
 * VUE PDF : attestation de fin de formation, une page par stagiaire.
 * Qualiopi : on remet au stagiaire une attestation qui précise la formation,
 * les dates, la durée suivie et les objectifs. La preuve est la feuille d'émargement signée.
 * Chaque stagiaire ne voit que SES demi-journées (grâce à $attendus).
 * Variables reçues : $formation, $sessions, $stagiaires, $attendus, $nomFormateur, $pdo
 */
$nomClient = $formation->getNomClient($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
<?php require __DIR__ . '/polices.php'; ?>
    body    { font-family: 'Roboto', 'DejaVu Sans', sans-serif; font-size: 10.5pt; color: #13282B; line-height: 1.5; }
    .bandeau { height: 6px; background: #09676C; margin-bottom: 18px; }
    h1      { color: #09676C; font-size: 18pt; margin: 0 0 18px; text-align: center; }
    table.infos { width: 100%; border-collapse: collapse; margin: 12px 0; }
    .infos th, .infos td { border: 1px solid #DADDE0; padding: 6px 8px; text-align: left; vertical-align: top; }
    .infos th { background: #E6F2F2; width: 30%; }
    ul      { margin: 2px 0; padding-left: 18px; }
    .signature { margin-top: 28px; width: 100%; }
    .signature td { width: 50%; vertical-align: top; }
    .cadre  { height: 70px; border: 1px solid #DADDE0; margin-top: 6px; }
    .pied   { margin-top: 20px; font-size: 8pt; color: #5B6B6E; }
    .saut   { page-break-after: always; }
</style>
</head>
<body>
<?php foreach ($stagiaires as $numero => $stagiaire): ?>
    <?php
    // Les demi-journées suivies par CE stagiaire, et le total d'heures
    $suivies = [];
    foreach ($sessions as $session) {
        if (in_array($stagiaire->getId(), $attendus[$session->getId()], true)) {
            $suivies[] = $session;
        }
    }
    $heuresSuivies = count($suivies) * Formation::HEURES_PAR_SESSION;
    ?>
    <div class="bandeau"></div>
    <h1>Attestation de fin de formation</h1>

    <p>Je soussigné(e), <strong><?= e($nomFormateur) ?></strong>, formateur, atteste que :</p>
    <p style="text-align:center; font-size: 13pt;">
        <strong><?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?></strong>
        <?php if ($stagiaire->getNomSociete()): ?><br><span style="font-size: 10.5pt;"><?= e($stagiaire->getNomSociete()) ?></span><?php endif; ?>
    </p>
    <p>a suivi l'action de formation suivante :</p>

    <table class="infos">
        <tr><th>Intitulé</th><td><strong><?= e($formation->getTitre()) ?></strong></td></tr>
        <tr><th>Nature de l'action</th><td>Action de formation (article L6313-1 du Code du travail)</td></tr>
        <?php if ($nomClient): ?><tr><th>Organisée pour</th><td><?= e($nomClient) ?></td></tr><?php endif; ?>
        <tr><th>Dates</th><td>Du <?= dateFr($formation->getDateDebut()) ?> au <?= dateFr($formation->getDateFin()) ?></td></tr>
        <tr><th>Lieu</th><td><?= e($formation->getLieu()) ?: '—' ?></td></tr>
        <tr>
            <th>Présence</th>
            <td>
                <ul>
                <?php foreach ($suivies as $session): ?>
                    <li><?= dateFr($session->getDateSession()) ?> · <?= libelle($session->getCreneau()) ?></li>
                <?php endforeach; ?>
                </ul>
                <strong>Durée suivie : <?= heures($heuresSuivies) ?></strong> sur <?= heures($formation->getDureeHeures()) ?> prévues
            </td>
        </tr>
        <tr><th>Objectifs</th><td><?= nl2br(e($formation->getObjectifs())) ?></td></tr>
    </table>

    <p>Cette attestation est établie d'après la feuille d'émargement signée par le stagiaire et le formateur,
       pour servir et valoir ce que de droit.</p>

    <table class="signature">
        <tr>
            <td>Fait le <?= date('d/m/Y') ?></td>
            <td>Signature du formateur<div class="cadre"></div></td>
        </tr>
    </table>

    <p class="pied">Kroforma · Attestation <?= $numero + 1 ?> / <?= count($stagiaires) ?> · Document à remettre au stagiaire (Qualiopi).</p>
    <?php if ($numero < count($stagiaires) - 1): ?><div class="saut"></div><?php endif; ?>
<?php endforeach; ?>
</body>
</html>
