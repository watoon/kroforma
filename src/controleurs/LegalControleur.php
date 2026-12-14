<?php
/**
 * CONTRÔLEUR : pages légales (mentions légales et politique de confidentialité).
 *
 * Ces pages sont PUBLIQUES : un visiteur doit pouvoir lire la politique de
 * confidentialité AVANT d'accepter le consentement RGPD de la demande de compte.
 * Le contrôleur hérite donc de Controleur (et non de FormateurControleur).
 *
 * Connecté : la page s'affiche avec le menu. Visiteur : sans menu, logo centré.
 */
class LegalControleur extends Controleur
{
    /**
     * Informations de l'éditeur et de l'hébergeur, réunies à UN SEUL endroit.
     * Les deux pages les reprennent. L'hébergeur sera à indiquer lors d'une mise en ligne.
     */
    private const EDITEUR = [
        'nom'         => 'Arnaud BLANCHE',
        'statut'      => "Projet réalisé dans le cadre du titre professionnel RNCP 37873 « Concepteur développeur d'applications »",
        'email'       => 'ablanche78@gmail.com',
        'hebergeur'   => 'Aucun – application testée en local (XAMPP), non mise en ligne',
        'hebergeurAdresse' => 'Sans objet',
        'miseAJour'   => '14/12/2026',
    ];

    /** Mentions légales : qui édite et qui héberge l'application. */
    public function mentions(): void
    {
        $this->afficherPageLegale('legal/mentions', 'Mentions légales');
    }

    /** Politique de confidentialité : quelles données, pourquoi, combien de temps, quels droits. */
    public function confidentialite(): void
    {
        $this->afficherPageLegale('legal/confidentialite', 'Politique de confidentialité');
    }

    /** Affiche la page avec le menu si l'utilisateur est connecté, sans menu sinon. */
    private function afficherPageLegale(string $vue, string $titre): void
    {
        $connecte = isset($_SESSION['role']);
        $this->afficherVue($vue, [
            'titrePage'  => $titre,
            'editeur'    => self::EDITEUR,
            'pageLarge'  => !$connecte,
        ], $connecte);
    }
}
