<?php 
declare(strict_types=1) ;

namespace app\middlewares;


    class GestionnaireMiddleware {

        public function before(){
            if(!isset($_SESSION['auth'])) {
                Flight::halt(401, 'Vous devez être connecté pour accéder à cette page.');
                // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
                Flight::redirect('/') ; 
                exit();
                if(!isset($_SESSION['auth']['gestionnaire'])){
                    $_SESSION['erreur'] = "Vous n'avez pas les permissions necessaires" ; 
                    Flight::redirect('/accueil') ;
                    return false ;  
                }
            } 
        }
    }
?>