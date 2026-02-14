<?php
require_once __DIR__.'/../config/database.php';

class Objet {
    
    public static function create($user, $cat, $titre, $desc, $prix){
        $sql = "INSERT INTO objets(user_id, categorie_id, titre, description, prix_estime) 
                VALUES (?, ?, ?, ?, ?)";
        Database::getConnection()->prepare($sql)->execute([$user, $cat, $titre, $desc, $prix]);
        return Database::getConnection()->lastInsertId();
    }
    
    public static function update($id, $cat, $titre, $desc, $prix){
        $sql = "UPDATE objets SET categorie_id = ?, titre = ?, description = ?, prix_estime = ? 
                WHERE id = ?";
        Database::getConnection()->prepare($sql)->execute([$cat, $titre, $desc, $prix, $id]);
    }
    
    public static function delete($id){
        Database::getConnection()->prepare("DELETE FROM objets WHERE id = ?")->execute([$id]);
    }
    
    public static function changeOwner($objet_id, $new_user_id){
        $sql = "UPDATE objets SET user_id = ? WHERE id = ?";
        Database::getConnection()->prepare($sql)->execute([$new_user_id, $objet_id]);
    }
    
    public static function byUser($user){
        $stmt = Database::getConnection()->prepare("SELECT * FROM objets WHERE user_id = ?");
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function byUserWithDetails($user){
        $sql = "SELECT o.*, c.nom as categorie_nom, 
                (SELECT fichier FROM photos WHERE objet_id = o.id LIMIT 1) as photo 
                FROM objets o 
                JOIN categories c ON o.categorie_id = c.id 
                WHERE o.user_id = ?";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function others($user){
        $sql = "SELECT o.*, u.nom as proprietaire, c.nom as categorie_nom,
                (SELECT fichier FROM photos WHERE objet_id = o.id LIMIT 1) as photo
                FROM objets o
                JOIN users u ON o.user_id = u.id
                JOIN categories c ON o.categorie_id = c.id
                WHERE o.user_id != ?";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function searchOthers($user, $search, $categorie){
        $sql = "SELECT o.*, u.nom as proprietaire, c.nom as categorie_nom,
                (SELECT fichier FROM photos WHERE objet_id = o.id LIMIT 1) as photo
                FROM objets o
                JOIN users u ON o.user_id = u.id
                JOIN categories c ON o.categorie_id = c.id
                WHERE o.user_id != ?";
        
        $params = [$user];
        
        if(!empty($search)){
            $sql .= " AND o.titre LIKE ?";
            $params[] = "%$search%";
        }
        
        if(!empty($categorie)){
            $sql .= " AND o.categorie_id = ?";
            $params[] = $categorie;
        }
        
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function find($id){
        $stmt = Database::getConnection()->prepare("SELECT * FROM objets WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public static function findWithDetails($id){
        $sql = "SELECT o.*, u.nom as proprietaire, u.id as proprietaire_id, c.nom as categorie_nom
                FROM objets o
                JOIN users u ON o.user_id = u.id
                JOIN categories c ON o.categorie_id = c.id
                WHERE o.id = ?";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}