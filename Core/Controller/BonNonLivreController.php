<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Agence;
use Core\Database\Chauffeurs;
use Core\Database\Logs;
use Core\Database\BonNonLivre;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class BonNonLivreController extends AppController{

   public function index(){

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
			
		$stmtAgence = Agence::all();
		$agences = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idAgence'],
				"designation" => $result['designation'],
			);
			$agences[] = $pers;
		}
		
		if(isset($_POST['compteur'])){
			
				$compteur = (int)$_POST['compteur'];
				$contentBons = '';
				
				$session = new Session();
				$session->write('compteur',$compteur);
				
				$stmtBonNonLivre = BonNonLivre::selectCompteur($compteur);
				$bonNonLivres = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtBonNonLivre, SQLSRV_FETCH_ASSOC)) {
					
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
					if(in_array($user['privilege'] ,explode(',',$privileges))) {
					
						if($agenceUser['id'] == $agence['id']){
							
							if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
								
								$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
								$agenceL = array();
								while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
									$agenceL = array(
										"id" => $result3['idAgence'],
										"designation" => $result3['designation'],
									);
								}
			  
								$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
									"dateEntree"=>$result['dateEntree'],
									"dateEmission"=>$result['dateEmission'],
									"numeroBon"=>$result['numeroBon'],
									"observation"=>$result['observation'],
									"agence"=>$agenceL['designation'],
									"agenceMag"=>$agence['designation'],
									"statut"=>$result['statut'],
									"Compteur"=>$result['Compteur'],
									"login"=>$user1['login'],
								);
								
								$bonNonLivres[] = $pers;
							}
							
						}
						
					 }else{
						 
						 if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						 
							$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
								$agenceL = array();
								while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
									$agenceL = array(
										"id" => $result3['idAgence'],
										"designation" => $result3['designation'],
									);
								}
				
								$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
									"dateEntree"=>$result['dateEntree'],
									"dateEmission"=>$result['dateEmission'],
									"numeroBon"=>$result['numeroBon'],
									"observation"=>$result['observation'],
									"agence"=>$agenceL['designation'],
									"agenceMag"=>$agence['designation'],
									"statut"=>$result['statut'],
									"Compteur"=>$result['Compteur'],
									"siteVente"=>$result['siteVente'],
									"login"=>$user1['login'],
								);
								
								$bonNonLivres[] = $pers;
							 
							 }
						 }
				}
		
			$this->render('bonNonLivre.index',compact('bonNonLivres','agences'));
				
		}else{
			
			$stmtBonNonLivre = BonNonLivre::all();
			$bonNonLivres = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtBonNonLivre, SQLSRV_FETCH_ASSOC)) {
				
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
				if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
					if($agenceUser['id'] == $agence['id']){
						
						if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
							
							$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
							$agenceL = array();
							while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
								$agenceL = array(
									"id" => $result3['idAgence'],
									"designation" => $result3['designation'],
								);
							}
		  
							$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
								"dateEntree"=>$result['dateEntree'],
								"dateEmission"=>$result['dateEmission'],
								"numeroBon"=>$result['numeroBon'],
								"observation"=>$result['observation'],
								"agence"=>$agenceL['designation'],
								"agenceMag"=>$agence['designation'],
								"statut"=>$result['statut'],
								"Compteur"=>$result['Compteur'],
								"login"=>$user1['login'],
							);
							
							$bonNonLivres[] = $pers;
						}
						
					}
					
				 }else{
					 
					 if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
							$agenceL = array();
							while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
								$agenceL = array(
									"id" => $result3['idAgence'],
									"designation" => $result3['designation'],
								);
							}
			
							$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
								"dateEntree"=>$result['dateEntree'],
								"dateEmission"=>$result['dateEmission'],
								"numeroBon"=>$result['numeroBon'],
								"observation"=>$result['observation'],
								"agence"=>$agenceL['designation'],
								"agenceMag"=>$agence['designation'],
								"statut"=>$result['statut'],
								"Compteur"=>$result['Compteur'],
								"siteVente"=>$result['siteVente'],
								"login"=>$user1['login'],
							);
							
							$bonNonLivres[] = $pers;
						 
						 }
					 }
			}
		
		$this->render('bonNonLivre.index',compact('bonNonLivres','agences'));
	
		}
		
    }
	
	public function archives(){
		
		$stmtBonNonLivre = BonNonLivre::all();
        $BonNonLivresArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtBonNonLivre, SQLSRV_FETCH_ASSOC)) {
			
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
				
				$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
				$agenceL = array();
				while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
					$agenceL = array(
						"id" => $result3['idAgence'],
						"designation" => $result3['designation'],
					);
				}
				
					 if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 ){
					
						$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
						
						$BonNonLivresArchives[] = $pers;
					}
					
				}
		
		$this->render('BonNonLivre.archives',compact('BonNonLivresArchives'));
		
	}
	
	public function detailBonNonLivre(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

                $stmt = BonNonLivre::searchById($id);
				$bonNonLivre = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					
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
					
					$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
					$agenceL = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
						$agenceL = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
				
					$bonNonLivre = array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
				}
				
				$stmtChauffeur = Chauffeurs::searchById($bonNonLivre['chaffeur']);
					$chauffeur = array();
					while ($result2 = sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
						$chauffeur = array(
							"id" => $result2['idChauffeurs'],
							"nomChauffeurs" => $result2['nomChauffeurs'],
							"region" => $result2['region'],
						);
					}
					
				$chauf = '';
				
				if(empty($chauffeur)){
					
					$chauf = 'Aucun';
					
				}else{
					
					$chauf = $chauffeur['nomChauffeurs'];
					
				}
				
				$dateLivraison  = ' ';
				 if ($bonNonLivre['dateLivraison'] !== Null) {
                        $dateLivraison = date('Y-m-d',date_timestamp_get($bonNonLivre['dateLivraison']));
                    }
					
				$dateSaisie  = ' ';
				 if ($bonNonLivre['dateSaisie'] !== Null) {
                        $dateLivraison = date('Y-m-d',date_timestamp_get($bonNonLivre['dateSaisie']));
                    }
				
            if(!empty($bonNonLivre)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($bonNonLivre['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero Bon Commande </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $bonNonLivre['numeroBon'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'emission  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($bonNonLivre['dateEmission'])) .'</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence Destinataire </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonLivre['agenceDestinatrice'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Magasin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonLivre['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonLivre['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Livraison </div>

							<div class="profile-info-value">
								<span class="editable" id="city"> '.$dateLivraison.' </span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Saisie </div>

							<div class="profile-info-value">
								<span class="editable" id="city"> '.$dateSaisie.' </span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonLivre['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Chauffeur </div>

							<div class="profile-info-value">
								<span class="editable" id="city"> '.$chauf.' </span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Livraison </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonLivre['observationLivraison'] . '</span>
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
	
	public function addBonNonLivre(){
		
        header('content-type: application/json');
        $result = [];
			
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['dateEmission']) && isset($_POST['bonCdeNonLivre']) && isset($_POST['agenceDes'])&& isset($_POST['obsNonLivre'])){
				
				// 'dateEmission='+dateEmission+'&bonCdeNonLivre='+bonCdeNonLivre+'&agenceDes='+agenceDes+'&obsNonLivre='+obsNonLivre,
			
				$dateEmission = $_POST['dateEmission'];
				$bonCdeNonLivre = $_POST['bonCdeNonLivre'];
				$agenceDes = $_POST['agenceDes'];
				$obsNonLivre = $_POST['obsNonLivre'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($dateEmission) && !empty($bonCdeNonLivre) && !empty($agenceDes) && !empty($obsNonLivre)){
				
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
						
						$today = date("Y-m-d");
			
						$date1 = strtotime($today);
						$date2 = strtotime($dateEmission);
						
						// var_dump($dateEmission);
						// var_dump(date('Y-m-d',date_timestamp_get($dateEmission)));
						// var_dump('Tezst');
						// die();
						
						$nbJoursTimestamp = $date1 - $date2;
						
						$nbJours = $nbJoursTimestamp/86400;
						
						// public static function save($dateEntree,$dateEmission,$numBon,$agence,$observation,$idUser,$id = null) date('Y-m-d',date_timestamp_get($result['dateEmission']))
						
						// var_dump($today);
						// var_dump($dateEmission);
						// var_dump($nbJours);
						// die();
						
						if($nbJours > 3){
							
							$addBonNonLivre = BonNonLivre::save($today,$dateEmission,$bonCdeNonLivre,$agenceDes,$obsNonLivre,'En cours',1,$user['idUser']);
							if ($addBonNonLivre === true) {
								$message = "Le bon a été bien enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
							
							$addBonNonLivre = BonNonLivre::save($today,$dateEmission,$bonCdeNonLivre,$agenceDes,$obsNonLivre,'En cours',0,$user['idUser']);
							if ($addBonNonLivre === true) {
								$message = "Le bon a été bien enregistre";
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
				
				$message = 'Une erreur est survenue, réessayer 1111';
				$result = array("statuts" => 1, "mes" => $message);
			}
       
			}else{
				$message = 'Une erreur est survenue, réessayer 22222 ';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function miseJourBonNonLivre(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
				$id = $_POST['id'];
				$stmt = BonNonLivre::searchById($id);
				$bonNonLivre = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					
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
					
					$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
					$agenceL = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
						$agenceL = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
				
					$bonNonLivre = array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
				}
				
				$dateLivraison  = ' ';
				 if ($bonNonLivre['dateLivraison'] !== Null) {
                        $dateLivraison = date('Y-m-d',date_timestamp_get($bonNonLivre['dateLivraison']));
                    }
				
				
				$listeStatut  = ' ';
				
                    if (strcmp($bonNonLivre['statut'],'En cours  ') == 0) {
                        $listeStatut .= " <option value='En cours' selected> En cours </option>";
                    } else {
                        $listeStatut .= " <option value='En cours'> En cours </option>";
                    }
					
					if (strcmp($bonNonLivre['statut'],'Termine   ') == 0) {
                        $listeStatut .= " <option value='Termine' selected> Termine </option>";
                    } else {
                        $listeStatut .= " <option value='Termine'> Termine </option>";
                    }
					
					if (strcmp($bonNonLivre['statut'],'Annule    ') == 0) {
                        $listeStatut .= " <option value='Annule' selected> Annule </option>";
                    } else {
                        $listeStatut .= " <option value='Annule'> Annule </option>";
                    }
					
					$listeChauffeurs = ' ';
					$stmt = Chauffeurs::all();
					$chauffeurs = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
						$pers = array("id" => $result['idChauffeurs'],
							"nomChauffeurs" => $result['nomChauffeurs']
						);
						$chauffeurs[] = $pers;
					}

					if (!empty($chauffeurs)) {
						foreach ($chauffeurs as $chauffeur) {
							if (strcmp($bonNonLivre['chaffeur'], $chauffeur['id']) == 0) {
								$listeChauffeurs .= ' <option value="' . $chauffeur['id'] . '" selected> ' . $chauffeur['nomChauffeurs'] . ' </option>';
							} else {
								$listeChauffeurs .= ' <option value="' . $chauffeur['id'] . '"> ' . $chauffeur['nomChauffeurs'] . ' </option>';
							}
						}
					}
				
				if(!empty($bonNonLivre)){
					
						$content = '
					
					<form action="'. App::url("ajax.bonNonLivre.miseJourBonNonLivreEdit").'" id="form-miseJourBonNonLivreEdit">
						<input type="hidden" id="idBonNonLivre" value="'.$bonNonLivre['idBonNonLivre'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Date Livraison</label>
									
									<input type="date" class="form-control dateLivraison" id="dateLivraison" name="dateLivraison" value="'.$dateLivraison.'" placeholder="Entrer la date de livraison" />
								
									<label for="form-field-8">Nom Chauffeur</label>
									
										<select type="text" class="form-control" id="chauffeurLivraison" name="chauffeurLivraison">
											<option value="">Choisir le Chauffeur</option>
											'.$listeChauffeurs.'
										</select>
									
									<label for="form-field-8">Statut</label>
										<select type="text" class="form-control" id="statutLivraison" name="statutLivraison">
											<option value="">Choisir le Statut</option>
											'.$listeStatut.'
										</select>
									
									<label for="form-field-8">Observation Livraison</label>

									<textarea class="form-control obsNonTraiteDir" id="obsLivraison" name="obsLivraison"  placeholder="Description">'.$bonNonLivre['observationLivraison'].'</textarea>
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
					
						$( "#form-miseJourBonNonLivreEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idBonNonLivre").val();
							var url = $(this).attr("action");
							var dateLivraison = $("#dateLivraison").val();
							var chauffeurLivraison = $("#chauffeurLivraison").val();
							var statutLivraison = $("#statutLivraison").val();
							var obsLivraison = $("#obsLivraison").val();
								
								if (id != " " && url != " " && dateLivraison != " " && chauffeurLivraison != " " && statutLivraison != " " && obsLivraison != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&dateLivraison="+dateLivraison+"&chauffeurLivraison="+chauffeurLivraison+"&obsLivraison="+obsLivraison+"&statutLivraison="+statutLivraison,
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


	public function miseJourBonNonLivreEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['dateLivraison']) && isset($_POST['chauffeurLivraison']) && isset($_POST['statutLivraison']) && isset($_POST['obsLivraison'])){
				
            $id = $_POST['id'];
            $dateLivraison = $_POST['dateLivraison'];
            $chauffeurLivraison = $_POST['chauffeurLivraison'];
            $statutLivraison = $_POST['statutLivraison'];
            $obsLivraison = $_POST['obsLivraison'];
			
            if(!empty($_POST['id']) && !empty($_POST['dateLivraison']) && !empty($_POST['chauffeurLivraison']) && !empty($_POST['statutLivraison']) && !empty($_POST['obsLivraison'])){
				
				$stmt = BonNonLivre::searchById($id);
				$bonNonLivre = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					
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
					
					$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
					$agenceL = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
						$agenceL = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
				
					$bonNonLivre = array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($bonNonLivre)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						//miseJour($dateLivraison,$dateSaisie,$chaffeur,$observationLivraison,$statut,$id)
						$addBonNonLivraison = BonNonLivre::miseJour($dateLivraison,$today,$chauffeurLivraison,$obsLivraison,$statutLivraison,$id);
						
							if ($addBonNonLivraison === true) {
								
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

	public function miseJourBonNonTraiteEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsNonTraiteDir'])){
				
            $id = $_POST['id'];
            $obsBonNonTraite = $_POST['obsNonTraiteDir'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsNonTraiteDir'])){
				
				$stmt = BonNonTraite::searchById($id);
				$bonNonTraite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$bonNonTraite = array("idBonNonTraite"=>$result['idBonNonTraite'],
						"numBon"=>$result['numBon'],
						"dateEmission"=>$result['dateEmission'],
						"dateEntree"=>$result['dateEntree'],
						"observationAg"=>$result['observationAg'],
						"observationDir"=>$result['observationDir'],
						"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($bonNonTraite)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addBonNonTraite = BonNonTraite::miseJour($obsBonNonTraite,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'BonNonTraite','Modification',$obsBonNonTraite);
							if ($addBonNonTraite === true) {
								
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
	
	public function statutBonNonTraite(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = BonNonTraite::searchById($id);
				$bonNonTraite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$bonNonTraite = array("idBonNonTraite"=>$result['idBonNonTraite'],
						"numBon"=>$result['numBon'],
						"dateEmission"=>$result['dateEmission'],
						"dateEntree"=>$result['dateEntree'],
						"observationAg"=>$result['observationAg'],
						"observationDir"=>$result['observationDir'],
						"login"=>$user['login'],
								);
				}
				
				if(!empty($bonNonTraite)){
						$addbonNonTraite = BonNonTraite::miseJourStatut($statut,$id);

							if ($addbonNonTraite === true) {
								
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
	
	
	/* Fonction pour les commentaires des controleurs */ 
	
	public function miseJourBonNonLivreCon(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = BonNonLivre::searchById($id);
				$bonNonLivre = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					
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
					
					$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
					$agenceL = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
						$agenceL = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
				
					$bonNonLivre = array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"observationControl"=>$result['observationControl'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
				}
				
				if(!empty($bonNonLivre)){
					
						$content = '
					
					<form action="'. App::url("ajax.bonNonLivre.miseJourBonNonLivreConEdit").'" id="form-addObserBonNonConLivre">
						<input type="hidden" id="idBonNonLivreCon" value="'.$bonNonLivre['idBonNonLivre'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNonLivreCon" id="obsNonLivreCon" name="obsNonLivreCon"  placeholder="Description">'.$bonNonLivre['observationControl'].'</textarea>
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
					
						$( "#form-addObserBonNonConLivre" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idBonNonLivreCon").val();
							var url = $(this).attr("action");
							var obsNonLivreCon = $("#obsNonLivreCon").val();
								
								if (id != " " && url != " " && obsNonLivreCon != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNonLivreCon="+obsNonLivreCon,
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
	
	public function miseJourBonNonLivreConEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsNonLivreCon'])){
				
            $id = $_POST['id'];
            $obsNonLivreCon = $_POST['obsNonLivreCon'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsNonLivreCon'])){
				
				$stmt = BonNonLivre::searchById($id);
				$bonNonLivre = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					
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
					
					$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
					$agenceL = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
						$agenceL = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
				
					$bonNonLivre = array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"observationControl"=>$result['observationControl'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($bonNonLivre)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addBonNonLivre = BonNonLivre::miseJourCon($obsNonLivreCon,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'BonNonLivre','Modification',$obsNonLivreCon);
							if ($addBonNonLivre === true) {
								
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