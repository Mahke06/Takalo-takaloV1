<?php
require_once __DIR__.'/../models/User.php';
require_once __DIR__.'/../models/Echange.php';

class AdminController {

    public function dashboard(){
        $users = User::count();
        $echanges = Echange::count();
        include __DIR__.'/../views/admin/dashboard.php';
    }
}
