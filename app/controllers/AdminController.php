<?php
require_once __DIR__.'/../models/User.php';
require_once __DIR__.'/../models/Echange.php';
require_once __DIR__.'/../models/Categorie.php';

class AdminController {
    
    private function checkAdmin(){
        if(!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']){
            $_SESSION['error'] = "Accès non autorisé";
            Flight::redirect('/dashboard');
            exit;
        }
    }
    
    public function dashboard(){
        $this->checkAdmin();
        
        $totalUsers = User::count();
        $totalEchanges = Echange::count();
        $categoriesCount = Categorie::count();
        $recentUsers = User::getRecent(5);
        $recentEchanges = Echange::getRecent(5);
        
        ob_start();
        include __DIR__.'/../views/admin/dashboard.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function categories(){
        $this->checkAdmin();
        $categories = Categorie::all();
        
        ob_start();
        include __DIR__.'/../views/admin/categories.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function addCategory(){
    $this->checkAdmin();
    
    // AJOUTER AU DÉBUT
    if(isset($_SESSION['last_category_add']) && (time() - $_SESSION['last_category_add']) < 3){
        $_SESSION['error'] = "Veuillez patienter avant d'ajouter une autre catégorie";
        Flight::redirect('/admin/categories');
        return;
    }
    
    $nom = $_POST['nom'] ?? '';
    
    if(empty($nom)){
        $_SESSION['error'] = "Le nom de la catégorie est requis";
        Flight::redirect('/admin/categories');
        return;
    }
    
    Categorie::create($nom);
    
    // AJOUTER AVANT LE REDIRECT
    $_SESSION['last_category_add'] = time();
    
    $_SESSION['success'] = "Catégorie ajoutée avec succès";
    Flight::redirect('/admin/categories');
}
    
    public function editCategory($id){
        $this->checkAdmin();
        
        $nom = $_POST['nom'] ?? '';
        
        if(empty($nom)){
            $_SESSION['error'] = "Le nom de la catégorie est requis";
            Flight::redirect('/admin/categories');
            return;
        }
        
        Categorie::update($id, $nom);
        $_SESSION['success'] = "Catégorie modifiée avec succès";
        Flight::redirect('/admin/categories');
    }
    
    public function deleteCategory($id){
        $this->checkAdmin();
        
        if(Categorie::hasObjects($id)){
            $_SESSION['error'] = "Impossible de supprimer une catégorie contenant des objets";
            Flight::redirect('/admin/categories');
            return;
        }
        
        Categorie::delete($id);
        $_SESSION['success'] = "Catégorie supprimée avec succès";
        Flight::redirect('/admin/categories');
    }
    
    public function users(){
        $this->checkAdmin();
        $users = User::all();
        
        ob_start();
        include __DIR__.'/../views/admin/users.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function echanges(){
        $this->checkAdmin();
        $echanges = Echange::allWithDetails();
        
        ob_start();
        include __DIR__.'/../views/admin/echanges.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
}