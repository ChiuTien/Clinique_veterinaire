<?php
    namespace app\models\authentification;

    use Flight;
    use PDO;

    class UserModel {
        private $db;

        public function __construct($db) {
            $this->db = Flight::db;
        }
        
        public function getAll() {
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
        }
        
        public function getById($id) {
            $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE utilisateur_id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $utilisateur = [];
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $utilisateur = [
                    'id' => $row['utilisateur_id'],
                    'login' => $row['utilisateur_log'],
                    'password' => $row['utilisateur_mdp'],
                    'email' => $row['utilisateur_email']
                ];
            return $utilisateur;
        }

        public function create($login, $password, $email) {
            $stmt = $this->db->prepare("INSERT INTO utilisateur (utilisateur_log, utilisateur_mdp, utilisateur_email) VALUES (:login, :password, :email)");
            $stmt->bindParam(':login', $login);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':email', $email);
            return $stmt->execute();
        }
    }
?>