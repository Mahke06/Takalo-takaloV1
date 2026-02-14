<?php
session_save_path(__DIR__ . '/../../tmp');
if(!is_dir(__DIR__ . '/../../tmp')){
    mkdir(__DIR__ . '/../../tmp', 0777, true);
}
session_start();

require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/ObjetController.php';
require_once __DIR__ . '/../controllers/EchangeController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

Flight::route('/', function () {
    if(isset($_SESSION['user'])){
        Flight::redirect('/dashboard');
    } else {
        Flight::redirect('/login');
    }
});

Flight::route('GET /login', function () {
    (new AuthController())->login();
});

Flight::route('POST /login', function () {
    (new AuthController())->loginPost();
});

Flight::route('GET /register', function () {
    (new AuthController())->register();
});

Flight::route('POST /register', function () {
    (new AuthController())->registerPost();
});

Flight::route('/logout', function () {
    session_destroy();
    Flight::redirect('/login');
    exit;
});

Flight::route('/dashboard', function () {
    (new UserController())->dashboard();
});

Flight::route('GET /add-objet', function () {
    (new ObjetController())->add();
});

Flight::route('POST /add-objet', function () {
    (new ObjetController())->addPost();
});

Flight::route('/mes-objets', function () {
    (new ObjetController())->mesObjets();
});

Flight::route('GET /edit-objet/@id', function ($id) {
    (new ObjetController())->edit($id);
});

Flight::route('POST /edit-objet/@id', function ($id) {
    (new ObjetController())->editPost($id);
});

Flight::route('/delete-objet/@id', function ($id) {
    (new ObjetController())->delete($id);
});

Flight::route('GET /liste-objets', function () {
    (new ObjetController())->listeAutres();
});

Flight::route('/detail-objet/@id', function ($id) {
    (new ObjetController())->detail($id);
});

Flight::route('/historique-objet/@id', function ($id) {
    (new ObjetController())->historique($id);
});

Flight::route('GET /proposer-echange/@objet_id', function ($objet_id) {
    (new EchangeController())->proposer($objet_id);
});

Flight::route('POST /proposer-echange', function () {
    (new EchangeController())->proposerPost();
});

Flight::route('/mes-echanges', function () {
    (new EchangeController())->mesEchanges();
});

Flight::route('/accepter-echange/@id', function ($id) {
    (new EchangeController())->accepter($id);
});

Flight::route('/refuser-echange/@id', function ($id) {
    (new EchangeController())->refuser($id);
});

Flight::route('/admin', function () {
    (new AdminController())->dashboard();
});

Flight::route('GET /admin/categories', function () {
    (new AdminController())->categories();
});

Flight::route('POST /admin/add-category', function () {
    (new AdminController())->addCategory();
});

Flight::route('/admin/delete-category/@id', function ($id) {
    (new AdminController())->deleteCategory($id);
});

Flight::start();