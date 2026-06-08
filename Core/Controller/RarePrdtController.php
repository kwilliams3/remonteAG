<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\RarePrdt;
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

class RarePrdtController extends AppController{

	public function index(){
		
		if(isset($_POST['dateDebutRare']) && !empty($_POST['dateDebutRare']) && isset($_POST['dateFinRare']) && !empty($_POST['dateFinRare'])){
			// _dump('Test de fonctionnement'
			
			$dateDebut = $_POST['dateDebutRare'];
			$dateFin = $_POST['dateFinRare'];
			
			$session = new Session();
			$session->write('dateDebut',$dateDebut);
			$session->write('dateFin',$dateFin);
			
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
		
        $stmtRaresPrdt = RarePrdt::selectPeriod($dateDebut,$dateFin);
        $rarePrdts = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRaresPrdt, SQLSRV_FETCH_ASSOC)) {
			
			$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
						"privilege"=>$result1['privilege'],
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
				
				if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL){
				
					if($agenceUser['id'] == $agence['id']){
						
						$pers =  array("idRarePrdt"=>$result['idRarePrdt'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"statut"=>$result['statut'],
							"nomEmetteur"=>$result['nomEmetteur'],
							"observation"=>$result['observation'],
							"dateFinCondtmnt"=>$result['dateFinCondtmnt'],
							"compteur"=>$result['compteur'],
							"Site"=>$agence['designation'],
							"login"=>$user1['login'],
						);
						
					
						$rarePrdts[] = $pers;
						
					}
				}
				
			}else{
				
				if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL){ 
				
					$pers =  array("idRarePrdt"=>$result['idRarePrdt'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"famille"=>$result['famille'],
						"statut"=>$result['statut'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"observation"=>$result['observation'],
						"dateFinCondtmnt"=>$result['dateFinCondtmnt'],
						"compteur"=>$result['compteur'],
						"Site"=>$agence['designation'],
						"login"=>$user1['login'],
					);
					
				
					$rarePrdts[] = $pers;
				
				}
			}
			
		// die();
		
        $this->render('rarePrdt.index',compact('rarePrdts'));
			
		}
			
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
		
        $stmtRaresPrdt = RarePrdt::all();
        $rarePrdts = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRaresPrdt, SQLSRV_FETCH_ASSOC)) {
			
			$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
						"privilege"=>$result1['privilege'],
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
				
				if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL){
				
					if($agenceUser['id'] == $agence['id']){
						
						$pers =  array("idRarePrdt"=>$result['idRarePrdt'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"statut"=>$result['statut'],
							"nomEmetteur"=>$result['nomEmetteur'],
							"observation"=>$result['observation'],
							"dateFinCondtmnt"=>$result['dateFinCondtmnt'],
							"compteur"=>$result['compteur'],
							"Site"=>$agence['designation'],
							"login"=>$user1['login'],
						);
						
					
						$rarePrdts[] = $pers;
						
					}
				}
				
			}else{
				
				if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL){ 
				
					$pers =  array("idRarePrdt"=>$result['idRarePrdt'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"famille"=>$result['famille'],
						"statut"=>$result['statut'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"dateFinCondtmnt"=>$result['dateFinCondtmnt'],
						"compteur"=>$result['compteur'],
						"observation"=>$result['observation'],
						"Site"=>$agence['designation'],
						"login"=>$user1['login'],
					);
					
				
					$rarePrdts[] = $pers;
				
				}
			}
			
			
		}
			
		// die();
		
        $this->render('rarePrdt.index',compact('rarePrdts'));
			
		}
				
	}
		
    public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleRare'])){
			
				$articleRare = $_POST['articleRare'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleRare)){
					
					if (strcmp($articleRare,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleRare);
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
	
	public function ajouterRarePrdt(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
		
			if(isset($_POST['codeArtRare']) && isset($_POST['designationArtRare']) && isset($_POST['dateFinCondtion']) && isset($_POST['familleArtRare']) && isset($_POST['nomEmetteurRare']) && isset($_POST['observationRare'])){
				
				$codeArtRare = $_POST['codeArtRare'];
				$designationArtRare = $_POST['designationArtRare'];
				$dateFinCondtion = $_POST['dateFinCondtion'];
				$familleArtRare = $_POST['familleArtRare'];
				$nomEmetteurRare = $_POST['nomEmetteurRare'];
				$observationRare = $_POST['observationRare'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($codeArtRare) && !empty($designationArtRare) && !empty($dateFinCondtion) && !empty($familleArtRare) && !empty($nomEmetteurRare) && !empty($nomEmetteurRare) && !empty($observationRare)){
					
					if (strcmp($designationArtRare,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
														//save($dateEntree,$codeArticle,$designation,$famille,$nomEmetteur,$idUser,$observation,$id = null)
							$addRarePrdt = RarePrdt::save($today,$codeArtRare,$designationArtRare,$familleArtRare,$nomEmetteurRare,$dateFinCondtion,0,$user['idUser'],$observationRare);
								
								if ($addRarePrdt === true) {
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
				
					 if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 ){
				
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
	
	public function detailRarePrdt(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = RarePrdt::searchById($id);
				$rarePrdt = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],	
							"agence"=>$result1['agence'],	
						);
					}
					
					$stmtAgence = Agence::searchById($user['agence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					/* [idRarePrdt]
					  ,[dateEntree]
					  ,[designation]
					  ,[famille]
					  ,[nomEmetteur]
					  ,[idUser]
					  ,[observation]
					  ,[statut]
					  ,[observationAchat]
					  ,[dateTermine]
					  ,[codeArticle]
					  ,[observationCcial]  */
				
					$rarePrdt = array("idRarePrdt"=>$result['idRarePrdt'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationAchat"=>$result['observationAchat'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"dateFinCondtmnt"=>$result['dateFinCondtmnt'],
							"nomEmetteur"=>$result['nomEmetteur'],
							"agence"=>$agence['designation'],
								);
				}
				
				$dateTermine = "";
				
				if(!empty($rarePrdt['dateFinCondtmnt'])){
					$dateTermine = date('Y-m-d',date_timestamp_get($rarePrdt['dateFinCondtmnt']));
				}
				
            if(!empty($rarePrdt)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($rarePrdt['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $rarePrdt['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $rarePrdt['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Emetteur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['nomEmetteur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Ccial</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['observationCcial'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rarePrdt['observationAchat'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date de fin </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' .$dateTermine.  '</span>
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
}

?>