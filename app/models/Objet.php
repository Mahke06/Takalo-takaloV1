<?php
require_once __DIR__.'/../config/database.php';

class Objet {
    public static function create($nom,$description,$user_id){
        $db = Database::connect();
        $sql = $db->prepare("INSERT INTO objets(nom,description,user_id) VALUES(?,?,?)");
        return $sql->execute([$nom,$description,$user_id]);
    }
}
