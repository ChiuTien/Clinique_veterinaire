<?php 

namespace app\services\authentification;

use app\models\Utilisateur;

use InvalidArgumentException;

class AuthService {
    private Utilisateur $utilisateur;

    public function __construct() {
        $this->utilisateur = new Utilisateur();
    }

    public function verifierMotDePasse(string $mdp, string $hash): bool {
        return password_verify($mdp,$hash);
    }

    public function connecter(string $login, string $mdp) : Array {
        $user = $this->utilisateur->getByLogin($login);

        if($user === null || $this->verifierMotDePasse($mdp, $user['utilisateur_mdp'])) {
            throw new InvalidArgumentException("Login ou mots de passe incorrect",401);
        }

        unset($user['utilisateur_mdp']);

        return $user;
    }
}