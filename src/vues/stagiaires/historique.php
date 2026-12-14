<?php /** VUE : historique d'un stagiaire (consulterHistorique). */ ?>
<h1>Historique de <?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?></h1>

<?php if (!$historique): ?>
    <p class="discret">Ce stagiaire n'a encore suivi aucune formation.</p>
<?php else: ?>
<table class="tableau">
    <thead><tr><th>Formation</th><th>Début</th><th>Inscrit le</th><th>Statut</th></tr></thead>
    <tbody>
    <?php foreach ($historique as $ligne): ?>
        <tr>
            <td data-label="Formation">
                <a href="index.php?page=formations&action=afficher&id=<?= (int) $ligne['formation_id'] ?>"><?= e($ligne['titre']) ?></a>
            </td>
            <td data-label="Début"><?= dateFr($ligne['date_debut']) ?></td>
            <!-- La date d'inscription vient de la classe d'association Inscription -->
            <td data-label="Inscrit le"><?= dateFr($ligne['date_inscription']) ?></td>
            <td data-label="Statut"><span class="badge badge-<?= e($ligne['statut']) ?>"><?= libelle($ligne['statut']) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<p><a href="index.php?page=stagiaires&action=lister">← Retour aux stagiaires</a></p>
