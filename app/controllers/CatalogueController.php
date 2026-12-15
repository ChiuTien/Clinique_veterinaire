<?php

namespace app\controllers;

use app\models\animal\AnimalModel;
use app\models\proprietaire\ProprietaireModel;
use app\models\veterinaire\VeterinaireModel;
use InvalidArgumentException;
use RuntimeException;

class CatalogueController
{
    private array $resources = [
        'animaux' => ['title' => 'Animaux', 'singular' => 'animal'],
        'proprietaires' => ['title' => 'Propriétaires', 'singular' => 'propriétaire'],
        'veterinaires' => ['title' => 'Vétérinaires', 'singular' => 'vétérinaire'],
    ];

    public function page(string $type, $id = null): array
    {
        $type = $this->type($type);
        $records = $this->list($type);
        $item = $id === null ? null : $this->detail($type, $id);

        return [
            'type' => $type,
            'title' => $this->resources[$type]['title'],
            'singular' => $this->resources[$type]['singular'],
            'records' => $records,
            'item' => $item,
            'recordId' => $id === null ? null : (int) $id,
            'proprietaires' => $type === 'animaux' ? (new ProprietaireModel())->getAll() : [],
        ];
    }

    public function enregistrer(string $type, array $data, $id = null): void
    {
        $type = $this->type($type);
        if ($type === 'animaux') {
            $controller = new AnimalController();
            if ($id === null) {
                $controller->ajouterController(
                    $data['animal_nom'] ?? null,
                    $data['animal_categorie'] ?? null,
                    $data['proprietaire_id'] ?? null
                );
            } else {
                $controller->modifierController(
                    $id,
                    $data['animal_nom'] ?? null,
                    $data['animal_categorie'] ?? null,
                    $data['proprietaire_id'] ?? null
                );
            }
            return;
        }

        if ($type === 'proprietaires') {
            $controller = new ProprietaireController();
            if ($id === null) {
                $controller->ajouterController(
                    $data['proprietaire_nom'] ?? null,
                    $data['proprietaire_adresse'] ?? '',
                    $data['proprietaire_telephone'] ?? ''
                );
            } else {
                $controller->modifierController(
                    $id,
                    $data['proprietaire_nom'] ?? null,
                    $data['proprietaire_adresse'] ?? '',
                    $data['proprietaire_telephone'] ?? ''
                );
            }
            return;
        }

        $controller = new VeterinaireController();
        if ($id === null) {
            $controller->ajouterController($data['veterinaire_nom'] ?? null);
        } else {
            $controller->modifierController($id, $data['veterinaire_nom'] ?? null);
        }
    }

    public function supprimer(string $type, $id): void
    {
        $type = $this->type($type);
        if ($type === 'animaux') {
            (new AnimalController())->supprimerController($id);
        } elseif ($type === 'proprietaires') {
            (new ProprietaireController())->supprimerController($id);
        } else {
            (new VeterinaireController())->supprimerController($id);
        }
    }

    private function list(string $type): array
    {
        if ($type === 'animaux') {
            return (new AnimalController())->listeController();
        }
        if ($type === 'proprietaires') {
            return (new ProprietaireController())->listeController();
        }

        return (new VeterinaireController())->listeController();
    }

    private function detail(string $type, $id): array
    {
        if ($type === 'animaux') {
            return (new AnimalController())->detailController($id);
        }
        if ($type === 'proprietaires') {
            return (new ProprietaireController())->detailController($id);
        }

        return (new VeterinaireController())->detailController($id);
    }

    private function type(string $type): string
    {
        if (!isset($this->resources[$type])) {
            throw new InvalidArgumentException('Type de données inconnu.', 404);
        }

        return $type;
    }
}
