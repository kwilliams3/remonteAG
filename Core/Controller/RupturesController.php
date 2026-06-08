<?php

namespace Core\Controller;

use Core\Database\Top100Ventes;
use Core\Database\ArticlesDispoReseau;
use Core\Database\ArticlesDispoAgence;
use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\RupturesMagReq;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class RupturesController extends AppController{

   public function index(){
		
		$stmtVentes = RequeteVentes::SelectAll();
		
			// if(strcmp('Non Connection',(string)$stmtVentes) == 0){
				
				// $montantVentes = 1;
				// $montantVentesAll = 1;
				// $objectifAgences = 1;
				
				// $this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
			
			// }else{
				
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
				
			/* $stmtArt = Articles::searchArticle();
			$arts = array();
			$pers1 = array();
			while ($result4 = sqlsrv_fetch_array($stmtArt, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("CODE"=>$result4['CODE'],
					"CODE_SAGE"=>$result4['CODE_SAGE'],
					"DESIGNATION"=>$result4['DESIGNATION'],
					"FAMILLE"=>$result4['FAMILLE'],
					"DATE_CREA"=>$result4['DATE_CREA'],
				);
				
				$arts[] = $result4['CODE_SAGE']."_".$result4['FAMILLE']."_".$result4['DESIGNATION']."_".$result4['CODE'];
			}	
			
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
				$articles[] = $result4['CODE'];
			}*/	
			
        $stmtRuptures = Rupture::all();
        $ruptures = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRuptures, SQLSRV_FETCH_ASSOC)) {
			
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
			
				
			$privileges = 'Magasin';
			$privileges1 = 'Achat';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
			
				if($agenceUser['id'] == $agence['id']){
					
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
					$pers =  array("idRupture"=>$result['idRupture'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut1"=>$result['statut'],
						"famille"=>$result['famille'],
						"observationGesnat"=>$result['observationGesnat'],
						"observationChef"=>$result['observationChef'],
						"observation"=>$result['observation'],
						"statut1"=>$result['statut'],
						"statut"=>$agence['designation'],
						"login"=>$user1['login'],
					);
					
					$ruptures[] = $pers;
					
					}
				}
				
				
			 }elseif(in_array($user['privilege'] ,explode(',',$privileges1))) {
				 
				// if(strcmp('En Cours       ', $result['statut']) == 0){
					
					$pers =  array("idRupture"=>$result['idRupture'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut1"=>$result['statut'],
						"famille"=>$result['famille'],
						"observationGesnat"=>$result['observationGesnat'],
						"observationChef"=>$result['observationChef'],
						"observation"=>$result['observation'],
						"statut1"=>$result['statut'],
						"statut"=>$agence['designation'],
						"login"=>$user1['login'],
					);
					
					$ruptures[] = $pers;
				// }
				
			 }else{
				 
				 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
				 
					$pers =  array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"observationGesnat"=>$result['observationGesnat'],
							"observationChef"=>$result['observationChef'],
							"observation"=>$result['observation'],
							"statut1"=>$result['statut'],
							"statut"=>$agence['designation'],
							"login"=>$user1['login'],
					); 
				
				$ruptures[] = $pers;
				 
				}
			 
			 }
			
			}
			
			/*$montantVentes = 0;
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
				}	*/

        $this->render('ruptures.index',compact('ruptures'));
				
				
				
			// }
			

    }
	
	public function archives(){
		
		$stmtRupturesArchives = Rupture::all();
        $rupturesArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRupturesArchives, SQLSRV_FETCH_ASSOC)) {
			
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
				
					 if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 || strcmp('Archive        ', $result['statut']) == 0 ){
				
							$pers =  array("idRupture"=>$result['idRupture'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observationGesnat"=>$result['observationGesnat'],
										"observationChef"=>$result['observationChef'],
										"observation"=>$result['observation'],
										"statut1"=>$result['statut'],
										"statut"=>$agence['designation'],
								); 
							
							$rupturesArchives[] = $pers;
				 
					}
			}
		
		$this->render('ruptures.archives',compact('rupturesArchives'));
		
	}
	
	public function detailRupture(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationChef'],
							"observationRup"=>$result['observationRup'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($rupture['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $rupture['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $rupture['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Magasin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observationRup'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Provisoire </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $dateProv.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero du bonCde </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['bonCde'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Gesnat</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observationGesnat'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Chef Ligne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observationChef'] .  '</span>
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
	
	public function miseJourRuptureAchat(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['dateProvisoireAchat']) && isset($_POST['bonCdeAchat']) && isset($_POST['obsRuptureAchat'])){
			
            $id = $_POST['id'];
            $obsRuptureAchat = $_POST['obsRuptureAchat'];
            $dateProvisoireAchat = $_POST['dateProvisoireAchat'];
            $bonCdeAchat = $_POST['bonCdeAchat'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsRuptureAchat']) && !empty($_POST['bonCdeAchat']) && !empty($_POST['dateProvisoireAchat'])){
				
				$stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($rupture)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addRupture = Rupture::miseJour($obsRuptureAchat,$bonCdeAchat,$dateProvisoireAchat,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureAchat);
						
							if ($addRupture === true) {
								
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
            $message = 'Une erreur est survenue, réessayer 11111';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourRuptureGesnat(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsRuptureGesnat'])){
				
				$id = $_POST['id'];
				$obsRuptureGesnat = $_POST['obsRuptureGesnat'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsRuptureGesnat'])){
					
					$stmt = Rupture::searchById($id);
					$rupture = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						
						$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
						$rupture = array("idRupture"=>$result['idRupture'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"login"=>$user['login'],
									);
					}
					
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($rupture)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addRupture = Rupture::miseJourGesnat($obsRuptureGesnat,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureGesnat);

								if ($addRupture === true) {
									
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
				$message = 'Une erreur est survenue, réessayer 11111';
				$result = array("statuts" => 1, "mes" => $message);
			}

			echo json_encode($result);

		}

		public function miseJourRuptureChefLigneEdit(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsRuptureChefLigne'])){
				
				$id = $_POST['id'];
				$obsRuptureChefLigne = $_POST['obsRuptureChefLigne'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsRuptureChefLigne'])){
					
					$stmt = Rupture::searchById($id);
					$rupture = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						
						$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
						$rupture = array("idRupture"=>$result['idRupture'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"login"=>$user['login'],
									);
					}
					
					$auth = App::getDBAuth();
					$session = Session::getInstance();
					
					if(!empty($rupture)){
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
								
								$user = $_SESSION['user'];
								
								$date = date('d-m-Y');
								$today = date("Y-m-d h:m:s");
								
									$addRupture = Rupture::miseJourChef($obsRuptureChefLigne,$id);
									$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureChefLigne);
									
										if ($addRupture === true) {
											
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
	
	public function ajouterRupture(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codeArtRup1']) && isset($_POST['designationArtRup1']) && isset($_POST['familleArtRup1']) && isset($_POST['observationRup'])){
			
				$codeArtRup1 = explode(" ",$_POST['codeArtRup1']);
				$designationArtRup1 = $_POST['designationArtRup1'];
				$familleArtRup1 = $_POST['familleArtRup1'];
				$observationRup = $_POST['observationRup'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtRup1) && !empty($designationArtRup1) && !empty($familleArtRup1) && !empty($observationRup)){
					
					if (strcmp($designationArtRup1,'undefined') !== 0){
					
						$stmt = Rupture::searchArticle($codeArtRup1[0]);
							$ruptureExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idRupture"=>$result['idRupture'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"bonCde"=>$result['bonCde'],
										"dateProvisoire"=>$result['dateProvisoire'],
										"observationGesnat"=>$result['observationGesnat'],
										"observationChef"=>$result['observationChef'],
										"idUser"=>$result['idUser'],
									);
									
									$ruptureExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								if (!empty($ruptureExists)){
								
								$verif = false;
									for($i = 0; $i < sizeof($ruptureExists);$i++){
										if($ruptureExists[$i]['idUser'] == $user['idUser']){
											$verif = true;
										}
									}
									
								if($verif == false){
									
										$addRupture1 = Rupture::save($codeArtRup1[0],$designationArtRup1,$familleArtRup1,$observationRup,$today,$user['idUser']);
											if ($addRupture1 === true) {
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
									
								$addRupture1 = Rupture::save($codeArtRup1[0],$designationArtRup1,$familleArtRup1,$observationRup,$today,$user['idUser']);
									if ($addRupture1 === true) {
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleRup'])){
			
				$articleRup = $_POST['articleRup'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleRup)){
					
					if (strcmp($articleRup,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleRup);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'];
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
										/*var_dump($article);
										var_dump($articleExists);
										die();*/
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article);
												
										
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
	
	public function statutRupture(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($rupture)){
						$addRupture = Rupture::miseJourStatut($statut,$id);

							if ($addRupture === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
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
	
	public function miseJourRupture(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureAchat') .'" id="form-miseJourRuptureAchat">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Bon de commande</label>
									
									<input type="Text" class="form-control bonCdeAchat" id="bonCdeAchat" name="bonCde" value="'.$rupture['bonCde'].'" placeholder="Entrer le numero bon de commande" />
									
									<label for="form-field-8">Date arrivee Provisoire</label>
									
									<input type="date" class="form-control dateProvisoireAchat" id="dateProvisoireAchat" value="'.$dateProv.'" name="dateProvisoire" placeholder="Entrer la date" />
									
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureAchat" id="obsRuptureAchat" name="obsRupture"  placeholder="Description">'.$rupture['observation'].'</textarea>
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
					
						$( "#form-miseJourRuptureAchat" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var bonCdeAchat = $("#bonCdeAchat").val();
							var dateProvisoireAchat = $("#dateProvisoireAchat").val();
							var obsRuptureAchat = $("#obsRuptureAchat").val();
								
								if (id != " " && url != " " && obsRuptureAchat != " " && bonCdeAchat != " " && dateProvisoireAchat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&bonCdeAchat="+bonCdeAchat+"&dateProvisoireAchat="+dateProvisoireAchat+"&obsRuptureAchat="+obsRuptureAchat,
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
	
	public function miseJourRuptureStock(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureGesnat') .'" id="form-miseJourRuptureGesnat">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureGesnat" id="obsRuptureGesnat" name="obsRupture"  placeholder="Description">'.$rupture['observationGesnat'].'</textarea>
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
					
						$( "#form-miseJourRuptureGesnat" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var obsRuptureGesnat = $("#obsRuptureGesnat").val();
								
								if (id != " " && url != " " && obsRuptureGesnat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRuptureGesnat="+obsRuptureGesnat,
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
	
	public function miseJourRuptureChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"observationChef"=>$result['observationChef'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureChefLigneEdit') .'" id="form-miseJourRuptureChefLigne">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureChefLigne" id="obsRuptureChefLigne" name="obsRupture"  placeholder="Description">'.$rupture['observationChef'].'</textarea>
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
					
						$( "#form-miseJourRuptureChefLigne" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var obsRuptureChefLigne = $("#obsRuptureChefLigne").val();
							
								if (id != " " && url != " " && obsRuptureChefLigne != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRuptureChefLigne="+obsRuptureChefLigne,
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
	
 public function RupturesM100(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesM100 = RupturesMagReq::RupturesMagM100();
		
		if(strcmp('Non Connection',(string)$stmtRupturesM100) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesM100, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['Magasin'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesM100',compact('rupturesMags'));
						
			}

    }
	
	public function RupturesM120(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesM120 = RupturesMagReq::RupturesMagM120();
		
		if(strcmp('Non Connection',(string)$stmtRupturesM120) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesM120, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['MAGASIN CENTRAL'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesM120',compact('rupturesMags'));
						
			}

    }
	
	public function RupturesM20(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesM20 = RupturesMagReq::RupturesMagM20();
		
		if(strcmp('Non Connection',(string)$stmtRupturesM20) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesM20, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['Magasin'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesM20',compact('rupturesMags'));
						
			}

    }
	
	public function RupturesPK5(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesPK5 = RupturesMagReq::RupturesMagPk5();
		
		if(strcmp('Non Connection',(string)$stmtRupturesPK5) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesPK5, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['Magasin'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesPK5',compact('rupturesMags'));
						
			}

    }
	
	// Top 100 ventes
	
	public function tops100Ventes(){
		
        $stmtTop100Ventes = Top100Ventes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtTop100Ventes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$tops100 = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTop100Ventes, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("ANNEE"=>$result['ANNEE'],
								"MOIS"=>$result['MOIS'],
								"REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
								"QTE_VENDU_MOIS_DERNIER"=>$result['QTE_VENDU_MOIS_DERNIER'],
								"STOCK_DATE"=>$result['STOCK_DATE'],
								"DERNIER_RECEPTION"=>$result['DERNIER_RECEPTION'],
								"DATE DERNIER RECEPTION"=>$result['DATE DERNIER RECEPTION'],
								"QTE_PRODUCTION"=>$result['QTE_PRODUCTION'],
							);
						
						$tops100[] = $pers;
					
				}

				$this->render('ruptures.tops100Ventes',compact('tops100'));
						
			}

    }
	
	
	// Articles disponible Reseau
	
	public function ArticlesDispoReseau(){
		
		if(isset($_POST['varFamille']) && !empty($_POST['varFamille'])){
				
				$varFamille = $_POST['varFamille'];
				$contentArticlesDispo = '';
				
				
				$session = new Session();
				$session->write('varFamille',$varFamille);
				
				$stmtFamilleArticles = ArticlesDispoReseau::SelectFamille();
		
				$familles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtFamilleArticles, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"FAMILLE"=>$result['FAMILLE'],
						);
					
					$familles[] = $pers;		
					
				}
				
				
				$stmtArticlesDispoReseau = ArticlesDispoReseau::SelectAll($varFamille);
		
				if(strcmp('Non Connection',(string)$stmtArticlesDispoReseau) == 0){
					
						$montantVentes = 1;
						$montantVentesAll = 1;
						$objectifAgences = 1;
						
						$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
				
					}else{
						
						$ArticlesDispoReseau = array();
						$pers = array();
						while ($result = sqlsrv_fetch_array($stmtArticlesDispoReseau, SQLSRV_FETCH_ASSOC)) {
						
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
										"Dernier_reception_MAG_CENT"=>$result['Dernier_reception_MAG_CENT'],
										"Date_derner_recep_MAG_C"=>$result['Date_derner_recep_MAG_C'],
										"QTE_a_commander"=>$result['QTE_a_commander'],
									);
								
								$ArticlesDispoReseau[] = $pers;
							
						}

						$this->render('ruptures.ArticlesDispoReseau',compact('ArticlesDispoReseau','familles'));
								
					}
						
						
			}else{
				
				$stmtFamilleArticles = ArticlesDispoReseau::SelectFamille();
		
				$familles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtFamilleArticles, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"FAMILLE"=>$result['FAMILLE'],
						);
					
					$familles[] = $pers;		
					
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('ruptures.ArticlesDispoReseau',compact('ArticlesDispoReseau','familles'));
				
			}

     }
	
	// Articles disponible agences
	
	public function ArticlesDispoAgence(){
		
		if(isset($_POST['varAgence']) && !empty($_POST['varAgence'])){
				
			$varAgence = $_POST['varAgence'];
			$contentArticlesDispo = '';
			
			
			$session = new Session();
			$session->write('varAgence',$varAgence);
			
			$stmtAgence = ArticlesDispoAgence::SelectAgence();
	
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
			
				$pers =  array(
						"INTITULE"=>$result['INTITULE'],
					);
				
				$agences[] = $pers;		
				
			}
		
        $stmtArticlesDispoAgence = ArticlesDispoAgence::SelectAll($varAgence);
		
		if(strcmp('Non Connection',(string)$stmtArticlesDispoAgence) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$ArticlesDispoAgence = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtArticlesDispoAgence, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("type"=>$result['type'],
								"origine"=>$result['origine'],
								"REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"REGION"=>$result['REGION'],
								"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
								"INTITULE"=>$result['INTITULE'],
								"Objectif_Mensuel"=>$result['Objectif_Mensuel'],
								"objectif_stock"=>$result['objectif_stock'],
								"Taux disponibilite"=>$result['Taux disponibilite'],
								"STOCK_date"=>$result['STOCK_date'],
								"Qte_a_commander"=>$result['Qte_a_commander'],
							);
						
						$ArticlesDispoAgence[] = $pers;
					
				}

				$this->render('ruptures.ArticlesDispoAgence',compact('ArticlesDispoAgence','agences'));
						
			}

    }else{
				
				$stmtAgence = ArticlesDispoAgence::SelectAgence();
	
				$agences = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"INTITULE"=>$result['INTITULE'],
						);
					
					$agences[] = $pers;		
					
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('ruptures.ArticlesDispoAgence',compact('ArticlesDispoAgence','agences'));
				
			}
	}
	
}

?>