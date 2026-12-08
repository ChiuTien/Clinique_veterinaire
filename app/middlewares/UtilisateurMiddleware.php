<?php

namespace app\middlewares;

use app\models\role\RoleModel;
use Flight;

class UtilisateurMiddleware {

    public function before(array $params): void {
        $roleId = $_SESSION['auth']['role'] ?? null;

        if (!is_numeric($roleId)) {
            Flight::halt(403, 'Accès interdit');
        }

        $role = (new RoleModel())->getById((int) $roleId);

        if ($role === null || ($role['libelle'] ?? null) !== 'Utilisateur') {
            Flight::halt(403, 'Accès interdit');
        }
    }
}