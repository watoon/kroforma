/**
 * Aperçu du fichier choisi AVANT de le déposer.
 * Le fichier n'est pas encore envoyé au serveur : le navigateur l'affiche depuis l'ordinateur.
 * On ne dépose qu'en cliquant sur « Déposer la feuille de présence ».
 */
const champ  = document.getElementById('feuille');
const apercu = document.getElementById('apercu');

if (champ && apercu) {
    champ.addEventListener('change', function () {
        apercu.innerHTML = '';                          // on efface l'aperçu précédent
        const fichier = champ.files[0];
        if (!fichier) {
            apercu.hidden = true;
            return;
        }
        const adresse = URL.createObjectURL(fichier);   // adresse temporaire du fichier local
        const element = fichier.type === 'application/pdf'
            ? document.createElement('iframe')          // PDF : affiché dans un cadre
            : document.createElement('img');            // JPG / PNG : affiché comme une image
        element.src = adresse;
        element.title = 'Aperçu de la feuille signée';
        element.alt = 'Aperçu de la feuille signée';
        apercu.appendChild(element);
        apercu.hidden = false;
    });
}
