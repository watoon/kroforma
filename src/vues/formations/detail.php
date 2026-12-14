<?php
/**
 * VUE : détail d'une formation.
 * En préparation : on construit le programme et les sessions, puis on VALIDE.
 * Validée (Active) ou terminée : tout est en lecture seule ; l'émargement a sa propre page.
 */
$preparation = $formation->getStatut() === 'EN_PREPARATION';
$id       = $formation->getId();

// État de chaque étape : sert à afficher la coche verte ou le sens interdit.
$sansContenu = 0;                                       // modules sans contenu pédagogique
foreach ($modules as $module) {
    if (trim($module->getContenu()) === '') {
        $sansContenu++;
    }
}
$etape1Ok = $heuresRestantes <= 0 && $sansContenu === 0; // toutes les heures + tous les contenus
$etape2Ok = $sessionsRestantes <= 0 && count($inscrits) > 0; // sessions planifiées + stagiaires
$etape3Ok = !$manques;                                  // plus rien ne manque : prête à valider
?>
<div class="titre-page">
    <h1><?= e($formation->getTitre()) ?></h1>
    <span class="actions">
        <span class="badge badge-<?= e($formation->getStatut()) ?>"><?= libelle($formation->getStatut()) ?></span>
        <?php if ($preparation): ?>
            <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=modifier&id=<?= $id ?>">Modifier</a>
        <?php else: ?>
            <?php if ($formation->peutEtreRouverte($pdo)): ?>
                <!-- Aucune feuille déposée : on peut encore corriger (retour « En préparation ») -->
                <form method="post" action="index.php?page=formations&action=rouvrir&id=<?= $id ?>">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton bouton-secondaire petit">Modifier</button>
                </form>
            <?php endif; ?>
            <a class="bouton bouton-principal petit" href="index.php?page=formations&action=emargement&id=<?= $id ?>">Émargement</a>
        <?php endif; ?>
    </span>
</div>

<section class="carte">
    <h2>Informations générales</h2>
    <dl class="infos">
        <dt>Type</dt><dd><?= $formation->estSurMesure() ? 'Sur mesure' : 'Issue du catalogue' ?></dd>
        <dt>Client</dt><dd><?= e($nomClient) ?: '—' ?></dd>
        <dt>Dates</dt><dd><?= dateFr($formation->getDateDebut()) ?> → <?= dateFr($formation->getDateFin()) ?></dd>
        <dt>Lieu</dt><dd><?= e($formation->getLieu()) ?: '—' ?></dd>
        <dt>Formateur</dt><dd><?= e($nomFormateur) ?></dd>
        <dt>Public visé</dt><dd><?= e($formation->getPublicVise()) ?></dd>
        <dt>Durée prévue</dt>
        <dd>
            <?= heures($formation->getDureeHeures()) ?> · programme : <?= heures($totalHeures) ?>
            <?php if ($heuresRestantes > 0): ?>
                <span class="badge badge-EN_ATTENTE">Reste <?= heures($heuresRestantes) ?> à programmer</span>
            <?php else: ?>
                <span class="badge badge-ACTIVE">Programme complet</span>
            <?php endif; ?>
        </dd>
        <dt>Objectifs</dt><dd><?= nl2br(e($formation->getObjectifs())) ?></dd>
    </dl>
    <?php if ($preparation): ?>
        <p class="message message-info">
            Suivez les 3 étapes dans l'ordre. Une coche verte indique une étape terminée,
            un sens interdit rouge indique ce qu'il reste à compléter.
            Chaque bloc s'enregistre avec son propre bouton.
        </p>
    <?php endif; ?>
</section>

