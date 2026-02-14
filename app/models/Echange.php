<?php
require_once __DIR__.'/../config/database.php';

class Echange {
    
    public static function proposer($propose, $demande, $user){
        $sql = "INSERT INTO echanges(objet_propose_id, objet_demande_id, user_propose_id) 
                VALUES (?, ?, ?)";
        Database::getConnection()->prepare($sql)->execute([$propose, $demande, $user]);
    }
    
    public static function find($id){
        $stmt = Database::getConnection()->prepare("SELECT * FROM echanges WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public static function propositionExists($objet_propose, $objet_demande){
        $sql = "SELECT COUNT(*) FROM echanges 
                WHERE objet_propose_id = ? AND objet_demande_id = ? AND statut = 'en_attente'";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$objet_propose, $objet_demande]);
        return $stmt->fetchColumn() > 0;
    }
    
    public static function envoyes($user){
        $sql = "SELECT e.*, 
                o1.titre as mon_objet, o1.prix_estime as mon_prix,
                (SELECT fichier FROM photos WHERE objet_id = o1.id LIMIT 1) as ma_photo,
                o2.titre as autre_objet, o2.prix_estime as autre_prix,
                (SELECT fichier FROM photos WHERE objet_id = o2.id LIMIT 1) as autre_photo,
                u.nom as autre_user
                FROM echanges e
                JOIN objets o1 ON e.objet_propose_id = o1.id
                JOIN objets o2 ON e.objet_demande_id = o2.id
                JOIN users u ON o2.user_id = u.id
                WHERE e.user_propose_id = ?
                ORDER BY e.date_proposition DESC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function recus($user){
        $sql = "SELECT e.*, 
                o1.titre as autre_objet, o1.prix_estime as autre_prix,
                (SELECT fichier FROM photos WHERE objet_id = o1.id LIMIT 1) as autre_photo,
                o2.titre as mon_objet, o2.prix_estime as mon_prix,
                (SELECT fichier FROM photos WHERE objet_id = o2.id LIMIT 1) as ma_photo,
                u.nom as autre_user
                FROM echanges e
                JOIN objets o1 ON e.objet_propose_id = o1.id
                JOIN objets o2 ON e.objet_demande_id = o2.id
                JOIN users u ON o1.user_id = u.id
                WHERE o2.user_id = ?
                ORDER BY e.date_proposition DESC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function accepter($id){
        $sql = "UPDATE echanges SET statut = 'accepte', date_validation = NOW() WHERE id = ?";
        Database::getConnection()->prepare($sql)->execute([$id]);
    }
    
    public static function refuser($id){
        $sql = "UPDATE echanges SET statut = 'refuse', date_validation = NOW() WHERE id = ?";
        Database::getConnection()->prepare($sql)->execute([$id]);
    }
    
    public static function count(){
        return Database::getConnection()
            ->query("SELECT COUNT(*) FROM echanges WHERE statut = 'accepte'")
            ->fetchColumn();
    }
    
    public static function allWithDetails(){
        $sql = "SELECT e.*, 
                o1.titre as objet_propose, o1.prix_estime as prix_propose,
                o2.titre as objet_demande, o2.prix_estime as prix_demande,
                u1.nom as proposeur, u2.nom as receveur
                FROM echanges e
                JOIN objets o1 ON e.objet_propose_id = o1.id
                JOIN objets o2 ON e.objet_demande_id = o2.id
                JOIN users u1 ON e.user_propose_id = u1.id
                JOIN users u2 ON o2.user_id = u2.id
                ORDER BY e.date_proposition DESC";
        return Database::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function getRecent($limit = 5){
        $limit = (int)$limit;
        $sql = "SELECT e.*, 
                o1.titre as objet_propose,
                o2.titre as objet_demande,
                u.nom as proposeur
                FROM echanges e
                JOIN objets o1 ON e.objet_propose_id = o1.id
                JOIN objets o2 ON e.objet_demande_id = o2.id
                JOIN users u ON e.user_propose_id = u.id
                ORDER BY e.date_proposition DESC
                LIMIT $limit";
        return Database::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}