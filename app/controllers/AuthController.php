<?php
require_once __DIR__.'/../models/User.php';

class AuthController {
    public function login(){
        include __DIR__.'/../views/login.php';
    }

    public function register(){
        include __DIR__.'/../views/register.php';
    }
}
