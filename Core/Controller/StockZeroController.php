<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\StockZero;
use Core\Database\Prdts02Ans;
use Core\Database\RequeteVentes3Mois;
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

class StockZeroController extends AppController{

   public function index(){
		
			
        $stmtStockZero = StockZero::all();
        $stockZeros = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtStockZero, SQLSRV_FETCH_ASSOC)) {
			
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
						
							 if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
								 
								$pers =  array("idStockZero"=>$result['idStockZero'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"dateEntree"=>$result['dateEntree'],
									"statut"=>$result['statut'],
									"famille"=>$result['famille'],
									"observations"=>$result['observations'],
									"agence"=>$agence['designation'],
									"user"=>$user1['login'],
									"validation"=>$result['validation'],
								);
								
								$stockZeros[] = $pers;
						 
							}
				}
				
        $this->render('stockZero.index',compact('stockZeros'));
			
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
	
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleStockZero'])){
			
				$articleStockZero = $_POST['articleStockZero'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleStockZero)){
					
					if (strcmp($articleStockZero,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleStockZero);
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
	
	public function AjouterPrdtStockZero(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codePrdtStockZero']) && isset($_POST['famillePrdtStockZero']) && isset($_POST['designationPrdtStockZero']) && isset($_POST['observationPrdtStockZero'])){
			
				$codePrdtStockZero = explode(" ",$_POST['codePrdtStockZero']);
				$famillePrdtStockZero = $_POST['famillePrdtStockZero'];
				$designationPrdtStockZero = $_POST['designationPrdtStockZero'];
				$observationPrdtStockZero = $_POST['observationPrdtStockZero'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codePrdtStockZero) && !empty($famillePrdtStockZero) && !empty($designationPrdtStockZero) && !empty($observationPrdtStockZero)){
					
					if (strcmp($designationPrdtStockZero,'undefined') !== 0){
					
						$stmt = StockZero::searchArticle($codePrdtStockZero[0]);
							$stockZeroExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idStockZero"=>$result['idStockZero'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observations"=>$result['observations'],
										"idUser"=>$result['idUser'],
									);
									
									$stockZeroExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								if (!empty($stockZeroExists)){
								
								$verif = false;
									for($i = 0; $i < sizeof($stockZeroExists);$i++){
										if($stockZeroExists[$i]['idUser'] == $user['idUser']){
											$verif = true;
										}
									}
									
								if($verif == false){
														
														// save($dateEntree,$codeArticle,$designation,$famille,$observations,$idUser,$statut,$idPrdtRotationLent,$id = null)
										$addStockExist = StockZero::save($today,$codePrdtStockZero[0],$designationPrdtStockZero,$famillePrdtStockZero,$observationPrdtStockZero,$user['idUser'],'En Cours','Non',NULL);
											if ($addStockExist === true) {
												$message = "L'article a bien été enregistré";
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
									
								$addStockExist = StockZero::save($today,$codePrdtStockZero[0],$designationPrdtStockZero,$famillePrdtStockZero,$observationPrdtStockZero,$user['idUser'],'En Cours','Non',NULL);
									if ($addStockExist === true) {
										$message = "L'article a bien été enregistré";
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

	
	public function detailsStockZero(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = StockZero::searchById($id);
				$stockZero = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmtUser = User::searchById($result['idUser']);
					
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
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
				
					$stockZero = array("idStockZero"=>$result['idStockZero'],
										"codeArticle"=>$result['codeArticle'],
										"famille"=>$result['famille'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observations"=>$result['observations'],
										"idUser"=>$result['idUser'],
										"statut"=>$result['statut'],
										"validation"=>$result['validation'],
										"agence"=>$agence['designation'],
									);
				}
				
            if(!empty($stockZero)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($stockZero['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $stockZero['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $stockZero['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $stockZero['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $stockZero['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $stockZero['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $stockZero['observations'] .  '</span>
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
	// validationStockZero
	
	public function validationStockZero(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id'])){
				
            $id = $_POST['id'];
			
            if(!empty($_POST['id'])){
				
				$stmt = StockZero::searchById($id);
				$stockZero = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmtUser = User::searchById($result['idUser']);
					
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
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
				
					$stockZero = array("idStockZero"=>$result['idStockZero'],
										"codeArticle"=>$result['codeArticle'],
										"famille"=>$result['famille'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observations"=>$result['observations'],
										"idUser"=>$result['idUser'],
										"statut"=>$result['statut'],
										"agence"=>$agence['designation'],
									);
				}
				
				if(!empty($stockZero)){
						$addbonStockZero = StockZero::miseJourValidation($id,'Oui');

							if ($addbonStockZero === true) {
								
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
	
	// Le statut du produits
	
	public function statutStockZero(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = StockZero::searchById($id);
				$stockZero = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmtUser = User::searchById($result['idUser']);
					
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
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
				
					$stockZero = array("idStockZero"=>$result['idStockZero'],
										"codeArticle"=>$result['codeArticle'],
										"famille"=>$result['famille'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observations"=>$result['observations'],
										"idUser"=>$result['idUser'],
										"statut"=>$result['statut'],
										"agence"=>$agence['designation'],
									);
				}
					
				if(!empty($stockZero)){
						$addbonStockZero = StockZero::miseJourStatut($statut,$id);

							if ($addbonStockZero === true) {
								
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
	
	public function Prdts02Ans(){
	
	//condition afficher la page d'erreur
	
        $stmtPrdts02Ans = Prdts02Ans::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtPrdts02Ans) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$prdts02Ans = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtPrdts02Ans, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("ITMREF_0"=>$result['ITMREF_0'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"SITE"=>$result['SITE'],
								"QTE"=>$result['QTE'],
							);
						
						$prdts02Ans[] = $pers;
					
				}

				$this->render('stockZero.Prdts02Ans',compact('prdts02Ans'));
						
			}

    }
	
}

?>