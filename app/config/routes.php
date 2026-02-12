<?php

use flight\Engine;
use Flight;

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/ObjetController.php';
require_once __DIR__ . '/../controllers/EchangeController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

/*
|--------------------------------------------------------------------------
| ROUTES PRINCIPALES
|--------------------------------------------------------------------------
| Accès via :
| index.php?action=login
| index.php?action=dashboard
*/

Flight::route('/', function () {
    $action = $_GET['action'] ?? 'login';

    switch ($action) {

        /* ======================
            AUTH
        ====================== */

        case 'login':
            (new AuthController())->login();
            break;

        case 'register':
            (new AuthController())->register();
            break;

        case 'logout':
            session_destroy();
            header("Location: index.php?action=login");
            exit();
            break;


        /* ======================
            UTILISATEUR
        ====================== */

        case 'dashboard':
            (new UserController())->dashboard();
            break;


        /* ======================
            OBJETS
        ====================== */

        case 'mesObjets':
            (new ObjetController())->mesObjets();
            break;

        case 'listeObjets':
            (new ObjetController())->listeAutres();
            break;

        case 'addObjet':
            (new ObjetController())->add();
            break;

        case 'detailObjet':
            (new ObjetController())->detail();
            break;


        /* ======================
            ECHANGES
        ====================== */

        case 'proposerEchange':
            (new EchangeController())->proposer();
            break;

        case 'mesEchanges':
            (new EchangeController())->mesEchanges();
            break;

        case 'accepterEchange':
            (new EchangeController())->accepter();
            break;

        case 'refuserEchange':
            (new EchangeController())->refuser();
            break;


        /* ======================
            ADMIN
        ====================== */

        case 'admin':
            (new AdminController())->dashboard();
            break;

        case 'addCategorie':
            (new AdminController())->addCategorie();
            break;


        /* ======================
            DEFAUT
        ====================== */

        default:
            (new AuthController())->login();
            break;
    }
});

/* Démarrer Flight */
Flight::start();
