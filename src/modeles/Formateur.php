<?php
/**
 * MODÈLE : Formateur (hérite de Utilisateur)
 *
 * Diagramme de classes : Formateur « est un » Utilisateur.
 * Il hérite de seConnecter(), seDeconnecter() et gererProfil().
 * Il possède ses clients, fiches, formations et stagiaires (compositions).
 */
class Formateur extends Utilisateur
{
    /** gererCatalogue() : la liste des fiches de CE formateur. */
    public function gererCatalogue(PDO $pdo): array
    {
        return FicheCatalogue::lister($pdo, $this->id);
    }

    /** gererClients() : la liste de ses clients. */
    public function gererClients(PDO $pdo): array
    {
        return Client::lister($pdo, $this->id);
    }

    /** gererFormations() : la liste de ses formations. */
    public function gererFormations(PDO $pdo): array
    {
        return Formation::lister($pdo, $this->id);
    }

    /** gererStagiaires() : la liste de ses stagiaires. */
    public function gererStagiaires(PDO $pdo): array
    {
        return Stagiaire::lister($pdo, $this->id);
    }

    /**
     * rechercherStagiaire(texte) : cherche dans le nom, le prénom ou la société.
     * Renvoie une LISTE de Stagiaire, car plusieurs peuvent correspondre.
     */
    public function rechercherStagiaire(PDO $pdo, string $texte): array
    {
        return Stagiaire::rechercher($pdo, $this->id, $texte);
    }
}
