<?php

namespace app\controllers;

use app\models\proprietaire\ProprietaireModel;
use InvalidArgumentException;
use RuntimeException;

class ProprietaireController
{
    private ProprietaireModel $proprietaireModel;

    public function __construct()
    {
        $this->proprietaireModel = new ProprietaireModel();
    }

    public function listeController(): array
    {
        return $this->proprietaireModel->getAll();
    }

    public function pageController($id = null, bool $includeRecords = false): array
    {
        return [
            'type' => 'proprietaires',
            'title' => 'Propriétaires',
            'singular' => 'propriétaire',
            'records' => $includeRecords ? $this->listeController() : [],
            'item' => $id === null ? null : $this->detailController($id),
            'recordId' => $id === null ? null : (int) $id,
            'proprietaires' => [],
        ];
    }

    public function enregistrerController(array $data, $id = null): void
    {
        $nom = $data['proprietaire_nom'] ?? null;
        $adresse = $data['proprietaire_adresse'] ?? '';
        $telephone = $data['proprietaire_telephone'] ?? '';

        if ($id === null) {
            $this->ajouterController($nom, $adresse, $telephone);
            return;
        }

        $this->modifierController($id, $nom, $adresse, $telephone);
    }

    public function detailController($id): array
    {
        $id = $this->validerIdentifiant($id);
        $proprietaire = $this->proprietaireModel->getById($id);

        if ($proprietaire === null) {
            throw new InvalidArgumentException('Propriétaire introuvable', 404);
        }

        return $proprietaire;
    }

    public function ajouterController($nom, $adresse = '', $telephone = ''): void
    {
        $data = $this->validerDonnees($nom, $adresse, $telephone);

        if (!$this->proprietaireModel->create($data)) {
            throw new RuntimeException('Impossible d’enregistrer le propriétaire.', 500);
        }
    }

    public function modifierController($id, $nom, $adresse = '', $telephone = ''): void
    {
        $id = $this->validerIdentifiant($id);
        $this->detailController($id);
        $data = $this->validerDonnees($nom, $adresse, $telephone);

        if (!$this->proprietaireModel->update($id, $data)) {
            throw new RuntimeException('Impossible de modifier le propriétaire.', 500);
        }
    }

    public function supprimerController($id): void
    {
        $id = $this->validerIdentifiant($id);
        $this->detailController($id);

        if (!$this->proprietaireModel->delete($id)) {
            throw new RuntimeException('Impossible de supprimer le propriétaire.', 500);
        }
    }

    private function validerDonnees($nom, $adresse, $telephone): array
    {
        if (!is_string($nom) || trim($nom) === '') {
            throw new InvalidArgumentException('Nom de propriétaire invalide', 400);
        }

        if (!is_string($adresse) || !is_string($telephone)) {
            throw new InvalidArgumentException('Coordonnées du propriétaire invalides', 400);
        }

        return [
            'proprietaire_nom' => trim($nom),
            'proprietaire_adresse' => trim($adresse),
            'proprietaire_telephone' => trim($telephone),
        ];
    }

    private function validerIdentifiant($id): int
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException('Identifiant de propriétaire invalide', 400);
        }

        return $id;
    }
}
