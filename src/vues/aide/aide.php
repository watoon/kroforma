<?php /** VUE : aide du formateur (le mode d'emploi de Kroforma, menu par menu). */ ?>
<h1>Aide</h1>
<p class="discret">Kroforma vous accompagne de la préparation d'une formation jusqu'à sa clôture.
    Voici à quoi sert chaque menu, et comment l'utiliser.</p>

<nav class="sommaire-aide" aria-label="Sommaire de l'aide">
    <a href="#tableau-de-bord">Tableau de bord</a>
    <a href="#catalogue">Catalogue</a>
    <a href="#clients">Clients</a>
    <a href="#formations">Formations</a>
    <a href="#stagiaires">Stagiaires</a>
    <a href="#profil">Profil</a>
</nav>

<section class="carte" id="tableau-de-bord">
    <h2>Tableau de bord</h2>
    <p>La page d'accueil : un résumé de ce qui vous attend.</p>
    <dl class="infos">
        <dt>Prochaines sessions</dt>
        <dd>Les 5 prochaines demi-journées de vos formations actives. Cliquez sur le titre pour ouvrir la formation.</dd>
        <dt>Formations en cours</dt>
        <dd>Vos formations « À valider » (en préparation) et « Active » (validées, pas encore clôturées).</dd>
        <dt>Feuilles signées à déposer</dt>
        <dd>Les formations commencées dont la feuille de présence signée n'est pas encore déposée.
            Le bouton « Déposer la feuille de présence » ouvre directement la page Émargement.</dd>
        <dt>Formations terminées</dt>
        <dd>Les 5 dernières formations clôturées. Le bouton « Attestations » permet d'imprimer les attestations de fin de formation.</dd>
        <dt>Raccourcis</dt>
        <dd>Trois boutons pour aller plus vite : ajouter une fiche au catalogue, créer une formation, ajouter un stagiaire.</dd>
    </dl>
</section>

<section class="carte" id="catalogue">
    <h2>Catalogue</h2>
    <p><strong>À quoi ça sert :</strong> enregistrer une seule fois les formations que vous proposez souvent
        (titre, objectifs, public visé, durée). Quand vous créez une formation « à partir du catalogue »,
        tout est repris de la fiche : vous n'avez rien à ressaisir.</p>
    <p><strong>Ajouter une fiche :</strong></p>
    <ol>
        <li>Cliquez sur <em>Catalogue</em>, puis sur <em>+ Ajouter une fiche</em>.</li>
        <li>Remplissez le titre (obligatoire), les objectifs, le public visé et la durée (au moins 1 heure).</li>
        <li>Cliquez sur <em>Enregistrer</em>.</li>
    </ol>
    <p><strong>Les boutons :</strong> <em>Modifier</em> corrige une fiche. <em>Désactiver</em> la retire des choix
        lors de la création d'une formation, sans l'effacer ; <em>Activer</em> la rend à nouveau disponible.</p>
</section>

<section class="carte" id="clients">
    <h2>Clients</h2>
    <p><strong>À quoi ça sert :</strong> garder les coordonnées des entreprises pour lesquelles vous animez des formations.
        Le client apparaît sur la formation, la feuille d'émargement, les convocations et les attestations.</p>
    <ol>
        <li>Cliquez sur <em>Clients</em>, puis sur <em>+ Ajouter un client</em>.</li>
        <li>Saisissez le nom de l'entreprise, et si vous les avez : SIREN (9 chiffres), contact, email, téléphone, adresse.</li>
        <li>Cliquez sur <em>Enregistrer</em>.</li>
    </ol>
    <p>La zone <em>Rechercher</em> retrouve un client par son nom, son SIREN ou sa ville. <em>Modifier</em> corrige ses informations.</p>
</section>

<section class="carte" id="formations">
    <h2>Formations</h2>
    <p><strong>À quoi ça sert :</strong> organiser une formation de A à Z. Une formation passe par trois états :
        <span class="badge badge-EN_PREPARATION">En préparation</span> →
        <span class="badge badge-ACTIVE">Active</span> →
        <span class="badge badge-TERMINEE">Terminée</span>.</p>

    <h3>1. Créer la formation</h3>
    <p><em>Formations</em> → <em>+ Créer une formation</em>. Choisissez <em>À partir du catalogue</em> (la fiche donne le titre
        et la durée) ou <em>Sur mesure</em> (vous saisissez tout). Indiquez le client, les dates et le lieu.</p>

    <h3>2. La préparer (page de la formation)</h3>
    <p>Trois étapes. Une coche verte indique une étape terminée, un sens interdit rouge ce qu'il reste à faire.</p>
    <ul>
        <li><strong>Étape 1 · Programme :</strong> ajoutez des modules jusqu'à atteindre la durée prévue.
            Le contenu pédagogique de chaque module est obligatoire (Qualiopi).</li>
        <li><strong>Étape 2 · Sessions :</strong> une session = une demi-journée de 3,5 h. Choisissez la date,
            le créneau (matin, après-midi ou les deux), puis la société et ses stagiaires.</li>
        <li><strong>Étape 3 · Documents et validation :</strong> imprimez les convocations et la feuille d'émargement,
            puis cliquez sur <em>Valider la formation</em>.</li>
    </ul>
    <p>Chaque bloc s'enregistre avec son propre bouton. Une formation en préparation peut être modifiée ou supprimée.</p>

    <h3>3. Pendant la formation (Active)</h3>
    <p>Les documents restent imprimables sur la page de la formation (<em>Documents à imprimer</em>).
        Tant qu'aucune feuille signée n'est déposée, <em>Modifier</em> la repasse en préparation pour la corriger.</p>

    <h3>4. Après la formation (page Émargement)</h3>
    <ul>
        <li>Le récapitulatif rappelle la formation, ses objectifs, les dates et les stagiaires.</li>
        <li>Choisissez le scan ou la photo de la feuille signée (PDF, JPG ou PNG, 5 Mo maximum) :
            un aperçu s'affiche, puis cliquez sur <em>Déposer la feuille de présence</em>.</li>
        <li>Cliquez ensuite sur <em>Clôturer la formation</em> : elle passe en « Terminée ».</li>
        <li>Une fois terminée, imprimez les <em>attestations de fin de formation</em> (une par stagiaire).</li>
    </ul>
    <p>Dans la liste des formations, les filtres <em>En préparation</em>, <em>Active</em> et <em>Terminée</em>
        affichent les formations de chaque état ; <em>Terminée</em> donne l'historique de tout ce que vous avez animé.</p>
</section>

<section class="carte" id="stagiaires">
    <h2>Stagiaires</h2>
    <p><strong>À quoi ça sert :</strong> enregistrer les personnes que vous formez, avec leur société.
        Ils sont ensuite inscrits à une formation quand vous planifiez une session.</p>
    <ol>
        <li>Cliquez sur <em>Stagiaires</em>, puis sur <em>+ Ajouter un stagiaire</em>.</li>
        <li>Saisissez le nom, le prénom, la société (choisie parmi vos clients) et l'email.</li>
        <li>Cochez le consentement RGPD (le stagiaire accepte que ses données soient enregistrées), puis <em>Enregistrer</em>.</li>
    </ol>
    <p><em>Rechercher</em> retrouve un stagiaire par nom, prénom ou société. <em>Historique</em> liste les formations qu'il a suivies.</p>
</section>

<section class="carte" id="profil">
    <h2>Profil</h2>
    <p>Modifiez votre nom, votre prénom et votre email. Votre nom apparaît comme formateur
        sur les feuilles d'émargement, les convocations et les attestations.</p>
</section>
