<?php

namespace app\middlewares;

class ReservationAccessMiddleware extends RoleMiddleware
{
    protected string $roleAutorise = 'Utilisateur';

    protected function rolesAutorises(): array
    {
        return ['Administrateur', 'Gestionnaire', 'Utilisateur'];
    }

    protected function visiteursAutorises(): bool
    {
        return true;
    }
}
