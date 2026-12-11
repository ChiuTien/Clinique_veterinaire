<?php

namespace app\models\proprietaire;

use Flight;
use PDO;

class ProprietaireModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT proprietaire_id, proprietaire_nom, proprietaire_adresse, proprietaire_telephone
             FROM proprietaire
             ORDER BY proprietaire_nom'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT proprietaire_id, proprietaire_nom, proprietaire_adresse, proprietaire_telephone
             FROM proprietaire
             WHERE proprietaire_id = :id'
        );
        $stmt->execute(['id' => $id]);
        $proprietaire = $stmt->fetch(PDO::FETCH_ASSOC);

        return $proprietaire ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO proprietaire (proprietaire_nom, proprietaire_adresse, proprietaire_telephone)
             VALUES (:nom, :adresse, :telephone)'
        );

        return $stmt->execute([
            'nom' => $data['proprietaire_nom'],
            'adresse' => $data['proprietaire_adresse'],
            'telephone' => $data['proprietaire_telephone'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE proprietaire
             SET proprietaire_nom = :nom, proprietaire_adresse = :adresse, proprietaire_telephone = :telephone
             WHERE proprietaire_id = :id'
        );

        return $stmt->execute([
            'nom' => $data['proprietaire_nom'],
            'adresse' => $data['proprietaire_adresse'],
            'telephone' => $data['proprietaire_telephone'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM proprietaire WHERE proprietaire_id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
