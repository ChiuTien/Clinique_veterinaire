<?php 

namespace app\services\authentification;

use app\models\authentification\UtilisateurModel;
use app\models\authentification\TentativeModel;

use InvalidArgumentException;

class AuthService {
    private const MAX_TENTATIVES    = 5;
    private const DUREE_BLOCAGES    = 120;
    private const INACTIVITE_MAX    = 120;

    private UtilisateurModel $utilisateur;
    private TentativeModel $tentative;


    public function __construct() {
        $this->utilisateur = new UtilisateurModel();
        $this->tentative = new TentativeModel();
    }

    public function verifierMotDePasse(string $mdp, string $hash): bool {
        return password_verify($mdp,$hash);
    }

    public function initSession(): void {
        if(session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => self::INACTIVITE_MAX,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public function connecter(string $login, string $mdp) : Array {
        $this->initSession();

        $tentativeId = $login;
        $maintenant = time();

        $tent = $this->tentative->getById($tentativeId);

        //Si l'utilisateur est deja blocker
        if($tent !== null && $tent['temps_blocker'] > $maintenant) {
            $reste = $tent['temps_blocker'] - $maintenant;
            throw new InvalidArgumentException(
                "Trop de tentatives. Réessayez dans {$reste} secondes.",
                409
            );
        }


        $echec = ($tent !== null && $tent['temps_blocker'] === 0) ? $tent['compteur_echec'] : 0;

        $user = $this->utilisateur->getByLogin($login);

        if($user === null || !$this->verifierMotDePasse($mdp, $user['password'])) {
            $echec++;

            if($echec >= self::MAX_TENTATIVES) {
                $this->tentative->save($tentativeId,0,$maintenant+self::DUREE_BLOCAGES,$maintenant);
                throw new InvalidArgumentException(
                    'Trop de tentatives. Compte bloqué pendant 2 minutes.',
                    429
                );
            }

            $this->tentative->save($tentativeId,$echec,0,$maintenant);
            $restant = self::MAX_TENTATIVES - $echec;

            throw new InvalidArgumentException(
                "Login ou mot de passe incorrect ({$restant} essai(s) restant(s)).",
                401
            );
        }

        $this->tentative->reset($tentativeId);
        session_regenerate_id(true);

        unset($user['password']);
        $user['last_activity'] = $maintenant;

        $_SESSION['auth'] = $user;
        //var_dump($_SESSION['auth']); // Debug: afficher les informations de session
        return $user;
    }

    public function getUtilisateurConnecte(): ?array {
        $this->initSession();

        $auth = $_SESSION['auth'] ?? null;
        if (!is_array($auth) || !isset($auth['last_activity'])) {
            return null;
        }

        $now = time();

        // Déconnexion si inactif pendant plus de 2 minutes
        if (($now - (int) $auth['last_activity']) > self::INACTIVITE_MAX) {
            $this->deconnecter();
            return null;
        }

        // Activité détectée : on renouvelle le compteur d'inactivité de 5 minutes
        $_SESSION['auth']['last_activity'] = $now;

        return $_SESSION['auth'];
    }

    public function deconnecter(): void {
        $this->initSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        if (!session_destroy()) {
            throw new \RuntimeException('Impossible de terminer la session.');
        }
    }

    public function hasherMotDePasse(string $mdp) :string{
        return password_hash($mdp , PASSWORD_DEFAULT);
    }

    public function inscrire(string $login , string $mdp , string $email):string {
        if($login == null || $mdp == null || $email == null
        || trim($login) === "" || trim($mdp) === "" || trim($email) === ""){
            throw new InvalidArgumentException("Erreur lors de l'inscription",400);
        }
        try {
            $this->utilisateur->create($login,$this->hasherMotDePasse($mdp),$email);
            return "Inscription réussie";   
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function reinitialiserMotDePasse(string $login, string $ancienMdp, string $nouveauMdp, string $email): string {
        if($login == null || $ancienMdp == null || $nouveauMdp == null || $email == null
        || trim($login) === "" || trim($ancienMdp) === "" || trim($nouveauMdp) === "" || trim($email) === ""){
            throw new InvalidArgumentException("Erreur lors de la réinitialisation du mot de passe",400);
        }

        $user = $this->utilisateur->getByLogin($login);

        if ($user === null) {
            throw new InvalidArgumentException("Utilisateur non trouvé", 404);
        }

        if (!$this->verifierMotDePasse($ancienMdp, $user['password'])) {
            throw new InvalidArgumentException("Ancien mot de passe incorrect", 401);
        }

        if ($user['email'] !== $email) {
            throw new InvalidArgumentException("Adresse email incorrecte", 401);
        }

        try {
            $this->utilisateur->updatePassword($login, $this->hasherMotDePasse($nouveauMdp));
            return "Mot de passe réinitialisé avec succès";
        } catch (\Exception $e) {
            throw new \RuntimeException("Erreur lors de la mise à jour du mot de passe", 500);
        }
    }
}