<div class="grille-2">
    <!-- PROGRAMME : « Rédiger le programme » -->
    <section class="carte">
        <h2 class="titre-etape">
            <span><?= $preparation ? 'Étape 1 · ' : '' ?>Programme (<?= heures($totalHeures) ?> sur <?= heures($formation->getDureeHeures()) ?>)</span>
            <?php if ($preparation): ?><?= pastille($etape1Ok) ?><?php endif; ?>
        </h2>
        <?php foreach ($modules as $module): ?>
            <div class="ligne-liste">
                <span><strong><?= e($module->getTitre()) ?></strong> · <?= heures($module->getDureeHeures()) ?>
                    <?php if (trim($module->getContenu()) !== ''): ?><br><span class="discret"><?= nl2br(e($module->getContenu())) ?></span>
                    <?php else: ?><br><span class="badge badge-REFUSE">Contenu pédagogique à rédiger</span><?php endif; ?>
                </span>
                <?php if ($preparation): ?>
                <span class="actions">
                    <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=modifierModule&id=<?= $id ?>&module=<?= $module->getId() ?>">Modifier</a>
                    <form method="post" action="index.php?page=formations&action=supprimerModule&id=<?= $id ?>&module=<?= $module->getId() ?>">
                        <?= champCsrf() ?>
                        <button type="submit" class="bouton bouton-secondaire petit">Supprimer</button>
                    </form>
                </span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php if ($preparation && $heuresRestantes > 0): ?>
        <form method="post" action="index.php?page=formations&action=ajouterModule&id=<?= $id ?>" class="sous-formulaire">
            <?= champCsrf() ?>
            <h3>Ajouter un module</h3>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" required>
            <label for="duree_heures">Durée en heures (<?= heures($heuresRestantes) ?> maximum)</label>
            <input type="number" id="duree_heures" name="duree_heures" step="0.5" min="0.5" max="<?= $heuresRestantes ?>" required>
            <label for="contenu">Contenu pédagogique (obligatoire, Qualiopi)</label>
            <textarea id="contenu" name="contenu" rows="3" required
                      placeholder="Objectifs du module, notions abordées, exercices…"></textarea>
            <button type="submit" class="bouton bouton-principal">Ajouter le module</button>
        </form>
        <?php endif; ?>
    </section>

    <!-- SESSIONS : « Planifier les sessions » + « Sélectionner les stagiaires » -->
    <section class="carte">
        <h2 class="titre-etape">
            <span><?= $preparation ? 'Étape 2 · ' : '' ?>Sessions (<?= count($sessions) ?> sur <?= $formation->sessionsPrevues() ?> demi-journées)</span>
            <?php if ($preparation): ?><?= pastille($etape2Ok) ?><?php endif; ?>
        </h2>
        <p class="discret">1 session = 1 demi-journée de 3,5 h = 1 feuille à signer.
            <?php if ($sessionsRestantes > 0): ?>
                <span class="badge badge-EN_ATTENTE">Reste <?= $sessionsRestantes ?> à planifier</span>
            <?php else: ?>
                <span class="badge badge-ACTIVE">Planning complet</span>
            <?php endif; ?>
        </p>
        <?php foreach ($sessions as $session): ?>
            <div class="ligne-liste">
                <span><?= dateFr($session->getDateSession()) ?> · <?= libelle($session->getCreneau()) ?></span>
                <?php if ($preparation): ?>
                <span class="actions">
                    <a class="bouton bouton-secondaire petit" href="index.php?page=formations&action=modifierSession&id=<?= $id ?>&session=<?= $session->getId() ?>">Modifier</a>
                    <form method="post" action="index.php?page=formations&action=supprimerSession&id=<?= $id ?>&session=<?= $session->getId() ?>">
                        <?= champCsrf() ?>
                        <button type="submit" class="bouton bouton-secondaire petit">Supprimer</button>
                    </form>
                </span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php if ($preparation && $sessionsRestantes > 0): ?>
        <form method="post" action="index.php?page=formations&action=planifierSession&id=<?= $id ?>" class="sous-formulaire">
            <?= champCsrf() ?>
            <h3>Planifier une session</h3>
            <label for="date_session">Date</label>
            <input type="date" id="date_session" name="date_session" required
                   min="<?= e($formation->getDateDebut()) ?>" max="<?= e($formation->getDateFin()) ?>">
            <fieldset class="creneaux">
                <legend>Créneau</legend>
                <!-- Une session = une demi-journée = une feuille à signer.
                     Cocher les deux crée deux sessions : le matin ET l'après-midi. -->
                <label class="case"><input type="checkbox" name="creneaux[]" value="MATIN" checked> Matin</label>
                <label class="case"><input type="checkbox" name="creneaux[]" value="APRES_MIDI"> Après-midi</label>
            </fieldset>
            <fieldset>
                <legend>Sélectionner les stagiaires</legend>
                <?php if (!$tousStagiaires): ?>
                    <p class="discret">Aucun stagiaire. <a href="index.php?page=stagiaires&action=ajouter">Ajoutez-en un.</a></p>
                <?php else: ?>
                    <!-- 1. On choisit d'abord la société (par défaut : le client de la formation).
                         Ce menu n'a pas de « name » : il n'est pas envoyé, il sert seulement à filtrer.
                         Le filtrage est fait par js/filtre-stagiaires.js. -->
                    <label for="filtre-societe">Société</label>
                    <select id="filtre-societe">
                        <option value="">Toutes les sociétés</option>
                        <?php foreach ($societes as $societe): ?>
                            <option value="<?= e($societe) ?>" <?= $societe === $nomClient ? 'selected' : '' ?>><?= e($societe) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <!-- 2. Puis on coche les stagiaires de cette société.
                         Un stagiaire coché reste coché même si on change de société. -->
                    <div class="liste-stagiaires">
                        <?php foreach ($tousStagiaires as $stagiaire): ?>
                            <label class="case" data-societe="<?= e($stagiaire->getNomSociete()) ?>">
                                <input type="checkbox" name="stagiaires[]" value="<?= $stagiaire->getId() ?>">
                                <?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?>
                                <?php if ($stagiaire->getNomSociete()): ?><span class="discret">· <?= e($stagiaire->getNomSociete()) ?></span><?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="compteur discret" id="compteur-stagiaires">0 stagiaire sélectionné</p>
                <?php endif; ?>
            </fieldset>
            <button type="submit" class="bouton bouton-principal">Planifier la session</button>
        </form>
        <?php endif; ?>
    </section>
