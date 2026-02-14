<?php

declare(strict_types=1);

namespace flight\commands;

use flight\database\PdoWrapper;

class SampleDatabaseCommand extends AbstractBaseCommand
{
    public function __construct(array $config)
    {
        parent::__construct(
            'init:sample-db',
            'Creates sample MySQL tables.',
            $config
        );
    }

    public function execute()
    {
        $io = $this->app()->io();

        // Charger config.php
        $config = require __DIR__ . '/../config/config.php';
        $db = $config['database'];

        $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8";

        $pdo = new PdoWrapper($dsn, $db['user'], $db['password']);

        $io->info('Création des tables...');

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nom VARCHAR(100),
                email VARCHAR(150) UNIQUE,
                password VARCHAR(255),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS objets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                titre VARCHAR(255),
                description TEXT,
                prix DECIMAL(10,2),
                categorie_id INT,
                user_id INT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $io->ok('Tables créées avec succès !', true);
    }
}
