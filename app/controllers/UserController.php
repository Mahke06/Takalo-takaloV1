<?php
class UserController {

    public function dashboard(){
        if(!isset($_SESSION['user'])){
            Flight::redirect('/login');
            return;
        }
        ob_start();
        include __DIR__.'/../views/user/dashboard.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php'; 
    }
}
