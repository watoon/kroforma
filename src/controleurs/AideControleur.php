<?php
/**
 * CONTRÔLEUR : page d'aide du formateur.
 * Une page statique (pas de base de données) : elle explique chaque menu et chaque bouton.
 * Elle hérite de FormateurControleur : il faut être connecté pour la voir.
 */
class AideControleur extends FormateurControleur
{
    public function afficher(): void
    {
        $this->afficherVue('aide/aide', ['titrePage' => 'Aide']);
    }
}
