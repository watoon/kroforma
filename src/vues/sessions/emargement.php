<?php
/**
 * VUE : émargement d'une session.
 * 1. Imprimer la feuille vierge (PDF)  2. La faire signer  3. Déposer le scan signé
 */
?>
<h1>Émargement</h1>
<p class="discret">
    <?= e($formation->getTitre()) ?> · <?= dateFr($session->getDateSession()) ?> · <?= libelle($session->getCreneau()) ?>
</p>

<div class="grille-2">
    <section class="carte">
        <h2>Stagiaires attendus (<?= count($stagiaires) ?>)</h2>
        <?php foreach ($stagiaires as $stagiaire): ?>
            <div class="ligne-liste">
                <span><?= e($stagiaire['prenom'] . ' ' . $stagiaire['nom']) ?></span>
                <span class="discret"><?= e($stagiaire['nom_societe']) ?></span>
            </div>
        <?php endforeach; ?>
        <a class="bouton bouton-secondaire bouton-large" target="_blank"
           href="index.php?page=sessions&action=imprimer&id=<?= $session->getId() ?>">Imprimer la feuille (PDF)</a>
    </section>

    <section class="carte">
        <h2>Feuille signée</h2>
        <?php if ($feuille): ?>
            <div class="message message-succes">
                Déposée le <?= dateFr($feuille->getDateDepot()) ?> : <?= e($feuille->getNomFichier()) ?>
            </div>
            <a class="bouton bouton-secondaire" href="index.php?page=sessions&action=telecharger&id=<?= $session->getId() ?>">Télécharger</a>
            <p class="discret">Vous pouvez la remplacer en déposant un nouveau fichier.</p>
        <?php else: ?>
            <p class="discret">Aucune feuille déposée pour cette session.</p>
        <?php endif; ?>

        <?php if ($formation->getStatut() !== 'TERMINEE'): ?>
        <!-- enctype obligatoire pour envoyer un fichier -->
        <form method="post" enctype="multipart/form-data" action="index.php?page=sessions&action=deposer&id=<?= $session->getId() ?>">
            <?= champCsrf() ?>
            <label for="feuille">Scan ou photo de la feuille signée (PDF, JPG ou PNG, 5 Mo maximum)</label>
            <input type="file" id="feuille" name="feuille" accept=".pdf,.jpg,.jpeg,.png" required>
            <button type="submit" class="bouton bouton-principal">Déposer la feuille signée</button>
        </form>
        <?php endif; ?>
    </section>
</div>

<p><a href="index.php?page=formations&action=afficher&id=<?= $formation->getId() ?>">← Retour à la formation</a></p>
