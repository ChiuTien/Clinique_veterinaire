<?php

namespace app\models;

use Flight;
use app\exceptions\WorkflowException;
use PDO;

class WorkflowModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAnimals(?int $utilisateurId = null): array
    {
        $sql = 'SELECT a.animal_id, a.animal_nom, a.animal_categorie, p.proprietaire_nom
                FROM animal a
                JOIN proprietaire p ON p.proprietaire_id = a.proprietaire_id';
        if ($utilisateurId !== null) {
            $sql .= ' WHERE p.utilisateur_id = :utilisateur_id';
        }
        $sql .= ' ORDER BY a.animal_nom';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($utilisateurId === null ? [] : ['utilisateur_id' => $utilisateurId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVeterinaires(): array
    {
        return $this->db->query(
            'SELECT id, veterinaire_nom FROM veterinaire ORDER BY veterinaire_nom'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createAnimalForUser(int $utilisateurId, string $nom, string $categorie): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'SELECT proprietaire_id FROM proprietaire WHERE utilisateur_id = :utilisateur_id'
            );
            $stmt->execute(['utilisateur_id' => $utilisateurId]);
            $proprietaireId = $stmt->fetchColumn();

            if ($proprietaireId === false) {
                $stmt = $this->db->prepare(
                    'SELECT utilisateur_log FROM utilisateur WHERE utilisateur_id = :id'
                );
                $stmt->execute(['id' => $utilisateurId]);
                $login = $stmt->fetchColumn();
                if ($login === false) {
                    throw new WorkflowException('Compte utilisateur introuvable.', 404);
                }

                $stmt = $this->db->prepare(
                    'INSERT INTO proprietaire (proprietaire_nom, utilisateur_id)
                     VALUES (:nom, :utilisateur_id)'
                );
                $stmt->execute(['nom' => $login, 'utilisateur_id' => $utilisateurId]);
                $proprietaireId = (int) $this->db->lastInsertId();
            }

            $stmt = $this->db->prepare(
                'INSERT INTO animal (animal_nom, animal_categorie, proprietaire_id)
                 VALUES (:nom, :categorie, :proprietaire_id)'
            );
            $stmt->execute([
                'nom' => $nom,
                'categorie' => $categorie,
                'proprietaire_id' => $proprietaireId,
            ]);
            $animalId = (int) $this->db->lastInsertId();
            $this->db->commit();

            return $animalId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function updateAnimalForUser(
        int $utilisateurId,
        int $animalId,
        string $nom,
        string $categorie
    ): void {
        $stmt = $this->db->prepare(
            'UPDATE animal
             SET animal_nom = :nom, animal_categorie = :categorie
             WHERE animal_id = :animal_id
               AND proprietaire_id IN (
                   SELECT proprietaire_id FROM proprietaire WHERE utilisateur_id = :utilisateur_id
               )'
        );
        $stmt->execute([
            'nom' => $nom,
            'categorie' => $categorie,
            'animal_id' => $animalId,
            'utilisateur_id' => $utilisateurId,
        ]);
        if ($stmt->rowCount() !== 1) {
            throw new WorkflowException('Animal introuvable ou non autorisé.', 404);
        }
    }

    public function deleteAnimalForUser(int $utilisateurId, int $animalId): void
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM reservation r
             JOIN animal a ON a.animal_id = r.animal_id
             JOIN proprietaire p ON p.proprietaire_id = a.proprietaire_id
             WHERE a.animal_id = :animal_id AND p.utilisateur_id = :utilisateur_id'
        );
        $stmt->execute(['animal_id' => $animalId, 'utilisateur_id' => $utilisateurId]);
        if ((int) $stmt->fetchColumn() > 0) {
            throw new WorkflowException('Cet animal est lié à une réservation et ne peut pas être supprimé.', 409);
        }

        $stmt = $this->db->prepare(
            'DELETE FROM animal
             WHERE animal_id = :animal_id
               AND proprietaire_id IN (
                   SELECT proprietaire_id FROM proprietaire WHERE utilisateur_id = :utilisateur_id
               )'
        );
        $stmt->execute(['animal_id' => $animalId, 'utilisateur_id' => $utilisateurId]);
        if ($stmt->rowCount() !== 1) {
            throw new WorkflowException('Animal introuvable ou non autorisé.', 404);
        }
    }

    public function getReservations(?int $utilisateurId = null): array
    {
        $sql = 'SELECT r.reservation_id, r.reservation_date, r.motif, r.statut,
                       a.animal_id, a.animal_nom, a.animal_categorie,
                       p.proprietaire_nom, v.veterinaire_nom
                FROM reservation r
                JOIN animal a ON a.animal_id = r.animal_id
                JOIN proprietaire p ON p.proprietaire_id = a.proprietaire_id
                JOIN veterinaire v ON v.id = r.veterinaire_id';
        if ($utilisateurId !== null) {
            $sql .= ' WHERE r.utilisateur_id = :utilisateur_id';
        }
        $sql .= ' ORDER BY r.reservation_date DESC, r.reservation_id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($utilisateurId === null ? [] : ['utilisateur_id' => $utilisateurId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createReservation(
        int $utilisateurId,
        int $animalId,
        int $veterinaireId,
        string $date,
        string $motif,
        bool $staff
    ): void {
        $this->verifierDisponibiliteReservation($veterinaireId, $date);

        $sql = 'SELECT a.animal_id FROM animal a
                JOIN proprietaire p ON p.proprietaire_id = a.proprietaire_id
                WHERE a.animal_id = :animal_id';
        if (!$staff) {
            $sql .= ' AND p.utilisateur_id = :utilisateur_id';
        }
        $stmt = $this->db->prepare($sql);
        $params = ['animal_id' => $animalId];
        if (!$staff) {
            $params['utilisateur_id'] = $utilisateurId;
        }
        $stmt->execute($params);
        if ($stmt->fetchColumn() === false) {
            throw new WorkflowException('Animal introuvable ou non autorisé.', 404);
        }

        $stmt = $this->db->prepare(
            "INSERT INTO reservation
                (utilisateur_id, animal_id, veterinaire_id, reservation_date, motif)
             VALUES (:utilisateur_id, :animal_id, :veterinaire_id, :date, :motif)"
        );
        $stmt->execute([
            'utilisateur_id' => $utilisateurId,
            'animal_id' => $animalId,
            'veterinaire_id' => $veterinaireId,
            'date' => $date,
            'motif' => $motif,
        ]);
    }

    public function createGuestReservation(
        string $proprietaireNom,
        string $proprietaireTelephone,
        string $animalNom,
        string $animalCategorie,
        int $veterinaireId,
        string $date,
        string $motif
    ): void {
        $this->db->beginTransaction();
        try {
            $this->verifierDisponibiliteReservation($veterinaireId, $date);

            $stmt = $this->db->prepare(
                'INSERT INTO proprietaire (proprietaire_nom, proprietaire_telephone)
                 VALUES (:nom, :telephone)'
            );
            $stmt->execute([
                'nom' => $proprietaireNom,
                'telephone' => $proprietaireTelephone,
            ]);
            $proprietaireId = (int) $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                'INSERT INTO animal (animal_nom, animal_categorie, proprietaire_id)
                 VALUES (:nom, :categorie, :proprietaire_id)'
            );
            $stmt->execute([
                'nom' => $animalNom,
                'categorie' => $animalCategorie,
                'proprietaire_id' => $proprietaireId,
            ]);
            $animalId = (int) $this->db->lastInsertId();

            $stmt = $this->db->prepare(
                'INSERT INTO reservation
                    (utilisateur_id, animal_id, veterinaire_id, reservation_date, motif)
                 VALUES (NULL, :animal_id, :veterinaire_id, :date, :motif)'
            );
            $stmt->execute([
                'animal_id' => $animalId,
                'veterinaire_id' => $veterinaireId,
                'date' => $date,
                'motif' => $motif,
            ]);
            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function verifierDisponibiliteReservation(int $veterinaireId, string $date): void
    {
        $stmt = $this->db->prepare('SELECT 1 FROM veterinaire WHERE id = :id');
        $stmt->execute(['id' => $veterinaireId]);
        if ($stmt->fetchColumn() === false) {
            throw new WorkflowException('Vétérinaire introuvable.', 404);
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE veterinaire_id = :veterinaire_id
               AND reservation_date = :date
               AND statut != 'annulee'"
        );
        $stmt->execute(['veterinaire_id' => $veterinaireId, 'date' => $date]);
        if ((int) $stmt->fetchColumn() > 0) {
            throw new WorkflowException('Ce vétérinaire a déjà une réservation à cette heure.', 409);
        }
    }

    public function updateReservationStatus(int $id, string $status): void
    {
        $allowedTransitions = [
            'confirmee' => "statut = 'en_attente'",
            'annulee' => "statut IN ('en_attente', 'confirmee')",
        ];
        if (!isset($allowedTransitions[$status])) {
            throw new WorkflowException('Statut de réservation invalide.', 400);
        }

        $stmt = $this->db->prepare(
            'UPDATE reservation SET statut = :statut
             WHERE reservation_id = :id AND ' . $allowedTransitions[$status]
        );
        $stmt->execute(['statut' => $status, 'id' => $id]);
        if ($stmt->rowCount() !== 1) {
            throw new WorkflowException('Réservation introuvable ou changement de statut impossible.', 409);
        }
    }

    public function cancelOwnReservation(int $id, int $utilisateurId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE reservation SET statut = 'annulee'
             WHERE reservation_id = :id AND utilisateur_id = :utilisateur_id
               AND statut = 'en_attente'"
        );
        $stmt->execute(['id' => $id, 'utilisateur_id' => $utilisateurId]);
        if ($stmt->rowCount() !== 1) {
            throw new WorkflowException('Réservation introuvable ou non annulable.', 404);
        }
    }

    public function getDashboard(string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT
                (SELECT COUNT(*) FROM reservation
                 WHERE date(reservation_date) = date('now')) AS reservations_today,
                (SELECT COUNT(*) FROM consultation
                 WHERE date(consultation_date) BETWEEN :from_date AND :to_date) AS consultations,
                (SELECT COUNT(*) FROM reservation
                 WHERE statut = 'en_attente'
                   AND date(reservation_date) BETWEEN :from_date AND :to_date) AS reservations_pending,
                (SELECT COUNT(*) FROM reservation
                 WHERE date(reservation_date) BETWEEN :from_date AND :to_date) AS reservations_period"
        );
        $stmt->execute(['from_date' => $from, 'to_date' => $to]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare(
            "SELECT strftime('%Y-%m', reservation_date) AS period,
                    COUNT(*) AS reservation_count
             FROM reservation
             WHERE date(reservation_date) BETWEEN :from_date AND :to_date
             GROUP BY strftime('%Y-%m', reservation_date)
             ORDER BY period"
        );
        $stmt->execute(['from_date' => $from, 'to_date' => $to]);

        return [
            'stats' => $stats,
            'monthly' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'reservations' => array_slice($this->getReservations(), 0, 8),
        ];
    }
}
