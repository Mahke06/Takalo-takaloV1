<?php
require_once __DIR__.'/../config/database.php';

class Objet {

    public static function create($user,$cat,$titre,$desc,$prix){
        $sql="INSERT INTO objets(user_id,categorie_id,titre,description,prix_estime)
              VALUES (?,?,?,?,?)";
        Database::getConnection()->prepare($sql)
            ->execute([$user,$cat,$titre,$desc,$prix]);
    }

    public static function byUser($user){
        $stmt=Database::getConnection()->prepare(
            "SELECT * FROM objets WHERE user_id=?"
        );
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function others($user){
        $sql="SELECT o.*,u.nom,c.nom categorie
              FROM objets o
              JOIN users u ON o.user_id=u.id
              JOIN categories c ON o.categorie_id=c.id
              WHERE o.user_id != ?";
        $stmt=Database::getConnection()->prepare($sql);
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id){
        $stmt=Database::getConnection()->prepare(
            "SELECT * FROM objets WHERE id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
