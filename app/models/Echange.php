<?php
require_once __DIR__.'/../config/database.php';

class Echange {

    public static function proposer($propose,$demande,$user){
        $sql="INSERT INTO echanges(objet_propose_id,objet_demande_id,user_propose_id)
              VALUES (?,?,?)";
        Database::getConnection()->prepare($sql)
            ->execute([$propose,$demande,$user]);
    }

    public static function byUser($user){
        $sql="SELECT * FROM echanges WHERE user_propose_id=?";
        $stmt=Database::getConnection()->prepare($sql);
        $stmt->execute([$user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function accepter($id){
        $pdo=Database::getConnection();

        $pdo->prepare(
            "UPDATE echanges SET statut='accepte',date_validation=NOW()
             WHERE id=?"
        )->execute([$id]);
    }

    public static function count(){
        return Database::getConnection()
            ->query("SELECT COUNT(*) FROM echanges WHERE statut='accepte'")
            ->fetchColumn();
    }
}
