<?php
require_once __DIR__.'/../models/Objet.php';
require_once __DIR__.'/../models/Categorie.php';
require_once __DIR__.'/../models/Photo.php';
require_once __DIR__.'/../models/Historique.php';
require_once __DIR__.'/../models/User.php';

class ObjetController {
    
    private function checkAuth(){
        if(!isset($_SESSION['user'])){
            Flight::redirect('/login');
            exit;
        }
    }
    
    public function add(){
        $this->checkAuth();
        $categories = Categorie::all();
        ob_start();
        include __DIR__.'/../views/objet/add.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function addPost(){
        $this->checkAuth();
        
        if(isset($_SESSION['last_objet_add']) && (time() - $_SESSION['last_objet_add']) < 3){
            $_SESSION['error'] = "Veuillez patienter avant d'ajouter un autre objet";
            Flight::redirect('/mes-objets');
            return;
        }

        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $prix = $_POST['prix'] ?? 0;
        $categorie = $_POST['categorie'] ?? 0;
        
        if(empty($titre) || empty($description)){
            $_SESSION['error'] = "Titre et description requis";
            Flight::redirect('/add-objet');
            return;
        }
        
        $objet_id = Objet::create(
            $_SESSION['user']['id'],
            $categorie,
            $titre,
            $description,
            $prix
        );
        
        if(isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])){
            $upload_dir = __DIR__ . '/../../public/uploads/';
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0777, true);
            }
            
            foreach($_FILES['photos']['tmp_name'] as $key => $tmp_name){
                if(!empty($tmp_name)){
                    $filename = time() . '_' . uniqid() . '_' . basename($_FILES['photos']['name'][$key]);
                    // $filename = time() . '_' . $key . '_' . basename($_FILES['photos']['name'][$key]);
                    $filepath = $upload_dir . $filename;
                    
                    if(move_uploaded_file($tmp_name, $filepath)){
                        Photo::add($objet_id, $filename);
                    }
                }
            }
        }

        // AJOUTER À LA FIN (juste avant le redirect final)
        $_SESSION['last_objet_add'] = time();
        
        $_SESSION['success'] = "Objet ajouté avec succès";
        Flight::redirect('/mes-objets');
    }
    
    public function mesObjets(){
        $this->checkAuth();
        $objets = Objet::byUserWithDetails($_SESSION['user']['id']);
        ob_start();
        include __DIR__.'/../views/objet/mes.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function edit($id){
        $this->checkAuth();
        $objet = Objet::find($id);
        
        if(!$objet || $objet['user_id'] != $_SESSION['user']['id']){
            $_SESSION['error'] = "Objet non trouvé";
            Flight::redirect('/mes-objets');
            return;
        }
        
        $categories = Categorie::all();
        $photos = Photo::getByObjet($id);
        ob_start();
        include __DIR__.'/../views/objet/edit.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function editPost($id){
        $this->checkAuth();
        $objet = Objet::find($id);
        
        if(!$objet || $objet['user_id'] != $_SESSION['user']['id']){
            $_SESSION['error'] = "Objet non trouvé";
            Flight::redirect('/mes-objets');
            return;
        }
        
        Objet::update(
            $id,
            $_POST['categorie'],
            $_POST['titre'],
            $_POST['description'],
            $_POST['prix']
        );
        
        if(isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])){
            $upload_dir = __DIR__ . '/../../public/uploads/';
            
            foreach($_FILES['photos']['tmp_name'] as $key => $tmp_name){
                if(!empty($tmp_name)){
                    $filename = time() . '_' . $key . '_' . basename($_FILES['photos']['name'][$key]);
                    $filepath = $upload_dir . $filename;
                    
                    if(move_uploaded_file($tmp_name, $filepath)){
                        Photo::add($id, $filename);
                    }
                }
            }
        }
        
        $_SESSION['success'] = "Objet modifié avec succès";
        Flight::redirect('/mes-objets');
    }
    
    public function delete($id){
        $this->checkAuth();
        $objet = Objet::find($id);
        
        if(!$objet || $objet['user_id'] != $_SESSION['user']['id']){
            $_SESSION['error'] = "Objet non trouvé";
            Flight::redirect('/mes-objets');
            return;
        }
        
        $photos = Photo::getByObjet($id);
        foreach($photos as $photo){
            $file = __DIR__ . '/../../public/uploads/' . $photo['fichier'];
            if(file_exists($file)){
                unlink($file);
            }
        }
        
        Objet::delete($id);
        $_SESSION['success'] = "Objet supprimé avec succès";
        Flight::redirect('/mes-objets');
    }
    
    public function listeAutres(){
        $this->checkAuth();
        
        $search = $_GET['search'] ?? '';
        $categorie = $_GET['categorie'] ?? '';
        
        $objets = Objet::searchOthers($_SESSION['user']['id'], $search, $categorie);
        $categories = Categorie::all();
        
        ob_start();
        include __DIR__.'/../views/objet/liste.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function detail($id){
        $this->checkAuth();
        $objet = Objet::findWithDetails($id);
        
        if(!$objet){
            $_SESSION['error'] = "Objet non trouvé";
            Flight::redirect('/liste-objets');
            return;
        }
        
        $photos = Photo::getByObjet($id);
        $mesObjets = Objet::byUser($_SESSION['user']['id']);
        
        ob_start();
        include __DIR__.'/../views/objet/detail.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function historique($id){
        $objet = Objet::findWithDetails($id);
        
        if(!$objet){
            $_SESSION['error'] = "Objet non trouvé";
            Flight::redirect('/liste-objets');
            return;
        }
        
        $historique = Historique::get($id);
        $photos = Photo::getByObjet($id);
        
        ob_start();
        include __DIR__.'/../views/objet/historique.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
}