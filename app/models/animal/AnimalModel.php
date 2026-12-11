<?php

namespace app\models\animal;

use Flight;
use PDO;

class AnimalModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT a.animal_id, a.animal_nom, a.animal_categorie, a.proprietaire_id,
                    p.proprietaire_nom
             FROM animal a
             JOIN proprietaire p ON p.proprietaire_id = a.proprietaire_id
             ORDER BY a.animal_nom'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.animal_id, a.animal_nom, a.animal_categorie, a.proprietaire_id,
                    p.proprietaire_nom
             FROM animal a
             JOIN proprietaire p ON p.proprietaire_id = a.proprietaire_id
             WHERE a.animal_id = :id'
        );
        $stmt->execute(['id' => $id]);
        $animal = $stmt->fetch(PDO::FETCH_ASSOC);

        return $animal ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO animal (animal_nom, animal_categorie, proprietaire_id)
             VALUES (:nom, :categorie, :proprietaire_id)'
        );

        return $stmt->execute([
            'nom' => $data['animal_nom'],
            'categorie' => $data['animal_categorie'],
            'proprietaire_id' => $data['proprietaire_id'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE animal
             SET animal_nom = :nom, animal_categorie = :categorie, proprietaire_id = :proprietaire_id
             WHERE animal_id = :id'
        );

        return $stmt->execute([
            'nom' => $data['animal_nom'],
            'categorie' => $data['animal_categorie'],
            'proprietaire_id' => $data['proprietaire_id'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM animal WHERE animal_id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
