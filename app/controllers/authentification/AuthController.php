<?php

namespace app\controllers\authentification;

use Flight;
use InvalidArgumentException;

class AuthController {
    public function __construct() {}

    public function inscriptionController($log, $mdp, $email): void {
        $log = is_string($log) ? trim($log) : '';
        $mdp = is_string($mdp) ? $mdp : '';
        $email = is_string($email) ? trim($email) : '';

        if($log === '') {
            throw new InvalidArgumentException("Nom d'utilisateur invalide",400);
        }
        if($mdp === '') {
            throw new InvalidArgumentException("Mot de passe invalide",400);
        }
        if($email === '') {
            throw new InvalidArgumentException("Adresse email invalide",400);
        }
    }

    public function loginController($log, $mdp): void {
        $log = is_string($log) ? trim($log) : '';
        $mdp = is_string($mdp) ? $mdp : '';

        if($log === '') {
            throw new InvalidArgumentException("Nom d'utilisateur invalide",400);
        }
        if($mdp === '') {
            throw new InvalidArgumentException("Mot de passe invalide",400);
        }
    }


}
