<?php

namespace app\controllers;

use app\models\authentification\UtilisateurModel;
use app\models\role\RoleModel;
use InvalidArgumentException;
use RuntimeException;

class UtilisateurAdminController
{
    private UtilisateurModel $utilisateurs;
    private RoleModel $roles;

    public function __construct()
    {
        $this->utilisateurs = new UtilisateurModel();
        $this->roles = new RoleModel();
    }

    public function liste(): array
    {
        return [
            'utilisateurs' => $this->utilisateurs->getAll(),
            'roles' => $this->roles->getAll(),
        ];
    }

    public function changerRole($id, $roleId, int $currentUserId): void
    {
        $id = $this->identifiant($id);
        $roleId = $this->identifiant($roleId);
        $user = $this->utilisateurs->getById($id);
        if ($user === null) {
            throw new InvalidArgumentException('Utilisateur introuvable.', 404);
        }
        if ($this->roles->getById($roleId) === null) {
            throw new InvalidArgumentException('Rôle invalide.', 400);
        }
        if ($id === $currentUserId && $roleId !== 1) {
            throw new RuntimeException('Vous ne pouvez pas retirer votre propre rôle administrateur.', 409);
        }
        if ((int) $user['role'] === 1 && $roleId !== 1 && $this->utilisateurs->countAdministrateurs() <= 1) {
            throw new RuntimeException('Le dernier administrateur ne peut pas être rétrogradé.', 409);
        }
        if (!$this->utilisateurs->updateRole($id, $roleId)) {
            throw new RuntimeException('Impossible de modifier le rôle.', 500);
        }
    }

    public function supprimer($id, int $currentUserId, bool $isAdmin): void
    {
        $id = $this->identifiant($id);
        if ($id === $currentUserId) {
            throw new RuntimeException('Vous ne pouvez pas supprimer votre propre compte.', 409);
        }
        $user = $this->utilisateurs->getById($id);
        if ($user === null) {
            throw new InvalidArgumentException('Utilisateur introuvable.', 404);
        }
        if (!$isAdmin && (int) $user['role'] !== 3) {
            throw new RuntimeException('Un gestionnaire ne peut supprimer que les comptes utilisateur.', 403);
        }
        if ((int) $user['role'] === 1 && $this->utilisateurs->countAdministrateurs() <= 1) {
            throw new RuntimeException('Le dernier administrateur ne peut pas être supprimé.', 409);
        }
        if ($this->utilisateurs->hasAnimals($id) || $this->utilisateurs->hasReservations($id)) {
            throw new RuntimeException(
                'Ce compte est associé à un dossier animal et ne peut pas être supprimé.',
                409
            );
        }
        if (!$this->utilisateurs->delete($id)) {
            throw new RuntimeException('Impossible de supprimer le compte.', 500);
        }
    }

    private function identifiant($value): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }
}
