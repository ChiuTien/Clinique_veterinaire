<?php

namespace app\controllers;

use app\exceptions\WorkflowException;
use app\models\WorkflowModel;
use app\services\authentification\AuthService;
use DateTimeImmutable;
use InvalidArgumentException;

class WorkflowController
{
    private WorkflowModel $model;

    public function __construct()
    {
        $this->model = new WorkflowModel();
    }

    public function utilisateur(): array
    {
        $user = (new AuthService())->getUtilisateurConnecte();
        if ($user === null || !isset($user['id'])) {
            throw new WorkflowException('Session expirée. Veuillez vous reconnecter.', 401);
        }

        return $user;
    }

    public function estPersonnel(): bool
    {
        return in_array(
            \Flight::app()->get('currentUserRole'),
            ['Administrateur', 'Gestionnaire'],
            true
        );
    }

    public function reservations(): array
    {
        $user = $this->utilisateur();
        return $this->model->getReservations($this->estPersonnel() ? null : (int) $user['id']);
    }

    public function mesAnimaux(): array
    {
        return $this->model->getAnimals((int) $this->utilisateur()['id']);
    }

    public function reservation($id): array
    {
        $id = $this->identifiant($id, 'réservation');
        foreach ($this->model->getReservations() as $reservation) {
            if ((int) $reservation['reservation_id'] === $id) {
                return $reservation;
            }
        }

        throw new InvalidArgumentException('Réservation introuvable.', 404);
    }

    public function optionsReservation(): array
    {
        $user = (new AuthService())->getUtilisateurConnecte();
        $personnel = $this->estPersonnel();

        return [
            'animaux' => $user === null
                ? []
                : $this->model->getAnimals($personnel ? null : (int) $user['id']),
            'veterinaires' => $this->model->getVeterinaires(),
            'personnel' => $personnel,
            'isGuest' => $user === null,
        ];
    }

    public function ajouterAnimal(string $nom, string $categorie): void
    {
        $nom = $this->texte($nom, 'Nom de l’animal', 100);
        $categorie = $this->texte($categorie, 'Catégorie', 60);
        $this->model->createAnimalForUser((int) $this->utilisateur()['id'], $nom, $categorie);
    }

    public function modifierAnimal($id, $nom, $categorie): void
    {
        $this->model->updateAnimalForUser(
            (int) $this->utilisateur()['id'],
            $this->identifiant($id, 'animal'),
            $this->texte($nom, 'Nom de l’animal', 100),
            $this->texte($categorie, 'Catégorie', 60)
        );
    }

    public function supprimerAnimal($id): void
    {
        $this->model->deleteAnimalForUser(
            (int) $this->utilisateur()['id'],
            $this->identifiant($id, 'animal')
        );
    }

