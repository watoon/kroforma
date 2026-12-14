<?php /** VUE : politique de confidentialité (RGPD) — c'est le texte que le visiteur accepte en demandant un compte. */ ?>
<h1>Politique de confidentialité</h1>
<p class="discret">Dernière mise à jour : <?= e($editeur['miseAJour']) ?></p>

<section class="carte">
    <h2>Responsable du traitement</h2>
    <p><?= e($editeur['nom']) ?>, éditeur de Kroforma. Contact : <?= e($editeur['email']) ?>.</p>
    <p>Chaque formateur reste responsable des données de ses propres clients et stagiaires,
        qu'il saisit dans l'application.</p>
</section>

<section class="carte">
    <h2>Données collectées et utilité</h2>
    <dl class="infos">
        <dt>Formateurs</dt>
        <dd>Nom, prénom, email, mot de passe (enregistré chiffré, jamais lisible), date de création du compte.
            Elles servent à créer le compte, à le faire valider par un administrateur et à se connecter.</dd>
        <dt>Clients</dt>
        <dd>Nom de l'entreprise, SIREN, nom du contact, email, téléphone, adresse.
            Elles servent à préparer les formations et leurs documents (programmes, convocations).</dd>
        <dt>Stagiaires</dt>
        <dd>Nom, prénom, société, email, inscriptions aux formations et présences.
            Elles servent à produire les convocations, les feuilles d'émargement et les attestations de fin de formation.</dd>
        <dt>Feuilles signées</dt>
        <dd>Les feuilles d'émargement signées, déposées par le formateur. Elles prouvent la présence des stagiaires.</dd>
    </dl>
    <p>Aucune donnée n'est vendue, partagée avec des tiers ou utilisée à des fins publicitaires.</p>
</section>

<section class="carte">
    <h2>Base légale</h2>
    <ul>
        <li><strong>Consentement</strong> : le formateur coche « J'accepte la politique de confidentialité » en demandant son compte.
            Pour chaque stagiaire, le formateur indique que le stagiaire a donné son consentement ; sans cette case cochée, le stagiaire n'est pas enregistré.</li>
        <li><strong>Obligation légale</strong> : un organisme de formation doit pouvoir prouver la présence des stagiaires
            (feuilles d'émargement) et délivrer une attestation de fin de formation.</li>
    </ul>
</section>

<section class="carte">
    <h2>Durée de conservation</h2>
    <ul>
        <li>Les données d'un formateur sont conservées tant que son compte existe.</li>
        <li>Les clients, stagiaires, formations et feuilles signées sont conservés tant que le compte du formateur existe.
            Le formateur peut supprimer une formation, avec ses sessions et ses feuilles signées.</li>
        <li>À la suppression d'un compte par l'administrateur, toutes ses données sont effacées définitivement,
            fichiers des feuilles signées compris.</li>
    </ul>
</section>

<section class="carte">
    <h2>Sécurité</h2>
    <ul>
        <li>Les mots de passe sont chiffrés (hachage) : personne, même l'administrateur, ne peut les lire.</li>
        <li>Chaque formateur ne voit que ses propres données.</li>
        <li>Les feuilles signées sont rangées hors des pages publiques et ne se téléchargent qu'une fois connecté.</li>
        <li>Les formulaires sont protégés contre les envois frauduleux (jeton CSRF) et les données affichées sont échappées (protection XSS).</li>
    </ul>
</section>

<section class="carte">
    <h2>Cookies</h2>
    <p>Kroforma utilise un seul cookie, le cookie de session, indispensable pour rester connecté.
        La session est détruite à la déconnexion et le cookie expire à la fermeture du navigateur. Il n'y a ni cookie publicitaire ni mesure d'audience :
        aucun consentement aux cookies n'est donc demandé.</p>
    <p>La police d'écriture Roboto est chargée depuis Google Fonts : Google reçoit l'adresse IP du visiteur au chargement de la page.</p>
</section>

<section class="carte">
    <h2>Vos droits</h2>
    <p>Conformément au Règlement général sur la protection des données (RGPD) et à la loi Informatique et Libertés, vous pouvez :</p>
    <ul>
        <li>accéder à vos données et les corriger (page <em>Profil</em> pour les formateurs) ;</li>
        <li>demander leur effacement, en écrivant à l'adresse ci-dessous ;</li>
        <li>retirer votre consentement ou vous opposer à leur utilisation.</li>
    </ul>
    <p>Un stagiaire s'adresse d'abord au formateur qui l'a inscrit. Pour toute demande : <?= e($editeur['email']) ?>.
        Une réponse est apportée dans un délai d'un mois.</p>
    <p>Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL :
        <a href="https://www.cnil.fr" rel="noopener">www.cnil.fr</a>.</p>
</section>
