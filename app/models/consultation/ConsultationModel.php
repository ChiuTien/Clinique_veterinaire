<?php

namespace app\models\consultation;

use Flight;
use PDO;

class ConsultationModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAll(): array
    {
        $sql = "
            SELECT
                c.consultation_id,
                c.consultation_date,
                c.motif,
                a.animal_id,
                a.animal_nom,
                a.animal_categorie,
                p.proprietaire_nom,
                v.veterinaire_nom
            FROM consultation c
            JOIN animal a ON c.animal_id = a.animal_id
            JOIN proprietaire p ON a.proprietaire_id = p.proprietaire_id
            JOIN veterinaire v ON c.veterinaire_id = v.id
            ORDER BY c.consultation_date DESC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAnimals(): array
    {
        $sql = "
            SELECT animal_id, animal_nom, animal_categorie
            FROM animal
            ORDER BY animal_nom
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVeterinaires(): array
    {
        $sql = "
            SELECT id, veterinaire_nom
            FROM veterinaire
            ORDER BY veterinaire_nom
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "
            SELECT
                c.*,
                a.animal_nom,
                a.animal_categorie,
                p.proprietaire_nom,
                v.veterinaire_nom
            FROM consultation c
            JOIN animal a ON c.animal_id = a.animal_id
            JOIN proprietaire p ON a.proprietaire_id = p.proprietaire_id
            JOIN veterinaire v ON c.veterinaire_id = v.id
            WHERE c.consultation_id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO consultation (
                consultation_date,
                veterinaire_id,
                animal_id,
                motif
            )
            VALUES (
                :date,
                :veterinaire_id,
                :animal_id,
                :motif
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'date' => $data['consultation_date'],
            'veterinaire_id' => $data['veterinaire_id'],
            'animal_id' => $data['animal_id'],
            'motif' => $data['motif']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE consultation
            SET
                consultation_date = :date,
                veterinaire_id = :veterinaire_id,
                animal_id = :animal_id,
                motif = :motif
            WHERE consultation_id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'date' => $data['consultation_date'],
            'veterinaire_id' => $data['veterinaire_id'],
            'animal_id' => $data['animal_id'],
            'motif' => $data['motif'],
            'id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM consultation
            WHERE consultation_id = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}