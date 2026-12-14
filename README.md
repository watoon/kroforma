# Kroforma – Guide du code (version MVC)

Application web en PHP orienté objet et MySQL, organisée en **MVC** (Modèle – Vue – Contrôleur).
Ce guide sert à installer l'application et à **expliquer chaque choix** devant le jury.

---

## 1. Installation dans XAMPP (et remplacement de la version bêta)

1. **Mettre la bêta de côté** : dans `C:\xampp\htdocs\`, renommer l'ancien dossier (ex. `kroforma-beta-ancienne`). On ne la supprime qu'une fois la nouvelle version vérifiée.
2. **Copier la nouvelle version** : décompresser le ZIP dans `C:\xampp\htdocs\kroforma\`.
3. **Créer la base** : ouvrir phpMyAdmin → onglet *Importer* → choisir `kroforma.sql` → *Exécuter*.
   Le script supprime l'ancienne base `kroforma` et la recrée. Il faut donc exporter avant toute donnée de la bêta que vous voulez garder.
4. **Créer le fichier `.env`** : copier `.env.example` en `.env` (à la racine). Avec XAMPP : `DB_USER=root` et `DB_PASS=` (vide).
5. **Installer DOMPDF** (pour les feuilles d'émargement en PDF) : installer [Composer](https://getcomposer.org), puis, dans un terminal ouvert dans `C:\xampp\htdocs\kroforma\` :
   `composer install`
6. **Ouvrir** : http://localhost/kroforma/public/

**Comptes de démonstration**

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@kroforma.fr | Admin2026! |
| Formateur | claire.martin@exemple.fr | Formateur2026! |

---

## 2. L'organisation des dossiers

```
kroforma/
├── .env                  accès à la base (secret, hors de public/)
├── kroforma.sql          création de la base = le MPD
├── composer.json         déclare DOMPDF ; « composer install » remplit vendor/
├── public/               SEUL dossier ouvert au navigateur
│   ├── index.php         le ROUTEUR : unique porte d'entrée
│   ├── css/style.css     la charte graphique
│   └── img/logo.png
├── src/
│   ├── connexion.php     crée $pdo, le « tuyau » vers MySQL
│   ├── outils.php        sécurité (XSS, CSRF), messages, redirections
│   ├── modeles/          M : les classes du diagramme de classes (avec le SQL)
│   ├── controleurs/      C : un contrôleur par grand cas d'utilisation
│   └── vues/             V : uniquement du HTML
└── stockage/feuilles/    feuilles signées déposées (hors de public/)
```

---

## 3. Le trajet d'une demande (cycle MVC)

**Exemple : le formateur ajoute une fiche** (= diagramme de séquence « AjouterFiche »)

1. Il envoie le formulaire vers `index.php?page=catalogue&action=ajouter`.
2. **Le routeur** (`public/index.php`) lit `page` → `CatalogueControleur`, et `action` → méthode `ajouter()`.
3. **Le contrôleur** lit les champs, puis demande au modèle de les vérifier : `FicheCatalogue::valider()`.
   C'est le bloc **alt** du diagramme de séquence :
   - titre vide → « Le titre est obligatoire » ;
   - durée inférieure à 1 h → « La durée doit être d'au moins 1 heure » ;
   - sinon → `new FicheCatalogue(...)` puis `->ajouter($pdo)`, qui fait l'INSERT : « enregistrer la fiche (active) ».
4. **Le contrôleur choisit la vue** : la liste du catalogue, avec le message « Fiche ajoutée au catalogue ».

> À dire au jury : « Le contrôleur reçoit la demande, le modèle va chercher ou enregistre les données, puis le contrôleur choisit la vue, qui affiche la page. »

---

## 4. Des diagrammes au code

| Conception | Dans le code |
|---|---|
| **Use case** | Un contrôleur par grand cas : « Gérer son catalogue » → `CatalogueControleur`, « Gérer les utilisateurs » → `AdminControleur`… La précondition « être connecté » → `exigerConnexion()`. |
| **Diagramme de classes** | `src/modeles/` : une classe par fichier, mêmes attributs et méthodes. |
| Héritage Utilisateur → Formateur / Administrateur | `abstract class Utilisateur`, `class Formateur extends Utilisateur` |
| Dépendance « create » Visiteur → Formateur | `Visiteur::demanderCompte()` crée un compte formateur |
| Paramètre `f: Formateur` | `validerInscription(PDO $pdo, Formateur $f)` |
| Classe d'association Inscription | table `inscriptions` avec `date_inscription` |
| Compositions (losange plein) | `ON DELETE CASCADE` dans `kroforma.sql` |
| **Diagramme de séquence** | `CatalogueControleur::ajouter()` + `FicheCatalogue::valider()` |
| **MCD / MLD / MPD** | `kroforma.sql` : mêmes tables, colonnes, types, ENUM et contraintes |
| **Énumérations** | colonnes `ENUM` ; la fonction `libelle()` affiche « En attente » au lieu de `EN_ATTENTE` |
| **Wireframes et charte** | `src/vues/` et `public/css/style.css` (couleurs, Roboto, arrondis, version mobile) |

---

## 5. Les choix techniques justifiés

| Choix | Pourquoi |
|---|---|
| **Un seul point d'entrée** (`index.php`) avec une liste d'actions autorisées | On ne peut appeler que ce qui est prévu ; le reste répond « Page introuvable ». |
| **PDO + requêtes préparées** (`prepare` + `?`) | Les valeurs sont envoyées à part : protection contre les **injections SQL**. |
| **bcrypt** (`password_hash` / `password_verify`) | Le mot de passe n'est jamais stocké en clair ; le hachage est irréversible. |
| **`e()` = `htmlspecialchars`** dans les vues | Un texte saisi s'affiche sans s'exécuter : protection contre les failles **XSS**. |
| **Jeton CSRF** dans chaque formulaire | Prouve que le formulaire vient de Kroforma et pas d'un autre site. |
| **Actions qui modifient = POST** (jamais un simple lien) | Un lien peut être déclenché par erreur ou par un autre site ; un formulaire POST avec jeton, non. |
| **Vérification du propriétaire** (`utilisateur_id` dans chaque recherche) | Un formateur ne peut jamais ouvrir le client, la fiche ou la formation d'un autre en changeant le numéro dans l'adresse. |
| **`session_regenerate_id()`** à la connexion | Nouvel identifiant de session : protège contre le vol de session. |
| **Statut vérifié à chaque page formateur** | Un formateur bloqué par l'administrateur est déconnecté tout de suite. |
| **`.env` et `src/` hors de `public/`** + fichiers `.htaccess` | Les mots de passe et le code ne sont pas accessibles depuis le navigateur. |
| **Feuilles signées dans `stockage/`**, type de fichier vérifié, nom aléatoire, 5 Mo max | Ce sont des données personnelles (RGPD) : on ne les télécharge que connecté, via le contrôleur. |
| **Bouton « Valider la formation »** (programme et planning complets, ≥ 1 stagiaire) | Le SQL ne peut pas imposer les cardinalités 1,n : c'est l'application qui le vérifie avant de passer la formation en Active. |
| **Clôture impossible** sans toutes les feuilles signées | Use case : « Clôturer » inclut « Déposer les feuilles signées ». |
| **Suppression avec confirmation** et conseil de désactiver | Droit à l'effacement (RGPD), mais la suppression efface tout en cascade, feuilles d'émargement comprises : on désactive d'abord, on supprime en dernier recours. |
| **Contrôleur de base** (`Controleur`, `FormateurControleur`) | Le code commun (connexion, affichage, vérification) est écrit une seule fois : héritage. |
| **Chargement automatique** (`spl_autoload_register`) | PHP trouve seul le fichier d'une classe : pas de `require` partout. |
| **Menu burger en CSS**, sans JavaScript | Le responsive du zoning mobile reste simple à expliquer. |

---

## 6. Petits écarts à reporter dans les diagrammes

Le code suit les diagrammes, avec quelques précisions apparues en codant. Pensez à mettre les diagrammes à jour, ou préparez la réponse :

1. **Utilisateur** : attributs en `protected` (`#`) et non `private` (`-`), pour que Formateur et Administrateur en héritent directement.
2. **rechercherStagiaire()** renvoie une **liste** de stagiaires, car plusieurs peuvent correspondre.
3. **Méthodes ajoutées** : `trouver()`, `lister()`, `valider()` (lecture et vérification), `verifierMotDePasse()`, `changerStatut()`, `ajouterModule()`, `peutEtreCloturee()` et la méthode privée `mettreAJourStatut()`.
4. **FicheCatalogue** : l'attribut s'appelle `titreFiche` (diagramme de classes), la colonne `titre` (MPD) ; le constructeur fait le lien.
5. **imprimerFeuille(): PDF** est passée de Session à **Formation** : une seule feuille d'émargement pour toute la formation (une ligne par stagiaire, une colonne par demi-journée). La feuille signée est déposée une fois et rattachée à chaque session qu'elle couvre.
6. **Formation sur mesure** : pas de fiche catalogue (multiplicité 0..1), le formateur saisit titre, objectifs, public et durée.
7. **Une session = une demi-journée de 3,5 h** (constante `HEURES_PAR_SESSION`) : 14 h = 4 sessions.
8. **Cycle de vie d'une formation**, avec une nouvelle méthode `validerFormation()` (à ajouter au diagramme de classes, et le cas « Valider la formation » au use case) :
   - **En préparation** : on rédige le programme, on planifie les sessions, on peut tout modifier ou supprimer ;
   - **Valider la formation** : possible seulement si le programme et le planning sont complets et qu'au moins un stagiaire est inscrit → statut **Active**, programme et sessions figés ;
   - **Modifier une formation Active** (`rouvrir()`) : tant qu'**aucune feuille signée n'est déposée**, le bouton « Modifier » la repasse **En préparation** ; on corrige, puis on la valide à nouveau. Dès qu'une feuille est déposée, plus de modification : la preuve de présence ne doit plus bouger ;
   - **Émargement** (page dédiée, accessible depuis le tableau de bord « Feuilles signées à déposer ») : imprimer la feuille, déposer la feuille de présence signée, puis **clôturer** → **Terminée**.
