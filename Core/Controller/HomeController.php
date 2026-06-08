<?php

namespace Core\Controller;

require 'Core\FPDF\fpdf.php';

// use Core\FPDF\fpdf;
use Core\Database\Client;
use Core\Database\BcNonTransformes;
use Core\Database\RetourArticles;
use Core\Database\TauxDisponibiliteRot;
use Core\Database\Ventes6Mois;
use Core\Database\RequeteVentesAmeublement;
use Core\Database\NbreFactureAG;
use Core\Database\NbreFactureRepresentant;
use Core\Database\TauxDisponibilite;
use Core\Database\OT;
use Core\Database\Accord;
use Core\Database\Obseletes;
use Core\Database\NewPrdt;
use Core\Database\NewClient;
use Core\Database\ClientChantier;
use Core\Database\ClientsNew2080;
use Core\Database\PrdtsAccordFact;
use Core\Database\NbreArticles;
use Core\Database\Realisations90;
use Core\Database\Cap;
use Core\Database\IncidentLogistique;
use Core\Database\NonConformite;
use Core\Database\Rotation;
use Core\Database\RelanceClt;
use Core\Database\Top100Ventes2025;
use Core\Database\Promotion;
use Core\Database\EtatsVentesPick;
use Core\Database\AjustCde;
use Core\Database\IncidentsCartes;
use Core\Database\Campagne;
use Core\Database\IncidentMoyens;
use Core\Database\Optimum;
use Core\Database\Invendu90Jrs;
use Core\Database\Plaques;
use Core\Database\ReponsesPlaques;
use Core\Database\Agence;
use Core\Database\Rupture;
use Core\Database\Logs;
use Core\Database\VisiteClt;
use Core\Database\PrdtsPeremption;
use Core\Database\ClientsRouges;
use Core\Database\AutreIncident;
use Core\Database\BonNonTraite;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetoursFournisseurs;
use Core\Database\Veille;
use Core\Database\VenteCarte;
use Core\Database\Carte;
use Core\Database\Calcul;
use Core\Database\AchatBon;
use Core\Database\Articles;
use Core\Database\RetourArticlesAgR;
use Core\Database\Clients2080;
use Core\Database\Clients2080Famille;
use Core\Database\HistoireBon;
use Core\Database\User;
use Core\Database\Pays;
use Core\Database\Ville;
use Core\Database\RequeteVentes;
use Core\Database\RequeteVentes3Mois;
use Core\Database\Clients2080Articles;
use Core\Database\StatsVentes;
use Core\Database\TauxDisponibiliteReseau;
use Core\Database\StockVendu;
use Core\Database\PrdtsRotationLenteX3;
use Core\Database\PrdtsRotationLente;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class HomeController extends AppController{

    public function index(){
		
			
            $this->renderLogin('home.index');

    }
	
	public function solutionAgence(){
		// conditon pour la page d'erreur
		
		// $stmtVentes = RequeteVentes::SelectAll();
		
		// if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			// $montantVentes = 1;
			// $montantVentesAll = 1;
			// $objectifAgences = 1;
			
			// $this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
		// }else{
			
			$montantVentes = 0;
		/*	$pers = array();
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
				} */
			
			$this->render('home.solutionAgence',compact('montantVentes'));
		
		// }

    }
	
	public function Invendu90Jrs(){
	
	//condition afficher la page d'erreur
	
        $stmtInvendu = Invendu90Jrs::searchInvendus90();
		
		if(strcmp('Non Connection',(string)$stmtInvendu) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$Invendu90Jrs = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtInvendu, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("CODE_X3"=>$result['CODE_X3'],
								"CODE_SAGE"=>$result['CODE_SAGE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"SITE"=>$result['SITE'],
								"QTE_TT"=>$result['QTE_TT'],
								"MNT"=>$result['MNT'],
							);
						
						$Invendu90Jrs[] = $pers;
					
				}
				
			 /*	$stmtVentes = RequeteVentes::SelectAll();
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
					} */

				$this->render('home.invendu90Jrs',compact('Invendu90Jrs'));
						
			}

    }
	
	public function PrdtsPeremption(){
	
	//condition afficher la page d'erreur
	
        $stmtPrdtsPeremption = PrdtsPeremption::allPrdts();
		
		if(strcmp('Non Connection',(string)$stmtPrdtsPeremption) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$peremptions = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtPrdtsPeremption, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("ITMREF_0"=>$result['ITMREF_0'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"LOT_0"=>$result['LOT_0'],
								"STOCK a date"=>$result['STOCK a date'],
								"Date_peremption"=>$result['Date_peremption'],
							);
						
						$peremptions[] = $pers;
					
				}

				$this->render('home.PrdtsPeremption',compact('peremptions'));
						
			}

    }
	
	
	public function NbreArticles(){
	
	//condition afficher la page d'erreur
	
        $stmtNbreArticles = NbreArticles::SelectAll();
		
				$NbreArticles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtNbreArticles, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("SITE"=>$result['SITE'],
								"NBRREF"=>$result['NBRREF'],
								"QTEART"=>$result['QTEART'],
							);
						
						$NbreArticles[] = $pers;
						
					}
						
					
			$stmtOptimums = Optimum::all();
		
				$Optimums = array();
				$pers1 = array();
				while ($result = sqlsrv_fetch_array($stmtOptimums, SQLSRV_FETCH_ASSOC)) {
					
						$pers1 =  array("optimumRef"=>$result['optimumRef'],
								"optimumArt"=>$result['optimumArt'],
								"agence"=>$result['agence'],
							);
						
						$Optimums[] = $pers1;
						
					}
					
			$resultOptimums = array();
			
			foreach ($NbreArticles as $NbreArticle) {
						
					 foreach ($Optimums as $Optimum) {
						 
						 $detailNbrAgence = explode(" ",$NbreArticle['SITE']);
						 
							 if(strcmp('LDI', $detailNbrAgence[0]) == 0){
								 
								 // var_dump($Optimum['agence']);
								 // var_dump($detailNbrAgence[0]);
								 
								  if (stripos($Optimum['agence'],$detailNbrAgence[1]) !== FALSE) {
							 
										$pers =  array("SITE"=>$NbreArticle['SITE'],
											"NBRREF"=>$NbreArticle['NBRREF'],
											"QTEART"=>$NbreArticle['QTEART'],
											"optimumRef"=>$Optimum['optimumRef'],
											"optimumArt"=>$Optimum['optimumArt'],
											"agence"=>$Optimum['agence'],
										);
										
										$resultOptimums[] = $pers;
										
									}
								 
							 }else{
								 
								  if (stripos($Optimum['agence'],$detailNbrAgence[1]) !== FALSE) {
							 
									$pers =  array("SITE"=>$NbreArticle['SITE'],
										"NBRREF"=>$NbreArticle['NBRREF'],
										"QTEART"=>$NbreArticle['QTEART'],
										"optimumRef"=>$Optimum['optimumRef'],
										"optimumArt"=>$Optimum['optimumArt'],
										"agence"=>$Optimum['agence'],
									);
									
									$resultOptimums[] = $pers;
									
						}
								 
								 
							 }

					 }
			}
			
			//die();
				$this->render('home.NbreArticles',compact('resultOptimums'));
						
			}

	
	public function suiviActivite(){

        $stmtSuiviActivite = Logs::SearchByRubrique('Rupture');
        $suiviActivites = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtSuiviActivite, SQLSRV_FETCH_ASSOC)) {
			
			$stmtUser = User::searchById($result['idUser']);
			$user = array();
			while ($result1= sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
				$user = array("idUser" => $result1['idUser'],
					"login" => $result1['login'],
					"password" => $result1['password'],
					"agence" => $result1['agence'],
					"privilege" => $result1['privilege'],
				);
			}
			
				$pers =  array("idLogs"=>$result['idLogs'],
						"user"=>$user['login'],
						"idRubrique"=>$result['idRubrique'],
						"designation"=>$result['designation'],
						"typeTrans"=>$result['typeTrans'],
						"dateEntree"=>$result['dateEntree'],
						"modification"=>$result['modification'],
					);
				
				$suiviActivites[] = $pers;
			
        }
		
		$stmtVentes = RequeteVentes::SelectAll();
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

        $this->render('home.suiviActivite',compact('suiviActivites','montantVentes','montantVentesAll','objectifAgences'));

    }
	
	public function Invendu90JrsMag(){

		// conditions pour la page d'erreur
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
			$stmtInvendu = Invendu90Jrs::searchInvendus90Mag();
			$Invendu90Jrs = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtInvendu, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array("CODE_X3"=>$result['CODE_X3'],
							"CODE_SAGE"=>$result['CODE_SAGE'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"FAMILLE"=>$result['FAMILLE'],
							"SITE"=>$result['SITE'],
							"QTE_STOCK"=>$result['QTE_STOCK'],
						);
					
					$Invendu90Jrs[] = $pers;
				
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

        $this->render('home.Invendu90JrsMag',compact('Invendu90Jrs','montantVentes','montantVentesAll','objectifAgences'));
		}

    }
	
	public function cap(){

		// la condition pour la page d'erreur
		
		/* $stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			$montantVentes = 1;
			$montantVentesAll = 1;
			$objectifAgences = 1;
			
			$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
		}else{  */ 
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
				
				$stmtAgenceUser = Agence::searchById($user['agence']);
				$agenceUser = array();
				while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
					$agenceUser = array(
						"id" => $result3['idAgence'],
						"designation" => $result3['designation'],
					);
				}
					
				
			$stmtCap = Cap::all();
			$Caps = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtCap, SQLSRV_FETCH_ASSOC)) {
				
				$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
					
					$stmtAgence = Agence::searchById($user1['agence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
				
					
				$privileges = 'Agence';
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
					if($agenceUser['id'] == $agence['id']){
						
						$pers =  array("idCap"=>$result['idCap'],
							"tauxJournalier"=>$result['tauxJournalier'],
							"Realisations90"=>$result['Realisations90'],
							"RealisationsAV"=>$result['RealisationsAV'],
							"idUser"=>$result['idUser'],
							"dateEntree"=>$result['dateEntree'],
							"agence"=>$agence['designation'],
						);
						
						$Caps[] = $pers;
					}
					
					
				 }else{
					 
					$pers =  array("idCap"=>$result['idCap'],
							"tauxJournalier"=>$result['tauxJournalier'],
							"Realisations90"=>$result['Realisations90'],
							"RealisationsAV"=>$result['RealisationsAV'],
							"idUser"=>$result['idUser'],
							"dateEntree"=>$result['dateEntree'],
							"agence"=>$agence['designation'],
						);
					
					$Caps[] = $pers;
					 
				 }
				
			}
			
		/* $montantVentes = 0;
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
			}  */

        $this->render('home.cap',compact('Caps'));
	
		// }

    }
	
	public function visite(){

		// la condition pour la page d'erreur
		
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
				);
			}
				
			
        $stmtVisiteClt = VisiteClt::all();
        $visiteClts = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtVisiteClt, SQLSRV_FETCH_ASSOC)) {
			
			$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($user1['agence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
			
				
			$privileges = 'Agence';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
			
				if($agenceUser['id'] == $agence['id']){
					
					$pers =  array("idVisiteClt"=>$result['idVisiteClt'],
						"visite"=>$result['visite'],
						"idUser"=>$result['idUser'],
						"dateEntree"=>$result['dateEntree'],
						"agence"=>$agence['designation'],
					);
					
					$visiteClts[] = $pers;
				}
				
				
			 }else{
				 
				$pers =  array("idVisiteClt"=>$result['idVisiteClt'],
						"visite"=>$result['visite'],
						"idUser"=>$result['idUser'],
						"dateEntree"=>$result['dateEntree'],
						"agence"=>$agence['designation'],
					);
				
				$visiteClts[] = $pers;
				 
			 }
			
        }
		
	/*	$montantVentes = 0;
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
			} */

        $this->render('home.visite',compact('visiteClts'));
		
		}
    }
	
    public function accuiel(){
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		// if(strcmp('Non Connection',(string)$stmtVentes) == 0){
				
				// $montantVentes = 1;
				// $montantVentesAll = 1;
				// $objectifAgences = 1;
				
				// $this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
			
			// }else{
				
			/* $montantVentes = 0;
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

        $today = date("d-m-y");
		
		$stmtArticles = Articles::searchArticle();
			$articles = array();
			$pers1 = array();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
				/*
				$pers1 =  array("CODE"=>$result4['CODE'],
					"CODE_SAGE"=>$result4['CODE_SAGE'],
					"DESIGNATION"=>$result4['DESIGNATION'],
					"FAMILLE"=>$result4['FAMILLE'],
					"DATE_CREA"=>$result4['DATE_CREA'],
				); 
				
				$articles[] = $result4['CODE_SAGE'];
			}	*/
		
		// Requetes pour ruptures
	
		$stmtRuptureNombre = Rupture::numberRuptures();
        $nbresRuptures = 0;
		
        while ($result = sqlsrv_fetch_array($stmtRuptureNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresRuptures = current($result);
        }
		
		$stmtRuptureEnCours = Rupture::numberRuptureEnCours();
        $nbresRupturesEnCours = 0;
		
        while ($result = sqlsrv_fetch_array($stmtRuptureEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresRupturesEnCours = current($result);
        }
		
		$stmtRuptureNull = Rupture::numberRuptureNull();
        $nbresRupturesNull = 0;
		
        while ($result = sqlsrv_fetch_array($stmtRuptureNull, SQLSRV_FETCH_ASSOC)) {
            $nbresRupturesNull = current($result);
        }

		$stmtRuptureTermine = Rupture::numberRuptureTermine();
        $nbresRupturesTermine = 0;
		
        while ($result = sqlsrv_fetch_array($stmtRuptureTermine, SQLSRV_FETCH_ASSOC)) {
            $nbresRupturesTermine = current($result);
        }

		$stmtRuptureAnnule = Rupture::numberRuptureAnnule();
        $nbresRupturesAnnule = 0;
		
        while ($result = sqlsrv_fetch_array($stmtRuptureAnnule, SQLSRV_FETCH_ASSOC)) {
            $nbresRupturesAnnule = current($result);
        }
		
		// Requetes pour Autre incident
	
		$stmtAutresNombre = AutreIncident::numberAutreIncident();
        $nbresAutres = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtAutresNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresAutres = current($result);
        }
		
		$stmtAutresEnCours = AutreIncident::numberAutreIncidentEnCours();
        $nbresAutresEnCours = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtAutresEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresAutresEnCours = current($result);
        }
		
		$stmtAutresNull = AutreIncident::numberAutreIncidentNull();
        $nbresAutresNull = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtAutresNull, SQLSRV_FETCH_ASSOC)) {
            $nbresAutresNull = current($result);
        }
		
		$stmtAutresTermine = AutreIncident::numberAutreIncidentTermine();
        $nbresAutresTermine = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtAutresTermine, SQLSRV_FETCH_ASSOC)) {
            $nbresAutresTermine = current($result);
        }
		
		$stmtAutresAnnule = AutreIncident::numberAutreIncidentAnnule();
        $nbresAutresAnnule = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtAutresAnnule, SQLSRV_FETCH_ASSOC)) {
            $nbresAutresAnnule = current($result);
        }
		
		// Requetes pour bon non traiter
	
		$stmtBonNonNombre = BonNonTraite::numberBonNonTraite();
        $nbresBonNon = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtBonNonNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresBonNon = current($result);
        }
		
		$stmtBonNonEnCours = BonNonTraite::numberBonNonTraiteEnCours();
        $nbresBonNonEnCours = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtBonNonEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresBonNonEnCours = current($result);
        }
		
		$stmtBonNonNull = BonNonTraite::numberBonNonTraiteNull();
        $nbresBonNonNull = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtBonNonNull, SQLSRV_FETCH_ASSOC)) {
            $nbresBonNonNull = current($result);
        }
		
		$stmtBonNonTermine = BonNonTraite::numberBonNonTraiteTermine();
        $nbresBonNonTermine = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtBonNonTermine, SQLSRV_FETCH_ASSOC)) {
            $nbresBonNonTermine = current($result);
        }
		
		$stmtBonNonAnnule = BonNonTraite::numberBonNonTraiteAnnule();
        $nbresBonNonAnnule = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtBonNonAnnule, SQLSRV_FETCH_ASSOC)) {
            $nbresBonNonAnnule = current($result);
        }
		
		// Requetes pour Commercialisation
	
		$stmtCommercialisationNombre = Commercialisation::numberCommercialisation();
        $nbresCommercialisations = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtCommercialisationNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresCommercialisations = current($result);
        }
		
		$stmtCommercialisationEnCours = Commercialisation::numberCommercialisationEnCours();
        $nbresCommercialisationsEnCours = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtCommercialisationEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresCommercialisationsEnCours = current($result);
        }
		
		$stmtCommercialisationNull = Commercialisation::numberCommercialisationNull();
        $nbresCommercialisationsNull = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtCommercialisationNull, SQLSRV_FETCH_ASSOC)) {
            $nbresCommercialisationsNull = current($result);
        }
		
		$stmtCommercialisationTermine = Commercialisation::numberCommercialisationTermine();
        $nbresCommercialisationsTermine = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtCommercialisationTermine, SQLSRV_FETCH_ASSOC)) {
            $nbresCommercialisationsTermine = current($result);
        }
		
		$stmtCommercialisationAnnule = Commercialisation::numberCommercialisationAnnule();
        $nbresCommercialisationsAnnule = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtCommercialisationAnnule, SQLSRV_FETCH_ASSOC)) {
            $nbresCommercialisationsAnnule = current($result);
        }
		
		// Requetes pour prdts diff
	
		$stmtPrdtsDiffNombre = PrdtsDiff::numberPrdtsDiff();
        $nbresPrdtsDiff = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtPrdtsDiffNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresPrdtsDiff = current($result);
        }
		
		$stmtPrdtsDiffEnCours = PrdtsDiff::numberPrdtsDiffEnCours();
        $nbresPrdtsDiffEnCours = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtPrdtsDiffEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresPrdtsDiffEnCours = current($result);
        }
		
		$stmtPrdtsDiffNull = PrdtsDiff::numberPrdtsDiffNull();
        $nbresPrdtsDiffNull = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtPrdtsDiffNull, SQLSRV_FETCH_ASSOC)) {
            $nbresPrdtsDiffNull = current($result);
        }
		
		$stmtPrdtsDiffTermine = PrdtsDiff::numberPrdtsDiffTermine();
        $nbresPrdtsDiffTermine = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtPrdtsDiffTermine, SQLSRV_FETCH_ASSOC)) {
            $nbresPrdtsDiffTermine = current($result);
        }
		
		$stmtPrdtsDiffAnnule = PrdtsDiff::numberPrdtsDiffAnnule();
        $nbresPrdtsDiffAnnule = 0;
		
		 while ($result = sqlsrv_fetch_array($stmtPrdtsDiffAnnule, SQLSRV_FETCH_ASSOC)) {
            $nbresPrdtsDiffAnnule = current($result);
        }
		
		// Requetes pour Promotion et Campagne
	
		$stmtPromoNombre = Campagne::numberPromotions();
        $nbresPromo = 0;
		
		while ($result = sqlsrv_fetch_array($stmtPromoNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresPromo = current($result);
        }
		
		$stmtPromoEnCours = Campagne::numberPromotionsEnCours();
        $nbresPromoEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtPromoEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresPromoEnCours = current($result);
        }
		
		// $stmtPromoNull = PromotionChantier::numberPromotionChantierNull();
        $nbresPromoNull = 0;
		
		// while ($result = sqlsrv_fetch_array($stmtPromoNull, SQLSRV_FETCH_ASSOC)) {
            // $nbresPromoNull = current($result);
        // }
		
		$stmtPromoTermine = Campagne::numberPromotionsTermine();
        $nbresPromoTermine = 0;
		
		while ($result = sqlsrv_fetch_array($stmtPromoTermine, SQLSRV_FETCH_ASSOC)) {
            $nbresPromoTermine = current($result);
        }
		
		// $stmtPromoAnnule = PromotionChantier::numberPromotionChantierAnnule();
        $nbresPromoAnnule = 0;
		
		// while ($result = sqlsrv_fetch_array($stmtPromoAnnule, SQLSRV_FETCH_ASSOC)) {
            // $nbresPromoAnnule = current($result);
        // }
		
		// Requetes pour Prospection
	
		$stmtProspectionNombre = Prospection::numberProspection();
        $nbresProspections = 0;
		
		while ($result = sqlsrv_fetch_array($stmtProspectionNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresProspections = current($result);
        }
		
		$stmtProspectionEnCours = Prospection::numberProspectionEnCours();
        $nbresProspectionsEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtProspectionNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresProspectionsEnCours = current($result);
        }
		
		$stmtProspectionNull = Prospection::numberProspectionNull();
        $nbresProspectionsNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtProspectionNull, SQLSRV_FETCH_ASSOC)) {
            $nbresProspectionsNull = current($result);
        }
		
		$stmtProspectionTermines = Prospection::numberProspectionTermine();
        $nbresProspectionsTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtProspectionTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresProspectionsTermines = current($result);
        }
		
		$stmtProspectionAnnules = Prospection::numberProspectionAnnule();
        $nbresProspectionsAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtProspectionAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresProspectionsAnnules = current($result);
        }
		
		// Requetes pour Reajustement commande
	
		$stmtAjustCdeNombre = AjustCde::numberAjustCde();
        $nbresAjustCde = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCde = current($result);
        }
		
		$stmtAjustCdeEnCours = AjustCde::numberAjustCdeEnCours();
        $nbresAjustCdeEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCdeEnCours = current($result);
        }
		
		$stmtAjustCdeNull = AjustCde::numberAjustCdeNull();
        $nbresAjustCdeNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeNull, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCdeNull = current($result);
        }
		
		$stmtAjustCdeTermines = AjustCde::numberAjustCdeTermine();
        $nbresAjustCdeTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCdeTermines = current($result);
        }
		
		$stmtAjustCdeAnnules = AjustCde::numberAjustCdeAnnule();
        $nbresAjustCdeAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCdeAnnules = current($result);
        }
		
		// Requetes pour Produits Obseletes
	
		$stmtObseletesNombre = Obseletes::numberObseletes();
        $nbresObseletes = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletes = current($result);
        }
		
		$stmtObseletesEnCours = Obseletes::numberObseletesEnCours();
        $nbresObseletesEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletesEnCours = current($result);
        }
		
		$stmtObseletesNull = Obseletes::numberObseletesNull();
        $nbresObseletesNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesNull, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletesNull = current($result);
        }
		
		$stmtObseletesTermines = Obseletes::numberObseletesTermine();
        $nbresObseletesTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletesTermines = current($result);
        }
		
		$stmtObseletesAnnules = Obseletes::numberObseletesAnnule();
        $nbresObseletesAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCdeAnnules = current($result);
        }
		
		
		// Requetes pour Produits clients chantiers
	
		$stmtClientChantierNombre = ClientChantier::numberClientChantier();
        $nbresClientChantier = 0;
		
		while ($result = sqlsrv_fetch_array($stmtClientChantierNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresClientChantier = current($result);
        }
		
		$stmtClientChantierEnCours = ClientChantier::numberClientChantierEnCours();
        $nbresClientChantierEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtClientChantierEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresClientChantierEnCours = current($result);
        }
		
		$stmtClientChantierNull = ClientChantier::numberClientChantierNull();
        $nbresClientChantierNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtClientChantierNull, SQLSRV_FETCH_ASSOC)) {
            $nbresClientChantierNull = current($result);
        }
		
		$stmtClientChantierTermines = ClientChantier::numberClientChantierTermine();
        $nbresClientChantierTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtClientChantierTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresClientChantierTermines = current($result);
        }
		
		$stmtClientChantierAnnules = ClientChantier::numberClientChantierAnnule();
        $nbresClientChantierAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtClientChantierAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresClientChantierAnnules = current($result);
        }
		
			
		// Requetes pour Produits new prdts
	
		$stmtNewPrdtNombre = NewPrdt::numberNewPrdt();
        $nbresNewPrdt = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewPrdtNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresNewPrdt = current($result);
        }
		
		$stmtNewPrdtEnCours = NewPrdt::numberNewPrdtEnCours();
        $nbresNewPrdtEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewPrdtEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresNewPrdtEnCours = current($result);
        }
		
		$stmtNewPrdtNull = NewPrdt::numberNewPrdtNull();
        $nbresNewPrdtNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewPrdtNull, SQLSRV_FETCH_ASSOC)) {
            $nbresNewPrdtNull = current($result);
        }
		
		$stmtNewPrdtTermines = NewPrdt::numberNewPrdtTermine();
        $nbresNewPrdtTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewPrdtTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresNewPrdtTermines = current($result);
        }
		
		$stmtNewPrdtAnnules = NewPrdt::numberNewPrdtAnnule();
        $nbresNewPrdtAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewPrdtAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresNewPrdtAnnules = current($result);
        }
		
			
		// Requetes pour Produits new Clients
	
		$stmtNewClientNombre = NewClient::numberNewClient();
        $nbresNewClient = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewClientNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresNewClient = current($result);
        }
		
		$stmtNewClientEnCours = NewClient::numberNewClientEnCours();
        $nbresNewClientEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewClientEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresNewClientEnCours = current($result);
        }
		
		$stmtNewClientNull = NewClient::numberNewClientNull();
        $nbresNewClientNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewClientNull, SQLSRV_FETCH_ASSOC)) {
            $nbresNewClientNull = current($result);
        }
		
		$stmtNewClientTermines = NewClient::numberNewClientTermine();
        $nbresNewClientTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewClientTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresNewClientTermines = current($result);
        }
		
		$stmtNewClientAnnules = NewClient::numberNewClientAnnule();
        $nbresNewClientAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtNewClientAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresNewClientAnnules = current($result);
        }
		
			
		// Requetes pour Produits suivi ot
	
		$stmtOTNombre = OT::numberOT();
        $nbresOT = 0;
		
		while ($result = sqlsrv_fetch_array($stmtOTNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresOT = current($result);
        }
		
		$stmtOTEnCours = OT::numberOTEnCours();
        $nbresOTEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtOTEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresOTEnCours = current($result);
        }
		
		$stmtOTNull = OT::numberOTNull();
        $nbresOTNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtOTNull, SQLSRV_FETCH_ASSOC)) {
            $nbresOTNull = current($result);
        }
		
		$stmtOTTermines = OT::numberOTTermine();
        $nbresOTTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtOTTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresOTTermines = current($result);
        }
		
		$stmtOTAnnules = OT::numberOTAnnule();
        $nbresOTAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtOTAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresOTAnnules = current($result);
        }
		
			
		// Requetes pour Accord
	
		$stmtAccordNombre = Accord::numberAccord();
        $nbresAccord = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAccordNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresAccord = current($result);
        }
		
		$stmtAccordEnCours = Accord::numberAccordEnCours();
        $nbresAccordEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAccordEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresAccordEnCours = current($result);
        }
		
		$stmtAccordNull = Accord::numberAccordNull();
        $nbresAccordNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAccordNull, SQLSRV_FETCH_ASSOC)) {
            $nbresAccordNull = current($result);
        }
		
		$stmtAccordTermines = Accord::numberAccordTermine();
        $nbresAccordTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAccordTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresAccordTermines = current($result);
        }
		
		$stmtAccordAnnules = Accord::numberAccordAnnule();
        $nbresAccordAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAccordAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresAccordAnnules = current($result);
        }
			
			
			
		// Requetes pour Produits Obseletes
	
		$stmtObseletesNombre = Obseletes::numberObseletes();
        $nbresObseletes = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletes = current($result);
        }
		
		$stmtObseletesEnCours = Obseletes::numberObseletesEnCours();
        $nbresObseletesEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesEnCours, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletesEnCours = current($result);
        }
		
		$stmtObseletesNull = Obseletes::numberObseletesNull();
        $nbresObseletesNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtObseletesNull, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletesNull = current($result);
        }
		
		$stmtObseletesTermines = Obseletes::numberObseletesTermine();
        $nbresObseletesTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresObseletesTermines = current($result);
        }
		
		$stmtObseletesAnnules = Obseletes::numberObseletesAnnule();
        $nbresObseletesAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresAjustCdeAnnules = current($result);
        }
		
		
		// Requetes pour Veille
	
		$stmtVeillesNombre = Veille::numberVeille();
        $nbresVeille = 0;
		
		while ($result = sqlsrv_fetch_array($stmtVeillesNombre, SQLSRV_FETCH_ASSOC)) {
            $nbresVeille = current($result);
        }

		$stmtVeillesEncours = Veille::numberVeilleEnCours();
        $nbresVeilleEnCours = 0;
		
		while ($result = sqlsrv_fetch_array($stmtVeillesEncours, SQLSRV_FETCH_ASSOC)) {
            $nbresVeilleEnCours = current($result);
        }

		$stmtVeillesNull = Veille::numberVeilleNull();
        $nbresVeilleNull = 0;
		
		while ($result = sqlsrv_fetch_array($stmtVeillesNull, SQLSRV_FETCH_ASSOC)) {
            $nbresVeilleNull = current($result);
        }

		$stmtVeillesTermines = Veille::numberVeilleTermine();
        $nbresVeilleTermines = 0;
		
		while ($result = sqlsrv_fetch_array($stmtVeillesTermines, SQLSRV_FETCH_ASSOC)) {
            $nbresVeilleTermines = current($result);
        }

		$stmtVeillesAnnules = Veille::numberVeilleAnnule();
        $nbresVeilleAnnules = 0;
		
		while ($result = sqlsrv_fetch_array($stmtVeillesAnnules, SQLSRV_FETCH_ASSOC)) {
            $nbresVeilleAnnules = current($result);
        }
		
		
			$date = date('d-m-Y');
			$today = date("Y-m-d");
			
			 $stmtCampagne = Campagne::all();
				$campagnes = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtCampagne, SQLSRV_FETCH_ASSOC)) {
					
					$dateFin = date('Y-m-d',date_timestamp_get($result['dateFin']));
					
					/*var_dump($dateFin);
					var_dump('Test 1');*/
					
					if($dateFin > $today){
						// var_dump($dateFin);
						$listeAgences = " ";
						$codeAgence = explode(',',$result['agencesConcernes']);
							// var_dump('Test de fonctionnement');
			
							for($y = 0; $y < sizeof($codeAgence);$y++){
								
								$stmtAgence = Agence::searchById($codeAgence[$y]);
								$agence = array();
								while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
									$agence = array(
										"id" => $result1['idAgence'],
										"designation" => $result1['designation'],
										"objectif" => $result1['objectif'],
										"nomMag" => $result1['nomMag'],
									);
								}
									
									$listeAgences .= $agence['designation']."/";
							}
						
								$pers = array("principe"=>$result['principe'],
										"dateFin"=>$result['dateFin'],
										"idCampagne"=>$result['idCampagne'],
										"agencesConcernes"=>$listeAgences,
									);
								
								$campagnes[] = $pers;
						
					}
				}
			//var_dump($campagnes);
				//die();

        $this->render('home.accuiel',compact('montantVentes','montantVentesAll','objectifAgences','articles','nbresRuptures','nbresRupturesNull','nbresRupturesEnCours','nbresRupturesTermine','nbresRupturesAnnule','nbresAutres','nbresAutresEnCours','nbresAutresTermine','nbresAutresNull','nbresAutresAnnule','nbresBonNon','nbresBonNonAnnule','nbresBonNonEnCours','nbresBonNonTermine','nbresBonNonNull','nbresCommercialisations','nbresCommercialisationsEnCours','nbresCommercialisationsNull','nbresCommercialisationsTermine','nbresCommercialisationsAnnule','nbresPrdtsDiff','nbresPrdtsDiffEnCours','nbresPrdtsDiffTermine','nbresPrdtsDiffNull','nbresPrdtsDiffAnnule','nbresPromo','nbresPromoEnCours','nbresPromoNull','nbresPromoTermine','nbresPromoAnnule','nbresProspections','nbresProspectionsEnCours','nbresProspectionsNull','nbresProspectionsTermines','nbresProspectionsAnnules','nbresObseletes','nbresObseletesEnCours','nbresObseletesNull','nbresObseletesTermines','nbresObseletesAnnules','nbresAjustCde','nbresAjustCdeEnCours','nbresAjustCdeNull','nbresAjustCdeTermines','nbresAjustCdeAnnules','nbresVeille','nbresVeilleEnCours','nbresVeilleNull','nbresVeilleTermines','nbresVeilleAnnules','nbresClientChantier','nbresClientChantierEnCours','nbresClientChantierNull','nbresClientChantierTermines','nbresClientChantierAnnules','nbresVeilleAnnules','nbresNewPrdt','nbresNewPrdtEnCours','nbresNewPrdtNull','nbresNewPrdtTermines','nbresNewPrdtAnnules','nbresNewClient','nbresNewClientEnCours','nbresNewClientNull','nbresNewClientTermines','nbresNewClientAnnules','nbresOT','nbresOTEnCours','nbresOTNull','nbresOTTermines','nbresOTAnnules','nbresAccord','nbresAccordEnCours','nbresAccordNull','nbresAccordTermines','nbresAccordAnnules','campagnes'));
				
				
			// }
        
    }
	
	public  function accuiel1(){
		
		if(isset($_POST['dateDebutBord']) && !empty($_POST['dateDebutBord']) 
			&& isset($_POST['dateFinBord']) && !empty($_POST['dateFinBord'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$dateDebut = $_POST['dateDebutBord'];
				$dateFin = $_POST['dateFinBord'];
				
				//$contentEtats = '';
				
				// var_dump($dateDebut);
				// var_dump($dateFin);
				// var_dump($represent);
				// die();
				
				$session = new Session();
				$session->write('dateDebut',$dateDebut);
				$session->write('dateFin',$dateFin);
				
				
			//listes des differents onglets
	
			// Ruptures
				
			$stmtRuptureNombre = Rupture::numberRupturesByPeriod($dateDebut,$dateFin);
			$nbresRuptures = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresRuptures = current($result);
			}
			
			$stmtRuptureEnCours = Rupture::numberRuptureEnCoursByPeriod($dateDebut,$dateFin);
			$nbresRupturesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesEnCours = current($result);
			}
			
			$stmtRuptureNull = Rupture::numberRuptureNullByPeriod($dateDebut,$dateFin);
			$nbresRupturesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureNull, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesNull = current($result);
			}

			$stmtRuptureTermine = Rupture::numberRuptureTermineByPeriod($dateDebut,$dateFin);
			$nbresRupturesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesTermine = current($result);
			}

			$stmtRuptureAnnule = Rupture::numberRuptureAnnuleByPeriod($dateDebut,$dateFin);
			$nbresRupturesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesAnnule = current($result);
			}
			
			// pour les veilles
			
			$stmtVeilleNombre = Veille::numberVeilleByPeriod($dateDebut,$dateFin);
			$nbresVeilles = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresVeilles = current($result);
			}
			
			$stmtVeilleEnCours = Veille::numberVeilleEnCoursByPeriod($dateDebut,$dateFin);
			$nbresVeillesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesEnCours = current($result);
			}
			
			$stmtVeilleNull = Veille::numberVeilleNullByPeriod($dateDebut,$dateFin);
			$nbresVeillesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleNull, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesNull = current($result);
			}

			$stmtVeilleTermine = Veille::numberVeilleTermineByPeriod($dateDebut,$dateFin);
			$nbresVeillesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesTermine = current($result);
			}

			$stmtVeilleAnnule = Veille::numberVeilleAnnuleByPeriod($dateDebut,$dateFin);
			$nbresVeillesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesAnnule = current($result);
			}
			
			// pour les accord facturations
			
			$stmtAccordNombre = Accord::numberAccordByPeriod($dateDebut,$dateFin);
			$nbresAccords = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresAccords = current($result);
			}
			
			$stmtAccordEnCours = Accord::numberAccordEnCoursByPeriod($dateDebut,$dateFin);
			$nbresAccordsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordsEnCours = current($result);
			}
			
			$stmtAccordNull = Accord::numberAccordNullByPeriod($dateDebut,$dateFin);
			$nbresAccordsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordNull, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordsNull = current($result);
			}

			$stmtAccordTermine = Accord::numberAccordTermineByPeriod($dateDebut,$dateFin);
			$nbresAccordsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordsTermine = current($result);
			}
			
			$stmtAccordAnnule = Accord::numberAccordAnnuleByPeriod($dateDebut,$dateFin);
			$nbresAccordAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordAnnule = current($result);
			}
			
			// Pour les nouveaux prdts
			
			$stmtNewPrdtNombre = NewPrdt::numberNewPrdtByPeriod($dateDebut,$dateFin);
			$nbresNewPrdts = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdts = current($result);
			}
			
			$stmtNewPrdtEnCours = NewPrdt::numberNewPrdtEnCoursByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsEnCours = current($result);
			}
			
			$stmtNewPrdtNull = NewPrdt::numberNewPrdtNullByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtNull, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsNull = current($result);
			}

			$stmtNewPrdtTermine = NewPrdt::numberNewPrdtTermineByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsTermine = current($result);
			}
			
			$stmtNewPrdtAnnule = NewPrdt::numberNewPrdtAnnuleByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsAnnule = current($result);
			}
			
			// pour les Ajustements commande
			
			$stmtAjustCdeNombre = AjustCde::numberAjustCdeByPeriod($dateDebut,$dateFin);
			$nbresAjustCdes = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdes = current($result);
			}
			
			$stmtAjustCdeEnCours = AjustCde::numberAjustCdeEnCoursByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesEnCours = current($result);
			}
			
			$stmtAjustCdeNull = AjustCde::numberAjustCdeNullByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeNull, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesNull = current($result);
			}

			$stmtAjustCdeTermine = AjustCde::numberAjustCdeTermineByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesTermine = current($result);
			}
			
			$stmtAjustCdeAnnule = AjustCde::numberAjustCdeAnnuleByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesAnnule = current($result);
			}
			
			// pour les autres incidents 
			
			$stmtAutreIncidentNombre = AutreIncident::numberAutreIncidentByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidents = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidents = current($result);
			}
			
			$stmtAutreIncidentEnCours = AutreIncident::numberAutreIncidentEnCoursByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsEnCours = current($result);
			}
			
			$stmtAutreIncidentNull = AutreIncident::numberAutreIncidentNullByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentNull, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsNull = current($result);
			}

			$stmtAutreIncidentTermine = AutreIncident::numberAutreIncidentTermineByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsTermine = current($result);
			}
			
			$stmtAutreIncidentAnnule = AutreIncident::numberAutreIncidentAnnuleByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsAnnule = current($result);
			}
			
			//  pour les incidents Carte sorepco
			
			$stmtIncidentCarteNombre = IncidentsCartes::numberIncidentCarteByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartes = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartes = current($result);
			}
			
			$stmtIncidentCarteEnCours = IncidentsCartes::numberIncidentCarteEnCoursByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesEnCours = current($result);
			}
			
			$stmtIncidentCarteNull = IncidentsCartes::numberIncidentCarteNullByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteNull, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesNull = current($result);
			}

			$stmtIncidentCarteTermine = IncidentsCartes::numberIncidentCarteTermineByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesTermine = current($result);
			}
			
			$stmtIncidentCarteAnnule = IncidentsCartes::numberIncidentCarteAnnuleByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesAnnule = current($result);
			}
			
			// pour les incidents consommables
			
			$stmtIncidentMoyensNombre = IncidentMoyens::numberIncidentMoyensByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyens = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyens = current($result);
			}
			
			$stmtIncidentMoyensEnCours = IncidentMoyens::numberIncidentMoyensEnCoursByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensEnCours = current($result);
			}
			
			$stmtIncidentMoyensNull = IncidentMoyens::numberIncidentMoyensNullByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensNull, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensNull = current($result);
			}

			$stmtIncidentMoyensTermine = IncidentMoyens::numberIncidentMoyensTermineByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensTermine = current($result);
			}
			
			$stmtIncidentMoyensAnnule = IncidentMoyens::numberIncidentMoyensAnnuleByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensAnnule = current($result);
			}
			
			// pour les problemes logistiques
			
			$stmtIncidentLogistiqueNombre = IncidentLogistique::numberAutreIncidentByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiques = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiques = current($result);
			}
			
			$stmtIncidentLogistiqueEnCours = IncidentLogistique::numberAutreIncidentEnCoursByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesEnCours = current($result);
			}
			
			$stmtIncidentLogistiqueNull = IncidentLogistique::numberAutreIncidentNullByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueNull, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesNull = current($result);
			}

			$stmtIncidentLogistiqueTermine = IncidentLogistique::numberAutreIncidentTermineByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesTermine = current($result);
			}
			
			$stmtIncidentLogistiqueAnnule = IncidentLogistique::numberAutreIncidentAnnuleByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesAnnule = current($result);
			}
			
			// pour les non conformite
			
			$stmtNonConformiteNombre = NonConformite::numberNonConformiteByPeriod($dateDebut,$dateFin);
			$nbresNonConformites = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformites = current($result);
			}
			
			$stmtNonConformiteEnCours = NonConformite::numberNonConformiteEnCoursByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesEnCours = current($result);
			}
			
			$stmtNonConformiteNull = NonConformite::numberNonConformiteNullByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteNull, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesNull = current($result);
			}

			$stmtNonConformiteTermine = NonConformite::numberNonConformiteTermineByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesTermine = current($result);
			}
			
			$stmtNonConformiteAnnule = NonConformite::numberNonConformiteAnnuleByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesAnnule = current($result);
			}
			
			//  pour le fort stock rotation
			
			$stmtRotationNombre = Rotation::numberRotationByPeriod($dateDebut,$dateFin);
			$nbresRotations = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresRotations = current($result);
			}
			
			$stmtRotationEnCours = Rotation::numberRotationEnCoursByPeriod($dateDebut,$dateFin);
			$nbresRotationsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsEnCours = current($result);
			}
			
			$stmtRotationNull = Rotation::numberRotationNullByPeriod($dateDebut,$dateFin);
			$nbresRotationsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationNull, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsNull = current($result);
			}

			$stmtRotationTermine = Rotation::numberRotationTermineByPeriod($dateDebut,$dateFin);
			$nbresRotationsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsTermine = current($result);
			}
			
			$stmtRotationAnnule = Rotation::numberRotationAnnuleByPeriod($dateDebut,$dateFin);
			$nbresRotationsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsAnnule = current($result);
			}
			
			//  pour le nouveaux clients 2080
			
			$stmtClientsNew2080Nombre = ClientsNew2080::numberClient2080ByPeriod($dateDebut,$dateFin);
			$nbresClients2080 = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientsNew2080Nombre, SQLSRV_FETCH_ASSOC)) {
				$nbresClients2080 = current($result);
			}
			
			// pour les clients chantiers
			
			$stmtClientChantierNombre = ClientChantier::numberClientChantierByPeriod($dateDebut,$dateFin);
			$nbresClientChantiers = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiers = current($result);
			}
			
			$stmtClientChantierEnCours = ClientChantier::numberClientChantierEnCoursByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersEnCours = current($result);
			}
			
			$stmtClientChantierNull = ClientChantier::numberClientChantierNullByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierNull, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersNull = current($result);
			}

			$stmtClientChantierTermine = ClientChantier::numberClientChantierTermineByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersTermine = current($result);
			}
			
			$stmtClientChantierAnnule = ClientChantier::numberClientChantierAnnuleByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersAnnule = current($result);
			}
			
			// pour les demandes d'accord facturations
			
			$stmtPrdtsAccordFactNombre = PrdtsAccordFact::numberPrdtsAccordFactByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFacts = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFacts = current($result);
			}
			
			$stmtPrdtsAccordFactEnCours = PrdtsAccordFact::numberPrdtsAccordFactEnCoursByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsEnCours = current($result);
			}
			
			$stmtPrdtsAccordFactNull = PrdtsAccordFact::numberPrdtsAccordFactNullByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactNull, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsNull = current($result);
			}

			$stmtPrdtsAccordFactTermine = PrdtsAccordFact::numberPrdtsAccordFactTermineByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsTermine = current($result);
			}
			
			$stmtPrdtsAccordFactAnnule = PrdtsAccordFact::numberPrdtsAccordFactAnnuleByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsAnnule = current($result);
			}
			
			// pour les produits rotation lente
			
			$stmtPrdtsRotationLenteNombre = PrdtsRotationLente::numberPrdtRotLenteByPeriod($dateDebut,$dateFin);
			$nbresPrdtsRotationLentes = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsRotationLentes = current($result);
			}
			
			$stmtPrdtsRotationLenteEnCours = PrdtsRotationLente::numberPrdtRotLenteByPeriodEncours($dateDebut,$dateFin);
			$nbresPrdtsRotationLentesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsRotationLentesEnCours = current($result);
			}
			
			$stmtPrdtsRotationLenteNull = PrdtsRotationLente::numberPrdtRotLenteByPeriodTermine($dateDebut,$dateFin);
			$nbresPrdtsRotationLentesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteNull, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsRotationLentesTermine = current($result);
			}
			
			
        $this->render('home.accuiel1',compact('nbresRuptures','nbresRupturesEnCours','nbresRupturesNull','nbresRupturesTermine','nbresRupturesAnnule',
			'nbresVeillesAnnule','nbresVeillesTermine','nbresVeillesNull','nbresVeillesEnCours','nbresVeilles',
			'nbresAccords','nbresAccordsEnCours','nbresAccordsNull','nbresAccordsTermine','nbresAccordAnnule',
			'nbresNewPrdts','nbresNewPrdtsEnCours','nbresNewPrdtsNull','nbresNewPrdtsTermine','nbresNewPrdtsAnnule',
			'nbresAjustCdes','nbresAjustCdesEnCours','nbresAjustCdesNull','nbresAjustCdesTermine','nbresAjustCdesAnnule',
			'nbresAutreIncidents','nbresAutreIncidentsEnCours','nbresAutreIncidentsNull','nbresAutreIncidentsTermine','nbresAutreIncidentsAnnule',
			'nbresIncidentCartes','nbresIncidentCartesEnCours','nbresIncidentCartesTermine','nbresIncidentCartesAnnule','nbresIncidentCartesNull',
			'nbresIncidentMoyens','nbresIncidentMoyensEnCours','nbresIncidentMoyensNull','nbresIncidentMoyensTermine','nbresIncidentMoyensAnnule',
			'nbresIncidentLogistiques','nbresIncidentLogistiquesEnCours','nbresIncidentLogistiquesNull','nbresIncidentLogistiquesTermine','nbresIncidentLogistiquesAnnule',
			'nbresNonConformites','nbresNonConformitesEnCours','nbresNonConformitesNull','nbresNonConformitesTermine','nbresNonConformitesAnnule',
			'nbresRotations','nbresRotationsEnCours','nbresRotationsNull','nbresRotationsTermine','nbresRotationsAnnule','nbresClients2080',
			'nbresPrdtsRotationLentes','nbresPrdtsRotationLentesEnCours','nbresPrdtsRotationLentesTermine',
			'nbresPrdtsAccordFacts','nbresPrdtsAccordFactsEnCours','nbresPrdtsAccordFactsNull','nbresPrdtsAccordFactsTermine','nbresPrdtsAccordFactsAnnule',
			'nbresClientChantiers','nbresClientChantiersEnCours','nbresClientChantiersNull','nbresClientChantiersTermine','nbresClientChantiersAnnule',
			'nbresClients2080'));
		
		
		}else{
				// Les donnees par defaut 
				
				$dateFin = date("Y-m-d");
		
				$year = substr($dateFin, 0, -6);   
				$month = substr($dateFin, -5, -3);   
				$day = substr($dateFin, -2);   
			 
				// récupère la date du jour
				$date_string = mktime(0,0,0,$month,$day,$year);
			 
				// Supprime les jours
				$timestamp = $date_string - (30 * 86400);
				$dateDebut = date("Y-m-d", $timestamp); 
				
				// Ruptures
				
			$stmtRuptureNombre = Rupture::numberRupturesByPeriod($dateDebut,$dateFin);
			$nbresRuptures = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresRuptures = current($result);
			}
			
			$stmtRuptureEnCours = Rupture::numberRuptureEnCoursByPeriod($dateDebut,$dateFin);
			$nbresRupturesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesEnCours = current($result);
			}
			
			$stmtRuptureNull = Rupture::numberRuptureNullByPeriod($dateDebut,$dateFin);
			$nbresRupturesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureNull, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesNull = current($result);
			}

			$stmtRuptureTermine = Rupture::numberRuptureTermineByPeriod($dateDebut,$dateFin);
			$nbresRupturesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesTermine = current($result);
			}

			$stmtRuptureAnnule = Rupture::numberRuptureAnnuleByPeriod($dateDebut,$dateFin);
			$nbresRupturesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRuptureAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresRupturesAnnule = current($result);
			}
			
			// pour les veilles
			
			$stmtVeilleNombre = Veille::numberVeilleByPeriod($dateDebut,$dateFin);
			$nbresVeilles = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresVeilles = current($result);
			}
			
			$stmtVeilleEnCours = Veille::numberVeilleEnCoursByPeriod($dateDebut,$dateFin);
			$nbresVeillesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesEnCours = current($result);
			}
			
			$stmtVeilleNull = Veille::numberVeilleNullByPeriod($dateDebut,$dateFin);
			$nbresVeillesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleNull, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesNull = current($result);
			}

			$stmtVeilleTermine = Veille::numberVeilleTermineByPeriod($dateDebut,$dateFin);
			$nbresVeillesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesTermine = current($result);
			}

			$stmtVeilleAnnule = Veille::numberVeilleAnnuleByPeriod($dateDebut,$dateFin);
			$nbresVeillesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtVeilleAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresVeillesAnnule = current($result);
			}
			
			// pour les accord facturations
			
			$stmtAccordNombre = Accord::numberAccordByPeriod($dateDebut,$dateFin);
			$nbresAccords = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresAccords = current($result);
			}
			
			$stmtAccordEnCours = Accord::numberAccordEnCoursByPeriod($dateDebut,$dateFin);
			$nbresAccordsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordsEnCours = current($result);
			}
			
			$stmtAccordNull = Accord::numberAccordNullByPeriod($dateDebut,$dateFin);
			$nbresAccordsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordNull, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordsNull = current($result);
			}

			$stmtAccordTermine = Accord::numberAccordTermineByPeriod($dateDebut,$dateFin);
			$nbresAccordsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordsTermine = current($result);
			}
			
			$stmtAccordAnnule = Accord::numberAccordAnnuleByPeriod($dateDebut,$dateFin);
			$nbresAccordAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAccordAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresAccordAnnule = current($result);
			}
			
			// Pour les nouveaux prdts
			
			$stmtNewPrdtNombre = NewPrdt::numberNewPrdtByPeriod($dateDebut,$dateFin);
			$nbresNewPrdts = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdts = current($result);
			}
			
			$stmtNewPrdtEnCours = NewPrdt::numberNewPrdtEnCoursByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsEnCours = current($result);
			}
			
			$stmtNewPrdtNull = NewPrdt::numberNewPrdtNullByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtNull, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsNull = current($result);
			}

			$stmtNewPrdtTermine = NewPrdt::numberNewPrdtTermineByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsTermine = current($result);
			}
			
			$stmtNewPrdtAnnule = NewPrdt::numberNewPrdtAnnuleByPeriod($dateDebut,$dateFin);
			$nbresNewPrdtsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewPrdtAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresNewPrdtsAnnule = current($result);
			}
			
			// pour les Ajustements commande
			
			$stmtAjustCdeNombre = AjustCde::numberAjustCdeByPeriod($dateDebut,$dateFin);
			$nbresAjustCdes = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdes = current($result);
			}
			
			$stmtAjustCdeEnCours = AjustCde::numberAjustCdeEnCoursByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesEnCours = current($result);
			}
			
			$stmtAjustCdeNull = AjustCde::numberAjustCdeNullByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeNull, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesNull = current($result);
			}

			$stmtAjustCdeTermine = AjustCde::numberAjustCdeTermineByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesTermine = current($result);
			}
			
			$stmtAjustCdeAnnule = AjustCde::numberAjustCdeAnnuleByPeriod($dateDebut,$dateFin);
			$nbresAjustCdesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresAjustCdesAnnule = current($result);
			}
			
			// pour les autres incidents 
			
			$stmtAutreIncidentNombre = AutreIncident::numberAutreIncidentByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidents = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidents = current($result);
			}
			
			$stmtAutreIncidentEnCours = AutreIncident::numberAutreIncidentEnCoursByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsEnCours = current($result);
			}
			
			$stmtAutreIncidentNull = AutreIncident::numberAutreIncidentNullByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentNull, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsNull = current($result);
			}

			$stmtAutreIncidentTermine = AutreIncident::numberAutreIncidentTermineByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsTermine = current($result);
			}
			
			$stmtAutreIncidentAnnule = AutreIncident::numberAutreIncidentAnnuleByPeriod($dateDebut,$dateFin);
			$nbresAutreIncidentsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtAutreIncidentAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresAutreIncidentsAnnule = current($result);
			}
			
			//  pour les incidents Carte sorepco
			
			$stmtIncidentCarteNombre = IncidentsCartes::numberIncidentCarteByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartes = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartes = current($result);
			}
			
			$stmtIncidentCarteEnCours = IncidentsCartes::numberIncidentCarteEnCoursByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesEnCours = current($result);
			}
			
			$stmtIncidentCarteNull = IncidentsCartes::numberIncidentCarteNullByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteNull, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesNull = current($result);
			}

			$stmtIncidentCarteTermine = IncidentsCartes::numberIncidentCarteTermineByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesTermine = current($result);
			}
			
			$stmtIncidentCarteAnnule = IncidentsCartes::numberIncidentCarteAnnuleByPeriod($dateDebut,$dateFin);
			$nbresIncidentCartesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentCarteAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentCartesAnnule = current($result);
			}
			
			// pour les incidents consommables
			
			$stmtIncidentMoyensNombre = IncidentMoyens::numberIncidentMoyensByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyens = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyens = current($result);
			}
			
			$stmtIncidentMoyensEnCours = IncidentMoyens::numberIncidentMoyensEnCoursByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensEnCours = current($result);
			}
			
			$stmtIncidentMoyensNull = IncidentMoyens::numberIncidentMoyensNullByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensNull, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensNull = current($result);
			}

			$stmtIncidentMoyensTermine = IncidentMoyens::numberIncidentMoyensTermineByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensTermine = current($result);
			}
			
			$stmtIncidentMoyensAnnule = IncidentMoyens::numberIncidentMoyensAnnuleByPeriod($dateDebut,$dateFin);
			$nbresIncidentMoyensAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentMoyensAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentMoyensAnnule = current($result);
			}
			
			// pour les problemes logistiques
			
			$stmtIncidentLogistiqueNombre = IncidentLogistique::numberAutreIncidentByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiques = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiques = current($result);
			}
			
			$stmtIncidentLogistiqueEnCours = IncidentLogistique::numberAutreIncidentEnCoursByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesEnCours = current($result);
			}
			
			$stmtIncidentLogistiqueNull = IncidentLogistique::numberAutreIncidentNullByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueNull, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesNull = current($result);
			}

			$stmtIncidentLogistiqueTermine = IncidentLogistique::numberAutreIncidentTermineByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesTermine = current($result);
			}
			
			$stmtIncidentLogistiqueAnnule = IncidentLogistique::numberAutreIncidentAnnuleByPeriod($dateDebut,$dateFin);
			$nbresIncidentLogistiquesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtIncidentLogistiqueAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresIncidentLogistiquesAnnule = current($result);
			}
			
			// pour les non conformite
			
			$stmtNonConformiteNombre = NonConformite::numberNonConformiteByPeriod($dateDebut,$dateFin);
			$nbresNonConformites = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformites = current($result);
			}
			
			$stmtNonConformiteEnCours = NonConformite::numberNonConformiteEnCoursByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesEnCours = current($result);
			}
			
			$stmtNonConformiteNull = NonConformite::numberNonConformiteNullByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteNull, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesNull = current($result);
			}

			$stmtNonConformiteTermine = NonConformite::numberNonConformiteTermineByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesTermine = current($result);
			}
			
			$stmtNonConformiteAnnule = NonConformite::numberNonConformiteAnnuleByPeriod($dateDebut,$dateFin);
			$nbresNonConformitesAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNonConformiteAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresNonConformitesAnnule = current($result);
			}
			
			//  pour le fort stock rotation
			
			$stmtRotationNombre = Rotation::numberRotationByPeriod($dateDebut,$dateFin);
			$nbresRotations = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresRotations = current($result);
			}
			
			$stmtRotationEnCours = Rotation::numberRotationEnCoursByPeriod($dateDebut,$dateFin);
			$nbresRotationsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsEnCours = current($result);
			}
			
			$stmtRotationNull = Rotation::numberRotationNullByPeriod($dateDebut,$dateFin);
			$nbresRotationsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationNull, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsNull = current($result);
			}

			$stmtRotationTermine = Rotation::numberRotationTermineByPeriod($dateDebut,$dateFin);
			$nbresRotationsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsTermine = current($result);
			}
			
			$stmtRotationAnnule = Rotation::numberRotationAnnuleByPeriod($dateDebut,$dateFin);
			$nbresRotationsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtRotationAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresRotationsAnnule = current($result);
			}
			
			//  pour le nouveaux clients 2080
			
			$stmtClientsNew2080Nombre = ClientsNew2080::numberClient2080ByPeriod($dateDebut,$dateFin);
			$nbresClients2080 = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientsNew2080Nombre, SQLSRV_FETCH_ASSOC)) {
				$nbresClients2080 = current($result);
			}
			
			// pour les clients chantiers
			
			$stmtClientChantierNombre = ClientChantier::numberClientChantierByPeriod($dateDebut,$dateFin);
			$nbresClientChantiers = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiers = current($result);
			}
			
			$stmtClientChantierEnCours = ClientChantier::numberClientChantierEnCoursByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersEnCours = current($result);
			}
			
			$stmtClientChantierNull = ClientChantier::numberClientChantierNullByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierNull, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersNull = current($result);
			}

			$stmtClientChantierTermine = ClientChantier::numberClientChantierTermineByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersTermine = current($result);
			}
			
			$stmtClientChantierAnnule = ClientChantier::numberClientChantierAnnuleByPeriod($dateDebut,$dateFin);
			$nbresClientChantiersAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtClientChantierAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresClientChantiersAnnule = current($result);
			}
			
			// pour les demandes d'accord facturations
			
			$stmtPrdtsAccordFactNombre = PrdtsAccordFact::numberPrdtsAccordFactByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFacts = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFacts = current($result);
			}
			
			$stmtPrdtsAccordFactEnCours = PrdtsAccordFact::numberPrdtsAccordFactEnCoursByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsEnCours = current($result);
			}
			
			$stmtPrdtsAccordFactNull = PrdtsAccordFact::numberPrdtsAccordFactNullByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsNull = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactNull, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsNull = current($result);
			}

			$stmtPrdtsAccordFactTermine = PrdtsAccordFact::numberPrdtsAccordFactTermineByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactTermine, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsTermine = current($result);
			}
			
			$stmtPrdtsAccordFactAnnule = PrdtsAccordFact::numberPrdtsAccordFactAnnuleByPeriod($dateDebut,$dateFin);
			$nbresPrdtsAccordFactsAnnule = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFactAnnule, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsAccordFactsAnnule = current($result);
			}
			
			// pour les produits rotation lente
			
			$stmtPrdtsRotationLenteNombre = PrdtsRotationLente::numberPrdtRotLenteByPeriod($dateDebut,$dateFin);
			$nbresPrdtsRotationLentes = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteNombre, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsRotationLentes = current($result);
			}
			
			$stmtPrdtsRotationLenteEnCours = PrdtsRotationLente::numberPrdtRotLenteByPeriodEncours($dateDebut,$dateFin);
			$nbresPrdtsRotationLentesEnCours = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteEnCours, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsRotationLentesEnCours = current($result);
			}
			
			$stmtPrdtsRotationLenteNull = PrdtsRotationLente::numberPrdtRotLenteByPeriodTermine($dateDebut,$dateFin);
			$nbresPrdtsRotationLentesTermine = 0;
			
			while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteNull, SQLSRV_FETCH_ASSOC)) {
				$nbresPrdtsRotationLentesTermine = current($result);
			}
			
			
        $this->render('home.accuiel1',compact('nbresRuptures','nbresRupturesEnCours','nbresRupturesNull','nbresRupturesTermine','nbresRupturesAnnule',
			'nbresVeillesAnnule','nbresVeillesTermine','nbresVeillesNull','nbresVeillesEnCours','nbresVeilles',
			'nbresAccords','nbresAccordsEnCours','nbresAccordsNull','nbresAccordsTermine','nbresAccordAnnule',
			'nbresNewPrdts','nbresNewPrdtsEnCours','nbresNewPrdtsNull','nbresNewPrdtsTermine','nbresNewPrdtsAnnule',
			'nbresAjustCdes','nbresAjustCdesEnCours','nbresAjustCdesNull','nbresAjustCdesTermine','nbresAjustCdesAnnule',
			'nbresAutreIncidents','nbresAutreIncidentsEnCours','nbresAutreIncidentsNull','nbresAutreIncidentsTermine','nbresAutreIncidentsAnnule',
			'nbresIncidentCartes','nbresIncidentCartesEnCours','nbresIncidentCartesTermine','nbresIncidentCartesAnnule','nbresIncidentCartesNull',
			'nbresIncidentMoyens','nbresIncidentMoyensEnCours','nbresIncidentMoyensNull','nbresIncidentMoyensTermine','nbresIncidentMoyensAnnule',
			'nbresIncidentLogistiques','nbresIncidentLogistiquesEnCours','nbresIncidentLogistiquesNull','nbresIncidentLogistiquesTermine','nbresIncidentLogistiquesAnnule',
			'nbresNonConformites','nbresNonConformitesEnCours','nbresNonConformitesNull','nbresNonConformitesTermine','nbresNonConformitesAnnule',
			'nbresRotations','nbresRotationsEnCours','nbresRotationsNull','nbresRotationsTermine','nbresRotationsAnnule','nbresClients2080',
			'nbresPrdtsRotationLentes','nbresPrdtsRotationLentesEnCours','nbresPrdtsRotationLentesTermine',
			'nbresPrdtsAccordFacts','nbresPrdtsAccordFactsEnCours','nbresPrdtsAccordFactsNull','nbresPrdtsAccordFactsTermine','nbresPrdtsAccordFactsAnnule',
			'nbresClientChantiers','nbresClientChantiersEnCours','nbresClientChantiersNull','nbresClientChantiersTermine','nbresClientChantiersAnnule',
			'nbresClients2080'));
		
			
		}
	}
	

    public  function loginUser(){
        header('content-type: application/json');
        $return = [];
        if(isset($_POST['login']) && isset($_POST['password'])){
            $login = $_POST['login'];
            $password = $_POST['password']; 
            if(!empty($login) && !empty($password)){
                $conMessage = App::getDBAuth()->login($login,$password);
                $user = array();
                $session = Session::getInstance();
                if(strcmp($conMessage, "connecte") == 0){ 
                    $user = $_SESSION['user'];
                    $lastUrl = 'index.php?p=home.accuiel1';
                    $return = array("statuts" => 0,"direct"=>$lastUrl, "mes"=> "Vous etes bien connecte");
                }else{
                    $message = 'Une erreur est survenue, réessayer';
                    $return = array("statuts"=> 1,"mes" => $conMessage);
                }
            }else{
                $message = 'Renseigner tous les champs obligatoires';
                $return = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $return = array("statuts" => 1, "mes" => $message);
        }
        echo json_encode($return);
    }
	
	
	public function resetPass(){
		
		header('content-type: application/json');
        $result = [];

        if(isset($_POST['oldPassword']) && !empty($_POST['oldPassword']) && isset($_POST['newPassword']) && !empty($_POST['newPassword']) 
			&& isset($_POST['confirmPassword']) && !empty($_POST['confirmPassword'])) {

            $oldPassword = $_POST['oldPassword'];
            $newPassword = $_POST['newPassword'];
            $confirmPassword = $_POST['confirmPassword'];
				
				$user = array();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
            if(!empty($user)){
				
				$ancien = $user['password'];
				$ancienSaisi = $oldPassword;
				
				
				if(strcmp($ancien,$ancienSaisi) == 0){
					
					if(strcmp($newPassword,$confirmPassword) == 0){
						
						$addUpdate = User::resetPassword($newPassword,$user['idUser']);

						if ($addUpdate == TRUE) {
							$message = "La reinitialisation a ete bien effectue";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1, "mes" => $message);
						}
						
					}else{
						$message = "Les mot de passe ne sont pas identiques";
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
						$message = "Ancien mot de passe est incorrect";
						$result = array("statuts" => 1, "mes" => $message);
					}
            }else {
                $message = "Une erreur est survenue, reessayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);
    }
	
	public function modifierCap(){
		
		header('content-type: application/json');
        $result = [];
		

        if(isset($_POST['capJour']) && !empty($_POST['capJour']) && isset($_POST['Realisations90']) && !empty($_POST['Realisations90']) && !empty($_POST['RealisationsAV']) && isset($_POST['RealisationsAV'])) {
			
				$user = array();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$date = date('Y-m-d');
				$today = date("Y-m-d h:m:s");
				
				$nbreLiraisons = 0 ;
				
				if(!empty($_POST['nbreLiraisons'])){
				
					$nbreLiraisons = $_POST['nbreLiraisons'];
				}
				
				// var_dump($nbreLiraisons);
				// die();

				$capJour = $_POST['capJour'];
				$Realisations90 = $_POST['Realisations90'];
				$RealisationsAV = $_POST['RealisationsAV'];
			
				$stmt = Cap::oldCapDay($today,$user['idUser']);
				$capOld = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
				
					$capOld = array("idCap"=>$result['idCap'],
						"idUser"=>$result['idUser'],
						"dateEntree"=>$result['dateEntree'],
						"tauxJournalier"=>$result['tauxJournalier'],
						"Realisations90"=>$result['Realisations90'],
								);
				}
				
            if(!empty($user)){
				
				if(empty($capOld)){
						
					$addUpdate = Cap::save($capJour,$Realisations90,$RealisationsAV,0,$user['idUser'],$today);

					if ($addUpdate == TRUE) {
						$message = "L'enregistrement a ete bien effectue";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}else{
					
					$addUpdate = Cap::save($capJour,$Realisations90,$RealisationsAV,0,$user['idUser'],date('Y-m-d',date_timestamp_get($capOld['dateEntree'])),$capOld['idCap']);

					if ($addUpdate == TRUE) {
						$message = "L'enregistrement a ete bien effectue";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}
				
            }else {
                $message = "Une erreur est survenue, reessayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard !!!!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);
    }
	
	public function visiteClt(){
		
		header('content-type: application/json');
        $result = [];

        if(isset($_POST['visiteClt']) && !empty($_POST['visiteClt'])) {
			
				$user = array();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$date = date('Y-m-d');
				$today = date("Y-m-d h:m:s");

				$visiteClt = $_POST['visiteClt'];
			
				$stmt = VisiteClt::oldCapDay($today,$user['idUser']);
				$visiteOld = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
				
					$visiteOld = array("idVisiteClt"=>$result['idVisiteClt'],
						"idUser"=>$result['idUser'],
						"dateEntree"=>$result['dateEntree'],
						"visite"=>$result['visite'],
								);
				}
				
            if(!empty($user)){
				
				if(empty($visiteOld)){
						
					$addUpdate = VisiteClt::save($visiteClt,$user['idUser'],$today);

					if ($addUpdate == TRUE) {
						$message = "L'enregistrement a ete bien effectue";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}else{
					
					$addUpdate = VisiteClt::save($visiteClt,$user['idUser'],date('Y-m-d',date_timestamp_get($visiteOld['dateEntree'])),$visiteOld['idVisiteClt']);
					
					if ($addUpdate == TRUE) {
						$message = "L'enregistrement a ete bien effectue";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}
				
            }else {
                $message = "Une erreur est survenue, reessayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);
    }
	
	public function logout(){
        header('content-type: application/json');
        $result = " ";
        $session = Session::getInstance();
        if(isset($_SESSION['user'])){
            if(App::getDBAuth()->signOut() == true){
                $lastUrl = 'index.php?p=home.index';
                $result = array("statuts" => 0, "direct"=>$lastUrl, "mes" => "Vous etes deconnete");
            }else{
                $result = array("statuts" => 0, "mes" => "Une erreur est survenue");
            }
        }
        echo json_encode($result);
    }

	public function Objectifs(){
		
		// les conditions la page d'erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
			
				$stmtAgence = Agence::all();
				$agences = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					
					/*    string(5) "BQNKO" string(5) "AKBTQ" string(3) "DIG" string(5) "BQK12" string(5) "NKOBQ" string(5) "LDBES" string(5) 
					     "LDMBO" string(3) "DIG" string(3) "M50" string(4) "M120" string(3) "M20" string(4) "M100" string(3) "PK5" string(4) "M110" 
						 string(5) "BQDJE" string(5) "BQTAM" string(5) "BQBAM" string(5) "BQBER" string(5) "BQNGA" string(5) "BQMES" string(5) "BQLON" 
						 string(5) "BQMOK" string(5) "HMMOK" string(5) "BQKRI" string(5) "HMCOR" string(3) "SSR" string(5) "YABTQ" string(5) "BQGDH" 
						 string(5) "BQEME" string(5) "BQBON" string(5) "AXBTQ" string(4) "SBEA" string(5) "BQDOU" string(5) "BQMBO" string(3) "DIG" string(5) "AKBTQ"    */
						 
					$privileges = 'AXBTQ,BQK12,AKBTQ,BQMBO,BQDOU,BQBON,BQEME,SBEA,BQGDH,YABTQ,SSR,HMCOR,BQMOK,HMMOK,BQLON,BQMES,BQNGA,BQKRI,BQTAM,BQDJE,BQBAM,BQBER,LDMBO,LDBES,NKOBQ';
						$mag = explode(' ',$result['nomMag']);
					 
					// var_dump($mag[0]);
					 
					 if(in_array($mag[0] ,explode(',',$privileges))) {
						$stmtVentes = RequeteVentes::SelectAgence($result['nomMag']);
						$montantVentes = 0;
						$pers = array();
						while ($result1 = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
							$montantVentes = $montantVentes + $result1['MONTANT_TTC'];
						}
						
						$pers = array(
							"id" => $result['idAgence'],
							"designation" => $result['designation'],
							"objectif" => $result['objectif'],
							"nomMag" => $result['nomMag'],
							"ventes" => $montantVentes,
						);
						$agences[] = $pers;
					}
					
				}
				
				// die();
			
        $this->render('home.objectif',compact('agences'));	
		
		}

    }
	
	
	public function cltsObjectif(){

		// la condition pour la page d'erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			$montantVentes = 1;
			$montantVentesAll = 1;
			$objectifAgences = 1;
			
			$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
		}else{
			
			$stmtCltsObjectif = ClientsRouges::SelectAllObjectif();
			$CltsObjectifs = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtCltsObjectif, SQLSRV_FETCH_ASSOC)) {
				
					/*$stmtObjectifVentes = ClientsRouges::SelectAllObjectifClts();
					while ($result2 = sqlsrv_fetch_array($stmtObjectifVentes, SQLSRV_FETCH_ASSOC)) {
						
						/* var_dump((string)$result2['contact']);
						var_dump($result['CONTACT']);
						die(); */
						
						//if(strcmp((string)$result2['contact'],$result['CONTACT']) == 0){
							
							$pers = array(
							"CLIENT" => $result['CLIENT'],
							"NUM_CLT" => $result['NUM_CLT'],
							"CA_MOIS" => $result['CA_MOIS'],
							"CONTACT" => $result['CONTACT'],
							"ETAT" => $result['ETAT'],
							"SITE" => $result['SITE'],
							"categorie" => $result['categorie'],
							);
							
							$CltsObjectifs[] = $pers;
						//}
						
					}
				
			}
		
	/*	$montantVentes = 0;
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
			} */

        $this->render('home.cltsObjectif',compact('CltsObjectifs'));
		
		//}
    }
	
	public function ClientRougesLast(){

		// la condition pour la page d'erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			$montantVentes = 1;
			$montantVentesAll = 1;
			$objectifAgences = 1;
			
			$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
		}else{
			
        $stmtCltsObjectif = ClientsRouges::SelectAllLast();
        $CltsLasts = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtCltsObjectif, SQLSRV_FETCH_ASSOC)) {
		
				$pers = array(
					"DATEMAX" => $result['DATEMAX'],
					"CLIENT" => $result['CLIENT'],
					"NBR_JR" => $result['NBR_JR'],
					"CONTACT" => $result['CONTACT'],
					"CATEGOIE" => $result['CATEGOIE'],
					"Agence Appartenance" => $result['Agence Appartenance'],
					);	
				$CltsLasts[] = $pers;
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

			$this->render('home.cltsLast',compact('CltsLasts','montantVentes','montantVentesAll','objectifAgences'));
			
		}
        
    }
	
	
	public function clients2080(){

		// les conditions de la page d'erreur 
		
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
					);
				}
				
			
				$stmtClients2080 = Clients2080Famille::SelectAll();
				$Clts2080 = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtClients2080, SQLSRV_FETCH_ASSOC)) {
					
					$privileges = 'Agence';
					if(in_array($user['privilege'] ,explode(',',$privileges))) {
						
						$site = explode(' ',$result['SITE_CDE']);
						$site1 = explode(' ',$user['site']);
						
						
						if($site1[0] == $site[0]){
							
							$pers =  array("NumClient"=>$result['NumClient'],
								"CLIENT"=>$result['CLIENT'],
								"Tel"=>$result['Tel'],
								"percentage_CA_TOTAL"=>$result['percentage_CA_TOTAL'],
								"FAMILLE"=>$result['FAMILLE'],
								"rank1"=>$result['rank1'],
								"SITE_CDE"=>$result['SITE_CDE'],
							);
							
							$Clts2080[] = $pers;
						}
						
						
					 }else{
						
						 
						$pers =  array("NumClient"=>$result['NumClient'],
								"CLIENT"=>$result['CLIENT'],
								"Tel"=>$result['Tel'],
								"percentage_CA_TOTAL"=>$result['percentage_CA_TOTAL'],
								"FAMILLE"=>$result['FAMILLE'],
								"rank1"=>$result['rank1'],
								"SITE_CDE"=>$result['SITE_CDE'],
							);
							
							$Clts2080[] = $pers;
						 
					 }
					
				}
		
		/* $montantVentes = 0;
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
			} */

        $this->render('home.clients2080',compact('Clts2080'));
	
	}
        

    }
	
	public function Plaques(){
				
			$plaques = array();
			
			$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
		}
		$this->render('home.plaques',compact('plaques','agences'));
	}
	
	public function archivesPlaques(){
				
			$plaques = array();
			
			$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
		}
		$this->render('home.PlaquesArchives',compact('plaques','agences'));
	}
	
	
	public function searchAgence(){
        header('content-type: application/json');
					
        if(isset($_POST['selectAg']) && !empty($_POST['selectAg'])) {
			
			$selectAg = $_POST['selectAg'];
			
			$stmtAgence = Agence::searchById($selectAg);
            $agence = '';
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				
                $agence .= $result['idAgence'];
				
            }
                $result = array("statuts" => 0,"mes" => $agence);
            
        }else {
            $message = "Veuillez selectionner une agence";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function searchAgenceArchives(){
        header('content-type: application/json');
					
        if(isset($_POST['selectAg']) && !empty($_POST['selectAg'])) {
			
			$selectAg = $_POST['selectAg'];
			
			$stmtAgence = Agence::searchById($selectAg);
            $agence = '';
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				
                $agence .= $result['idAgence'];
				
            }
                $result = array("statuts" => 0,"mes" => $agence);
            
        }else {
            $message = "Veuillez selectionner une agence";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function plaquesAgences(){
		
        if(isset($_GET['agence']) && !empty($_GET['agence'])) {
			
			$selectAg = $_GET['agence'];
			
			$stmtAgence = Agence::searchById($selectAg);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				
                $agence = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
            }
			
			$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
		 }
				
				$stmtPlaques = Plaques::SelectAll();
				$plaques = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtPlaques, SQLSRV_FETCH_ASSOC)) {
					
					$stmtPlaquesAgences = ReponsesPlaques::compareAgence($agence['id'],$result['CODE_X3']);
						$plaquesAgenceExist = array();
						while ($result1 = sqlsrv_fetch_array($stmtPlaquesAgences, SQLSRV_FETCH_ASSOC)) {
							
							$plaquesAgenceExist = array(
								"id" => $result1['idReponsesPlaques'],
								"idAgence" => $result1['idAgence'],
								"codeArticle" => $result1['codeArticle'],
								"designation" => $result1['designation'],
								"idUser" => $result1['idUser'],
							);
						}
					
					if(empty($plaquesAgenceExist)){
						
						$pers =  array("CODE_X3"=>$result['CODE_X3'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"FAMILLE"=>$result['FAMILLE'],
						);
					
						$plaques[] = $pers;
					}
				}
            $this->render('home.plaquesAgences',compact('plaques','agences','agence'));
			
        }else{
			
				$plaques = array();
				
				$stmtAgence = Agence::all();
				$agences = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idAgence'],
						"designation" => $result['designation'],
						"objectif" => $result['objectif'],
						"nomMag" => $result['nomMag'],
					);
					$agences[] = $pers;
			}
		$this->render('home.plaques',compact('plaques','agences'));
		
		}
    }
	
	public function plaquesAgencesArchives(){
		
        if(isset($_GET['agence']) && !empty($_GET['agence'])) {
			
			$selectAg = $_GET['agence'];
			
			$stmtAgence = Agence::searchById($selectAg);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				
                $agence = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
            }
			//var_dump('Test de fonction');
			$stmtAgenceAll = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgenceAll, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
			}
				//var_dump('Test de fonction 00000');
				$stmtPlaquesAgences = ReponsesPlaques::compareByAgence($agence['id']);
						$plaques = array();
						$pers = array();
						while ($result1 = sqlsrv_fetch_array($stmtPlaquesAgences, SQLSRV_FETCH_ASSOC)) {
							
							$pers = array(
								"id" => $result1['idReponsesPlaques'],
								"idAgence" => $result1['idAgence'],
								"codeArticle" => $result1['codeArticle'],
								"designation" => $result1['designation'],
								"famille" => $result1['famille'],
								"idUser" => $result1['idUser'],
							);
							
							$plaques[] = $pers;
						}
				/*var_dump($plaques);
					die();*/					
					 $this->render('home.plaquesAgencesArchives',compact('plaques','agences','agence'));
				}
		}
	
	public function miseJourPlaques(){
        header('content-type: application/json');
        $result = [];
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
        if(isset($_POST['article']) && !empty($_POST['article']) && isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['famille']) && !empty($_POST['famille']) && isset($_POST['agence']) && !empty($_POST['agence'])) {
			
			$codeArticle = $_POST['article'];
			$designation = $_POST['designation'];
			$famille = $_POST['famille'];
			$agence = $_POST['agence'];
			
			if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

					$user = $_SESSION['user'];
    
				$addPlaques = ReponsesPlaques::save((int)$agence,$codeArticle,$designation,$famille,$user['idUser']);
					if ($addPlaques === true) {
						$message = "L'incident a bien été enregistré";
						$result = array("statuts" => 0, "mes" => $message, "agence" => (int)$agence);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}	
			
			 }else {
				$message = "Une erreur est survenue, reessayez plus tard 0000 !!";
				$result = array("statuts" => 1, "mes" => $message);
			}
            
        }else {
            $message = "Une erreur est survenue, reessayez plus tard 0000 !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function Ventes3Mois(){
	
	//condition afficher la page d'erreur
	
		$Ventes3Mois = array();
		
		$userAgence = array();
        $session = Session::getInstance();
        $userAgence = $_SESSION['user'];
		
			$stmtAgence = Agence::searchById($userAgence['agence']);
			$agence = array();
			while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$agence = array(
					"id" => $result2['idAgence'],
					"designation" => $result2['designation'],
				);
			}
				$stmtRequeteVentes3Mois = RequeteVentes3Mois::SelectAllByAgence();
		
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRequeteVentes3Mois, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array(
								"SITE"=>$result['SITE'],
								"CODE_SAGE"=>$result['CODE_SAGE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"QTE"=>$result['QTE'],
								"CODEX3"=>$result['CODEX3'],
								"FAMILLE"=>$result['FAMILLE'],
								"AGENCE"=>$agence['designation'],
							);
						
						$Ventes3Mois[] = $pers;
					
				}
			
			$this->render('home.ventes3Mois',compact('Ventes3Mois'));
					
		
	}
		
	public function Ventes3MoisAgence(){

		$stmtUser = User::all();
		$users = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
			
			if (strcmp($result['privilege'], "Agence") == 0) {
				
			$stmtAgence = Agence::searchById($result['agence']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"idUser" => $result['idUser'],
				"login" => $result['login'],
				"agence" => $agence['designation'],
				"privilege" => $result['privilege'],
			);
			$users[] = $pers;
			
			}
		}
		
	$this->render('home.Ventes3MoisAgence',compact('users'));

	}
	
	public function DetailVentesAgence(){
			
		if(isset($_GET['id']) && !empty($_GET['id'])){
		
		$id = $_GET['id'];
		
		 $stmtUser = User::searchById($id);
			$user = array();
			while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
				$user =  array("idUser"=>$result['idUser'],
					"login"=>$result['login'],
					"privilege"=>$result['privilege'],
					"password"=>$result['password'],
					"agence"=>$result['agence'],
					);	
			}
			
			$stmtAgence = Agence::searchById($user['agence']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$stmtRequeteVentes3Mois = RequeteVentes3Mois::SelectByAgence($agence['nomMag']);
		
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRequeteVentes3Mois, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array(
								"SITE"=>$result['SITE'],
								"CODE_SAGE"=>$result['CODE_SAGE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"QTE"=>$result['QTE'],
								"CODEX3"=>$result['CODEX3'],
								"FAMILLE"=>$result['FAMILLE'],
								"AGENCE"=>$agence['designation'],
							);
						
						$Ventes3Mois[] = $pers;
					
				}
				
			$this->render('home.ventesDetailAgence',compact('Ventes3Mois','agence'));
		
		}
    }
	
	
   public function etatsStats(){
	   
		if(isset($_POST['dateDebutStat']) && !empty($_POST['dateDebutStat']) && isset($_POST['dateFinStat']) && !empty($_POST['dateFinStat']) && isset($_POST['represent']) && !empty($_POST['represent'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$dateDebut = $_POST['dateDebutStat'];
				$dateFin = $_POST['dateFinStat'];
				$represent = $_POST['represent'];
				$contentEtats = '';
				
				// var_dump($dateDebut);
				// var_dump($dateFin);
				// var_dump($represent);
				// die();
				
				$session = new Session();
				$session->write('dateDebut',$dateDebut);
				$session->write('dateFin',$dateFin);
				$session->write('represent',$represent);
				
				$stmtReprVentes = StatsVentes::allRepresentants();
		
				$representants = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtReprVentes, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"VENDEUR"=>$result['VENDEUR'],
						);
					
					$representants[] = $pers;		
					
				}
				
				$stmtStatsVentes = StatsVentes::searchStatsRepresent($dateDebut,$dateFin,$represent);
				
				$resultEtats = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtStatsVentes, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array("DATE_FACTURE"=>$result['DATE_FACTURE'],
							"SITE_CDE"=>$result['SITE_CDE'],
							"VENDEUR"=>$result['VENDEUR'],
							"CLIENT"=>$result['CLIENT'],
							"FAMILLE"=>$result['FAMILLE'],
							"CODE SAGE_100"=>$result['CODE SAGE_100'],
							"REFERENCE"=>$result['REFERENCE'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"QUANTITE"=>$result['QUANTITE'],
							"MONTANT"=>$result['MONTANT'],
						);
					
					$resultEtats[] = $pers;		
					
				}
				
				$this->render('home.etatsStats',compact('resultEtats','representants'));
				
			}else{
				
				$stmtReprVentes = StatsVentes::allRepresentants();
				
				$representants = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtReprVentes, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"VENDEUR"=>$result['VENDEUR'],
						);
					
					$representants[] = $pers;		
					
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('home.etatsStats',compact('resultEtats','representants'));
			}

	}
	
	public function NbreFactureAG(){
		 
		 // Liste de variables de recuperation
		 
			$nbresFacAg = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtSelectAll = NbreFactureAG::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtSelectAll, SQLSRV_FETCH_ASSOC)) {
				
						$pers =  array("SITE"=>$result['SITE'],
							"NBRFAC"=>$result['NBRFAC'],
							"MOIS"=>$result['MOIS'],
							"ANNEE"=>$result['ANNEE'],
						);
			
					$nbresFacAg[] = $pers;
				
				}
			
			$this->render('home.nbreFactureAG',compact('nbresFacAg'));
			
		}
		
		
		public function nbresFacRepresentant(){
			
			if(isset($_POST['representant']) && !empty($_POST['representant'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$representant = $_POST['representant'];
				$contentEtats = '';
				
				$session = new Session();
				$session->write('representant',$representant);
				
				$stmtVendeurs = NbreFactureRepresentant::selectAllRepresentant();
		
				$representants = array();
				$pers = array();
				while ($resultVendeur = sqlsrv_fetch_array($stmtVendeurs, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"VENDEUR"=>$resultVendeur['VENDEUR'],
						);
					
					$representants[] = $pers;		
					
				}
				
				$nbresFacAg = array();
				$pers = array();
				$nbresFact = 0;
				$mois = 'Test';
				
				// Liste des mois de l'annee 
			
					$stmtSelectMois = NbreFactureRepresentant::selectAllMois();
					
					while ($resultMois = sqlsrv_fetch_array($stmtSelectMois, SQLSRV_FETCH_ASSOC)) {
						
						// Liste des nbres de factures total
							
							$stmtSelectAll = NbreFactureRepresentant::selectAll();
					
								while ($resultAll = sqlsrv_fetch_array($stmtSelectAll, SQLSRV_FETCH_ASSOC)) {
									
									// Liste des nbres de factures total
									
										// verification de l'agence
										
										if(strcmp($representant,$resultAll['VENDEUR']) == 0 && $resultAll['MOIS'] == $resultMois['MOIS'] ){
											
											$nbresFact = $nbresFact + $resultAll['NBRFAC'];
											
											$mois  = $resultAll['ANNEE'];
										}
										
									}
								  	
								$pers =  array("VENDEUR"=>$representant,
									"NBRFAC"=>$nbresFact,
									"MOIS"=>$resultMois['MOIS'],
									"ANNEE"=>$mois,
								);
					
							$nbresFacAg[] = $pers;
							
							$nbresFact = 0 ;
							
						}
				
				$this->render('home.nbresFacRepresentant',compact('nbresFacAg','representants'));
				
			}else{
				
				$stmtVendeurs = NbreFactureRepresentant::selectAllRepresentant();
		
				$representants = array();
				$pers = array();
				while ($resultVendeur = sqlsrv_fetch_array($stmtVendeurs, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"VENDEUR"=>$resultVendeur['VENDEUR'],
						);
					
					$representants[] = $pers;		
					
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('home.nbresFacRepresentant',compact('nbresFacAg','representants'));
			}

			
		}
		
		public function tauxDisponibilite(){
		 
		 // Liste de variables de recuperation
		 
			$tauxDisponibilites = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtTauxDisponibilite = TauxDisponibilite::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtTauxDisponibilite, SQLSRV_FETCH_ASSOC)) {
				
				$pers =  array("type"=>$result['type'],
					"origine"=>$result['origine'],
					"REFERENCE"=>$result['REFERENCE'],
					"DESIGNATION"=>$result['DESIGNATION'],
					"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
					"REGION"=>$result['REGION'],
					"INTITULE"=>$result['INTITULE'],
					"STOCK_date"=>$result['STOCK_date'],
					"objectif_stock"=>$result['objectif_stock'],
					"Objectif_Mensuel"=>$result['Objectif_Mensuel'],
					"Taux disponibilite"=>$result['Taux disponibilite'],
					"Qte_a_commander"=>$result['Qte_a_commander'],
				);
	
				$tauxDisponibilites[] = $pers;
					
							
			}
			
			$this->render('home.tauxDisponibilite',compact('tauxDisponibilites'));
			
		}
		
	public function Ventes6Mois(){
		 
		 // Liste de variables de recuperation
		 
			$ventes6Mois = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtVentes6Mois = Ventes6Mois::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtVentes6Mois, SQLSRV_FETCH_ASSOC)) {
				
				$pers =  array("DATE_FACTURE"=>$result['DATE_FACTURE'],
								"SITE"=>$result['SITE'],
								"CODE_SAGE"=>$result['CODE_SAGE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"QTE"=>$result['QTE'],
								"CODEX3"=>$result['CODEX3'],
								"FAMILLE"=>$result['FAMILLE'],
							);
	
				$ventes6Mois[] = $pers;
					
							
			}
			
			$this->render('home.Ventes6Mois',compact('ventes6Mois'));
			
		}	
		
		public function VentesAmeublement(){
		 
		 // Liste de variables de recuperation
		 
			$VentesAmeublement = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		
		 
		 $stmtVentesAmeublement = RequeteVentesAmeublement::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtVentesAmeublement, SQLSRV_FETCH_ASSOC)) {
				
				$pers =  array("ANNEE"=>$result['ANNEE'],
								"MOIS"=>$result['MOIS'],
								"REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"QUANTITE"=>$result['QUANTITE'],
								"VENDEUR"=>$result['VENDEUR'],
								"FAMILLE"=>$result['FAMILLE'],
								"SITE_CDE"=>$result['SITE_CDE'],
								"DATE_FACTURE"=>$result['DATE_FACTURE'],
								"NUM_0"=>$result['NUM_0'],
							);
							
				$VentesAmeublement[] = $pers;
					
							
			}
			
			$this->render('home.VentesAmeublement',compact('VentesAmeublement'));
			
		}
		
		
		public function tauxDisponibiliteRot(){
		 
		 // Liste de variables de recuperation
		 
			$tauxDisponibilites = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtTauxDisponibiliteRot = TauxDisponibiliteRot::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtTauxDisponibiliteRot, SQLSRV_FETCH_ASSOC)) {
				
				$pers =  array("type"=>$result['type'],
					"origine"=>$result['origine'],
					"ref"=>$result['ref'],
					"DESIGNATION"=>$result['DESIGNATION'],
					"FAMILLE"=>$result['FAMILLE'],
					"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
					"STOCK_DATE"=>$result['STOCK_DATE'],
					"objectif_stock_mensuel_reseau"=>$result['objectif_stock_mensuel_reseau'],
					"objectif_stock"=>$result['objectif_stock'],
					"Taux disponibilite"=>$result['Taux disponibilite'],
					"qte_production"=>$result['qte_production'],
				);
	
				$tauxDisponibilites[] = $pers;
				
			}
			
			$this->render('home.tauxDisponibiliteRot',compact('tauxDisponibilites'));
			
		}	
		
	public function clients2080Articles(){
		 
		 // Liste de variables de recuperation
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			$stmtAgenceUser = Agence::searchById($user['agence']);
				$agenceUser = array();
				while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
					
					$detail = explode(" ", $result3['designation']);
					
					$agenceUser = array(
						"id" => $result3['idAgence'],
						"designation" => $detail[0],
					);
				}
			
			$clients2080Articles = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 
		 $privileges = 'Agence,Ld Alimentaire';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				// var_dump($agenceUser['designation']);
				// die();
				
				$stmtClients2080Articles1 = Clients2080Articles::SelectByAgence($agenceUser['designation']);
				
				// var_dump($stmtClients2080Articles1);
				
				while ($result = sqlsrv_fetch_array($stmtClients2080Articles1, SQLSRV_FETCH_ASSOC)) {
					
					if($result['STOCK_RESEAU'] !== null) {
						
						$pers =  array("CODE_CLIENT"=>$result['CODE CLIENT'],
							"CLIENT"=>$result['CLIENT'],
							"TEl"=>$result['TEl'],
							"CODE"=>$result['CODE'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"FAMILLE"=>$result['FAMILLE'],
							"FREQUENCE_ACHAT"=>$result['FREQUENCE ACHAT 2024_2025'],
							"DERNIER_DATE_ACHAT"=>$result['DERNIER DATE ACHAT'],
							"NB_JOUR_DORMANT"=>$result['NB_JOUR DORMANT'],
							"TAUX_DISPONIBILITE"=>$result['TAUX DE DISPONIBILITE'],
							"STOCK_RESEAU"=>$result['STOCK_RESEAU'],
							"STOCK_MAGASIN"=>$result['STOCK_MAGASIN'],
							"INTITULE"=>$result['INTITULE'],
						);
		
						$clients2080Articles[] = $pers;
						
					}
					
				}
			
			$this->render('home.clients2080Articles',compact('clients2080Articles'));
				
				
			}else{ 
				
				$stmtClients2080Articles = Clients2080Articles::selectAll();
				
				while ($result = sqlsrv_fetch_array($stmtClients2080Articles, SQLSRV_FETCH_ASSOC)) {
					ini_set('memory_limit', '1024M');
					if($result['STOCK_RESEAU'] !== null) {
						
						$pers =  array("CODE_CLIENT"=>$result['CODE CLIENT'],
							"CLIENT"=>$result['CLIENT'],
							"TEl"=>$result['TEl'],
							"CODE"=>$result['CODE'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"FAMILLE"=>$result['FAMILLE'],
							"FREQUENCE_ACHAT"=>$result['FREQUENCE ACHAT 2024_2025'],
							"DERNIER_DATE_ACHAT"=>$result['DERNIER DATE ACHAT'],
							"NB_JOUR_DORMANT"=>$result['NB_JOUR DORMANT'],
							"TAUX_DISPONIBILITE"=>$result['TAUX DE DISPONIBILITE'],
							"STOCK_RESEAU"=>$result['STOCK_RESEAU'],
							"STOCK_MAGASIN"=>$result['STOCK_MAGASIN'],
						);
		
						$clients2080Articles[] = $pers;
						
					}
					
				}
				
				$this->render('home.clients2080Articles',compact('clients2080Articles'));
			
			}
		 
		}

		
	public function tauxDisponibiliteReseau(){
		
		if(isset($_POST['famille']) && !empty($_POST['famille'])){
			
				$famille = $_POST['famille'];
				$contentFamille = '';
				
				$session = new Session();
				$session->write('famille',$famille);
				
				$stmtFamille = TauxDisponibiliteReseau::searchFamille();
		
				$familles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"FAMILLE"=>$result['FAMILLE'],
						);
					
					$familles[] = $pers;		
					
				}
				
			 // Liste de variables de recuperation
		 
				$tauxDispoReseaux = array();
				$pers = array();
				
			 // Liste de agences dans la Requetes
			 
			 $stmtTauxDisponibiliteReseau = TauxDisponibiliteReseau::selectByFamille($famille);
					
				while ($result = sqlsrv_fetch_array($stmtTauxDisponibiliteReseau, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("type"=>$result['type'],
							"origine"=>$result['origine'],
							"ref"=>$result['ref'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"FAMILLE"=>$result['FAMILLE'],
							"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
							"Taux disponibilite"=>$result['Taux disponibilite'],
							"STOCK_DATE"=>$result['STOCK_DATE'],
							"objectif_stock_mensuel_reseau"=>$result['objectif_stock_mensuel_reseau'],
							"objectif_stock"=>$result['objectif_stock'],
							"qte_production"=>$result['qte_production'],
							"Dernier_reception_MAG_CENT"=>$result['Dernier_reception_MAG_CENT'],
							"Date_derner_recep_MAG_C"=>$result['Date_derner_recep_MAG_C'],
							"QTE_a_commander"=>$result['QTE_a_commander'],
							"type_rotation"=>$result['type_rotation'],
						);
		
						$tauxDispoReseaux[] = $pers;
						
				}
				
				$this->render('home.tauxDisponibiliteReseau',compact('tauxDispoReseaux','familles'));
			
		}else{
				
				$stmtFamille = TauxDisponibiliteReseau::searchFamille();
		
				$familles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"FAMILLE"=>$result['FAMILLE'],
						);
					
					$familles[] = $pers;		
					
				}
				
				$tauxDispoReseaux = array();
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('home.tauxDisponibiliteReseau',compact('tauxDispoReseaux','familles'));
			}
	}
		
		
		public function StockVendu(){
		 
		 // Liste de variables de recuperation
		 
			$stockVendus = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtStockVendus = StockVendu::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtStockVendus, SQLSRV_FETCH_ASSOC)) {
			
				$pers =  array("site_expedition"=>$result['site_expedition'],
					"STOCK site_expedition"=>$result['STOCK site_expedition'],
					"ITMREF_0"=>$result['ITMREF_0'],
					"DESIGNATION"=>$result['DESIGNATION'],
					"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
					"SALFCY_0"=>$result['SALFCY_0'],
					"QTE_COMMANDE"=>$result['QTE_COMMANDE'],
					"BPCORD_0"=>$result['BPCORD_0'],
					"CLIENT commande"=>$result['CLIENT commande'],
					"SITE VENTE"=>$result['SITE VENTE'],
					"BC"=>$result['BC'],
					"date commande"=>$result['date commande'],
					"BL"=>$result['BL'],
					"date_transfert"=>$result['date_transfert'],
					"QTE_LIVRE"=>$result['QTE_LIVRE'],
					"Reception"=>$result['Reception'],
					"date_recept"=>$result['date_recept'],
					"Poids KG"=>$result['Poids KG'],
					"Poids KG du BC"=>$result['Poids KG du BC'],
					"QTE_receipt"=>$result['QTE_receipt'],
					"TRAJET"=>$result['TRAJET'],
					"Region Expedition"=>$result['Region Expedition'],
					"Region Vente"=>$result['Region Vente'],
					"Region commande"=>$result['Region commande'],
					"Type livraison"=>$result['Type livraison'],
					"Statut livraison"=>$result['Statut livraison'],
				);

				$stockVendus[] = $pers;
				
			}
			
			$this->render('home.stockVendus',compact('stockVendus'));
			
		}
		
		
	public function RetourArticles(){
		 
		 // Liste de variables de recuperation
		 
			$retourArticles = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtRetourArticles = RetourArticles::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtRetourArticles, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array("Agence CAT B"=>$result['Agence CAT B'],
						"CODE_X3"=>$result['CODE_X3'],
						"DESIGNATION"=>$result['DESIGNATION'],
						"FAMILLE"=>$result['FAMILLE'],
						"Prix valoriser Agence CAT B > 1M"=>$result[' Prix valoriser Agence CAT B > 1M '],
						"Stock Agence CAT B"=>$result[' Stock Agence CAT B'],
						"Agence CAT A"=>$result['Agence CAT A'],
						"Stock Agence CAT A"=>$result['Stock Agence CAT A'],
						"Agence CAT A VENTE MAx mensuel > 1 Million"=>$result['Agence CAT A VENTE MAx mensuel > 1 Million'],
						"STOCK_MAG_CENTRAl"=>$result['STOCK_MAG_CENTRAl'],
					);
	
					$retourArticles[] = $pers;
					
			}
			
			$this->render('home.retourArticles',compact('retourArticles'));
			
		}

	public function BTNonTransformes(){
		 
		 // Liste de variables de recuperation
		 
			$BcNonTransformes = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtBtNonTransformes = BcNonTransformes::selectAll();
		 
			while ($result = sqlsrv_fetch_array($stmtBtNonTransformes, SQLSRV_FETCH_ASSOC)) {
				
				// if(strcmp($result['Etat commande'], "non solde") == 0){
					
					$pers =  array("site_expedition"=>$result['site_expedition'],
					"STOCK_SITE_DISPO_EXPEDITION"=>$result['STOCK_SITE_DISPO_EXPEDITION'],
					"CLIENT commande"=>$result['CLIENT commande'],
					"BC"=>$result['BC'],
					"date commande"=>$result['date commande'],
					"BT"=>$result['BT'],
					"date_transfert"=>$result['date_transfert'],
					"Reception"=>$result['Reception'],
					"date_recept"=>$result['date_recept'],
					"TRAJET"=>$result['TRAJET'],
					"Statut livraison"=>$result['Statut livraison'],
					"Etat commande"=>$result['Etat commande'],
				);

				$BcNonTransformes[] = $pers;
				
				//}
			}
			
			$this->render('home.BTNonTransforme',compact('BcNonTransformes'));
			
		}
		
		
		public function prdtsRotationLenteX3(){
		 
		 // Liste de variables de recuperation
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			$stmtAgenceUser = Agence::searchById($user['agence']);
				$agenceUser = array();
				while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
					
					$detail = explode(" ", $result3['designation']);
					
					$agenceUser = array(
						"id" => $result3['idAgence'],
						"designation" => $detail[0],
					);
				}
			
			$prdtsRotLentes = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 
		 $privileges = 'Agence,Ld Alimentaire';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				// var_dump($agenceUser['designation']);
				// die();
				
				$stmtPrdtsRotationLenteX3 = PrdtsRotationLenteX3::SelectByAgence($agenceUser['designation']);
				
				// var_dump($stmtClients2080Articles1);
				
				while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteX3, SQLSRV_FETCH_ASSOC)) {
					
					// if($result['STOCK_RESEAU'] !== null) {
						
						$pers =  array("Agence"=>$result['Agence'],
							"CODE"=>$result['CODE'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
							"stock_moyen"=>$result['stock_moyen'],
							"taux rotation"=>$result['Taux rotation'],
							"Stock A Date"=>$result['Stock A Date'],
							"QTE VENDU 90J"=>$result['QTE VENDU 90J'],
						);
		
						$prdtsRotLentes[] = $pers;
						
					//}
					
				}
			
			$this->render('home.prdtsRotLentes',compact('prdtsRotLentes'));
				
				
			}else{ 
				
				$stmtPrdtsRotationLenteX3 = PrdtsRotationLenteX3::SelectAll();
				
				while ($result = sqlsrv_fetch_array($stmtPrdtsRotationLenteX3, SQLSRV_FETCH_ASSOC)) {
					
					// if($result['STOCK_RESEAU'] !== null) {
						
						$pers =  array("Agence"=>$result['Agence'],
							"CODE"=>$result['CODE'],
							"DESIGNATION"=>$result['DESIGNATION'],
							"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
							"stock_moyen"=>$result['stock_moyen'],
							"taux rotation"=>$result['Taux rotation'],
							"Stock A Date"=>$result['Stock A Date'],
							"QTE VENDU 90J"=>$result['QTE VENDU 90J'],
						);
		
						$prdtsRotLentes[] = $pers;
						
					// }
					
				}
				
				$this->render('home.prdtsRotLentes',compact('prdtsRotLentes'));
			
			}
		 
		}

	public function etatsVentesPick(){
		 
		 // Liste de variables de recuperation
		 
			$etatsVentesPicks = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtEtatsVentesPick = EtatsVentesPick::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtEtatsVentesPick, SQLSRV_FETCH_ASSOC)) {
				
				/*    [Anne]
					  ,[Mois]
					  ,[REFERENCE]
					  ,[DESIGNATION]
					  ,[Famille_Fiche_PDG]
					  ,[Article Progression CA]
					  ,[Famille Progression CA]     */
				
				$pers =  array("Anne"=>$result['Anne'],
								"Mois"=>$result['Mois'],
								"REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
								"Article Progression CA"=>$result['Article Progression CA'],
								"Famille Progression CA"=>$result['Famille Progression CA'],
				);
	
				$etatsVentesPicks[] = $pers;
					
							
			}
			
			$this->render('home.etatsVentesPick',compact('etatsVentesPicks'));
			
		}	
		
		public function etatsTop100Ventes2025(){
		 
		 // Liste de variables de recuperation
		 
			$etatsTop100Ventes2025 = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtEtatsTop100Ventes2025 = Top100Ventes2025::selectAll();
				
			while ($result = sqlsrv_fetch_array($stmtEtatsTop100Ventes2025, SQLSRV_FETCH_ASSOC)) {
				
				$pers =  array( "REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
								"STOCK Total"=>$result['STOCK Total'],
								"QTE en Production"=>$result['QTE en Production'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"DATE DERNIERE RECEPTION"=>$result['DATE DERNIERE RECEPTION'],
								"Prix achat"=>$result['Prix achat'],
								"Prix revient"=>$result['Prix revient'],
								"Prix vente gros"=>$result['Prix vente gros'],
								"Taux marge"=>$result['Taux marge'],
				);
	
				$etatsTop100Ventes2025[] = $pers;
					
							
			}
			
			$this->render('home.etatsTop100Ventes2025',compact('etatsTop100Ventes2025'));
			
		}
		
		public function RetourArticlesAgR(){
		 
		 // Liste de variables de recuperation
		 
			$retourArticlesAgRs = array();
			$pers = array();
			
		 // Liste de agences dans la Requetes
		 
		 $stmtRetourArticlesAgR = RetourArticlesAgR::selectAll();
		
			while ($result = sqlsrv_fetch_array($stmtRetourArticlesAgR, SQLSRV_FETCH_ASSOC)) {
			
				
				$pers =  array( "Agence B2R"=>$result['Agence B2R'],
								"CODE_X3"=>$result['CODE_X3'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Prix valoriser Agence B2R > 1M"=>$result[' Prix valoriser Agence B2R > 1M '],
								"Stock Agence B2R"=>$result[' Stock Agence B2R'],
								"Agence soeur"=>$result['Agence soeur'],
								"Stock Agence soeur"=>$result['Stock Agence soeur'],
								"Agence soeur VENTE MAx mensuel > 1 Million"=>$result['Agence soeur VENTE MAx mensuel > 1 Million'],
								"STOCK_MAG_CENTRAl"=>$result['STOCK_MAG_CENTRAl'],
				);
	
				$retourArticlesAgRs[] = $pers;
					
							
			}
			
			$this->render('home.retourArticlesAgR',compact('retourArticlesAgRs'));
			
		}
	
	/* class PDF extends FPDF{
		
		// Page header
		function Header()
		{
			// Logo
			$this->Image('logo.png',10,6,30);
			// Arial bold 15
			$this->SetFont('Arial','B',15);
			// Move to the right
			$this->Cell(80);
			// Title
			$this->Cell(30,10,'Title',1,0,'C');
			// Line break
			$this->Ln(20);
		}

		// Page footer
		function Footer()
		{
			// Position at 1.5 cm from bottom
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',8);
			// Page number
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
		}
	} */
	
    /**
     * Génère un petit graphique en courbes
     */
	public function PrintRapport(){
		try {
			// ============================================
			// FONCTION POUR RECUPERER UN COUNT (nombre)
			// ============================================
			$getCount = function($stmt, $nomRequete = "") {
				if (!is_resource($stmt)) {
					return 0;
				}
				
				$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
				if ($row && isset($row[0])) {
					return (int)$row[0];
				}
				
				$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
				if ($row) {
					$values = array_values($row);
					return isset($values[0]) ? (int)$values[0] : 0;
				}
				
				return 0;
			};
			
			// ============================================
			// RECUPERATION DES DONNEES
			// ============================================
			$montantActuel = 1247000;
			$montantPrecedent = 1198000;
			$evolution = round(($montantActuel - $montantPrecedent) / $montantPrecedent * 100, 2);
			$totalDemandes = 3007;
			$demandesTerminees = 6;
			$sla = round($demandesTerminees / $totalDemandes * 100, 2);
			$backlog = 47;
			$delaiMoyen = Rupture::getDelaiMoyenTraitement();
			$escalades = 844;
			
			$tendance6Mois = array(112678, 101381, 118081, 125130, 92565, 0);
			
			$servicesDifficiles = array(
				array('nom' => 'M50', 'detail' => '22 ruptures'),
				array('nom' => 'M120', 'detail' => '1177 ruptures'),
				array('nom' => 'M20', 'detail' => '817 ruptures')
			);
			
			$demandesCritiques = array(
				array('nom' => 'Incidents logistiques', 'priorite' => 'priorite 1', 'nb' => 143),
				array('nom' => 'Situations stock zero', 'priorite' => 'priorite 2', 'nb' => 20),
				array('nom' => 'Bons de commande non traites', 'priorite' => 'priorite 3', 'nb' => 2166),
				array('nom' => 'Demandes Supply Chain complexes', 'priorite' => 'priorite 4', 'nb' => 1760)
			);
			
			// ============================================
			// GENERATION DU PDF
			// ============================================
			$pdf = new \FPDF('P', 'mm', 'A4');
			$pdf->AddPage();
			$pdf->SetFont('Arial', '', 10);
			$pdf->SetAutoPageBreak(false, 15);
			
			$convert = function($text) {
				$text = mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
				$search = array('•', '—', '▼', '▲', '→', '←', '↑', '↓', '…', '€', '“', '”', '‘', '’');
				$replace = array('-', '-', 'v', '^', '>', '<', '^', 'v', '...', 'EUR', '"', '"', "'", "'");
				return str_replace($search, $replace, $text);
			};
			
			// Formatage des nombres
			$evolutionFormatted = number_format($evolution, 2, '.', ' ');
			$slaFormatted = number_format($sla, 2, '.', ' ');
			$delaiFormatted = number_format($delaiMoyen, 1, '.', ' ');
			
			// ============================================
			// ENTETE
			// ============================================
			$pdf->SetY(10);
			$pdf->SetFont('Arial', 'B', 14);
			$pdf->Cell(0, 7, $convert('Dashboard de Direction - Plateforme Remontee Agences'), 0, 1, 'C');
			
			$pdf->SetFont('Arial', 'I', 9);
			$date = date('d/m/Y');
			$mois = date('m/Y');
			$pdf->Cell(0, 5, $convert("Mois : $mois | Genere le $date | Version 1.0"), 0, 1, 'C');
			
			$pdf->Line(10, 24, 200, 24);
			
			// ============================================
			// PERFORMANCE GLOBALE
			// ============================================
			$pdf->SetY(28);
			$pdf->SetFont('Arial', 'B', 11);
			$pdf->Cell(0, 6, $convert('Performance Globale du Flux de Traitement'), 0, 1);
			
			$pdf->SetFont('Arial', 'B', 22);
			$evolutionColor = $evolution >= 0 ? array(0, 150, 0) : array(255, 50, 50);
			$pdf->SetTextColor($evolutionColor[0], $evolutionColor[1], $evolutionColor[2]);
			$pdf->Cell(0, 10, ($evolution >= 0 ? "+" : "") . $evolutionFormatted . "%", 0, 1, 'C');
			
			$pdf->SetFont('Arial', '', 8);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(0, 4, $convert("Evolution vs baseline - Objectif +30%"), 0, 1, 'C');
			$pdf->Cell(0, 4, $convert("(Baseline : 974 | M-1 : 1 198 | M : 1 247)"), 0, 1, 'C');
			
			$pdf->SetFont('Arial', 'I', 7);
			$pdf->MultiCell(0, 4, $convert("Le flux de traitement des demandes progresse de maniere significative avec une hausse de $evolutionFormatted% par rapport a la baseline etablie."), 0, 'C');
			
			$pdf->Line(10, 52, 200, 52);
			
			// ============================================
			// INDICATEURS DE SANTE OPERATIONNELLE
			// ============================================
			$pdf->SetY(56);
			$pdf->SetFont('Arial', 'B', 11);
			$pdf->Cell(0, 6, $convert('Indicateurs de Sante Operationnelle'), 0, 1);
			
			$blocLargeur = 90;
			$blocHauteur = 26;
			$startY = 64;
			
			// SLA
			$slaColor = $sla < 90 ? array(255, 100, 100) : array(0, 150, 0);
			$pdf->SetFillColor(245, 245, 245);
			$pdf->SetDrawColor(200, 200, 200);
			$pdf->Rect(10, $startY, $blocLargeur, $blocHauteur, 'D');
			$pdf->SetFont('Arial', 'B', 9);
			$pdf->SetXY(12, $startY + 4);
			$pdf->Cell($blocLargeur - 4, 5, $convert("% SLA respectes"), 0, 0, 'C');
			$pdf->SetFont('Arial', 'B', 16);
			$pdf->SetTextColor($slaColor[0], $slaColor[1], $slaColor[2]);
			$pdf->SetXY(12, $startY + 11);
			$pdf->Cell($blocLargeur - 4, 8, $slaFormatted . "%", 0, 0, 'C');
			$pdf->SetFont('Arial', '', 7);
			$pdf->SetTextColor(100, 100, 100);
			$pdf->SetXY(12, $startY + 20);
			$pdf->Cell($blocLargeur - 4, 4, $convert("Sous seuil critique 90%"), 0, 0, 'C');
			
			// Backlog
			$pdf->SetDrawColor(200, 200, 200);
			$pdf->Rect(10 + $blocLargeur + 5, $startY, $blocLargeur, $blocHauteur, 'D');
			$pdf->SetFont('Arial', 'B', 9);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetXY(12 + $blocLargeur + 5, $startY + 4);
			$pdf->Cell($blocLargeur - 4, 5, $convert("Backlog fin de mois"), 0, 0, 'C');
			$pdf->SetFont('Arial', 'B', 16);
			$pdf->SetXY(12 + $blocLargeur + 5, $startY + 11);
			$pdf->Cell($blocLargeur - 4, 8, number_format($backlog, 0, ',', ' '), 0, 0, 'C');
			$pdf->SetFont('Arial', '', 7);
			$pdf->SetTextColor(100, 100, 100);
			$pdf->SetXY(12 + $blocLargeur + 5, $startY + 20);
			$pdf->Cell($blocLargeur - 4, 4, $convert("demandes en attente"), 0, 0, 'C');
			
			// Delai moyen
			$startY2 = $startY + $blocHauteur + 5;
			$delaiColor = $delaiMoyen > 5 ? array(255, 150, 0) : array(0, 150, 0);
			$pdf->SetDrawColor(200, 200, 200);
			$pdf->Rect(10, $startY2, $blocLargeur, $blocHauteur, 'D');
			$pdf->SetFont('Arial', 'B', 9);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetXY(12, $startY2 + 4);
			$pdf->Cell($blocLargeur - 4, 5, $convert("Delai moyen"), 0, 0, 'C');
			$pdf->SetFont('Arial', 'B', 16);
			$pdf->SetTextColor($delaiColor[0], $delaiColor[1], $delaiColor[2]);
			$pdf->SetXY(12, $startY2 + 11);
			$pdf->Cell($blocLargeur - 4, 8, $delaiFormatted . " jours", 0, 0, 'C');
			$pdf->SetFont('Arial', '', 7);
			$pdf->SetTextColor(100, 100, 100);
			$pdf->SetXY(12, $startY2 + 20);
			$pdf->Cell($blocLargeur - 4, 4, $convert("Au-dessus cible 5j"), 0, 0, 'C');
			
			// Escalades DG
			$pdf->SetDrawColor(200, 200, 200);
			$pdf->Rect(10 + $blocLargeur + 5, $startY2, $blocLargeur, $blocHauteur, 'D');
			$pdf->SetFont('Arial', 'B', 9);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetXY(12 + $blocLargeur + 5, $startY2 + 4);
			$pdf->Cell($blocLargeur - 4, 5, $convert("Escalades DG"), 0, 0, 'C');
			$pdf->SetFont('Arial', 'B', 16);
			$pdf->SetTextColor(0, 100, 200);
			$pdf->SetXY(12 + $blocLargeur + 5, $startY2 + 11);
			$pdf->Cell($blocLargeur - 4, 8, number_format($escalades, 0, ',', ' '), 0, 0, 'C');
			$pdf->SetFont('Arial', '', 7);
			$pdf->SetTextColor(100, 100, 100);
			$pdf->SetXY(12 + $blocLargeur + 5, $startY2 + 20);
			$pdf->Cell($blocLargeur - 4, 4, $convert("Maintenu dans norme"), 0, 0, 'C');
			
			$pdf->Line(10, $startY2 + $blocHauteur + 8, 200, $startY2 + $blocHauteur + 8);
			
			// ============================================
			// ZONES D'ARBITRAGE PRIORITAIRES
			// ============================================
			$pdf->SetY($startY2 + $blocHauteur + 12);
			$pdf->SetFont('Arial', 'B', 11);
			$pdf->Cell(0, 6, $convert("Zones d'Arbitrage Prioritaires"), 0, 1);
			
			$startY3 = $pdf->GetY();
			$largeurBlocGauche = 92;
			$largeurBlocDroit = 92;
			
			// Bloc gauche - Services en difficulté
			$pdf->SetFillColor(255, 240, 240);
			$pdf->SetDrawColor(200, 200, 200);
			$pdf->Rect(10, $startY3, $largeurBlocGauche, 38, 'D');
			$pdf->SetFillColor(255, 220, 220);
			$pdf->Rect(10, $startY3, $largeurBlocGauche, 7, 'DF');
			$pdf->SetFont('Arial', 'B', 9);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetXY(12, $startY3 + 2);
			$pdf->Cell($largeurBlocGauche - 4, 4, $convert("Services en difficulte"), 0, 0, 'C');
			
			$pdf->SetFont('Arial', '', 8);
			$pdf->SetTextColor(0, 0, 0);
			
			$yPos = $startY3 + 12;
			foreach ($servicesDifficiles as $service) {
				$pdf->SetXY(12, $yPos);
				$pdf->Cell($largeurBlocGauche - 4, 5, $convert("- " . $service['nom'] . " - " . $service['detail']), 0, 1, 'L');
				$yPos += 5.5;
			}
			
			// Bloc droit - Demandes critiques
			$pdf->SetFillColor(255, 248, 240);
			$pdf->SetDrawColor(200, 200, 200);
			$pdf->Rect(10 + $largeurBlocGauche + 6, $startY3, $largeurBlocDroit, 38, 'D');
			$pdf->SetFillColor(255, 235, 215);
			$pdf->Rect(10 + $largeurBlocGauche + 6, $startY3, $largeurBlocDroit, 7, 'DF');
			$pdf->SetFont('Arial', 'B', 9);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetXY(12 + $largeurBlocGauche + 6, $startY3 + 2);
			$pdf->Cell($largeurBlocDroit - 4, 4, $convert("Demandes prioritaires"), 0, 0, 'C');
			
			$pdf->SetFont('Arial', '', 8);
			$pdf->SetTextColor(0, 0, 0);
			
			$yPosCritiques = $startY3 + 12;
			foreach ($demandesCritiques as $demande) {
				$pdf->SetXY(12 + $largeurBlocGauche + 9, $yPosCritiques);
				$texte = "- " . $demande['nom'] . " (" . number_format($demande['nb'], 0, ',', ' ') . " cas)";
				$pdf->Cell($largeurBlocDroit - 10, 5, $convert($texte), 0, 1, 'L');
				$yPosCritiques += 5.5;
			}
			
			$pdf->Line(10, $startY3 + 42, 200, $startY3 + 42);
			
			// ============================================
			// NIVEAU D'ALERTE
			// ============================================
			$pdf->SetY($startY3 + 46);
			$pdf->SetFont('Arial', 'B', 11);
			$pdf->Cell(0, 6, $convert("Niveau d'Alerte"), 0, 1);
			
			$startY4 = $pdf->GetY();
			$xStartJauges = 10;
			$largeurTotaleJauges = 190;
			
			$largeurControle = round($largeurTotaleJauges * 0.30);
			$largeurVigilance = round($largeurTotaleJauges * 0.40);
			$largeurRisque = $largeurTotaleJauges - $largeurControle - $largeurVigilance;
			
			if ($sla >= 90) {
				$position = 'CONTROLE';
				$arrowX = $xStartJauges + round($largeurControle * 0.5);
			} elseif ($sla >= 70) {
				$position = 'VIGILANCE';
				$arrowX = $xStartJauges + $largeurControle + round($largeurVigilance * 0.5);
			} else {
				$position = 'RISQUE';
				$arrowX = $xStartJauges + $largeurControle + $largeurVigilance + round($largeurRisque * 0.5);
			}
			
			$niveaux = array(
				array('label' => 'CONTROLE', 'color' => array(0, 150, 0), 'width' => $largeurControle),
				array('label' => 'VIGILANCE', 'color' => array(255, 150, 0), 'width' => $largeurVigilance),
				array('label' => 'RISQUE', 'color' => array(255, 50, 50), 'width' => $largeurRisque)
			);
			
			$yPosJauges = $startY4;
			$xCourant = $xStartJauges;
			foreach ($niveaux as $niveau) {
				$pdf->SetFillColor($niveau['color'][0], $niveau['color'][1], $niveau['color'][2]);
				$pdf->Rect($xCourant, $yPosJauges, $niveau['width'], 8, 'DF');
				$pdf->SetFont('Arial', 'B', 8);
				$pdf->SetTextColor(255, 255, 255);
				$pdf->SetXY($xCourant, $yPosJauges + 2);
				$pdf->Cell($niveau['width'], 4, $niveau['label'], 0, 0, 'C');
				$xCourant += $niveau['width'];
			}
			
			// Position actuelle - juste au-dessus de la flèche
			$pdf->SetFont('Arial', '', 7);
			$pdf->SetTextColor(100, 100, 100);
			$pdf->SetXY($arrowX - 25, $startY4 - 8);
			$pdf->Cell(50, 4, $convert("Position actuelle : " . $position), 0, 0, 'C');
			
			// Flèche
			$pdf->SetFont('Arial', 'B', 12);
			$pdf->SetTextColor(255, 150, 0);
			$pdf->SetXY($arrowX - 3, $startY4 - 4);
			$pdf->Cell(6, 5, "v", 0, 0, 'C');
			
			$pdf->Line(10, $startY4 + 13, 200, $startY4 + 13);
			
			// ============================================
			// TENDANCE SUR 6 MOIS
			// ============================================
			$pdf->SetY($startY4 + 17);
			$pdf->SetFont('Arial', 'B', 11);
			$pdf->Cell(0, 6, $convert('Tendance sur 6 Mois (Montant des ventes)'), 0, 1);
			
			$chartData = $tendance6Mois;
			$chartFile = $this->generateBarChart($chartData);
			
			$yGraphique = $pdf->GetY();
			
			if ($chartFile && file_exists($chartFile)) {
				$pdf->Image($chartFile, 10, $yGraphique, 190, 50);
				$pdf->SetY($yGraphique + 54);
			} else {
				$pdf->SetFont('Arial', 'I', 8);
				$pdf->Cell(0, 20, $convert('Graphique non disponible'), 0, 1, 'C');
				$pdf->Ln(20);
			}
			
			$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
			
			// ============================================
			// MESSAGE DIRECTION GENERALE (DYNAMIQUE)
			// ============================================
			$pdf->SetY($pdf->GetY() + 4);
			$pdf->SetFillColor(240, 248, 255);
			$pdf->SetDrawColor(100, 150, 200);
			$yPosMsg = $pdf->GetY();
			$pdf->Rect(10, $yPosMsg, 190, 28, 'D');
			$pdf->SetFillColor(220, 235, 250);
			$pdf->Rect(10, $yPosMsg, 190, 5, 'DF');
			
			$pdf->SetFont('Arial', 'B', 8);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetXY(13, $yPosMsg + 1.5);
			$pdf->Cell(184, 4, $convert("Message Direction Generale"), 0, 0, 'L');
			
			$pdf->SetFont('Arial', '', 7);
			$pdf->SetXY(13, $yPosMsg + 7);
			
			// Construction dynamique du message selon les indicateurs réels
			$evolutionMsg = number_format($evolution, 2, '.', ' ');
			$slaMsg = number_format($sla, 2, '.', ' ');
			$message = "";
			
			// 1. Performance globale
			if ($evolution >= 30) {
				$message .= " Performance excellente : progression de +$evolutionMsg% (objectif +30% atteint). ";
			} elseif ($evolution >= 15) {
				$message .= " Bonne progression : +$evolutionMsg% (objectif +30%). Poursuivre les efforts. ";
			} elseif ($evolution > 0) {
				$message .= " Progression moderee : +$evolutionMsg% (objectif +30%). Accelerer les actions. ";
			} else {
				$message .= " Performance en baisse : $evolutionMsg% (objectif +30%). Action corrective requise. ";
			}
			
			// 2. SLA
			if ($sla >= 90) {
				$message .= " SLA respecte : $slaMsg% (objectif 90%). ";
			} elseif ($sla >= 75) {
				$message .= " SLA a surveiller : $slaMsg% (objectif 90%). ";
			} else {
				$message .= " SLA critique : $slaMsg% (objectif 90%). Amelioration urgente necessaire. ";
			}
			
			// 3. Backlog
			if ($backlog <= 50) {
				$message .= " Backlog maitrise : $backlog demandes en attente. ";
			} elseif ($backlog <= 100) {
				$message .= " Backlog eleve : $backlog demandes en attente. Renforcer les equipes. ";
			} else {
				$message .= " Backlog critique : $backlog demandes en attente. Action immediate requise. ";
			}
			
			// 4. Escalades DG
			if ($escalades <= 20) {
				$message .= " Peu d'escalades DG : $escalades cas. ";
			} elseif ($escalades <= 50) {
				$message .= " Escalades DG en hausse : $escalades cas. A surveiller. ";
			} else {
				$message .= " Trop d'escalades DG : $escalades cas. Investigation necessaire. ";
			}
			
			// 5. Recommandation finale
			if ($sla < 90 || $backlog > 100 || $escalades > 50) {
				$message .= "Recommandation : prioriser la Supply Chain et les incidents logistiques. Une vigilance manageriale renforcee est requise.";
			} else {
				$message .= "Recommandation : maintenir la dynamique positive et consolider les acquis.";
			}
			
			$pdf->MultiCell(184, 3.5, $convert($message), 0, 'L');
			
			$pdf->Line(10, $yPosMsg + 32, 200, $yPosMsg + 32);
			
			$pdf->Output('I', 'Dashboard_Mensuel_' . date('Y_m_d') . '.pdf');
			
			if (isset($chartFile) && file_exists($chartFile)) {
				unlink($chartFile);
			}
			
		} catch (\Exception $e) {
			error_log("Erreur generation PDF: " . $e->getMessage());
			$this->render('home.erreur', array('message' => 'Erreur lors de la generation du rapport'));
		}
	}
	private function generateBarChart($data) {
		try {
			if (!extension_loaded('gd')) {
				return false;
			}
			
			$imgWidth = 750;
			$imgHeight = 280;
			$img = imagecreate($imgWidth, $imgHeight);
			
			if (!$img) {
				return false;
			}
			
			// Couleurs
			$white = imagecolorallocate($img, 255, 255, 255);
			$black = imagecolorallocate($img, 0, 0, 0);
			$grey = imagecolorallocate($img, 200, 200, 200);
			$blue = imagecolorallocate($img, 70, 130, 200);
			$darkBlue = imagecolorallocate($img, 50, 100, 170);
			$textColor = imagecolorallocate($img, 50, 50, 50);
			
			imagefill($img, 0, 0, $white);
			
			$dataCount = count($data);
			if ($dataCount < 2) {
				imagedestroy($img);
				return false;
			}
			
			$maxVal = max($data);
			if ($maxVal <= 0) $maxVal = 100;
			
			// Marges
			$leftMargin = 60;
			$rightMargin = 35;
			$topMargin = 30;
			$bottomMargin = 40;
			
			$width = $imgWidth - $leftMargin - $rightMargin;
			$height = $imgHeight - $topMargin - $bottomMargin;
			$barWidth = ($width / $dataCount) - 10;
			$stepX = $width / $dataCount;
			
			// Grille
			for ($i = 0; $i <= 4; $i++) {
				$y = $topMargin + ($i * $height / 4);
				$val = $maxVal - ($i * $maxVal / 4);
				imageline($img, $leftMargin - 5, $y, $leftMargin + $width, $y, $grey);
				imagestring($img, 4, $leftMargin - 40, $y - 4, number_format($val, 0, ',', ' '), $textColor);
			}
			
			// Axes
			imageline($img, $leftMargin, $topMargin, $leftMargin, $topMargin + $height, $black);
			imageline($img, $leftMargin, $topMargin + $height, $leftMargin + $width, $topMargin + $height, $black);
			
			// Mois
			$months = array('Janvier', 'Fevrier', 'Mars', 'Avril', 'Mai', 'Juin');
			
			// Barres
			for ($i = 0; $i < $dataCount; $i++) {
				$x = $leftMargin + ($i * $stepX) + 5;
				$barHeight = ($data[$i] / $maxVal) * $height;
				if ($barHeight < 0) $barHeight = 0;
				$y = $topMargin + $height - $barHeight;
				
				imagefilledrectangle($img, $x, $y, $x + $barWidth, $topMargin + $height, $blue);
				imagerectangle($img, $x, $y, $x + $barWidth, $topMargin + $height, $darkBlue);
				
				$valueFormatted = number_format($data[$i], 0, ',', ' ');
				$valueX = $x + ($barWidth / 2) - (strlen($valueFormatted) * 3.5);
				imagestring($img, 4, $valueX, $y - 12, $valueFormatted, $textColor);
				
				if ($i < count($months)) {
					$monthX = $x + ($barWidth / 2) - 15;
					imagestring($img, 4, $monthX, $topMargin + $height + 6, $months[$i], $textColor);
				}
			}
			
			$tempFile = sys_get_temp_dir() . '/barchart_' . uniqid() . '.png';
			imagepng($img, $tempFile);
			imagedestroy($img);
			
			return $tempFile;
			
		} catch (\Exception $e) {
			error_log("Erreur generation graphique: " . $e->getMessage());
			return false;
		}
	}
}
?>