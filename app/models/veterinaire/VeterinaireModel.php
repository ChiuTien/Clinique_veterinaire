<?php

namespace app\models\veterinaire;

use Flight;
use PDO;

class VeterinaireModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, veterinaire_nom
             FROM veterinaire
             ORDER BY veterinaire_nom'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, veterinaire_nom FROM veterinaire WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $veterinaire = $stmt->fetch(PDO::FETCH_ASSOC);

        return $veterinaire ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO veterinaire (veterinaire_nom) VALUES (:nom)');

        return $stmt->execute(['nom' => $data['veterinaire_nom']]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE veterinaire SET veterinaire_nom = :nom WHERE id = :id'
        );

        return $stmt->execute([
            'nom' => $data['veterinaire_nom'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM veterinaire WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
