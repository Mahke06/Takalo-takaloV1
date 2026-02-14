<?php
require_once __DIR__.'/../config/database.php';

class Historique {
    
    public static function add($objet, $ancien, $nouveau){
        $sql = "INSERT INTO historique(objet_id, ancien_user_id, nouveau_user_id) 
                VALUES (?, ?, ?)";
        Database::getConnection()->prepare($sql)->execute([$objet, $ancien, $nouveau]);
    }
    
    public static function get($objet){
        $stmt = Database::getConnection()->prepare(
            "SELECT h.*, 
             u1.nom as ancien_nom, 
             u2.nom as nouveau_nom,
             h.date_echange
             FROM historique h
             JOIN users u1 ON h.ancien_user_id = u1.id
             JOIN users u2 ON h.nouveau_user_id = u2.id
             WHERE objet_id = ?
             ORDER BY h.date_echange DESC"
        );
        $stmt->execute([$objet]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}