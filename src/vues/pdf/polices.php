<?php
/**
 * PARTIEL PDF : déclare la police Roboto de la charte pour DOMPDF.
 * DOMPDF ne va pas chercher Google Fonts : on lui donne les fichiers .ttf du dossier polices/.
 * On écrit un chemin absolu avec des « / » : DOMPDF le comprend sous Windows
 * (D:/Programs/Xampp/htdocs/kroforma/polices/...) comme sous Linux.
 */
$dossierPolices = str_replace('\\', '/', realpath(__DIR__ . '/../../../polices'));
?>
    @font-face { font-family: 'Roboto'; font-weight: normal; src: url('<?= $dossierPolices ?>/Roboto-Regular.ttf') format('truetype'); }
    @font-face { font-family: 'Roboto'; font-weight: bold;   src: url('<?= $dossierPolices ?>/Roboto-Bold.ttf') format('truetype'); }
