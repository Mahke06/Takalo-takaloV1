<?php
require_once __DIR__.'/../config/database.php';

class Photo {
    
    public static function add($objet, $file){
        Database::getConnection()
            ->prepare("INSERT INTO photos(objet_id, fichier) VALUES (?, ?)")
            ->execute([$objet, $file]);
    }
    
    public static function getByObjet($objet){
        $stmt = Database::getConnection()->prepare("SELECT * FROM photos WHERE objet_id = ?");
        $stmt->execute([$objet]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function delete($id){
        Database::getConnection()->prepare("DELETE FROM photos WHERE id = ?")->execute([$id]);
    }
}