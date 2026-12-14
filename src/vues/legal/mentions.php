<?php /** VUE : mentions légales (obligatoires pour tout site, loi LCEN du 21 juin 2004). */ ?>
<h1>Mentions légales</h1>
<p class="discret">Dernière mise à jour : <?= e($editeur['miseAJour']) ?></p>

<section class="carte">
    <h2>Éditeur de l'application</h2>
    <dl class="infos">
        <dt>Responsable</dt>
        <dd><?= e($editeur['nom']) ?></dd>
        <dt>Cadre</dt>
        <dd><?= e($editeur['statut']) ?></dd>
        <dt>Contact</dt>
        <dd><?= e($editeur['email']) ?></dd>
        <dt>Directeur de la publication</dt>
        <dd><?= e($editeur['nom']) ?></dd>
    </dl>
</section>

<section class="carte">
    <h2>Hébergement</h2>
    <dl class="infos">
        <dt>Hébergeur</dt>
        <dd><?= e($editeur['hebergeur']) ?></dd>
        <dt>Adresse</dt>
        <dd><?= e($editeur['hebergeurAdresse']) ?></dd>
    </dl>
</section>

<section class="carte">
    <h2>Propriété intellectuelle</h2>
    <p>Le nom Kroforma, le logo, la charte graphique et le code de l'application appartiennent à leur auteur.
        Toute reproduction sans autorisation est interdite.</p>
    <p>La police Roboto est distribuée sous licence libre SIL Open Font License.
        La bibliothèque DOMPDF, qui produit les documents PDF, est distribuée sous licence LGPL.</p>
</section>

<section class="carte">
    <h2>Données personnelles</h2>
    <p>Les données enregistrées dans Kroforma et vos droits sont décrits dans la
        <a href="index.php?page=legal&action=confidentialite">politique de confidentialité</a>.</p>
</section>
