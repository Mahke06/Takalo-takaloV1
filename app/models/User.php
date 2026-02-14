<?php
require_once __DIR__.'/../config/database.php';

class User {
    
    public static function create($nom, $email, $password){
        $sql = "INSERT INTO users(nom, email, password) VALUES (?, ?, MD5(?))";
        Database::getConnection()->prepare($sql)->execute([$nom, $email, $password]);
    }
    
    public static function login($email, $password){
        $sql = "SELECT * FROM users WHERE email = ? AND password = MD5(?)";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$email, $password]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public static function emailExists($email){
        $stmt = Database::getConnection()->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }
    
    public static function find($id){
        $stmt = Database::getConnection()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public static function all(){
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM objets WHERE user_id = u.id) as nb_objets,
                (SELECT COUNT(*) FROM echanges WHERE user_propose_id = u.id AND statut = 'accepte') as nb_echanges
                FROM users u 
                ORDER BY u.created_at DESC";
        return Database::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function count(){
        return Database::getConnection()
            ->query("SELECT COUNT(*) FROM users")
            ->fetchColumn();
    }
    
    public static function getRecent($limit = 5){
        $limit = (int)$limit;
        $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT $limit";
        return Database::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}