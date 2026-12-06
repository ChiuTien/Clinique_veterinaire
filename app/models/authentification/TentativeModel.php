<?php 

namespace app\models\authentification;

use Flight;
use PDO;

class TentativeModel {
    private $db;

    public function __construct() {
        $this->db = Flight::db;
    }
}