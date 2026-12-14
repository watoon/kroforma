<?php
/**
 * VUE PDF : convocation à la formation, une page par stagiaire.
 * Qualiopi demande d'informer chaque stagiaire avant la formation :
 * dates, lieu, durée, objectifs, programme et contact (y compris pour l'accessibilité).
 * Chaque stagiaire ne voit que SES demi-journées (grâce à $attendus).
 * Variables reçues : $formation, $sessions, $stagiaires, $attendus, $modules,
 *                    $nomFormateur, $emailFormateur, $pdo
 */
$nomClient = $formation->getNomClient($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
<?php require __DIR__ . '/polices.php'; ?>
    body    { font-family: 'Roboto', 'DejaVu Sans', sans-serif; font-size: 10pt; color: #13282B; line-height: 1.45; }
    .bandeau { height: 6px; background: #09676C; margin-bottom: 14px; }
    h1      { color: #09676C; font-size: 17pt; margin: 0 0 2px; }
    h2      { color: #09676C; font-size: 11.5pt; margin: 16px 0 6px; }
    .sous-titre { color: #5B6B6E; margin: 0 0 16px; }
    .destinataire { margin: 0 0 16px 55%; padding: 8px 10px; border: 1px solid #DADDE0; }
    table.infos { width: 100%; border-collapse: collapse; }
    .infos th, .infos td { border: 1px solid #DADDE0; padding: 5px 8px; text-align: left; vertical-align: top; }
    .infos th { background: #E6F2F2; width: 28%; font-weight: bold; }
    ul      { margin: 4px 0; padding-left: 18px; }
    .encadre { margin-top: 16px; padding: 8px 10px; background: #F5F7F7; border-left: 4px solid #09676C; }
    .pied   { margin-top: 18px; font-size: 8pt; color: #5B6B6E; }
    .saut   { page-break-after: always; }
</style>
</head>
<body>
<?php foreach ($stagiaires as $numero => $stagiaire): ?>
    <div class="bandeau"></div>
    <h1>Convocation à une formation</h1>
    <p class="sous-titre"><?= e($formation->getTitre()) ?></p>

    <div class="destinataire">
        <strong><?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?></strong><br>
        <?= e($stagiaire->getNomSociete()) ?>
    </div>

    <p>Madame, Monsieur,</p>
    <p>Vous êtes inscrit(e) à la formation « <?= e($formation->getTitre()) ?> »<?= $nomClient ? ' organisée pour ' . e($nomClient) : '' ?>.
       Nous avons le plaisir de vous y convier aux dates suivantes.</p>

    <table class="infos">
        <tr>
            <th>Vos dates</th>
            <td>
                <?php
                // On regroupe les demi-journées du stagiaire par jour :
                // matin + après-midi le même jour = « journée complète ».
                $jours = [];
                foreach ($sessions as $session) {
                    if (in_array($stagiaire->getId(), $attendus[$session->getId()], true)) {
                        $jours[$session->getDateSession()][] = $session->getCreneau();
                    }
                }
                $totalHeures = 0;
                ?>
                <ul>
                <?php foreach ($jours as $date => $creneaux): ?>
                    <?php if (count($creneaux) === 2): $totalHeures += 7; ?>
                        <li><strong><?= dateFr($date) ?></strong> · journée complète, matin et après-midi (7 h)</li>
                    <?php else: $totalHeures += 3.5; ?>
                        <li><strong><?= dateFr($date) ?></strong> · <?= mb_strtolower(libelle($creneaux[0])) ?> uniquement (3,5 h)</li>
                    <?php endif; ?>
                <?php endforeach; ?>
                </ul>
                Soit <?= heures($totalHeures) ?> de formation pour vous.
            </td>
        </tr>
        <tr><th>Lieu</th><td><?= e($formation->getLieu()) ?: 'Communiqué par votre employeur' ?></td></tr>
        <tr><th>Durée de la formation</th><td><?= heures($formation->getDureeHeures()) ?></td></tr>
        <tr><th>Formateur</th><td><?= e($nomFormateur) ?></td></tr>
        <tr><th>Contact</th><td><?= e($emailFormateur) ?></td></tr>
        <tr><th>Public visé</th><td><?= e($formation->getPublicVise()) ?></td></tr>
    </table>

    <h2>Objectifs</h2>
    <p><?= nl2br(e($formation->getObjectifs())) ?></p>

    <h2>Programme</h2>
    <ul>
    <?php foreach ($modules as $module): ?>
        <li><strong><?= e($module->getTitre()) ?></strong> (<?= heures($module->getDureeHeures()) ?>)</li>
    <?php endforeach; ?>
    </ul>

    <div class="encadre">
        <strong>À savoir :</strong> une feuille d'émargement sera à signer à chaque demi-journée.
        En cas d'empêchement, prévenez votre employeur et le formateur.
        Si vous êtes en situation de handicap ou avez besoin d'un aménagement,
        écrivez à l'adresse de contact avant la formation : nous adapterons les conditions d'accueil.
    </div>

    <p>Nous vous remercions de votre présence et vous souhaitons une excellente formation.</p>
    <p><?= e($nomFormateur) ?>, formateur</p>

    <p class="pied">Kroforma · Convocation <?= $numero + 1 ?> / <?= count($stagiaires) ?> · Document remis au stagiaire avant la formation (Qualiopi).</p>
    <?php if ($numero < count($stagiaires) - 1): ?><div class="saut"></div><?php endif; ?>
<?php endforeach; ?>
</body>
</html>