</div>

<section class="carte">
    <h2>Stagiaires inscrits (<?= count($inscrits) ?>)</h2>
    <?php if (!$inscrits): ?>
        <p class="discret">Les stagiaires sont inscrits en planifiant une session.</p>
    <?php endif; ?>
    <?php foreach ($inscrits as $stagiaire): ?>
        <div class="ligne-liste">
            <span><?= e($stagiaire->getPrenom() . ' ' . $stagiaire->getNom()) ?></span>
            <span class="discret"><?= e($stagiaire->getNomSociete()) ?></span>
        </div>
    <?php endforeach; ?>
</section>

<!-- ÉTAPE 3 : imprimer la feuille d'émargement, puis valider -->
<?php if ($preparation): ?>
<section class="carte">
    <h2 class="titre-etape">
        <span>Étape 3 · Documents et validation</span>
        <?= pastille($etape3Ok) ?>
    </h2>
    <?php if ($sessions): ?>
        <p class="discret">Convocations : une page par stagiaire, à envoyer avant la formation.
            Feuille d'émargement : une seule pour toute la formation, une ligne par stagiaire, une colonne par demi-journée.</p>
        <?php require __DIR__ . '/../partiels/impression.php'; ?>
    <?php endif; ?>

    <?php if ($manques): ?>
        <div class="message message-info">
            <strong>Avant de valider :</strong>
            <ul><?php foreach ($manques as $manque): ?><li><?= e($manque) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>
    <form method="post" action="index.php?page=formations&action=validerFormation&id=<?= $id ?>" class="sous-formulaire">
        <?= champCsrf() ?>
        <p class="discret">Une fois validée, la formation passe en « Active ». Elle reste modifiable (bouton « Modifier ») tant qu'aucune feuille signée n'a été déposée.</p>
        <button type="submit" class="bouton bouton-principal" <?= $manques ? 'disabled' : '' ?>>Valider la formation</button>
    </form>
</section>
<?php endif; ?>

<!-- Formation ACTIVE : on peut réimprimer les documents (convocation perdue, feuille abîmée...) -->
<?php if ($formation->getStatut() === 'ACTIVE'): ?>
<section class="carte">
    <h2>Documents à imprimer</h2>
    <p class="discret">Convocations : une page par stagiaire. Feuille d'émargement : une seule pour toute la formation.
        Ensuite, déposez la feuille signée sur la page Émargement.</p>
    <?php require __DIR__ . '/../partiels/impression.php'; ?>
</section>
<?php endif; ?>

<p><a href="index.php?page=formations&action=lister">← Retour aux formations</a></p>
<script src="js/filtre-stagiaires.js"></script>
