<?php

require_once __DIR__ . '/../models/Echange.php';
require_once __DIR__ . '/../models/Objet.php';

class EchangeController
{

    /* =========================
       Proposer un échange
    ========================= */
    public function proposer()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $objet_demande = $_POST['objet_demande'];
            $objet_offert  = $_POST['objet_offert'];
            $user_id       = $_SESSION['user']['id'];

            $echange = new Echange();
            $echange->proposer($user_id, $objet_demande, $objet_offert);

            header("Location: index.php?action=mesEchanges");
            exit();
        }

        // afficher page proposer
        $objetModel = new Objet();
        $mesObjets = $objetModel->getByUser($_SESSION['user']['id']);

        include __DIR__ . '/../views/echange/proposer.php';
    }


    /* =========================
       Voir mes échanges
    ========================= */
    public function mesEchanges()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }

        $echange = new Echange();
        $echanges = $echange->getByUser($_SESSION['user']['id']);

        include __DIR__ . '/../views/echange/mesEchanges.php';
    }


    /* =========================
       Accepter un échange
    ========================= */
    public function accepter()
    {
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=mesEchanges");
            exit();
        }

        $echange = new Echange();
        $echange->updateStatus($_GET['id'], 'accepte');

        header("Location: index.php?action=mesEchanges");
        exit();
    }


    /* =========================
       Refuser un échange
    ========================= */
    public function refuser()
    {
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=mesEchanges");
            exit();
        }

        $echange = new Echange();
        $echange->updateStatus($_GET['id'], 'refuse');

        header("Location: index.php?action=mesEchanges");
        exit();
    }

}
