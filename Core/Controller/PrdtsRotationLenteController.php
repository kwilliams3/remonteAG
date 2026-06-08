<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

use Core\Database\PrdtsRotationLente;
use Core\Database\AgencePredilection;
use Core\Database\NbrePrdtRotationLent;
use Core\Database\SatisfactionRotation;
use Core\Database\TypeRotation;
use Core\Database\ProposVeilles;
use Core\Database\StockZero;
use Core\Database\PrdtsAccordFact;
use Core\Database\Articles;
use Core\Database\User;
use Core\Database\Agence;
use Core\Database\RequeteVentes3Mois;
use Core\Database\Concurrent;
use Core\Database\ReponsesVeilles2080;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class PrdtsRotationLenteController extends AppController{
	
    public function index(){

		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtPrdtsRotationLente = PrdtsRotationLente::all();
		$PrdtsRotationLentes = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLente, SQLSRV_FETCH_ASSOC)) {
			
			/* $privileges = 'Agence,Controleur';
			  if(in_array($user['privilege'] ,explode(',',$privileges))) {
				  
				  if($result['idAgence'] == $user['agence'] && $result['idUser'] == $user['idUser']){
					  
					  $stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
						$prdtLent = '1990-01-01';
						
						if(strcmp($result['actionsMenes'],'Accord') == 0){
							
							$stmtPrdtLent = PrdtsAccordFact::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								
								if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
							}
							
						}elseif(strcmp($result['actionsMenes'],'Veille') == 0){
							
							$stmtPrdtLent = ProposVeilles::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								 
								 if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								 
							}
							
						}elseif(strcmp($result['actionsMenes'],'MiseStockZero') == 0){
							
							$stmtPrdtLent = StockZero::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								 
								 if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
							}
						}
			  
					   $pers = array(
							"id" => $result['idPrdtsRotationLente'],
							"codeArticle" => $result['codeArticle'],
							"designation" => $result['designation'],
							"qtiteStock" => $result['qtiteStock'],
							"prixGros" => $result['prixGros'],
							"famille" => $result['famille'],
							"montantTotal" => $result['montantTotal'],
							"observations" => $result['observations'],
							"dateEntree" => $result['dateEntree'],
							"statut" => $result['statut'],
							"agence" => $agence['designation'],
							"actionsMenes" => $result['actionsMenes'],
							"dateValidation" => $prdtLent,
						);
						
						$PrdtsRotationLentes[] = $pers; 
					
				   }
				  
			  }else{ */
			  
					$stmtAgence = Agence::searchById($result['idAgence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
						$prdtLent = '';
						
						if(strcmp($result['actionsMenes'],'Accord') == 0){
							
							$stmtPrdtLent = PrdtsAccordFact::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								
								if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
							}
							
						}elseif(strcmp($result['actionsMenes'],'Veille') == 0){
							
							$stmtPrdtLent = ProposVeilles::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								
								if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								
							}
							
						}elseif(strcmp($result['actionsMenes'],'MiseStockZero') == 0){
							
							$stmtPrdtLent = StockZero::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								 
								 if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								 
							}
						}elseif(strcmp($result['actionsMenes'],'Transfert') == 0){
							
							$stmtPrdtLent = AgencePredilection::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								 
								 if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								 
							}
						}elseif(strcmp($result['actionsMenes'],'Prospection') == 0){
							 
							$prdtLent = date('d-m-Y',date_timestamp_get($result['dateAction']));
								 
							
						}elseif(strcmp($result['actionsMenes'],'Mise en pack') == 0){
							 
							$prdtLent = date('d-m-Y',date_timestamp_get($result['dateAction']));
								 
							
						}elseif(strcmp($result['actionsMenes'],'Marchandising produits') == 0){
							 
							$prdtLent = date('d-m-Y',date_timestamp_get($result['dateAction']));
								 
							
						}
						
					$stmtUser = User::searchById($result['idUser']);
					$userTest = array();
					while ($resultUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
						$userTest = array("idUser"=>$resultUser['idUser'],
							"login"=>$resultUser['login'],
							"agence"=>$resultUser['agence'],
						);
					}
					
					// var_dump('Test 01');
					// var_dump($userTest);
					// var_dump($result['idUser']);
					// var_dump($result['idPrdtsRotationLente']);
					// var_dump('Test 02');
					
					if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
						 $pers = array(
							"id" => $result['idPrdtsRotationLente'],
							"codeArticle" => $result['codeArticle'],
							"designation" => $result['designation'],
							"qtiteStock" => $result['qtiteStock'],
							"prixGros" => $result['prixGros'],
							"famille" => $result['famille'],
							"montantTotal" => $result['montantTotal'],
							"observations" => $result['observations'],
							"dateEntree" => $result['dateEntree'],
							"statut" => $result['statut'],
							"actionsMenes" => $result['actionsMenes'],
							"agence" => $agence['designation'],
							"login" => $userTest['login'],
							"dateValidation" => $prdtLent,
						);
						
						$PrdtsRotationLentes[] = $pers; 
					
					}
				
				// var_dump($userTest['login']);
				// var_dump($result['idPrdtsRotationLente']);
				
			  // }
		}
		
		
		  // die();
		 
		 
		 // la liste des type d'articles
		$stmtTypeRotation = TypeRotation::all();
			$typesRotations = array();
			$listeType = '';
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtTypeRotation, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idTypeRotation'],
					"designation" => $result['designation'],
				);
				
				$listeType = $listeType.$result['idTypeRotation'].','.$result['designation'].'_';
				
				$typesRotations[] = $pers;
			}
		
	      $this->render('prdtsRotationLente.index',compact('PrdtsRotationLentes','typesRotations','listeType'));
		  
		}
		
		public function archives(){

		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtPrdtsRotationLente = PrdtsRotationLente::all();
		$PrdtsRotationLentes = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLente, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['idAgence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
						$prdtLent = '';
						
						if(strcmp($result['actionsMenes'],'Accord') == 0){
							
							$stmtPrdtLent = PrdtsAccordFact::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								
								if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
							}
							
						}elseif(strcmp($result['actionsMenes'],'Veille') == 0){
							
							$stmtPrdtLent = ProposVeilles::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								
								if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								
							}
							
						}elseif(strcmp($result['actionsMenes'],'MiseStockZero') == 0){
							
							$stmtPrdtLent = StockZero::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								 
								 if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								 
							}
						}elseif(strcmp($result['actionsMenes'],'Transfert') == 0){
							
							$stmtPrdtLent = AgencePredilection::SearchPrdtLent($result['idPrdtsRotationLente']);
							
							while ($result2= sqlsrv_fetch_array($stmtPrdtLent, SQLSRV_FETCH_ASSOC)) {
								 
								 if($result2['dateEntree'] <> NULL){
									
									$prdtLent = date('d-m-Y',date_timestamp_get($result2['dateEntree']));
								 
								}
								 
							}
						}elseif(strcmp($result['actionsMenes'],'Prospection') == 0){
							 
							$prdtLent = date('d-m-Y',date_timestamp_get($result['dateAction']));
								 
							
						}elseif(strcmp($result['actionsMenes'],'Mise en pack') == 0){
							 
							$prdtLent = date('d-m-Y',date_timestamp_get($result['dateAction']));
								 
							
						}elseif(strcmp($result['actionsMenes'],'Marchandising produits') == 0){
							 
							$prdtLent = date('d-m-Y',date_timestamp_get($result['dateAction']));
								 
							
						}
						
					$stmtUser = User::searchById($result['idUser']);
					$userTest = array();
					while ($resultUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
						$userTest = array("idUser"=>$resultUser['idUser'],
							"login"=>$resultUser['login'],
							"agence"=>$resultUser['agence'],
						);
					}
					
					// var_dump('Test 01');
					// var_dump($userTest);
					// var_dump($result['idUser']);
					// var_dump($result['idPrdtsRotationLente']);
					// var_dump('Test 02');
					
					if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule   ', $result['statut']) == 0 || strcmp('Archive   ', $result['statut']) == 0 ){
					
						 $pers = array(
							"id" => $result['idPrdtsRotationLente'],
							"codeArticle" => $result['codeArticle'],
							"designation" => $result['designation'],
							"qtiteStock" => $result['qtiteStock'],
							"prixGros" => $result['prixGros'],
							"famille" => $result['famille'],
							"montantTotal" => $result['montantTotal'],
							"observations" => $result['observations'],
							"dateEntree" => $result['dateEntree'],
							"statut" => $result['statut'],
							"actionsMenes" => $result['actionsMenes'],
							"agence" => $agence['designation'],
							"login" => $userTest['login'],
							"dateValidation" => $prdtLent,
						);
						
						$PrdtsRotationLentes[] = $pers; 
					
					}
				
				// var_dump($userTest['login']);
				// var_dump($result['idPrdtsRotationLente']);
				
			  // }
		}
		
		
		  // die();
		 
		 
		 // la liste des type d'articles
		$stmtTypeRotation = TypeRotation::all();
			$typesRotations = array();
			$listeType = '';
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtTypeRotation, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idTypeRotation'],
					"designation" => $result['designation'],
				);
				
				$listeType = $listeType.$result['idTypeRotation'].','.$result['designation'].'_';
				
				$typesRotations[] = $pers;
			}
		
	      $this->render('prdtsRotationLente.archives',compact('PrdtsRotationLentes'));
		  
		}
		
		public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articlePrdtLente'])){
			
				$articlePrdtLente = $_POST['articlePrdtLente'];
				
				// enregistre les ruptures des articles 
				if(!empty($articlePrdtLente)){
					
					if (strcmp($articlePrdtLente,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articlePrdtLente);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								// var_dump($result);
								// die();
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
										"PRIXGROS"=>$result['PRIXGROS'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE']."_".$result['PRIXGROS'];
							}
							
							 // var_dump($articleExists);
							 // die();
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
										
										$stmtAgence = Agence::searchById($user['agence']);
										$agence = array();
										while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
											$agence = array(
												"id" => $result2['idAgence'],
												"designation" => $result2['designation'],
												"objectif" => $result2['objectif'],
												"nomMag" => $result2['nomMag'],
											);
										}
															
									if (!empty($articleExists)){
										
										$stmtRequeteVentes3Mois = RequeteVentes3Mois::SelectByAgenceCde($articleExists['CODE'],$agence['nomMag']);
		
										$QteArt = 0;
										while ($result3 = sqlsrv_fetch_array($stmtRequeteVentes3Mois, SQLSRV_FETCH_ASSOC)) {
											
											$QteArt = $QteArt + $result3['QTE'];
											
										}
										
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "QteArt" => $QteArt);
												
										
									}else{
										
										$message = 'L\'article n\'est pas disponible';
										$result = array("statuts" => 1, "mes" => $message);
										
									}
									
						}else{
							
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 2,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
		
		
		public function MiseJourArticles() {
			
			header('content-type: application/json');
			$result = [];
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			/*  'codePrdtLente='+codePrdtLente+'&designationPrdtLente='+designationPrdtLente+'&famillePrdtLente='+famillePrdtLente
			   +'&prixGrosPrdtLente='+prixGrosPrdtLente+'&qtitePrdtLente='+qtitePrdtLente+'&mntTotalPrdtLente='+mntTotalPrdtLente
			   +'&observationPrdtLent='+observationPrdtLent,  */ 
			
			if(isset($_POST['codePrdtLente']) && !empty($_POST['codePrdtLente']) 
				&& isset($_POST['designationPrdtLente']) && !empty($_POST['designationPrdtLente']) 
				&& isset($_POST['famillePrdtLente']) && !empty($_POST['famillePrdtLente']) 
				&& isset($_POST['prixGrosPrdtLente']) && !empty($_POST['prixGrosPrdtLente']) 
				&& isset($_POST['qtitePrdtLente']) && !empty($_POST['qtitePrdtLente']) 
				&& isset($_POST['mntTotalPrdtLente']) && !empty($_POST['mntTotalPrdtLente']) 
				&& isset($_POST['observationPrdtLent']) && !empty($_POST['observationPrdtLent'])
				&& isset($_POST['typeEnqueteRot']) && !empty($_POST['typeEnqueteRot'])
				&& isset($_POST['observationType']) && !empty($_POST['observationType'])){
				
				
					$codePrdtLente = $_POST['codePrdtLente'];
					$designationPrdtLente = $_POST['designationPrdtLente'];
					$famillePrdtLente = $_POST['famillePrdtLente'];
					$prixGrosPrdtLente = (int)$_POST['prixGrosPrdtLente'];
					$qtitePrdtLente = (int)$_POST['qtitePrdtLente'];
					$mntTotalPrdtLente = (int)$_POST['mntTotalPrdtLente'];
					$observationPrdtLent = $_POST['observationPrdtLent'];
					$typeEnqueteRot = explode("_",$_POST['typeEnqueteRot']);
					$observationType = $_POST['observationType'];
					
					// $pieces = explode(" ", $pizza);
					$date = date('d-m-Y');
					$today = date("Y-m-d");
							
					$stmt = PrdtsRotationLente::oldArticle($codePrdtLente,$today,$user['agence']);
					
					$oldArticle = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						
						$oldArticle =  array("idPrdtsRotationLente"=>$result['idPrdtsRotationLente'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"famille"=>$result['famille']
							);
					} 
					
					// le montant du plafond 2000000
					if($mntTotalPrdtLente >= 500000){
						
						
						if(empty($oldArticle)){
										//                     save($dateEntree,$codex3,$designation,$famille,$qtiteStock,$prixGros,$montantTotal,$observations,$idAgence,$idUser,$id = null)
							$addArticles = PrdtsRotationLente::save($today,$codePrdtLente,$designationPrdtLente,$famillePrdtLente,$qtitePrdtLente,$prixGrosPrdtLente,$mntTotalPrdtLente,$observationPrdtLent,$user['agence'],$user['idUser']);

							$stmtIdLast = PrdtsRotationLente::lastInsert();
							$idLast = array();
							while ($result = sqlsrv_fetch_array($stmtIdLast, SQLSRV_FETCH_ASSOC)) {
								$idLast = array("last" => $result['last']
								);
							}
							
						$addSatisfactionRotation = SatisfactionRotation::save($today,$observationType,$typeEnqueteRot[0],$idLast['last'],$user['idUser'],$user['agence']);

							if ($addArticles == TRUE) {
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1, "mes" => $message);
							}
							
						}else{
										//   				  save($dateEntree,$codex3,$designation,$famille,$qtiteStock,$prixGros,$montantTotal,$observations,$idAgence,$idUser,$id = null)
							$addArticles = PrdtsRotationLente::save($today,$codePrdtLente,$designationPrdtLente,$famillePrdtLente,$qtitePrdtLente,$prixGrosPrdtLente,$mntTotalPrdtLente,$observationPrdtLent,$user['agence'],$user['idUser'],$oldArticle['idPrdtsRotationLente']);
							
							$stmtIdLast = PrdtsRotationLente::lastInsert();
							$idLast = array();
							while ($result = sqlsrv_fetch_array($stmtIdLast, SQLSRV_FETCH_ASSOC)) {
								$idLast = array("last" => $result['last']
								);
							}
							
							$addSatisfactionRotation = SatisfactionRotation::save($today,$observationType,$typeEnqueteRot[0],$idLast['last'],$user['idUser'],$user['agence']);

							if ($addArticles == TRUE) {
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1, "mes" => $message);
							}
							
						}
						
					}else{
						
						 $message = "Le montant total du produit doit etre superieur ou egale a 2 Million PHP";
				         $result = array("statuts" => 1, "mes" => $message);
						
					}
				
		    }else{
					 
				 $message = "Veuillez renseigner tout les champs !!!!! ";
				 $result = array("statuts" => 1, "mes" => $message);
			  
			  }
			
			echo json_encode($result);
		}
		
		
		public function ActionsMenesPrdts() {
			
			header('content-type: application/json');
			$result = [];
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			/*  'codePrdtLente='+codePrdtLente+'&designationPrdtLente='+designationPrdtLente+'&famillePrdtLente='+famillePrdtLente
			   +'&prixGrosPrdtLente='+prixGrosPrdtLente+'&qtitePrdtLente='+qtitePrdtLente+'&mntTotalPrdtLente='+mntTotalPrdtLente
			   +'&observationPrdtLent='+observationPrdtLent,  */ 
			
			if(isset($_POST['id']) && !empty($_POST['id']) 
				&& isset($_POST['actionsMenes']) && !empty($_POST['actionsMenes'])){
				
					$id = $_POST['id'];
					$actionsMenes = $_POST['actionsMenes'];
					
					
					$stmtAgence = PrdtsRotationLente::searchById($id);
					$prdtRotLent = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						
						$stmt = User::searchById($result2['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($result2['idAgence']);
						$agence = array();
						while ($result3= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
						
						$prdtRotLent = array(
							"id" => $result2['idPrdtsRotationLente'],
							"codeArticle" => $result2['codeArticle'],
							"designation" => $result2['designation'],
							"qtiteStock" => $result2['qtiteStock'],
							"prixGros" => $result2['prixGros'],
							"famille" => $result2['famille'],
							"montantTotal" => $result2['montantTotal'],
							"observations" => $result2['observations'],
							"dateEntree" => $result2['dateEntree'],
							"user" => $user1['login'],
							"agence" => $agence['designation'],
							);
					}
					
					$date = date('d-m-Y');
					$today = date("Y-m-d");
					
					$year = substr($today, 0, -6);   
					$month = substr($today, -5, -3);   
					$day = substr($today, -2);   
				 
					// récupère la date du jour
					$date_string = mktime(0,0,0,$month,$day,$year);
				 
					// ajouter les jours
					$timestamp = $date_string + (14 * 86400);
					$nouvelle_date = date("Y-m-d", $timestamp); 
					
					if(!empty($prdtRotLent)){
						
						if (strcmp($actionsMenes,'Accord') == 0){
							
														// save($dateEntree,$dateDebut,$dateFin,$codeArticle,$designation,$famille,$agence,$statut,$idPrdtRotationLent,$idUser,$id = null)
							$addArticles = PrdtsAccordFact::save($today,$today,$nouvelle_date,$prdtRotLent['codeArticle'],$prdtRotLent['designation'],$prdtRotLent['famille'],$user['agence'],'En cours',$prdtRotLent['id'],$user['idUser']);
							
							$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
							
							if ($addArticles === true || $miseJourPrdt === true ) {
								
								$message = "L'Accord facturaction a bien été enregistré";
								$result = array("statuts" => 0, "mes" => $message);
								
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}	
						
						}elseif(strcmp($actionsMenes,'Veille') == 0){
							
							// 					      		  save($dateEntree,$codeArticle,$designation,$famille,$statut,$action,$dateDebut,$dateFin,$idPrdtRotationLent,$observation,$idUser)
							$addProposVeille = ProposVeilles::save($today,$prdtRotLent['codeArticle'],$prdtRotLent['designation'],$prdtRotLent['famille'],'En cours','Demande de Veille',$today,$nouvelle_date,$prdtRotLent['id'],'Demande de Veille',$user['idUser']);
							
							$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
							
							if ($addProposVeille === true || $miseJourPrdt === true ) {
								$message = "La demande de veille a bien été enregistré";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}		
							
						}elseif(strcmp($actionsMenes,'MiseStockZero') == 0){
							
								// save($dateEntree,$codeArticle,$designation,$famille,$observations,$idUser,$statut,$idPrdtRotationLent,$id = null)
							$addMiseStockZero = StockZero::save($today,$prdtRotLent['codeArticle'],$prdtRotLent['designation'],$prdtRotLent['famille'],'Mise en stock zero a partir de produit a rotation lente',$user['idUser'],'En Cours','Non',$prdtRotLent['id']);
								
							$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
								
								if ($addMiseStockZero === true) {
									$message = "L'article a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
							
						}elseif(strcmp($actionsMenes,'Transfert') == 0){
							
							/*  $privileges = 'Magasin';
								$privileges1 = 'Achat';
								if(in_array($user['privilege'] ,explode(',',$privileges))) {   */
								
							$AgencesDouala = 'MBOPPI,BEACH,NDOGPASSI,SODIKO,EMERAUDE,GRAND HANGAR,YASSA,SHOWROOM,PK11';
							$AgencesBaf = 'TAMDJA,DJELENG';
							$AgencesDoualaCentre = 'CORON,HM MOKOLO,PDV MOKOLO,NLONGKAK,MESSASSI';
							
							$excelReader = \PHPExcel_IOFactory::createReaderForFile('PrdtsRotationLente/POLITIQUEOUTLETS2024.xlsx');
							$excelObj = $excelReader->load('PrdtsRotationLente/POLITIQUEOUTLETS2024.xlsx');
							$worksheet = $excelObj->getActiveSheet();
							$lastRow = $worksheet->getHighestRow();
							
							$sousFamilleTete = (string)$worksheet->getCell('A1')->getValue();
							$familleTete = (string)$worksheet->getCell('B1')->getValue();
							$agenceOutletNatTete = (string)$worksheet->getCell('C1')->getValue();
							$agenceOutletLittoralTete = (string)$worksheet->getCell('D1')->getValue();
							$agenceOutletCentreTete = (string)$worksheet->getCell('E1')->getValue();
							$agenceOutletOuestTete = (string)$worksheet->getCell('F1')->getValue();
							
							$familleArt = explode(' ',$prdtRotLent['famille']);
							
							$nbreItem = 0;
							$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
								$nbreItem = $nbreItem + 1;
								
								$codeSage = (string)$worksheet->getCell('A'.$row)->getValue();
								$codex3 = (string)$worksheet->getCell('B'.$row)->getValue();
								$designation = (string)$worksheet->getCell('C'.$row)->getValue();
								$qtite = (string)$worksheet->getCell('D'.$row)->getValue();
							
								$sousFamille = (string)$worksheet->getCell('A'.$row)->getValue();
								$famille = (string)$worksheet->getCell('B'.$row)->getValue();
								$agenceOutletNat = (string)$worksheet->getCell('C'.$row)->getValue();
								$agenceOutletLittoral = (string)$worksheet->getCell('D'.$row)->getValue();
								$agenceOutletCentre = (string)$worksheet->getCell('E'.$row)->getValue();
								$agenceOutletOuest = (string)$worksheet->getCell('F'.$row)->getValue();
								
								 // var_dump('Famille :'.$familleArt[0]);
								 // var_dump('FamilleLigne :'.$famille);
								 // var_dump('Agence :'.$prdtRotLent['agence']);
								 // var_dump('AgenceDouala :'.$agenceOutletLittoral);
								 
								  //die();
								
						  	if(strcmp($familleArt[0], $famille) == 0){
								
								/*	var_dump('Famille :'.$familleArt[0]);
									var_dump('FamilleLigne :'.$famille);
									var_dump('Agence :'.$prdtRotLent['agence']);  */
									
								if(in_array($prdtRotLent['agence'] ,explode(',',$AgencesDouala))){
										
										// var_dump($prdtRotLent['agence']);
										// var_dump('Douala');
										// die();
										
										  // var_dump('Famille :'.$familleArt[0]);
										  // var_dump('Agence :'.$prdtRotLent['agence']);
										  // var_dump('AgenceDouala :'.$agenceOutletLittoral);
										  // die();
										
										//                                           save($dateEntree,$agence,$idPrdtsRotationLente,$id = null)
										$addAgencePredilection = AgencePredilection::save($today,$agenceOutletLittoral,$prdtRotLent['id']);
										
										$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
										
										if ($addAgencePredilection === true) {
											$message = "L'action a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
										
										
									}elseif(in_array($prdtRotLent['agence'] ,explode(',',$AgencesBaf))){
										
										// var_dump($prdtRotLent['agence']);
										// var_dump('Bafoussam');
										// die();
										
										  // var_dump('Famille :'.$familleArt[0]);
										  // var_dump('Agence :'.$prdtRotLent['agence']);
										  // var_dump('AgenceOuest :'.$agenceOutletOuest);
										  // die();
										
										//                                           save($dateEntree,$agence,$idPrdtsRotationLente,$id = null)
										$addAgencePredilection = AgencePredilection::save($today,$agenceOutletOuest,$prdtRotLent['id']);
										
										$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
										
										if ($addAgencePredilection === true) {
											$message = "L'action a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
										
									}elseif(in_array($prdtRotLent['agence'] ,explode(',',$AgencesDoualaCentre))){
										
										// var_dump($prdtRotLent['agence']);
										// var_dump('Yaounde');
										// die();
										
										  // var_dump('Famille :'.$familleArt[0]);
										  // var_dump('Agence :'.$prdtRotLent['agence']);
										  // var_dump('AgenceCentre :'.$agenceOutletCentre);
										  // die();
										
										//                                           save($dateEntree,$agence,$idPrdtsRotationLente,$id = null)
										$addAgencePredilection = AgencePredilection::save($today,$agenceOutletCentre,$prdtRotLent['id']);
										
										$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
										
										if ($addAgencePredilection === true) {
											$message = "L'action a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
										
									}else{
										
										// var_dump($prdtRotLent['agence']);
										// var_dump('Direction*');
										// die();
										
										  // var_dump('Famille :'.$familleArt[0]);
										  // var_dump('Agence :'.$prdtRotLent['agence']);
										  // var_dump('AgenceNat :'.$agenceOutletNat);
										  // die();
									
										//                      save($dateEntree,$agence,$idPrdtsRotationLente,$id = null)
										$addAgencePredilection = AgencePredilection::save($today,$agenceOutletNat,$prdtRotLent['id']);
										
										$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
										
										if ($addAgencePredilection === true) {
											$message = "L'action a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
									}  
									
								} else{
									
									$message = "Nous ne trouvons pas cette famille d'article dans la POLITIQUE OUTLETS 2024";
									$result = array("statuts" => 1, "mes" => $message);
								}  
							
							}
							
							// die();
							
						}elseif(strcmp($actionsMenes,'Marchandising produits') == 0){
							
						//	$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
						
							$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
										
								if ($miseJourPrdt === true) {
									$message = "L'action a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
							
						}elseif(strcmp($actionsMenes,'Prospection') == 0){
							
							// $miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$prdtRotLent['id']);
							
							$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
								
								if ($miseJourPrdt === true) {
									$message = "L'action a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
							
						}elseif(strcmp($actionsMenes,'Mise en pack') == 0){
							
						//  $miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$prdtRotLent['id']);
							
							$miseJourPrdt = PrdtsRotationLente::miseJourActions($actionsMenes,'En cours',$today,$prdtRotLent['id']);
								
								if ($miseJourPrdt === true) {
									$message = "L'action a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
							
						}elseif(strcmp($actionsMenes,'Campagne') == 0){
							
							$message = "Choix Faire une Campagne";
							$result = array("statuts" => 1, "mes" => $message);
							
						}else{
						
						 $message = "Veuillez renseigner tout les champs 18 ";
						 $result = array("statuts" => 1, "mes" => $message);
						
						}
						
					}else{
						
						 $message = "Veuillez renseigner tout les champs 14 ";
						 $result = array("statuts" => 1, "mes" => $message);
						
					}
					
					
		    }else{
					 
				 $message = "Veuillez renseigner tout les champs !!!!! ";
				 $result = array("statuts" => 1, "mes" => $message);
			  
			  }
			
			echo json_encode($result);
		}
	
		 public function nbrePrdtRotLentByAg(){

				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];	
				
				
				$stmtNbreRotLent = PrdtsRotationLente::NbrePrdtRotationLent();
				$nbrePrdtsLents = array();
				
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtNbreRotLent, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"agence" => $result['agence'],
						"NBRPRDTROT" => $result['NBRPRDTROT'],
						"MOIS" => $result['MOIS'],
						"ANNEE" => $result['ANNEE'],
					);
					
					$nbrePrdtsLents[] = $pers;
				}
			
			  $this->render('prdtsRotationLente.nbrePrdtRotLentByAg',compact('nbrePrdtsLents'));
		 }	

}

?>