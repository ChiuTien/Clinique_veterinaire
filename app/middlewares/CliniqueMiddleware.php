<?php

namespace app\middlewares;

class CliniqueMiddleware extends RoleMiddleware
{
    protected string $roleAutorise = 'Utilisateur';

    protected function rolesAutorises(): array
    {
        return ['Administrateur', 'Gestionnaire', 'Utilisateur'];
    }
}
