<?php
/**
 * CONTRÔLEUR : clients.
 * Use case : « Gérer ses clients » + Enregistrer, Modifier un client.
 */
class ClientControleur extends FormateurControleur
{
    private const CHAMPS = ['nom', 'siren', 'contact', 'email', 'telephone', 'adresse', 'code_postal', 'ville'];

    public function lister(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');
        $this->afficherVue('clients/liste', [
            'titrePage' => 'Clients',
            'clients'   => Client::lister($this->pdo, $this->idFormateur(), $recherche),
            'recherche' => $recherche,
        ]);
    }

    public function ajouter(): void
    {
        $erreurs = [];
        $donnees = array_fill_keys(self::CHAMPS, '');
        if ($this->estEnvoye()) {
            $donnees = $this->lireFormulaire();
            $erreurs = Client::valider($donnees);
            if (!$erreurs) {
                $client = new Client($donnees + ['utilisateur_id' => $this->idFormateur()]);
                $client->enregistrer($this->pdo);
                message('succes', 'Client enregistré.');
                rediriger('clients', 'lister');
            }
        }
        $this->afficherVue('clients/formulaire', [
            'titrePage' => 'Ajouter un client', 'donnees' => $donnees, 'erreurs' => $erreurs, 'action' => 'ajouter',
        ]);
    }

    public function modifier(): void
    {
        $client = Client::trouver($this->pdo, $this->idDepuisUrl(), $this->idFormateur());
        if (!$client) {
            message('erreur', 'Client introuvable.');
            rediriger('clients', 'lister');
        }
        $erreurs = [];
        $donnees = [
            'nom' => $client->getNom(), 'siren' => $client->getSiren(), 'contact' => $client->getContact(),
            'email' => $client->getEmail(), 'telephone' => $client->getTelephone(), 'adresse' => $client->getAdresse(),
            'code_postal' => $client->getCodePostal(), 'ville' => $client->getVille(),
        ];
        if ($this->estEnvoye()) {
            $donnees = $this->lireFormulaire();
            $erreurs = Client::valider($donnees);
            if (!$erreurs) {
                $client->modifier($this->pdo, $donnees);
                message('succes', 'Client modifié.');
                rediriger('clients', 'lister');
            }
        }
        $this->afficherVue('clients/formulaire', [
            'titrePage' => 'Modifier un client', 'donnees' => $donnees, 'erreurs' => $erreurs,
            'action' => 'modifier&id=' . $client->getId(),
        ]);
    }

    private function lireFormulaire(): array
    {
        $donnees = [];
        foreach (self::CHAMPS as $champ) {
            $donnees[$champ] = trim($_POST[$champ] ?? '');
        }
        return $donnees;
    }
}
