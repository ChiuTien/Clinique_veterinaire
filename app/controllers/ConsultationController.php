<?php

namespace app\controllers;

use app\models\animal\AnimalModel;
use app\models\consultation\ConsultationModel;
use app\models\veterinaire\VeterinaireModel;
use InvalidArgumentException;
use RuntimeException;

class ConsultationController
{
    private ConsultationModel $consultationModel;
    private AnimalModel $animalModel;
    private VeterinaireModel $veterinaireModel;

    public function __construct()
    {
        $this->consultationModel = new ConsultationModel();
        $this->animalModel = new AnimalModel();
        $this->veterinaireModel = new VeterinaireModel();
    }

    public function listeController(): array
    {
        return $this->consultationModel->getAll();
    }

    public function optionsFormulaireController(): array
    {
        return [
            'animaux' => $this->animalModel->getAll(),
            'veterinaires' => $this->veterinaireModel->getAll(),
        ];
    }

    public function detailController($id): array
    {
        $id = $this->validerIdentifiant($id, 'consultation');
        $consultation = $this->consultationModel->getById($id);

        if ($consultation === null) {
            throw new InvalidArgumentException('Consultation introuvable', 404);
        }

        return $consultation;
    }

    public function ajouterController($date, $veterinaireId, $animalId, $motif): void
    {
        $data = $this->validerDonnees($date, $veterinaireId, $animalId, $motif);

        if (!$this->consultationModel->create($data)) {
            throw new RuntimeException('Impossible d’enregistrer la consultation.', 500);
        }
    }

    public function modifierController($id, $date, $veterinaireId, $animalId, $motif): void
    {
        $id = $this->validerIdentifiant($id, 'consultation');
        $this->detailController($id);
        $data = $this->validerDonnees($date, $veterinaireId, $animalId, $motif);

        if (!$this->consultationModel->update($id, $data)) {
            throw new RuntimeException('Impossible de modifier la consultation.', 500);
        }
    }

    public function supprimerController($id): void
    {
        $id = $this->validerIdentifiant($id, 'consultation');
        $this->detailController($id);

        if (!$this->consultationModel->delete($id)) {
            throw new RuntimeException('Impossible de supprimer la consultation.', 500);
        }
    }

    public function validerDonnees($date, $veterinaireId, $animalId, $motif): array
    {
        if (!is_string($date)) {
            throw new InvalidArgumentException('Date de consultation invalide', 400);
        }

        $date = trim($date);
        $dateFormatee = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $date);
        $dateErreurs = \DateTimeImmutable::getLastErrors();

        if (
            $dateFormatee === false
            || ($dateErreurs !== false && ($dateErreurs['warning_count'] > 0 || $dateErreurs['error_count'] > 0))
            || $dateFormatee->format('Y-m-d\TH:i') !== $date
        ) {
            throw new InvalidArgumentException('Date de consultation invalide', 400);
        }

        $veterinaireId = $this->validerIdentifiant($veterinaireId, 'vétérinaire');
        $animalId = $this->validerIdentifiant($animalId, 'animal');

        if ($this->veterinaireModel->getById($veterinaireId) === null) {
            throw new InvalidArgumentException('Vétérinaire introuvable', 404);
        }

        if ($this->animalModel->getById($animalId) === null) {
            throw new InvalidArgumentException('Animal introuvable', 404);
        }

        if (!is_string($motif) || trim($motif) === '') {
            throw new InvalidArgumentException('Motif de consultation invalide', 400);
        }

        return [
            'consultation_date' => $dateFormatee->format('Y-m-d H:i:s'),
            'veterinaire_id' => $veterinaireId,
            'animal_id' => $animalId,
            'motif' => trim($motif),
        ];
    }

    public function validerIdentifiant($id, string $type): int
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException('Identifiant de ' . $type . ' invalide', 400);
        }

        return $id;
    }
}
