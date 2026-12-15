<?php

namespace app\utils;

use app\services\authentification\AuthService;
use InvalidArgumentException;

class CsrfToken
{
    public static function value(): string
    {
        (new AuthService())->getUtilisateurConnecte();
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validate($token): void
    {
        self::value();
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            throw new InvalidArgumentException('Votre session de formulaire a expiré. Rechargez la page.', 403);
        }
    }
}
