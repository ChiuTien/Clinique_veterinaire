<?php 

namespace app\middlewares;
use Flight;
use app\models\role\RoleModel;

    class GestionnaireMiddleware extends RoleMiddleware {
        protected string $roleAutorise = 'Gestionnaire' ; 
        public function before(array $params): void {
            parent::before($params) ; 
        }
    }
?>
