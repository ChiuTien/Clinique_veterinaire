<?php 
    namespace app\models\role;
    use Flight;
    use PDO;
    use PDOException;

    class RoleModel {
        private PDO $db;

        public function __construct() {
            $this->db = Flight::db();
        }

        public function getById($id){
            $stmt = $this->db->prepare("SELECT * FROM roles WHERE role_id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $role = $stmt->fetch(PDO::FETCH_ASSOC);
            return $role ?: null;
        }

        public function getAll() {
            try {
                $stmt = $this->db->query("SELECT * FROM roles");
                $roles = [];
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $roles[] = [
                        'id' => $row['role_id'],
                        'libelle' => $row['liblelle']
                    ];
                }
                return $roles;
            } catch (PDOException $e) {
                throw new \Exception("Erreur lors de la récupération de tous les rôles: " . $e->getMessage());
            }
        }
    }
?>