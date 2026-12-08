<?php 

namespace app\middlewares;
use app\models\role\RoleModel;


    class GestionnaireMiddleware {

        public function before(){
            if(!isset($_SESSION['auth'])) {
                Flight::halt(401, 'Connexion requise');
                // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
                Flight::redirect('/') ; 
                //exit();
            } else {
                $roleId = filter_var($_SESSION['auth']['role'] ?? null , FILTER_VAR_INT) ;
                if($roleId == false) {
                    Flight::halt(403, 'Acces interdit') ;
                }
                $role = (new RoleModel())->getById($roleId);
                if($role === null || ($role['libelle'] ?? null) !== 'Gestionnaire') {
                    Flight::halt(403, 'Acces interdit') ;
                }
            } 
        }
    }
?>
