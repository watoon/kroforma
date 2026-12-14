/**
 * Filtre des stagiaires par société (page d'une formation, « Planifier une session »).
 * On n'affiche que les stagiaires de la société choisie.
 * Les cases cochées restent cochées quand on change de société :
 * on peut donc sélectionner des stagiaires de plusieurs sociétés.
 * Sans JavaScript, tous les stagiaires restent affichés : la page fonctionne quand même.
 */
const filtre   = document.getElementById('filtre-societe');
const compteur = document.getElementById('compteur-stagiaires');
const lignes   = document.querySelectorAll('.liste-stagiaires .case');

function filtrer() {
    for (const ligne of lignes) {
        // On cache la ligne si une société est choisie et que ce n'est pas la sienne
        ligne.hidden = filtre.value !== '' && ligne.dataset.societe !== filtre.value;
    }
}

function compter() {
    const nombre = document.querySelectorAll('.liste-stagiaires input:checked').length;
    compteur.textContent = nombre + (nombre > 1 ? ' stagiaires sélectionnés' : ' stagiaire sélectionné');
}

if (filtre) {
    filtre.addEventListener('change', filtrer);
    for (const ligne of lignes) {
        ligne.querySelector('input').addEventListener('change', compter);
    }
    filtrer();   // au chargement : on applique la société par défaut (le client de la formation)
    compter();
}
