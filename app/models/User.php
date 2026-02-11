<?php
require_once __DIR__.'/../config/database.php';

class User {
    public static function create($nom,$email,$password){
        $db = Database::connect();
        $sql = $db->prepare("INSERT INTO users(nom,email,password) VALUES(?,?,?)");
        return $sql->execute([$nom,$email,password_hash($password,PASSWORD_DEFAULT)]);
    }
}
