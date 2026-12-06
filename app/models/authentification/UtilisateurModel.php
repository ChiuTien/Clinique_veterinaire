<?php
    namespace app\models\authentification;

    use Flight;
    use PDO;

    class UtilisateurModel {
        private $db;

        public function __construct($db) {
            $this->db = Flight::db;
        }
        
        public function getAll() {
            try{
                $stmt = $this->db->query("SELECT * FROM utilisateur");
            
                $utilisateurs = [];
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $utilisateurs[] = [
                        'id' => $row['utilisateur_id'],
                        'login' => $row['utilisateur_log'],
                        'password' => $row['utilisateur_mdp'],
                        'email' => $row['utilisateur_email']
                    ];
                }

                return $utilisateurs;
            } catch(\PDOException $e) {
                // Handle the exception, e.g., log the error or throw a custom exception
                throw new \Exception("Erreur lors de la récupération de tous les utilisateurs: " . $e->getMessage());
            }
            
        }
        
        public function getById($id) {
            try{
                $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE utilisateur_id = :id");
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                
                $utilisateur = [];
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if($row) {
                    return $utilisateur = [
                        'id' => $row['utilisateur_id'],
                        'login' => $row['utilisateur_log'],
                        'password' => $row['utilisateur_mdp'],
                        'email' => $row['utilisateur_email']
                    ];
                }
                return $utilisateur;
            }
            catch(\PDOException $e) {
                // Handle the exception, e.g., log the error or throw a custom exception
                throw new \Exception("Erreur lors de la récupération de l'utilisateur par ID: " . $e->getMessage());
            }
           
        }

        public function getByLogin($login){
            try{
                $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE utilisateur_log = :login");
                $stmt->bindParam(':login', $login);
                $stmt->execute();
                $utilisateurCorrespondant = null ; 
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if($row) {
                    return $utilisateurCorrespondant = [
                        'id' => $row['utilisateur_id'],
                        'login' => $row['utilisateur_log'],
                        'password' => $row['utilisateur_mdp'],
                        'email' => $row['utilisateur_email']
                    ];
                }
                return $utilisateurCorrespondant;
            } catch(\PDOException $e) {
                // Handle the exception, e.g., log the error or throw a custom exception
                throw new \Exception("Erreur lors de la récupération de l'utilisateur par login: " . $e->getMessage());
            }
        }

        public function create($login, $password, $email) {
            try {
                $stmt = $this->db->prepare("INSERT INTO utilisateur (utilisateur_log, utilisateur_mdp, utilisateur_email) VALUES (:login, :password, :email)");
                $stmt->bindParam(':login', $login);
                $stmt->bindParam(':password', $password);
                $stmt->bindParam(':email', $email);
                return $stmt->execute();
            } catch(\PDOException $e) {
                // Handle the exception, e.g., log the error or throw a custom exception
                throw new \Exception("Erreur lors de la création de l'utilisateur: " . $e->getMessage());
            }
        }
    }
?>