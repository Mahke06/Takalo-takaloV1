<?php

class Database {

    private static $pdo = null;

    public static function getConnection() {

        if (self::$pdo === null) {

            // Charger config
            $config = require __DIR__ . '/config.php';
            $db = $config['database'];

            self::$pdo = new PDO(
                "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8",
                $db['user'],
                $db['password']
            );

            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return self::$pdo;
    }
}
