<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Invendu90Jrs;
use Core\Database\Concurrent;
use Core\Database\Logs;
use Core\Database\RetoursFournisseur90Jrs;
use Core\Database\Commercialisation90Jrs;
use Core\Database\Veille90Jrs;
use Core\Database\AvariesRequetes;
use Core\Database\User;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class AvariesRequetesController extends AppController{

    public function index(){
			
		// la condition pour la page erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			$montantVentes = 1;
			$montantVentesAll = 1;
			$objectifAgences = 1;
			
			$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
		}else{
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
				
				$stmtAgenceUser = Agence::searchById($user['agence']);
				$agenceUser = array();
				while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
					$agenceUser = array(
						"id" => $result3['idAgence'],
						"designation" => $result3['designation'],
						"nomMag" => $result3['nomMag'],
					);
				}
			
			// var_dump($agenceUser['nomMag']);
			// die();
			
			$stmtArticles = AvariesRequetes::searchArticle($agenceUser['nomMag']);
			$articles = array();
			$pers1 = array();
			$prix = 0;
			
			// var_dump($stmtArticles);
			// die();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
					
				$pers1 =  array("CODE"=>$result4['CODE'],
						"CODE_SAGE"=>$result4['CODE_SAGE'],
						"DESIGNATION"=>$result4['DESIGNATION'],
						"FAMILLE"=>$result4['FAMILLE'],
						"QTE"=>$result4['QTE'],
						"STATUT"=>$result4['STATUT'],
						"SITE"=>$result4['SITE'],
				); 
				
				$articles[] = $pers1;
			}
		
			$montantVentes = 0;
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
				$montantVentes = $montantVentes + $result['MONTANT_TTC'];
			}
			
			// bout de code pour l'objectif d'atteinte globale
				// le montantVentes toutes ventes
				$stmtVentesAll = RequeteVentes::SelectAllAgence();
				$montantVentesAll = 0;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVentesAll, SQLSRV_FETCH_ASSOC)) {
					$montantVentesAll = $montantVentesAll + $result['MONTANT_TTC'];
				}
				
				// les objectifs ventes
				$stmtVentesAll = Agence::searchByAgence();
				$objectifAgences = 0;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVentesAll, SQLSRV_FETCH_ASSOC)) {
					$objectifAgences = $objectifAgences + $result['objectif'];
				}

			$this->render('AvariesRequetes.index',compact('articles','montantVentes','montantVentesAll','objectifAgences'));

		}
    }

}

?>