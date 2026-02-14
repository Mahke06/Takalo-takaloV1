<?php
require_once __DIR__.'/../models/Echange.php';
require_once __DIR__.'/../models/Objet.php';
require_once __DIR__.'/../models/Historique.php';

class EchangeController {
    
    private function checkAuth(){
        if(!isset($_SESSION['user'])){
            Flight::redirect('/login');
            exit;
        }
    }
    
    public function proposer($objet_id){
        $this->checkAuth();
        $objet = Objet::findWithDetails($objet_id);
        
        if(!$objet || $objet['user_id'] == $_SESSION['user']['id']){
            $_SESSION['error'] = "Objet non disponible";
            Flight::redirect('/liste-objets');
            return;
        }
        
        $mesObjets = Objet::byUserWithDetails($_SESSION['user']['id']);
        
        if(empty($mesObjets)){
            $_SESSION['error'] = "Vous devez avoir au moins un objet pour proposer un échange";
            Flight::redirect('/add-objet');
            return;
        }
        
        ob_start();
        include __DIR__.'/../views/echange/proposer.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function proposerPost(){
        $this->checkAuth();
        
        $objet_propose = $_POST['objet_propose'] ?? 0;
        $objet_demande = $_POST['objet_demande'] ?? 0;
        
        if(empty($objet_propose) || empty($objet_demande)){
            $_SESSION['error'] = "Veuillez sélectionner les objets";
            Flight::redirect('/liste-objets');
            return;
        }
        
        $monObjet = Objet::find($objet_propose);
        if(!$monObjet || $monObjet['user_id'] != $_SESSION['user']['id']){
            $_SESSION['error'] = "Objet invalide";
            Flight::redirect('/liste-objets');
            return;
        }
        
        $objetDemande = Objet::find($objet_demande);
        if(!$objetDemande || $objetDemande['user_id'] == $_SESSION['user']['id']){
            $_SESSION['error'] = "Objet demandé invalide";
            Flight::redirect('/liste-objets');
            return;
        }
        
        if(Echange::propositionExists($objet_propose, $objet_demande)){
            $_SESSION['error'] = "Une proposition existe déjà pour cet échange";
            Flight::redirect('/mes-echanges');
            return;
        }
        
        Echange::proposer($objet_propose, $objet_demande, $_SESSION['user']['id']);
        $_SESSION['success'] = "Proposition d'échange envoyée";
        Flight::redirect('/mes-echanges');
    }
    
    public function mesEchanges(){
        $this->checkAuth();
        $echangesEnvoyes = Echange::envoyes($_SESSION['user']['id']);
        $echangesRecus = Echange::recus($_SESSION['user']['id']);
        
        ob_start();
        include __DIR__.'/../views/echange/mes.php';
        $content = ob_get_clean();
        include __DIR__.'/../views/layout.php';
    }
    
    public function accepter($id){
        $this->checkAuth();
        $echange = Echange::find($id);
        
        if(!$echange){
            $_SESSION['error'] = "Échange non trouvé";
            Flight::redirect('/mes-echanges');
            return;
        }
        
        $objetDemande = Objet::find($echange['objet_demande_id']);
        if($objetDemande['user_id'] != $_SESSION['user']['id']){
            $_SESSION['error'] = "Vous n'êtes pas autorisé à accepter cet échange";
            Flight::redirect('/mes-echanges');
            return;
        }
        
        if($echange['statut'] != 'en_attente'){
            $_SESSION['error'] = "Cet échange a déjà été traité";
            Flight::redirect('/mes-echanges');
            return;
        }
        
        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        
        try {
            Echange::accepter($id);
            
            $objetPropose = Objet::find($echange['objet_propose_id']);
            $objetDemande = Objet::find($echange['objet_demande_id']);
            
            Historique::add(
                $echange['objet_propose_id'], 
                $objetPropose['user_id'], 
                $objetDemande['user_id']
            );
            Historique::add(
                $echange['objet_demande_id'], 
                $objetDemande['user_id'], 
                $objetPropose['user_id']
            );
            
            Objet::changeOwner($echange['objet_propose_id'], $objetDemande['user_id']);
            Objet::changeOwner($echange['objet_demande_id'], $objetPropose['user_id']);
            
            $pdo->commit();
            $_SESSION['success'] = "Échange accepté avec succès";
        } catch (Exception $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Erreur lors de l'échange";
        }
        
        Flight::redirect('/mes-echanges');
    }
    
    public function refuser($id){
        $this->checkAuth();
        $echange = Echange::find($id);
        
        if(!$echange){
            $_SESSION['error'] = "Échange non trouvé";
            Flight::redirect('/mes-echanges');
            return;
        }
        
        $objetDemande = Objet::find($echange['objet_demande_id']);
        if($objetDemande['user_id'] != $_SESSION['user']['id']){
            $_SESSION['error'] = "Vous n'êtes pas autorisé à refuser cet échange";
            Flight::redirect('/mes-echanges');
            return;
        }
        
        Echange::refuser($id);
        $_SESSION['success'] = "Échange refusé";
        Flight::redirect('/mes-echanges');
    }
}