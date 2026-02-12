<?php
require_once __DIR__.'/../config/database.php';

class Categorie {

    public static function all(){
        return Database::getConnection()
            ->query("SELECT * FROM categories")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($nom){
        Database::getConnection()
            ->prepare("INSERT INTO categories(nom) VALUES (?)")
            ->execute([$nom]);
    }
}
