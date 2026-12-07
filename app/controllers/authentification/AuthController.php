<?php

namespace app\controllers\authentification;

use Flight;
use InvalidArgumentException;
use app\services\authentification\AuthService;
class AuthController {
    protected AuthService $authService;
    public function __construct() {
        $this->authService = new AuthService() ; 
    }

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

        try {
            $this->authService->inscrire($log,$mdp,$email);
            $message = "Inscription réussie";
        } catch (\Exception $e) {
            throw $e;
        }
        Flight::response()->status(200);
        Flight::response()->write($message);
        Flight::response()->send();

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

        $this->authService->connecter($log,$mdp);
    }

    public function utilisateurConnecte(): ?array {
        return $this->authService->getUtilisateurConnecte();
    }

    public function deconnexionController(): void {
        $this->authService->deconnecter();
    }

    public function reinitialisationController($log, $email, $ancMdp, $nvMdp): void {
        $log = is_string($log) ? trim($log) : "";
        $email = is_string($email) ? trim($email) : "";
        $ancMdp = is_string($ancMdp) ? trim($ancMdp) : "";
        $nvMdp = is_string($nvMdp) ? trim($nvMdp) : "";

        if($log === '') {
            throw new InvalidArgumentException("Nom d'utilisateur invalide",400);
        }
        if($email === '') {
            throw new InvalidArgumentException("Adresse email invalide",400);
        }
        if($ancMdp === '') {
            throw new InvalidArgumentException("Ancine mot de passe invalide",400);
        }
        if($nvMdp === '') {
            throw new InvalidArgumentException("Nouveau mot de passe invalide",400);
        }

        $this->authService->reinitialiserMotDePasse($log, $ancMdp, $nvMdp, $email);
    }
}