    public function ajouterReservation(
        $animalId,
        $veterinaireId,
        $date,
        $motif,
        $proprietaireNom = null,
        $proprietaireTelephone = null,
        $animalNom = null,
        $animalCategorie = null
    ): void {
        $veterinaireId = $this->identifiant($veterinaireId, 'vétérinaire');
        if (!is_string($date)) {
            throw new InvalidArgumentException('Date de réservation invalide.', 400);
        }
        $date = trim($date);
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $date);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            $parsed === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $parsed->format('Y-m-d\TH:i') !== $date
            || $parsed <= new DateTimeImmutable()
        ) {
            throw new InvalidArgumentException('Choisissez une date future valide.', 400);
        }

        $motif = $this->texte($motif, 'Motif', 1000);
        $user = (new AuthService())->getUtilisateurConnecte();
        if ($user === null) {
            $this->model->createGuestReservation(
                $this->texte($proprietaireNom, 'Nom du propriétaire', 100),
                $this->texte($proprietaireTelephone, 'Téléphone', 30),
                $this->texte($animalNom, 'Nom de l’animal', 100),
                $this->texte($animalCategorie, 'Catégorie de l’animal', 60),
                $veterinaireId,
                $parsed->format('Y-m-d H:i:s'),
                $motif
            );
            return;
        }

        $animalId = $this->identifiant($animalId, 'animal');
        $this->model->createReservation(
            (int) $user['id'],
            $animalId,
            $veterinaireId,
            $parsed->format('Y-m-d H:i:s'),
            $motif,
            $this->estPersonnel()
        );
    }

    public function estInvite(): bool
    {
        return (new AuthService())->getUtilisateurConnecte() === null;
    }

    public function confirmerReservation($id, string $status): void
    {
        $this->model->updateReservationStatus($this->identifiant($id, 'réservation'), $status);
    }

    public function annulerReservation($id): void
    {
        $this->model->cancelOwnReservation(
            $this->identifiant($id, 'réservation'),
            (int) $this->utilisateur()['id']
        );
    }

    public function consultation($id): array
    {
        $consultation = $this->model->getConsultation($this->identifiant($id, 'consultation'));
        if ($consultation === null) {
            throw new InvalidArgumentException('Consultation introuvable.', 404);
        }

        $consultation['traitements'] = $this->model->getTreatments((int) $consultation['consultation_id']);
        return $consultation;
    }

    public function enregistrerConsultation($reservationId, $diagnostic, $notes): int
    {
        return $this->model->createConsultation(
            $this->identifiant($reservationId, 'réservation'),
            $this->texte($diagnostic, 'Diagnostic', 4000),
            $this->texte($notes, 'Notes', 4000, true)
        );
    }

    public function ajouterTraitement($consultationId, $description, $prix): void
    {
        if (!is_string($prix) || !is_numeric($prix)) {
            throw new InvalidArgumentException('Montant de traitement invalide.', 400);
        }
        $amount = (float) $prix;
        if (!is_finite($amount) || $amount < 0 || $amount > 1000000) {
            throw new InvalidArgumentException('Le montant doit être compris entre 0 et 1 000 000 €.', 400);
        }

        $this->model->addTreatment(
            $this->identifiant($consultationId, 'consultation'),
            $this->texte($description, 'Traitement', 500),
            (int) round($amount * 100)
        );
    }

    public function creerFacture($consultationId): int
    {
        return $this->model->createInvoice($this->identifiant($consultationId, 'consultation'));
    }

    public function factures(): array
    {
        $user = $this->utilisateur();
        return $this->model->getInvoices($this->estPersonnel() ? null : (int) $user['id']);
    }

    public function facture($id): array
    {
        $user = $this->utilisateur();
        $invoice = $this->model->getInvoice(
            $this->identifiant($id, 'facture'),
            $this->estPersonnel() ? null : (int) $user['id']
        );
        if ($invoice === null) {
            throw new InvalidArgumentException('Facture introuvable.', 404);
        }

        return $invoice;
    }

    public function confirmerPaiement($id, $mode, $reference): void
    {
        $modes = ['Espèces', 'Carte', 'Virement', 'Chèque'];
        if (!is_string($mode) || !in_array($mode, $modes, true)) {
            throw new InvalidArgumentException('Mode de règlement invalide.', 400);
        }

        $this->model->confirmerPaiement(
            $this->identifiant($id, 'facture'),
            (int) $this->utilisateur()['id'],
            $mode,
            $this->texte($reference, 'Référence', 100, true)
        );
    }

    public function dashboard($from, $to): array
    {
        $from = $this->date($from);
        $to = $this->date($to);
        if ($from > $to) {
            throw new InvalidArgumentException('La période est invalide.', 400);
        }

        return $this->model->getDashboard($from, $to);
    }

    private function identifiant($value, string $type): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException('Identifiant de ' . $type . ' invalide.', 400);
        }

        return $id;
    }

    private function texte($value, string $label, int $maxLength, bool $optional = false): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException($label . ' invalide.', 400);
        }
        $value = trim($value);
        if ((!$optional && $value === '') || strlen($value) > $maxLength) {
            throw new InvalidArgumentException($label . ' invalide.', 400);
        }

        return $value;
    }

    private function date($value): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException('Période invalide.', 400);
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            $date === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d') !== $value
        ) {
            throw new InvalidArgumentException('Période invalide.', 400);
        }

        return $value;
    }
}
