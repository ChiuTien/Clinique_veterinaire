<?php 

namespace app\models\authentification;

use Flight;
use PDO;

class TentativeModel {
    private $db;

    public function __construct() {
        $this->db = Flight::db();
    }

    public function getById(string $login): ?array {
        try {
          $stm = $this->db->prepare(
            'SELECT tentative_id, compteur_echec, temps_blocker, modifier_a FROM tentative WHERE tentative_id = :id'
          );  
          $stm->execute([':id' => $login]);
          $ligne = $stm->fetch(PDO::FETCH_ASSOC);
          if(!$ligne) {
            return null;
          }
          return [
            'tentative_id' => (string) $ligne['tentative_id'],
            'compteur_echec' => (int) $ligne['compteur_echec'],
            'temps_blocker' => (int) $ligne['temps_blocker'],
            'modifier_a' => (int) $ligne['modifier_a']
          ];
        } catch (\PDOException $e) {
            throw new \Exception("Erreur lors de la recuperation de la tentative ". $e->getMessage());
        }
    }

    public function reset(string $login): void {
        try {
            $stm = $this->db->prepare(
                'DELETE FROM tentative WHERE tentative_id = :id'
            );
            $stm->execute([':id' => $login]);
        } catch (\PDOException $e) {
            throw new \Exception("Erreur lors de la suppression de la ligne". $e->getMessage());
        }
    }
    public function save($id, $compteur_echec, $temps_blocker, $modifier_a): void {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO tentative (
                    tentative_id,
                    compteur_echec,
                    temps_blocker,
                    modifier_a
                )
                VALUES (
                    :id,
                    :compteur_echec,
                    :temps_blocker,
                    :modifier_a
                ) ON CONFLICT(tentative_id) DO UPDATE SET
                 compteur_echec = excluded.compteur_echec,
                 temps_blocker = excluded.temps_blocker,
                 modifier_a = excluded.modifier_a 
            ");

            $stmt->execute([
                ':id' => $id,
                ':compteur_echec' => $compteur_echec,
                ':temps_blocker' => $temps_blocker,
                ':modifier_a' => $modifier_a
            ]);

        } catch (\PDOException $e) {
            throw new \Exception(
                "Erreur lors de l'enregistrement des tentatives : " . $e->getMessage()
            );
        }
    }
}