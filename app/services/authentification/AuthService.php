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

        if($user === null || !$this->verifierMotDePasse($mdp, $user['utilisateur_mdp'])) {
            throw new InvalidArgumentException("Login ou mots de passe incorrect",401);
        }

        unset($user['utilisateur_mdp']);

        echo "Connexion reussi";

        return $user;
    }

    public function hasherMotDePasse(string $mdp) :string{
        return password_hash($mdp , PASSWORD_DEFAULT);
    }

    public function inscrire(string $login , string $mdp , string $email):string{
        $this->utilisateur->create($login,hasherMotDePasse($mdp),$email);
        if($login == null || $mdp == null || $email == null){
            throw new InvalidArgumentException("Erreur lors de l'inscription",400);
        }
        return "Inscription réussie";
    }
}