<?php

namespace app\models\authentification;

use Flight;
use PDO;
use RuntimeException;

class UtilisateurModel
{
    private PDO $db;

    public function __construct($db = null)
    {
        $this->db = $db ?? Flight::db();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT u.utilisateur_id, u.utilisateur_log, u.utilisateur_email,
                    u.utilisateur_role, r.libelle AS role_libelle
             FROM utilisateur u
             LEFT JOIN roles r ON r.role_id = u.utilisateur_role
             ORDER BY u.utilisateur_log'
        );
        $users = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = [
                'id' => (int) $row['utilisateur_id'],
                'login' => $row['utilisateur_log'],
                'email' => $row['utilisateur_email'],
                'role' => $row['utilisateur_role'],
                'role_libelle' => $row['role_libelle'],
            ];
        }

        return $users;
    }

    public function getById($id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT utilisateur_id, utilisateur_log, utilisateur_mdp,
                    utilisateur_email, utilisateur_role
             FROM utilisateur WHERE utilisateur_id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapUser($row) : null;
    }

    public function getByLogin($login): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT utilisateur_id, utilisateur_log, utilisateur_mdp,
                    utilisateur_email, utilisateur_role
             FROM utilisateur WHERE utilisateur_log = :login'
        );
        $stmt->execute(['login' => $login]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapUser($row) : null;
    }

    public function create($login, $password, $email): bool
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO utilisateur
                    (utilisateur_log, utilisateur_mdp, utilisateur_email, utilisateur_role)
                 VALUES (:login, :password, :email, 3)'
            );
            return $stmt->execute([
                'login' => $login,
                'password' => $password,
                'email' => $email,
            ]);
        } catch (\PDOException $e) {
            throw new RuntimeException('Impossible de créer le compte. Vérifiez que le nom et le courriel sont uniques.', 409, $e);
        }
    }

    public function updatePassword($login, $newPassword): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur SET utilisateur_mdp = :password WHERE utilisateur_log = :login'
        );

        return $stmt->execute(['password' => $newPassword, 'login' => $login]);
    }

    public function updateRole(int $id, int $role): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur SET utilisateur_role = :role WHERE utilisateur_id = :id'
        );

        return $stmt->execute(['role' => $role, 'id' => $id]);
    }

    public function countAdministrateurs(): int
    {
        return (int) $this->db->query(
            'SELECT COUNT(*) FROM utilisateur WHERE utilisateur_role = 1'
        )->fetchColumn();
    }

    public function hasAnimals(int $id): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM proprietaire WHERE utilisateur_id = :id'
        );
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function hasReservations(int $id): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM reservation WHERE utilisateur_id = :id'
        );
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM utilisateur WHERE utilisateur_id = :id');

        return $stmt->execute(['id' => $id]);
    }

    private function mapUser(array $row): array
    {
        return [
            'id' => (int) $row['utilisateur_id'],
            'login' => $row['utilisateur_log'],
            'password' => $row['utilisateur_mdp'],
            'email' => $row['utilisateur_email'],
            'role' => $row['utilisateur_role'] === null ? null : (int) $row['utilisateur_role'],
        ];
    }
}
