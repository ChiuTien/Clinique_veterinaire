<?php

namespace app\controllers;

use app\models\veterinaire\VeterinaireModel;
use InvalidArgumentException;
use RuntimeException;

class VeterinaireController
{
    private VeterinaireModel $veterinaireModel;

    public function __construct()
    {
        $this->veterinaireModel = new VeterinaireModel();
    }

    public function listeController(): array
    {
        return $this->veterinaireModel->getAll();
    }

    public function pageController($id = null, bool $includeRecords = false): array
    {
        return [
            'type' => 'veterinaires',
            'title' => 'Vétérinaires',
            'singular' => 'vétérinaire',
            'records' => $includeRecords ? $this->listeController() : [],
            'item' => $id === null ? null : $this->detailController($id),
            'recordId' => $id === null ? null : (int) $id,
            'proprietaires' => [],
        ];
    }

    public function enregistrerController(array $data, $id = null): void
    {
        $nom = $data['veterinaire_nom'] ?? null;

        if ($id === null) {
            $this->ajouterController($nom);
            return;
        }

        $this->modifierController($id, $nom);
    }

    public function detailController($id): array
    {
        $id = $this->validerIdentifiant($id);
        $veterinaire = $this->veterinaireModel->getById($id);

        if ($veterinaire === null) {
            throw new InvalidArgumentException('Vétérinaire introuvable', 404);
        }

        return $veterinaire;
    }

    public function ajouterController($nom): void
    {
        $data = $this->validerDonnees($nom);

        if (!$this->veterinaireModel->create($data)) {
            throw new RuntimeException('Impossible d’enregistrer le vétérinaire.', 500);
        }
    }

    public function modifierController($id, $nom): void
    {
        $id = $this->validerIdentifiant($id);
        $this->detailController($id);
        $data = $this->validerDonnees($nom);

        if (!$this->veterinaireModel->update($id, $data)) {
            throw new RuntimeException('Impossible de modifier le vétérinaire.', 500);
        }
    }

    public function supprimerController($id): void
    {
        $id = $this->validerIdentifiant($id);
        $this->detailController($id);

        if (!$this->veterinaireModel->delete($id)) {
            throw new RuntimeException('Impossible de supprimer le vétérinaire.', 500);
        }
    }

    private function validerDonnees($nom): array
    {
        if (!is_string($nom) || trim($nom) === '') {
            throw new InvalidArgumentException('Nom de vétérinaire invalide', 400);
        }

        return ['veterinaire_nom' => trim($nom)];
    }

    private function validerIdentifiant($id): int
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException('Identifiant de vétérinaire invalide', 400);
        }

        return $id;
    }
}
