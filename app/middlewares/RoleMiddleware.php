<?php

namespace app\middlewares;

use Flight;
use app\services\authentification\AuthService;
use app\models\authentification\UtilisateurModel;
use app\models\role\RoleModel;

abstract class RoleMiddleware {

    protected string $roleAutorise;

    protected function rolesAutorises(): array
    {
        return [$this->roleAutorise];
    }

    public function before(array $params): void {

        // Vérifier si l'utilisateur est connecté
        $authService = new AuthService();
        $utilisateur = $authService->getUtilisateurConnecte();

        if ($utilisateur === null) {
            Flight::redirect('/');
            exit();
        }

        $utilisateurId = filter_var(
            $utilisateur['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($utilisateurId === false) {
            Flight::halt(403, 'Accès interdit');
        }

        $utilisateurActuel = (new UtilisateurModel())->getById($utilisateurId);
        $roleId = filter_var(
            $utilisateurActuel['role'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($roleId === false) {
            Flight::halt(403, 'Accès interdit');
        }

        $role = (new RoleModel())->getById($roleId);

        if (
            $role === null
            || (
                ($role['libelle'] ?? null) !== 'Administrateur'
                && !in_array($role['libelle'] ?? null, $this->rolesAutorises(), true)
            )
        ) {
            Flight::halt(403, 'Accès interdit');
        }

        Flight::app()->set('currentUserRole', $role['libelle']);
    }
}