9. **Supprimer une formation** créée par erreur : seulement en préparation, après confirmation (`supprimer()`).
10. **Contenu pédagogique obligatoire** pour chaque module (exigence Qualiopi) : vérifié dans le navigateur (`required`), sur le serveur (`Module::valider()`) et en base (`NOT NULL`).
11. **Émargement simple** : une seule feuille pour toute la formation. La page Émargement affiche un récapitulatif FIXE (formation, stagiaires, demi-journées), les liens d'impression (convocations, feuille), un seul bouton « Déposer la feuille de présence », puis « Clôturer la formation ».
12. **Aperçu avant dépôt** : un petit JavaScript (`public/js/apercu.js`) affiche le fichier choisi ; rien n'est envoyé tant qu'on n'a pas cliqué sur « Déposer ».
13. **Convocations** (nouvelle méthode `imprimerConvocations()` de Formation, vue `vues/pdf/convocation.php`) : un PDF avec une page par stagiaire, ses demi-journées, le lieu, le formateur, les objectifs, le programme et une mention accessibilité (Qualiopi).
14. **Sélection des stagiaires par société** (`public/js/filtre-stagiaires.js`) : on choisit la société (par défaut le client de la formation), puis on coche ; les cases cochées restent cochées si on change de société. Les convocations regroupent les demi-journées par jour (« journée complète » ou « matin uniquement ») et ne sont proposées qu'une fois le planning complet.
15. **Responsive** : sous 1100 px de large, les tableaux deviennent des cartes, pour que les boutons restent côte à côte.
16. **Tableau de bord** : « Feuilles signées à déposer » n'affiche que les formations déjà commencées.
17. **Police Roboto dans les PDF** : les fichiers `polices/Roboto-Regular.ttf` et `Roboto-Bold.ttf` (licence libre OFL) sont déclarés avec `@font-face` dans `vues/pdf/polices.php` ; DOMPDF ne lit que ce dossier (option `chroot`) et garde sa copie de travail dans `stockage/polices/`.
17 bis. **Nom du formateur** : c'est celui du formateur connecté ; il s'affiche sur la page de la formation, la convocation, la feuille d'émargement et l'attestation (aucune colonne en base).
18. **Attestations de fin de formation** (`imprimerAttestations()`, vue `vues/pdf/attestation.php`) : seulement pour une formation terminée ; une page par stagiaire avec ses demi-journées, la durée suivie, les objectifs et la signature du formateur. Accès : page Émargement, liste des formations (bouton « Attestations ») et tableau de bord (bloc « Formations terminées »).
18 bis. **Page Aide** (menu « Aide », `AideControleur`, vue `vues/aide/aide.php`) : mode d'emploi de chaque menu et bouton. **Documents à imprimer** sur la page d'une formation active (réimpression des convocations et de la feuille).
18 ter. **Clés primaires composées** : les tables d'association `inscriptions` (formation_id, stagiaire_id) et `presences` (session_id, stagiaire_id) n'ont plus d'id à part ; leurs deux clés étrangères forment ensemble la clé primaire (notées PK, FK dans le MLD). Base déjà installée : importer `mise-a-jour-cles-composees.sql` une fois.
19. **Données de démonstration** : `donnees-demo.sql`, à importer une fois après `kroforma.sql` (tout est fictif).
20. **Inscription** est inscrite automatiquement quand on **planifie une session** et qu'on sélectionne les stagiaires (use case : « Planifier les sessions » inclut « Sélectionner les stagiaires »).

---

## 7. Ce qui reste à faire ou à vérifier chez vous

- **DOMPDF n'a pas pu être téléchargé ici** : l'impression PDF est à tester après `composer install`. Sans DOMPDF, l'application affiche un message au lieu de planter.
- **Polices Roboto** : chargées depuis Google Fonts, donc il faut internet. Sans connexion, Arial prend le relais.
- **Fichier `mistral.php`** de la bêta : il n'est pas repris, son rôle n'étant pas dans la conception. Gardez-le de côté si vous en avez besoin.
- Le champ **évaluation** des formations existe en base mais n'a pas encore d'écran.
