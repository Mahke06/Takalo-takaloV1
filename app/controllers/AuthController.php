<?php
require_once __DIR__.'/../models/User.php';

class AuthController {
    
    public function login(){
        if(isset($_SESSION['user'])){
            Flight::redirect('/dashboard');
            return;
        }
        ob_start();
        include __DIR__.'/../views/login.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function loginPost(){
        $email = strtolower(trim($_POST['email'] ?? '')); 
        //$email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if(empty($email) || empty($password)){
            $_SESSION['error'] = "Tous les champs sont requis";
            Flight::redirect('/login');
            return;
        }
        
        $user = User::login($email, $password);
        if($user){
            $_SESSION['user'] = $user;
            $_SESSION['success'] = "Connexion réussie";
            Flight::redirect('/dashboard');
            return;
        }
        
        $_SESSION['error'] = "Email ou mot de passe incorrect";
        Flight::redirect('/login');
    }
    
    public function register(){
        if(isset($_SESSION['user'])){
            Flight::redirect('/dashboard');
            return;
        }
        ob_start();
        include __DIR__.'/../views/register.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function registerPost(){
        $nom = $_POST['nom'] ?? '';
        $email = strtolower(trim($_POST['email'] ?? ''));  
        // $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        if(empty($nom) || empty($email) || empty($password)){
            $_SESSION['error'] = "Tous les champs sont requis";
            Flight::redirect('/register');
            return;
        }
        
        if($password !== $confirm){
            $_SESSION['error'] = "Les mots de passe ne correspondent pas";
            Flight::redirect('/register');
            return;
        }
        
        if(User::emailExists($email)){
            $_SESSION['error'] = "Cet email est déjà utilisé";
            Flight::redirect('/register');
            return;
        }
        
        User::create($nom, $email, $password);
        $_SESSION['success'] = "Inscription réussie, vous pouvez vous connecter";
        Flight::redirect('/login');
    }
}