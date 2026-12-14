<?php
/**
 * PARTIEL : impression des documents de la formation (tous les stagiaires inscrits) :
 *  - les convocations (une page par stagiaire), à envoyer AVANT la formation ;
 *  - la feuille d'émargement (une seule feuille pour toute la formation).
 * Ce sont de simples liens : on ne modifie rien, on demande juste un PDF (nouvel onglet).
 * Variables reçues : $formation, $pdo
 */
?>
<?php if ($formation->sessionsRestantes($pdo) === 0): ?>
    <a class="bouton bouton-secondaire bouton-large" target="_blank"
       href="index.php?page=formations&action=imprimerConvocations&id=<?= $formation->getId() ?>">Imprimer les convocations (PDF)</a>
<?php else: ?>
    <!-- Une convocation doit donner TOUTES les dates : on attend que le planning soit complet -->
    <p class="discret">Les convocations seront disponibles quand toutes les demi-journées seront planifiées.</p>
<?php endif; ?>
<a class="bouton bouton-secondaire bouton-large" target="_blank"
   href="index.php?page=formations&action=imprimerFeuille&id=<?= $formation->getId() ?>">Imprimer la feuille d'émargement · <?= e($formation->getTitre()) ?> (PDF)</a>
