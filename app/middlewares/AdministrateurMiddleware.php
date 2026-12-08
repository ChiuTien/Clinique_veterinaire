<?php

namespace app\middleware;

use app\models\role\RoleModel;
use Flight;

class AdministrateurMiddleware {
    public function before(array $params): void {
        $utilisateur = $_SESSION['auth'] ?? null;

        if(!is_array($utilisateur)) {
            Flight::halt(401, 'Connexion requise');
        }

        $roleId = filter_var($utilisateur['role'] ?? null, FILTER_VALIDATE_INT);

        if($roleId === false) {
            Flight::halt(403, 'Acces interdit');
        }

        $role = (new RoleModel())->getById($roleId);

        if($role === null || ($role['libelle'] ?? null) !== 'Administrateur') {
            Flight::halt(403, 'Acces interdit');
        }
    }
}