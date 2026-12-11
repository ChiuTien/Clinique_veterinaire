<?php

namespace app\controllers;

use InvalidArgumentException;
use app\models\consultation\ConsultationModel;

class ConsultationController
{
    protected ConsultationModel $consultationModel;

    public function __construct()
    {
        $this->consultationModel = new ConsultationModel();
    }

    // Afficher toutes les consultations
    public function listeConsultation(): array
    {
        return $this->consultationModel->getAll();
    }

    // Afficher une consultation précise
    public function detailConsultatio($id): ?array
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException("Identifiant de consultation invalide", 400);
        }

        $consultation = $this->consultationModel->getById($id);

        if ($consultation === null) {
            throw new InvalidArgumentException("Consultation introuvable", 404);
        }

        return $consultation;
    }

    // Ajouter une consultation
    public function ajouterConsultatio($date, $veterinaireId, $animalId, $motif): void
    {
        $date = is_string($date) ? trim($date) : '';
        $motif = is_string($motif) ? trim($motif) : '';

        $veterinaireId = filter_var($veterinaireId, FILTER_VALIDATE_INT);
        $animalId = filter_var($animalId, FILTER_VALIDATE_INT);

        if ($date === '') {
            throw new InvalidArgumentException("Date de consultation invalide", 400);
        }

        if ($veterinaireId === false || $veterinaireId <= 0) {
            throw new InvalidArgumentException("Vétérinaire invalide", 400);
        }

        if ($animalId === false || $animalId <= 0) {
            throw new InvalidArgumentException("Animal invalide", 400);
        }

        if ($motif === '') {
            throw new InvalidArgumentException("Motif de consultation invalide", 400);
        }

        // Conversion du format datetime-local vers un format SQL
        $dateFormatee = str_replace('T', ' ', $date);

        if (strlen($dateFormatee) === 16) {
            $dateFormatee .= ':00';
        }

        $data = [
            'consultation_date' => $dateFormatee,
            'veterinaire_id' => $veterinaireId,
            'animal_id' => $animalId,
            'motif' => $motif
        ];

        $this->consultationModel->create($data);
    }

    // Modifier une consultation
    public function modifierConsultatio($id, $date, $veterinaireId, $animalId, $motif): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $date = is_string($date) ? trim($date) : '';
        $motif = is_string($motif) ? trim($motif) : '';

        $veterinaireId = filter_var($veterinaireId, FILTER_VALIDATE_INT);
        $animalId = filter_var($animalId, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException("Identifiant de consultation invalide", 400);
        }

        if ($date === '') {
            throw new InvalidArgumentException("Date de consultation invalide", 400);
        }

        if ($veterinaireId === false || $veterinaireId <= 0) {
            throw new InvalidArgumentException("Vétérinaire invalide", 400);
        }

        if ($animalId === false || $animalId <= 0) {
            throw new InvalidArgumentException("Animal invalide", 400);
        }

        if ($motif === '') {
            throw new InvalidArgumentException("Motif de consultation invalide", 400);
        }

        $dateFormatee = str_replace('T', ' ', $date);

        if (strlen($dateFormatee) === 16) {
            $dateFormatee .= ':00';
        }

        // Vérifier que la consultation existe
        $this->detailConsultatio($id);

        $data = [
            'consultation_date' => $dateFormatee,
            'veterinaire_id' => $veterinaireId,
            'animal_id' => $animalId,
            'motif' => $motif
        ];

        $this->consultationModel->update($id, $data);
    }

    // Supprimer une consultation
    public function supprimerConsultatio($id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException("Identifiant de consultation invalide", 400);
        }

        // Vérifier que la consultation existe
        $this->detailController($id);

        $this->consultationModel->delete($id);
    }
}