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
use Core\Database\User;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class Prdts90JrsController extends AppController{

    public function index(){
		
		// les conditions de page d'erreur
		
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

				$stmtArticles = Invendu90Jrs::searchArticle500($agenceUser['nomMag']);
				$articles = array();
				$pers1 = array();
				$prix = 0;
				
				while ($result4 = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
						
					$pers1 =  array("CODE_X3"=>$result4['CODE_X3'],
							"CODE_SAGE"=>$result4['CODE_SAGE'],
							"DESIGNATION"=>$result4['DESIGNATION'],
							"FAMILLE"=>$result4['FAMILLE'],
							"QTE_STOCK"=>$result4['QTE_STOCK'],
							"PRIX"=>$prix,
							"SITE"=>$result4['SITE'],
					); 
					
					$articles[] = $pers1;
				}
				
				$stmtConcurrents = Concurrent::all();
				$concurrents = array();
				$pers2 = array();
				while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
					$pers2 =  array("id"=>$result4['idConcurrent'],
									"designation"=>$result4['designation'], );
					
					$concurrents[] = $pers2;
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

				$this->render('prdts90Jrs.index',compact('articles','concurrents','montantVentes','montantVentesAll','objectifAgences'));
				
			}

    }
	
	
	public function addRetours90Jrs(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
								
			if(isset($_POST['familleRetour1']) && isset($_POST['codeArtfamilleRetour1']) && isset($_POST['designationRetour1']) && isset($_POST['qtiteRetour1']) && isset($_POST['obserRetour1'])){
		
				$familleRetour1 = $_POST['familleRetour1'];
				$codeArtfamilleRetour1 = explode(" ",$_POST['codeArtfamilleRetour1']);
				$designationRetour1 = $_POST['designationRetour1'];
				$qtiteRetour1 = (int)$_POST['qtiteRetour1'];
				$obserRetour1 = $_POST['obserRetour1'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($familleRetour1) && !empty($codeArtfamilleRetour1) && !empty($designationRetour1) && !empty($qtiteRetour1) && !empty($obserRetour1)){
					
					if (strcmp($designationRetour1,'undefined') !== 0){
						
						$stmt = RetoursFournisseur90Jrs::searchArticle($codeArtfamilleRetour1[0]);
							$RetoursExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
										"famille"=>$result['famille'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"qtite"=>$result['qtite'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"agenceRecep"=>$result['agenceRecep'],
										"idUser"=>$result['idUser'],
									);
									
									$RetoursExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
								$user = $_SESSION['user'];
								
									if (!empty($RetoursExists)){
										
										$verif = false;
											for($i = 0; $i < sizeof($RetoursExists);$i++){
												if($RetoursExists[$i]['idUser'] == $user['idUser']){
													$verif = true;
												}
											}
											
										if($verif == false){
											
												$addRetoursFour1 = RetoursFournisseur90Jrs::save($familleRetour1,$codeArtfamilleRetour1[0],$designationRetour1,$qtiteRetour1,$obserRetour1,$today,$user['idUser']);
													if ($addRetoursFour1 === true) {
														$message = "L'incident a bien été enregistré";
														$result = array("statuts" => 0, "mes" => $message);
													} else {
														$message = "Erreur lors de l'enregistrement";
														$result = array("statuts" => 1,"mes" => $message);
													}
											
											}else{
												
												$message = 'Cette article es deja en cours de traitement';
												$result = array("statuts" => 1, "mes" => $message);
												
											}
											
									} else {
											
											$addRetoursFour1 = RetoursFournisseur90Jrs::save($familleRetour1,$codeArtfamilleRetour1[0],$designationRetour1,$qtiteRetour1,$obserRetour1,$today,$user['idUser']);
												if ($addRetoursFour1 === true) {
													$message = "L'incident a bien été enregistré";
													$result = array("statuts" => 0, "mes" => $message);
												} else {
													$message = "Erreur lors de l'enregistrement";
													$result = array("statuts" => 1,"mes" => $message);
												}
													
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

    public function addActionCcial90Jrs(){
		
        header('content-type: application/json');
        $result = [];
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();
		
			if(isset($_POST['codeArtComm1']) && isset($_POST['designationArtComm1']) && isset($_POST['familleArtComm1']) && isset($_POST['qtiteComm1']) && isset($_POST['constatComm1']) && isset($_POST['recommendationComm1'])){
				
				$codeArtComm1 = explode(" ",$_POST['codeArtComm1']);
				$designationArtComm1 = $_POST['designationArtComm1'];
				$familleArtComm1 = explode(" ",$_POST['familleArtComm1']);
				$qtiteComm1 = (int)$_POST['qtiteComm1'];
				$constatComm1 = $_POST['constatComm1'];
				$recommendationComm1 = $_POST['recommendationComm1'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les probleme pour le bloc Commercialisation
				
				if(!empty($codeArtComm1) && !empty($designationArtComm1)  && !empty($familleArtComm1) && !empty($qtiteComm1) && !empty($constatComm1) && !empty($recommendationComm1)){
					
					if (strcmp($designationArtComm1,'undefined') !== 0){
						
						$stmt = Commercialisation90Jrs::searchArticle($codeArtComm1[0]);
							$commercialisationExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idCommercialisation"=>$result['idCommercialisation'],
										"codeArticle"=>$result['codeArticle'],
										"qtite"=>$result['qtite'],
										"recommandations"=>$result['recommandations'],
										"designationArticle"=>$result['designationArticle'],
										"constats"=>$result['constats'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"idUser"=>$result['idUser'],
									);
									
									$commercialisationExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
							
								if (!empty($commercialisationExists)){
									
									$verif = false;
										for($i = 0; $i < sizeof($commercialisationExists);$i++){
											if($commercialisationExists[$i]['idUser'] == $user['idUser']){
												$verif = true;
											}
										}
										
									if($verif == false){
										
											$addCommercia1isation1 = Commercialisation90Jrs::save($codeArtComm1[0],$designationArtComm1,$familleArtComm1[0],$qtiteComm1,$constatComm1,$recommendationComm1,$today,$user['idUser']);
												if ($addCommercia1isation1 === true) {
													$message = "L'incident a bien été enregistré";
													$result = array("statuts" => 0, "mes" => $message);
												} else {
													$message = "Erreur lors de l'enregistrement";
													$result = array("statuts" => 1,"mes" => $message);
												}
										
										}else{
											
											$message = 'Cette article es deja en cours de traitement';
											$result = array("statuts" => 1, "mes" => $message);
											
										}
										
								} else {
										
										$addCommercia1isation1 = Commercialisation90Jrs::save($codeArtComm1[0],$designationArtComm1,$familleArtComm1[0],$qtiteComm1,$constatComm1,$recommendationComm1,$today,$user['idUser']);
											if ($addCommercia1isation1 === true) {
												$message = "L'incident a bien été enregistré";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}
												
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
	
	
	public function addVeille90Jrs(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
		
			if(isset($_POST['codeArtVeil1']) && isset($_POST['designationArtVeil1']) && isset($_POST['familleArtVeil1']) && isset($_POST['prixVeil1']) && isset($_POST['CategorieVeil1']) && isset($_POST['nomConcurrent'])  && isset($_POST['qtiteArtVeil1']) && isset($_POST['prixConCurrentVeil21'])){
				
				$codeArtVeil1 = explode("_",$_POST['codeArtVeil1']);
				$designationArtVeil1 = $_POST['designationArtVeil1'];
				$familleArtVeil1 = $_POST['familleArtVeil1'];
				$prixVeil1 = (int)$_POST['prixVeil1'];
				$qtiteArtVeil1 = (int)$_POST['qtiteArtVeil1'];
				$CategorieVeil1 = $_POST['CategorieVeil1'];
				$nomConcurrent = $_POST['nomConcurrent'];
				$prixConCurrentVeil21 = (int)$_POST['prixConCurrentVeil21'];
				$observationAg = $_POST['observationAg'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($codeArtVeil1) && !empty($designationArtVeil1) && !empty($familleArtVeil1) && !empty($prixVeil1) && !empty($CategorieVeil1) && !empty($nomConcurrent) && !empty($prixConCurrentVeil21) && !empty($qtiteArtVeil1)){
					
					if (strcmp($designationArtVeil1,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							$addVeille1 = Veille90Jrs::save($codeArtVeil1[0],$designationArtVeil1,$familleArtVeil1,$prixVeil1,$nomConcurrent,$prixConCurrentVeil21,$CategorieVeil1,$today,$user['idUser'],$observationAg,$qtiteArtVeil1);
								
								if ($addVeille1 === true) {
									$message = "L'incident a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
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
	
	public function commercialisation90Jrs(){
	   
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

        $stmtCommercialisation = Commercialisation90Jrs::all();
        $commercialisations = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtCommercialisation, SQLSRV_FETCH_ASSOC)) {
			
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
					
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
							$pers =  array("idCommercialisation90Jrs"=>$result['idCommercialisation90Jrs'],
								"codeArticle"=>$result['codeArticle'],
								"qtite"=>$result['qtite'],
								"recommandations"=>$result['recommandations'],
								"designationArticle"=>$result['designationArticle'],
								"constats"=>$result['constats'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$commercialisations[] = $pers;
					
						}
					}
					
					}else{
						
						 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
							$pers =  array("idCommercialisation90Jrs"=>$result['idCommercialisation90Jrs'],
								"codeArticle"=>$result['codeArticle'],
								"qtite"=>$result['qtite'],
								"recommandations"=>$result['recommandations'],
								"designationArticle"=>$result['designationArticle'],
								"constats"=>$result['constats'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$commercialisations[] = $pers;
						
						}
					}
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

        $this->render('prdts90Jrs.commercialisation90Jrs',compact('commercialisations','montantVentes','objectifAgences','montantVentesAll'));

    }
	
	 public function Veilles90Jrs(){
	   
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

        $stmtVeille = Veille90Jrs::all();
        $veilles = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtVeille, SQLSRV_FETCH_ASSOC)) {
			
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
					
					if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
						
							$pers =  array("idVeille90Jrs"=>$result['idVeille90Jrs'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"prixSRPC"=>$result['prixSRPC'],
								"nomConcurrent"=>$result['nomConcurrent'],
								"Concurrent"=>$result['idConcurrent'],
								"prixConcurrent"=>$result['prixConcurrent'],
								"categorie"=>$result['categorie'],
								"famille"=>$result['famille'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$veilles[] = $pers;
						
					}
				}
				
			}else{ 
				
				if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
							
							$pers =  array("idVeille90Jrs"=>$result['idVeille90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"Concurrent"=>$result['idConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"famille"=>$result['famille'],
							"statut"=>$result['statut'],
							"login"=>$agence['designation'],
						);
						
						$veilles[] = $pers;
					
					
				}
			}
				
            
        }
			
			$stmtConcurrents = Concurrent::all();
			$concurrents = array();
			$pers2 = array();
			while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array("id"=>$result4['idConcurrent'],
								"designation"=>$result4['designation'], );
				
				$concurrents[] = $pers2;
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

        $this->render('prdts90Jrs.veilles90Jrs',compact('veilles','montantVentesAll','objectifAgences','montantVentes','concurrents'));

    }
	
	public function Retours90Jrs(){
		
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
		
        $stmtRetoursFour = RetoursFournisseur90Jrs::all();
        $retoursFours = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRetoursFour, SQLSRV_FETCH_ASSOC)) {
			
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
					
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0){
					
							$pers =  array("idRetourFournisseur90Jrs"=>$result['idRetourFournisseur90Jrs'],
								"famille"=>$result['famille'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"qtite"=>$result['qtite'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$retoursFours[] = $pers;
					
						}	
					}
					
				
			}else{ 
				
				 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL  || strcmp('               ', $result['statut']) == 0){
					 
						$pers =  array("idRetourFournisseur90Jrs"=>$result['idRetourFournisseur90Jrs'],
						"famille"=>$result['famille'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"qtite"=>$result['qtite'],
						"dateEntree"=>$result['dateEntree'],
						"observation"=>$result['observation'],
						"statut"=>$result['statut'],
						"login"=>$agence['designation'],
					);
					
					$retoursFours[] = $pers;
					
				}
			}
            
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

        $this->render('prdts90Jrs.Retours90Jrs',compact('retoursFours','montantVentes','montantVentesAll','objectifAgences'));

    }
	
	public function detailsRetours90Jrs(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = RetoursFournisseur90Jrs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$retoursFour = array("idRetourFournisseur90Jrs"=>$result['idRetourFournisseur90Jrs'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"observationAg"=>$result['observationAg'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"statut"=>$result['statut'],
									"agenceRecep"=>$result['agenceRecep'],
									"login"=>$user['login'],
								);
				}
				
				//var_dump($retoursFour);
				
				$stmtAgence = Agence::searchById($retoursFour['agenceRecep']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
				if (empty($agence)){
					
					$agence = array(
						"id" => 0,
						"designation" => 'Aucun',
					);
				}
				
				// var_dump($agence);
				
            if(!empty($retoursFour)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($retoursFour['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $retoursFour['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Famille d\'article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $retoursFour['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $retoursFour['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['qtite'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Ag </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['observationAg'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence Receptrice </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $agence['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['observation'] .  '</span>
							</div>
						</div>
					</div>
                
                ';
				
				/*var_dump('Test de fonctionnement');
				die();*/
				
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard 111 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard 0000 !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourGestionStock(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id'])){
				
            $id = $_POST['id'];
			
            if(!empty($_POST['id'])){
				
				$stmt = RetoursFournisseur90Jrs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur90Jrs"=>$result['idRetourFournisseur90Jrs'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"agenceRecep"=>$result['agenceRecep'],
									"login"=>$user['login'],
								);
				}
				
				$listeAgence = ' ';
					$stmt = Agence::all();
					$agences = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
						$pers = array("id" => $result['idAgence'],
							"designation" => $result['designation']
						);
						$agences[] = $pers;
					}

					if (!empty($agences)) {
						foreach ($agences as $agence) {
							if (strcmp($retoursFour['agenceRecep'], $agence['id']) == 0) {
								$listeAgence .= ' <option value="' . $agence['id'] . '" selected> ' . $agence['designation'] . ' </option>';
							} else {
								$listeAgence .= ' <option value="' . $agence['id'] . '"> ' . $agence['designation'] . ' </option>';
							}
						}
					}
				
            if(!empty($retoursFour)){
				
                $content = '
				
					<form action="'. App::url('ajax.prdts90Jrs.miseJourGestionStockEdit') .'" id="form-miseJourGestionStockEdit">
						<input type="hidden" id="idRetourFournisseur90Jrs" value="'.$retoursFour['idRetourFournisseur90Jrs'].'" />
						
							<label for="form-field-8">Agence Receptrice</label>
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<select type="text" class="form-control" id="agenceEdit" name="agence">
										<option value="">Choisir l\'agence</option>
										'.$listeAgence.'
									</select>
									<i class="ace-icon fa fa-user"></i>
								</span>
							</label>
							
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRetourFournisseur" id="obsRetourFournisseur" name="obsRetourFournisseur"  placeholder="Description">'.$retoursFour['observation'].'</textarea>
								</div>
							</div>
							
							<div class="row" style=" margin-top: 20px ">
								<div class="col-sm-12">
									<div class="col-md-4">

									</div>
									<div class="col-md-4">

									</div>
									<div class="col-md-4 right" >
										<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
									</div>
								</div>
							</div>
						</form>
				
					<script type="text/javascript">
					
						$( "#form-miseJourGestionStockEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRetourFournisseur90Jrs").val();
							var url = $(this).attr("action");
							var agenceEdit = $("#agenceEdit").val();
							var obsRetourFournisseur = $("#obsRetourFournisseur").val();
								
								if (id != " " && url != " " && obsRetourFournisseur != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRetourFournisseur="+obsRetourFournisseur+"&agenceEdit="+agenceEdit,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
											alert(json.mes);
											window.location.reload();
										}else{
											alert(json.mes);
										}
									},
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							}else{
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
                ';
				
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard 111 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard 0000 !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

		}
   
   }
   
   public function miseJourGestionStockEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsRetourFournisseur'])){
				
            $id = $_POST['id'];
            $obsRetourFournisseur = $_POST['obsRetourFournisseur'];
            $agenceEdit = $_POST['agenceEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsRetourFournisseur'])){
				
				$stmt = RetoursFournisseur90Jrs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur90Jrs"=>$result['idRetourFournisseur90Jrs'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($retoursFour)){
					
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addRetoursFour = RetoursFournisseur90Jrs::miseJour($obsRetourFournisseur,$agenceEdit,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'RetoursFournisseurs','Modification',$obsRetourFournisseur);
								
								if ($addRetoursFour === true) {
									
									$message = "La mise jour a bien ete enregistre ";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
						}else{
			
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 2,"mes" => $message);
					}
						
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function detailcommercialisation90Jrs(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Commercialisation90Jrs::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation90Jrs"=>$result['idCommercialisation90Jrs'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"statut"=>$result['statut'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
            if(!empty($commercialisation)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($commercialisation['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $commercialisation['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $commercialisation['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['designationArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['qtite'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Recommandations </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['recommandations'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Constats </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['constats'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['observation'] .  '</span>
							</div>
						</div>
					</div>
                
                ';
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard 111 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard 0000 !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourCommercialisation90Jrs(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = Commercialisation90Jrs::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation90Jrs"=>$result['idCommercialisation90Jrs'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($commercialisation)){
						
						$content = '
					
					<form action="'. App::url("ajax.prdts90Jrs.miseJourCommercialisation90JrsEdit").'" id="form-miseJourCommercialisation">
						<input type="hidden" id="idCommercialisation" value="'.$commercialisation['idCommercialisation90Jrs'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsCommercialisation" id="obsCommercialisation" name="obsCommercialisation"  placeholder="Description">'.$commercialisation['observation'].'</textarea>
								</div>
							</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourCommercialisation" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idCommercialisation").val();
							var url = $(this).attr("action");
							var obsCommercialisation = $("#obsCommercialisation").val();
								
								if (id != " " && url != " " && obsCommercialisation != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsCommercialisation="+obsCommercialisation,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
											alert(json.mes);
											window.location.reload();
										}else{
											alert(json.mes);
										}
									},
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							}else{
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
                ';
				
					$result = array("statuts" => 0, "content" => $content);	
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourCommercialisation90JrsEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsCommercialisation'])){
				
            $id = $_POST['id'];
            $obsCommercialisation = $_POST['obsCommercialisation'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsCommercialisation'])){
				
				$stmt = Commercialisation90Jrs::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation90Jrs"=>$result['idCommercialisation90Jrs'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($commercialisation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addCommercialisation = Commercialisation90Jrs::miseJour($obsCommercialisation,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Commercialisation','Modification',$obsCommercialisation);
							if ($addCommercialisation === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
						
						}else{
					
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 2,"mes" => $message);
					}
					
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function detailVeille90Jrs(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Veille90Jrs::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$veille = array("idVeille90Jrs"=>$result['idVeille90Jrs'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"prixSRPC"=>$result['prixSRPC'],
									"nomConcurrent"=>$result['nomConcurrent'],
									"Concurrent"=>$result['idConcurrent'],
									"prixConcurrent"=>$result['prixConcurrent'],
									"categorie"=>$result['categorie'],
									"dateEntree"=>$result['dateEntree'], 
									"statut"=>$result['statut'], 
									"observation"=>$result['observation'], 
									"observationAg"=>$result['observationAg'], 
									"login"=>$user['login'],
								);
				}
				
				$concurrent = array();
									
				if($veille['Concurrent'] != NULL){
					$stmtConcurrent = Concurrent::searchById($veille['Concurrent']);
					while ($result2= sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
						$concurrent = array(
							"id" => $result2['idConcurrent'],
							"designation" => $result2['designation'],
						);
					}
				}else{
					$concurrent = array(
						"id" => '0',
						"designation" => $veille['nomConcurrent'],
					);
				}
				
				/*var_dump($concurrent);
				die();*/
				
            if(!empty($veille)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($veille['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix SRPC </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixSRPC'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nom Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $concurrent['designation'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixConcurrent'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['statut'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observation'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observationAg'].  '</span>
							</div>
						</div>
					</div>
                
                ';
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard 111 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard 0000 !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourVeille90Jrs(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = Veille90Jrs::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90Jrs"=>$result['idVeille90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				if(!empty($veille)){
					
						$content = '
					
					<form action="'. App::url("ajax.prdts90Jrs.miseJourVeille90JrsEdit").'" id="form-miseJourVeille">
						<input type="hidden" id="idVeille" value="'.$veille['idVeille90Jrs'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsVeille" id="obsVeille" name="obsVeille"  placeholder="Description">'.$veille['observation'].'</textarea>
								</div>
							</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourVeille" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idVeille").val();
							var url = $(this).attr("action");
							var obsVeille = $("#obsVeille").val();
								
								if (id != " " && url != " " && obsVeille != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsVeille="+obsVeille,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
											alert(json.mes);
											window.location.reload();
										}else{
											alert(json.mes);
										}
									},
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							}else{
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
                ';
				
				$result = array("statuts" => 0, "content" => $content);	
						
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourVeille90JrsEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsVeille'])){
				
            $id = $_POST['id'];
            $obsVeille = $_POST['obsVeille'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsVeille'])){
				
				$stmt = Veille90Jrs::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90Jrs"=>$result['idVeille90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addVeille = Veille90Jrs::miseJour($obsVeille,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsVeille);

							if ($addVeille === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
						}else{
					
					$message = "Erreur lors de l'enregistrement";
					$result = array("statuts" => 2,"mes" => $message);
				}
				
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	

}

?>