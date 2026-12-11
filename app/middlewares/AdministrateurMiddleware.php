<?php

namespace app\middlewares;

class AdministrateurMiddleware extends RoleMiddleware {

    protected string $roleAutorise = 'Administrateur';

    public function before(array $params): void {
        parent::before($params);
    }
}
