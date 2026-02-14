<?php
require_once __DIR__.'/../config/database.php';

class Categorie {
    
    public static function all(){
        return Database::getConnection()
            ->query("SELECT * FROM categories ORDER BY nom")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function find($id){
        $stmt = Database::getConnection()->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public static function create($nom){
        Database::getConnection()
            ->prepare("INSERT INTO categories(nom) VALUES (?)")
            ->execute([$nom]);
    }
    
    public static function update($id, $nom){
        Database::getConnection()
            ->prepare("UPDATE categories SET nom = ? WHERE id = ?")
            ->execute([$nom, $id]);
    }
    
    public static function delete($id){
        Database::getConnection()
            ->prepare("DELETE FROM categories WHERE id = ?")
            ->execute([$id]);
    }
    
    public static function hasObjects($id){
        $stmt = Database::getConnection()->prepare(
            "SELECT COUNT(*) FROM objets WHERE categorie_id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
    
    public static function count(){
        return Database::getConnection()
            ->query("SELECT COUNT(*) FROM categories")
            ->fetchColumn();
    }
}