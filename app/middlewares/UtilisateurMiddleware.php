<?php

namespace app\middlewares;
use Flight;
use app\models\role\RoleModel;

class UtilisateurMiddleware extends RoleMiddleware {

    protected string $roleAutorise = 'Utilisateur';

    public function before(array $params): void {
        parent::before($params) ; 
    }
}
