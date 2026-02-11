<?php
require_once 'controllers/AuthController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/ObjetController.php';

$action = $_GET['action'] ?? 'login';

switch($action){
    case 'login': (new AuthController())->login(); break;
    case 'register': (new AuthController())->register(); break;
    case 'dashboard': (new UserController())->dashboard(); break;
    case 'addObjet': (new ObjetController())->add(); break;
}
