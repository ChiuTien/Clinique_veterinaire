<?php

namespace app\controllers;

use app\models\animal\AnimalModel;
use app\models\proprietaire\ProprietaireModel;
use InvalidArgumentException;
use RuntimeException;

class AnimalController
{
    private AnimalModel $animalModel;
    private ProprietaireModel $proprietaireModel;

    public function __construct()
    {
        $this->animalModel = new AnimalModel();
        $this->proprietaireModel = new ProprietaireModel();
    }

    public function listeController(): array
    {
        return $this->animalModel->getAll();
    }

    public function pageController($id = null, bool $includeRecords = false): array
    {
        return [
            'type' => 'animaux',
            'title' => 'Animaux',
            'singular' => 'animal',
            'records' => $includeRecords ? $this->listeController() : [],
            'item' => $id === null ? null : $this->detailController($id),
            'recordId' => $id === null ? null : (int) $id,
            'proprietaires' => $includeRecords ? [] : $this->proprietaireModel->getAll(),
        ];
    }

    public function enregistrerController(array $data, $id = null): void
    {
        $nom = $data['animal_nom'] ?? null;
        $categorie = $data['animal_categorie'] ?? null;
        $proprietaireId = $data['proprietaire_id'] ?? null;

        if ($id === null) {
            $this->ajouterController($nom, $categorie, $proprietaireId);
            return;
        }

        $this->modifierController($id, $nom, $categorie, $proprietaireId);
    }

    public function detailController($id): array
    {
        $id = $this->validerIdentifiant($id, 'animal');
        $animal = $this->animalModel->getById($id);

        if ($animal === null) {
            throw new InvalidArgumentException('Animal introuvable', 404);
        }

        return $animal;
    }

    public function ajouterController($nom, $categorie, $proprietaireId): void
    {
        $data = $this->validerDonnees($nom, $categorie, $proprietaireId);

        if (!$this->animalModel->create($data)) {
            throw new RuntimeException('Impossible d’enregistrer l’animal.', 500);
        }
    }

    public function modifierController($id, $nom, $categorie, $proprietaireId): void
    {
        $id = $this->validerIdentifiant($id, 'animal');
        $this->detailController($id);
        $data = $this->validerDonnees($nom, $categorie, $proprietaireId);

        if (!$this->animalModel->update($id, $data)) {
            throw new RuntimeException('Impossible de modifier l’animal.', 500);
        }
    }

    public function supprimerController($id): void
    {
        $id = $this->validerIdentifiant($id, 'animal');
        $this->detailController($id);

        if (!$this->animalModel->delete($id)) {
            throw new RuntimeException('Impossible de supprimer l’animal.', 500);
        }
    }

    private function validerDonnees($nom, $categorie, $proprietaireId): array
    {
        if (!is_string($nom) || trim($nom) === '') {
            throw new InvalidArgumentException('Nom d’animal invalide', 400);
        }

        if (!is_string($categorie) || trim($categorie) === '') {
            throw new InvalidArgumentException('Catégorie d’animal invalide', 400);
        }

        $proprietaireId = $this->validerIdentifiant($proprietaireId, 'propriétaire');

        if ($this->proprietaireModel->getById($proprietaireId) === null) {
            throw new InvalidArgumentException('Propriétaire introuvable', 404);
        }

        return [
            'animal_nom' => trim($nom),
            'animal_categorie' => trim($categorie),
            'proprietaire_id' => $proprietaireId,
        ];
    }

    private function validerIdentifiant($id, string $type): int
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException('Identifiant de ' . $type . ' invalide', 400);
        }

        return $id;
    }
}
