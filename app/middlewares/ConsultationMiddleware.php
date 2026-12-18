<?php

namespace app\middlewares;

class ConsultationMiddleware extends RoleMiddleware
{
    protected string $roleAutorise = 'Administrateur';

    protected function rolesAutorises(): array
    {
        return ['Administrateur', 'Gestionnaire'];
    }
}
