<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rotation;
use Core\Database\RelanceClt;
use Core\Database\Campagne;
use Core\Database\Logs;
use Core\Database\OT;
use Core\Database\Representants1;
use Core\Database\Clients;
use Core\Database\OTReponses;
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

class OTController extends AppController{

   public function index(){

		// Condition pour la page d'erreur
		
		// $stmtVentes = RequeteVentes::SelectAll();
		
		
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
			
			$stmtOts = OT::all();
			$Ots = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtOts, SQLSRV_FETCH_ASSOC)) {
				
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
					
					if(strcmp('En Cours       ', $result['statut']) == 0  || $result['statut'] == NULL){
						
						$pers =  array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"butOT"=>$result['butOT'],
							"superviseur"=>$result['superviseur'],
							"pieceJointes"=>$result['pieceJointes'],
						);
						
						$Ots[] = $pers;
					}
					
				 }else{
					 
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$pers =  array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"butOT"=>$result['butOT'],
							"superviseur"=>$result['superviseur'],
							"pieceJointes"=>$result['pieceJointes'],
							);
							
						$Ots[] = $pers;
					 
					}
				 }
				
			}	
				$stmtLotArticle = Rotation::lotArt();
				$lotArts = array();
				$pers = array();
				while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"lotArt" => $result5['lotArt'],
					);
					
					$lotArts[] = $pers;
				}
			
			$this->render('OT.index',compact('Ots','lotArts'));
				
			// }
    }
	
	public function allReponses(){
		
		$stmtUsers = User::all();
		$users = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
			
				if (strcmp($result['privilege'],'Agence') == 0) {
			
				$stmtAgence = Agence::searchById($result['agence']);
				$agence = array();
				while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result1['idAgence'],
						"designation" => $result1['designation'],
						"nomMag" => $result1['nomMag'],
						"objectif" => $result1['objectif'],
					);
				}
			
				$pers =  array("idUser"=>$result['idUser'],
				"login"=>$result['login'],
				"password"=>$result['password'],
				"agence"=>$agence['designation'],
				"nomMag"=>$agence['nomMag'],
				"objectif"=>$agence['objectif'],
				"idAgence"=>$agence['id'],
				"privilege"=>$result['privilege'],
			
				);
				
			$users[] = $pers;
			
			}
		}
				
		$stmtOts = OT::all();
		$Ots = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtOts, SQLSRV_FETCH_ASSOC)) {
			
			$pers =  array("idOT"=>$result['idOT'],
				"dateEntree"=>$result['dateEntree'],
				"dateDebut"=>$result['dateDebut'],
				"dateFin"=>$result['dateFin'],
				"description"=>$result['description'],
				"rubrique"=>$result['rubrique'],
				"numDS"=>$result['numDS'],
				"pilotes"=>$result['pilotes'],
				"statut"=>$result['statut'],
				"numOT"=>$result['numOT'],
				"commentaires"=>$result['commentaires'],
				"observation"=>$result['observation'],
				"butOT"=>$result['butOT'],
				"superviseur"=>$result['superviseur'],
				"pieceJointes"=>$result['pieceJointes'],
				);
				
			$Ots[] = $pers;
			
			 }
			 
			 $resultReponses = array();
					
					foreach ($Ots as $ot) {
						
						 foreach ($users as $user) {
							 
							 $stmt1 = OTReponses::compareOT($ot['idOT'],$user['idUser']);
								$otReponse = array();
								while ($result1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)){
									
									$otReponse = array("idOTReponses"=>$result1['idOTReponses'],
											"dateEntree"=>$result1['dateEntree'],
											"idOT"=>$result1['idOT'],
											"idUser"=>$result1['idUser'],
											"qtiteDepart"=>$result1['qtiteDepart'],
											"qtiteArrive"=>$result1['qtiteArrive'],
											"piecesJointes"=>$result1['piecesJointes'],
												);
										}
										
										if(!empty($otReponse)){
											
											$pers1 =  array("description"=>$ot['description'],
												"numOT"=>$ot['numOT'],
												"Agence"=>$user['agence'],
												"qtiteDepart"=>$otReponse['qtiteDepart'],
												"qtiteArrive"=>$otReponse['qtiteArrive'],
												"piecesJointes"=>$otReponse['piecesJointes'],
												);	
											$resultReponses[] = $pers1;
											
										}else{
											
											$pers1 =  array("description"=>$ot['description'],
												"numOT"=>$ot['numOT'],
												"Agence"=>$user['agence'],
												"qtiteDepart"=>0,
												"qtiteArrive"=>0,
												"piecesJointes"=>'No Piece',
												);	
											$resultReponses[] = $pers1;
										}
							 
						 }
						 
					}
		
		$this->render('OT.allReponses',compact('resultReponses'));
		
    }
	
	public function archives(){
		
		   
			$stmtOts = OT::all();
			$OtsArchives = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtOts, SQLSRV_FETCH_ASSOC)) {
				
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
				
					$pers =  array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
						);
						
						$OtsArchives[] = $pers;
				
				}
				
			}
			
			$montantVentes = 0;
			/*$pers = array();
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
				}*/
		
		$this->render('OT.archives',compact('OtsArchives','objectifAgences','montantVentesAll','montantVentes'));
		
	}
	
	
	public function ajouterSuiviOT(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['dateDebutOT']) && isset($_POST['dateFinOT']) && isset($_POST['numOT'])  && isset($_POST['numDSOT']) && isset($_POST['rubriqueOT']) && isset($_POST['nomSuperviseur']) && isset($_POST['butOT']) && isset($_POST['superviseurOT']) && isset($_POST['piloteOT']) && isset($_POST['descriptionOT'])){
			
				$dateDebutOT = $_POST['dateDebutOT'];
				$dateFinOT = $_POST['dateFinOT'];
				$numOT = $_POST['numOT'];
				$numDSOT = $_POST['numDSOT'];
				$rubriqueOT = $_POST['rubriqueOT'];
				$piloteOT = $_POST['piloteOT'];
				$superviseurOT = $_POST['superviseurOT'];
				$descriptionOT = $_POST['descriptionOT'];
				$butOT = $_POST['butOT'];
				$nomSuperviseur = $_POST['nomSuperviseur'];
				$numeroLot = $_POST['numeroLot'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($dateDebutOT) && !empty($dateFinOT) && !empty($numOT) && !empty($rubriqueOT) && !empty($piloteOT) && !empty($numDSOT) && !empty($superviseurOT) && !empty($butOT) && !empty($nomSuperviseur) && !empty($descriptionOT)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
					
						//$image = $_FILES['pieceIdentite']['name'];
						//copy($_FILES['pieceIdentite']['tmp_name'],'../Photos/'.$_FILES['pieceIdentite']['name'] );
						 move_uploaded_file($_FILES['pieceJointeOT']['tmp_name'], 'DocOT/' . basename($_FILES['pieceJointeOT']['name']));
											  
						$addSuiviOT = OT::save($today,$dateDebutOT,$dateFinOT,$descriptionOT,$rubriqueOT,$numDSOT,$numOT,$superviseurOT,$piloteOT,$_FILES['pieceJointeOT']['name'],$butOT,$nomSuperviseur,$user['idUser'],$numeroLot);
						  
							if ($addSuiviOT === true) {
								$message = "L'article a bien été enregistré";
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
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function detailsSuiviOT(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"butOT"=>$result['butOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($Ot)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($Ot['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Num OT </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $Ot['numOT'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date debut </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($Ot['dateDebut'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date fin </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($Ot['dateFin'])) .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Rubrique </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['rubrique'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Pilote </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['pilotes'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Superviseur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['superviseur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Nom Superviseur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['nomSuperviseur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Num DS </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['numDS'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">But OT </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['butOT'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Description </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['description'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Commentaire </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .  $Ot['commentaires'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation  </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $Ot['login'] .  '</span>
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
	
	public function miseJourOtCcial2(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"butOT"=>$result['butOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($Ot)){
				
				$listeRubrique = " ";

                if (strcmp($Ot['rubrique'], ' Relance client               ') == 0) {
                    $listeRubrique .= " <option value='Relance client' selected> Relance client</option>";
                } else {
                    $listeRubrique .= " <option value='Relance client'> Relance client </option>";
                }
                if (strcmp($Ot['rubrique'], 'Commercialisation             ') == 0) {
                    $listeRubrique .= " <option value='Commercialisation' selected> Commercialisation </option>";
                } else {
                    $listeRubrique .= " <option value='Commercialisation'> Commercialisation </option>";
                }
                if (strcmp($Ot['rubrique'], 'Prospection                   ') == 0) {
                    $listeRubrique .= " <option value='Prospection' selected> Prospection </option>";
                } else {
                    $listeRubrique .= " <option value='Prospection'> Prospection </option>";
                }							 
				if (strcmp($Ot['rubrique'], 'Exposition                    ') == 0) {
                    $listeRubrique .= " <option value='Exposition' selected> Exposition </option>";
                } else {
                    $listeRubrique .= " <option value='Exposition'> Exposition </option>";
                }
				
				
				$listePilotes = " ";

                if (strcmp($Ot['pilotes'], 'Team B2R Agence               ') == 0) {
                    $listePilotes .= " <option value='Team B2R Agence' selected> Team B2R Agence </option>";
                } else {
                    $listePilotes .= " <option value='Team B2R Agence'> Team B2R Agence </option>";
                }
                if (strcmp($Ot['pilotes'], 'Chef Ligne                    ') == 0) {
                    $listePilotes .= " <option value='Chef Ligne' selected> Chef Ligne </option>";
                } else {
                    $listePilotes .= " <option value='Chef Ligne'> Chef Ligne </option>";
                }
                if (strcmp($Ot['pilotes'], 'Chef Agence                   ') == 0) {
                    $listePilotes .= " <option value='Chef Agence' selected> Chef Agence </option>";
                } else {
                    $listePilotes .= " <option value='Chef Agence'> Chef Agence </option>";
                }
                if (strcmp($Ot['pilotes'], 'Vendeur                       ') == 0) {
                    $listePilotes .= " <option value='Vendeur' selected> Vendeur </option>";
                } else {
                    $listePilotes .= " <option value='Vendeur'> Vendeur </option>";
                }
				if (strcmp($Ot['pilotes'], 'Hotesse                       ') == 0) {
                    $listePilotes .= " <option value='Hotesse' selected> Hotesse </option>";
                } else {
                    $listePilotes .= " <option value='Hotesse'> Hotesse </option>";
                }
				
				$listeSuperviseurs = " ";

                if (strcmp($Ot['superviseur'], 'Superviseur Vente                                 ') == 0) {
                    $listeSuperviseurs .= " <option value='Superviseur Vente' selected> Superviseur Vente </option>";
                } else {
                    $listeSuperviseurs .= " <option value='Superviseur Vente'> Superviseur Vente </option>";
                }
                if (strcmp($Ot['superviseur'], 'Commercialisation                                 ') == 0) {
                    $listeSuperviseurs .= " <option value='Commercialisation' selected> Commercialisation </option>";
                } else {
                    $listeSuperviseurs .= " <option value='Commercialisation'> Commercialisation </option>";
                }
                if (strcmp($Ot['superviseur'], 'Chef Ligne                                        ') == 0) {
                    $listeSuperviseurs .= " <option value='Chef Ligne' selected> Chef Ligne </option>";
                } else {
                    $listeSuperviseurs .= " <option value='Chef Ligne'> Chef Ligne </option>";
                }
				if (strcmp($Ot['superviseur'], 'REX                                               ') == 0) {
                    $listeSuperviseurs .= " <option value='REX' selected> REX </option>";
                } else {
                    $listeSuperviseurs .= " <option value='REX'> REX </option>";
                }
				
                $content = '
					
					<form action="'.App::url('ajax.OT.miseJourOTEdit') .'" id="form-miseJourOTEdit">
						<input type="hidden" id="idOtEdit" value="'.$Ot['idOT'].'" />
						
						<div class="row">
								
								<div class="col-sm-12">
							
								<label for="form-field-8">Date de Debut</label>
								
								<input type="date" class="form-control" id="dateDebutOTEdit" value="'. date('Y-m-d',date_timestamp_get($Ot['dateDebut'])) .'" name="dateDebutOT" placeholder="Entrer la date de debut"  />
								
								<label for="form-field-8">Date de Fin</label>
								
								<input type="date" class="form-control" id="dateFinOTEdit" name="dateFinOT" value="'. date('Y-m-d',date_timestamp_get($Ot['dateFin'])) .'" placeholder="Entrer la date de fin"  />
								
								<label for="form-field-8">Num OT</label>
								
								<input type="Text" class="form-control" id="numOTEdit" name="numOT" value="'. $Ot['numOT'].'" placeholder="Entrer le numero de l\'OT"  />
								
								<label for="form-field-8">Rubrique</label>
								
								<select type="text" class="form-control" id="rubriqueOTEdit" name="rubriqueOT">
									'. $listeRubrique.'
								</select>
								
								<label for="form-field-8">Pilotes</label>
								
								<select type="text" class="form-control" id="piloteOTEdit" name="piloteOT">
									'.$listePilotes.'
								</select>
								
								<label for="form-field-8">Superviseur</label>
								
								<select type="text" class="form-control" id="superviseurOTEdit" name="superviseurOT">
									'.$listeSuperviseurs.'
								</select>
								
								<label for="form-field-8">Nom du superviseur</label>
								
								<input type="Text" class="form-control" id="nomSuperviseurEdit" name="nomSuperviseur" value="'.$Ot['nomSuperviseur'].'" placeholder="Entrer le nom du superviseur"  />
								
								<label for="form-field-8">Num DS</label>
								
								<input type="Text" class="form-control" id="numDSOTEdit" name="numDSOT" value="'.$Ot['numDS'].'" placeholder="Entrer le numero de DS"  />
								
							</div>
							
							<div class="col-sm-12">
								
								<label for="form-field-8">But OT</label>
								
								<textarea class="form-control" id="butOTEdit" name="butOT" placeholder="Description OT">'.$Ot['butOT'].'</textarea>
								
								<label for="form-field-8">Description</label>
								
								<textarea class="form-control" id="descriptionOTEdit" name="descriptionOT" placeholder="Description OT">'.$Ot['description'].'</textarea>
								
							</div>
							
						</div>
						
						<div class="connectRegisterCamp row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
						<div class="hidden loaderRegisterCamp">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
					</form>
				</div>
					
					<script type="text/javascript">
					
						$( "#form-miseJourOTEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idOtEdit").val();
							var dateDebutOTEdit = $("#dateDebutOTEdit").val();
							var dateFinOTEdit = $("#dateFinOTEdit").val();
							var numOTEdit = $("#numOTEdit").val();
							var rubriqueOTEdit = $("#rubriqueOTEdit").val();
							var piloteOTEdit = $("#piloteOTEdit").val();
							var butOTEdit = $("#butOTEdit").val();
							var superviseurOTEdit = $("#superviseurOTEdit").val();
							var nomSuperviseurEdit = $("#nomSuperviseurEdit").val();
							var numDSOTEdit = $("#numDSOTEdit").val();
							var descriptionOTEdit = $("#descriptionOTEdit").val();
						
						var url = $(this).attr("action");
						
							if (url != "" && dateDebutOTEdit != "" && dateFinOTEdit != "" && numOTEdit != "" && rubriqueOTEdit != "" && piloteOTEdit != "" && butOTEdit != "" && superviseurOTEdit != "" && nomSuperviseurEdit != "" && numDSOTEdit != "" && descriptionOTEdit != "" && id != "") {
								
								$.ajax({
									type: "post",
									url:  url,
									data: "id="+id+"&dateDebutOTEdit="+dateDebutOTEdit+"&dateFinOTEdit="+dateFinOTEdit+"&numOTEdit="+numOTEdit+"&rubriqueOTEdit="+rubriqueOTEdit+"&piloteOTEdit="+piloteOTEdit+"&butOTEdit="+butOTEdit+"&superviseurOTEdit="+superviseurOTEdit+"&nomSuperviseurEdit="+nomSuperviseurEdit+"&numDSOTEdit="+numDSOTEdit+"&descriptionOTEdit="+descriptionOTEdit,
									datatype: "json",
									
									beforeSend: function () {
											$(".loaderRegisterCamp").removeClass("hidden");
											$(".connectRegisterCamp").addClass("hidden");
											
										},
										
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
									
									complete: function () {
											$(".connectRegisterCamp").removeClass("hidden");
											$(".loaderRegisterCamp").addClass("hidden");
											
										},
										
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							
							}else{
								alert("Veuillez rensiegner tous les champs obligatoires 111");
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
	
	
	public function miseJourOTEdit(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['dateDebutOTEdit']) && isset($_POST['dateFinOTEdit']) && isset($_POST['numOTEdit'])  && isset($_POST['numDSOTEdit']) && isset($_POST['rubriqueOTEdit']) && isset($_POST['piloteOTEdit']) && isset($_POST['butOTEdit']) && isset($_POST['superviseurOTEdit'])  && isset($_POST['nomSuperviseurEdit']) && isset($_POST['descriptionOTEdit']) && isset($_POST['id'])){
			
			
				$id = $_POST['id'];
				$dateDebutOTEdit = $_POST['dateDebutOTEdit'];
				$dateFinOTEdit = $_POST['dateFinOTEdit'];
				$numOTEdit = $_POST['numOTEdit'];
				$numDSOTEdit = $_POST['numDSOTEdit'];
				$rubriqueOTEdit = $_POST['rubriqueOTEdit'];
				$piloteOTEdit = $_POST['piloteOTEdit'];
				$superviseurOTEdit = $_POST['superviseurOTEdit'];
				$descriptionOTEdit = $_POST['descriptionOTEdit'];
				$butOTEdit = $_POST['butOTEdit'];
				$nomSuperviseurEdit = $_POST['nomSuperviseurEdit'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($id) && !empty($dateDebutOTEdit) && !empty($dateFinOTEdit) && !empty($numOTEdit) && !empty($numDSOTEdit) && !empty($rubriqueOTEdit) && !empty($piloteOTEdit) && !empty($superviseurOTEdit) && !empty($butOTEdit) && !empty($descriptionOTEdit) && !empty($nomSuperviseurEdit)){
					
						$stmt = OT::searchById($id);
							$Ot = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$stmt = User::searchById($result['idUser']);
							$user = array();
							while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								$user = array("idUser"=>$result1['idUser'],
									"login"=>$result1['login'],
								);
							}
							
								$Ot = array("idOT"=>$result['idOT'],
										"dateEntree"=>$result['dateEntree'],
										"dateDebut"=>$result['dateDebut'],
										"dateFin"=>$result['dateFin'],
										"description"=>$result['description'],
										"rubrique"=>$result['rubrique'],
										"numDS"=>$result['numDS'],
										"numOT"=>$result['numOT'],
										"nomSuperviseur"=>$result['nomSuperviseur'],
										"superviseur"=>$result['superviseur'],
										"pilotes"=>$result['pilotes'],
										"statut"=>$result['statut'],
										"commentaires"=>$result['commentaires'],
										"observation"=>$result['observation'],
										"pieceJointes"=>$result['pieceJointes'],
										"idUser"=>$result['idUser'],
										"login"=>$user['login'],
											);
							}
					
					if(!empty($Ot)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

							$user = $_SESSION['user'];
												  
							$addSuiviOT = OT::save(date('Y-m-d',date_timestamp_get($Ot['dateEntree'])),$dateDebutOTEdit,$dateFinOTEdit,$descriptionOTEdit,$rubriqueOTEdit,$numDSOTEdit,$numOTEdit,$superviseurOTEdit,$piloteOTEdit,$Ot['pieceJointes'],$butOTEdit,$nomSuperviseurEdit,$Ot['idUser'],$Ot['idOT']);
							  
								if ($addSuiviOT === true) {
									$message = "L'article a bien été enregistré";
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
					$message = 'Veuillez renseigner les champs obligatoires ....';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function miseJourOTChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
              $id = $_POST['id'];

            $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				
				
            if(!empty($Ot)){
				
                $content = '
					
					<form action="'.App::url('ajax.OT.miseJourOTChefLigneEdit') .'" id="form-miseJourOTChefLigneEdit">
						<input type="hidden" id="idOT" value="'.$Ot['idOT'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation Ccial</label>
									
									<textarea class="form-control" id="observationCcial" name="observationCcial" placeholder="Entrer les descriptions de l\'objection">'.$Ot['observation'].'</textarea>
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
					
						$( "#form-miseJourOTChefLigneEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idOT").val();
							var url = $(this).attr("action");
							var observationCcial = $("#observationCcial").val();
								
								if (id != " " && url != " " && observationCcial != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&observationCcial="+observationCcial,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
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
	
	public function miseJourOTAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
              $id = $_POST['id'];

            $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				
				
            if(!empty($Ot)){
				
                $content = '
					
					<form action="'.App::url('ajax.OT.miseJourOTAgenceEdit') .'" id="form-miseJourOTAgenceEdit">
						<input type="hidden" id="idOT" value="'.$Ot['idOT'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation Agence</label>
									
									<textarea class="form-control" id="commentairesAG" name="commentairesAG" placeholder="Entrer les commentaires des agences">'.$Ot['commentaires'].'</textarea>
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
					
						$( "#form-miseJourOTAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idOT").val();
							var url = $(this).attr("action");
							var commentairesAG = $("#commentairesAG").val();
								
								if (id != " " && url != " " && commentairesAG != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&commentairesAG="+commentairesAG,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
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
	
	public function miseJourOTChefLigneEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['observationCcial'])){
			
            $id = $_POST['id'];
            $observationCcial = $_POST['observationCcial'];
			
            if(!empty($_POST['id']) && !empty($_POST['observationCcial'])){

                $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($Ot)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addObjection = OT::miseJourCcial($observationCcial,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'OT','Modification',$observationCcial);
						
							if ($addObjection === true) {
								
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
	
	public function miseJourOTAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['commentairesAG'])){
			
            $id = $_POST['id'];
            $commentairesAG = $_POST['commentairesAG'];
			
            if(!empty($_POST['id']) && !empty($_POST['commentairesAG'])){

                $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($Ot)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addObjection = OT::miseJourAgence($commentairesAG,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'OT','Modification',$commentairesAG);
						
							if ($addObjection === true) {
								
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
	
	public function statutOT(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = OT::searchById($id);
				$ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($ot)){
					
						$addOT= OT::miseJourStatut($statut,$id);

							if ($addOT === true) {
								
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
	
	public function obsOTAgenceTest(){
        
		header('content-type: application/json');
        $result = [];
		
			$auth = App::getDBAuth();
			$session = Session::getInstance();
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $idOT = $_POST['id'];
				
				$stmt = OT::searchById($idOT);
				$ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
										"login"=>$result1['login'],
										);
						}
				
					$ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"statut"=>$result['statut'],
							"numOT"=>$result['numOT'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($ot)){
					
					$user = $_SESSION['user']; 
					
					$stmt1 = OTReponses::compareOT($idOT,$user['idUser']);
						$otReponse = array();
						while ($result1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)){
							
							$otReponse = array("idOTReponses"=>$result1['idOTReponses'],
									"dateEntree"=>$result1['dateEntree'],
									"idOT"=>$result1['idOT'],
									"idUser"=>$result1['idUser'],
									"qtiteDepart"=>$result1['qtiteDepart'],
									"qtiteArrive"=>$result1['qtiteArrive'],
									"piecesJointes"=>$result1['piecesJointes'],
										);
						}
						
						if(!empty($otReponse)){
							
							$content = '
					
					<form action="'.App::url('ajax.OT.miseJourOTRepEdit') .'" id="form-miseJourOTRepEdit">
						<input type="hidden" id="idOT" name="idOT" value="'.$ot['idOT'].'" />
						
						<div class="row">
							Num OP : '.$ot['numOT'].'
						</div>
						
						<div class="row">
							Description: '.$ot['description'].'
						</div>
							
						<div class="row">
							<div class="col-md-12">
								<label class="control-label">qtite Depart</label>
								<input type="text" class="form-control add-tooltip" id="qtiteDepart" name="qtiteDepart" value="'.$otReponse['qtiteDepart'].'" data-placeholder="qtite Depart" title="qtite Depart" style="width: 100%;" required>
							</div>
							
							<div class="col-md-12">
								<label class="control-label">qtite Arrivee</label>
								<input type="text" class="form-control add-tooltip" id="qtiteArrivee" name="qtiteArrivee" value="'.$otReponse['qtiteArrive'].'" data-placeholder="qtite Arrivee" title="qtite Arrivee" style="width: 100%;" required>
							</div>
							
							<div class="col-sm-12">
							
								<label for="form-field-8">Pieces Jointes</label>
								
								<input type="file" class="form-control" id="pieceJointeOTAg" name="pieceJointeOTAg" placeholder="piece jointes"/>
							
							</div>
						</div>
						
						<div class="connectRegisterOT row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
						<div class="hidden loaderRegisterOT">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourOTRepEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var $form = $(this);
							var formdata = (window.FormData) ? new FormData($form[0]) : null;
							var data = (formdata !== null) ? formdata : $form.serialize();
							
							var url = $(this).attr("action");
							
								if (url != "" && idOT != "" && qtiteDepart != "" && qtiteArrivee != "") {
									
									$.ajax({
										type: "post",
										url:  url,
										data: data,
										contentType: false,
										processData: false,
										datatype: "json",
										
										beforeSend: function () {
												$(".loaderRegisterOT").removeClass("hidden");
												$(".connectRegisterOT").addClass("hidden");
											},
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
										complete: function () {
												$(".connectRegisterOT").removeClass("hidden");
												$(".loaderRegisterOT").addClass("hidden");
												
											},
											
										error: function(jqXHR, textStatus, errorThrown){
											alert("erreur : "+errorThrown);
										}
									});
								
								}else{
									alert("Veuillez rensiegner tous les champs obligatoires");
								}
							
							});
					
					</script>
					
					
                ';
					$result = array("statuts" => 0, "content" => $content);	
					
						}else{
							
							$content = '
					
								<form action="'.App::url('ajax.OT.miseJourOTRep') .'" id="form-miseJourOTRep">
									<input type="hidden" id="idOT" value="'.$ot['idOT'].'" />
									
										<div class="row">
											<div class="col-sm-12">
												Num OP : '.$ot['numOT'].'
											</div>
										</div>
										
										<div class="row">
											<div class="col-sm-12">
												Description: '.$ot['description'].'
											</div>
										</div>
										
										<div class="row">
											<div class="col-sm-12">
												<label for="form-field-8">Qtite Depart</label>
												
												<input type="Text" class="form-control" id="qteDepart" name="nomSuperviseur" value="" placeholder="Entrer la quantite de depart"  />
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
					
									$( "#form-miseJourOTRep" ).on("submit", function(e) {
										e.preventDefault();
										
										var id = $("#idOT").val();
										var url = $(this).attr("action");
										var qteDepart = $("#qteDepart").val();
											
											if (id != " " && url != " " && qteDepart != " " ){
												
											$.ajax({
												type: "post",
												url: url,
												data: "id="+id+"&qteDepart="+qteDepart,
												datatype: "json",
												success: function (json) {
													if (json.statuts == 0){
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
							
						}
						
						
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
	
	public function miseJourOTRepEdit(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['idOT']) && isset($_POST['qtiteDepart']) && isset($_POST['qtiteArrivee'])){
				
				$idOT = $_POST['idOT'];
				$qtiteDepart = $_POST['qtiteDepart'];
				$qtiteArrivee = $_POST['qtiteArrivee'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($idOT) && !empty($qtiteDepart)  && !empty($qtiteArrivee) ){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
						
							$stmt = OT::searchById($idOT);
								$ot = array();
								while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
									
									$ot = array("idOT"=>$result['idOT'],
											"dateEntree"=>$result['dateEntree'],
											"dateDebut"=>$result['dateDebut'],
											"dateFin"=>$result['dateFin'],
											"description"=>$result['description'],
											"rubrique"=>$result['rubrique'],
											"numDS"=>$result['numDS'],
											"numOT"=>$result['numOT'],
											"superviseur"=>$result['superviseur'],
											"pilotes"=>$result['pilotes'],
											"nomSuperviseur"=>$result['nomSuperviseur'],
											"statut"=>$result['statut'],
											"commentaires"=>$result['commentaires'],
											"observation"=>$result['observation'],
												);
								}
				
					if(!empty($ot)){
							
							$stmt1 = OTReponses::compareOT($idOT,$user['idUser']);
								$otReponse = array();
								while ($result1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)){
									
									$otReponse = array("idOTReponses"=>$result1['idOTReponses'],
											"dateEntree"=>$result1['dateEntree'],
											"idOT"=>$result1['idOT'],
											"idUser"=>$result1['idUser'],
											"qtiteDepart"=>$result1['qtiteDepart'],
											"qtiteArrive"=>$result1['qtiteArrive'],
											"piecesJointes"=>$result1['piecesJointes'],
												);
								}
								
							if(!empty($otReponse)){
								
								if(!empty($otReponse["piecesJointes"])){
									// var_dump($otReponse["piecesJointes"]); impactPromo
									// var_dump('Test 1111');
									// die();
									if(unlink("DocOTReponses/".$otReponse["piecesJointes"])){
									
										move_uploaded_file($_FILES['pieceJointeOTAg']['tmp_name'], 'DocOTReponses/' . basename($_FILES['pieceJointeOTAg']['name']));
								
										$addReponseOT = OTReponses::save((int)$qtiteDepart,(int)$qtiteArrivee,$_FILES['pieceJointeOTAg']['name'],$ot["idOT"],$user['idUser'],date('Y-m-d',date_timestamp_get($otReponse['dateEntree'])),$otReponse['idOTReponses']);
											if ($addReponseOT === true) {
												$message = "L'enregistrement a ete bien effectue";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}
									
									}else{
										
										$message = "Erreur lors de l'enregistrement !!!!";
										$result = array("statuts" => 1,"mes" => $message);
										
									}
									
								}else{
									// var_dump('Test 2222');
									// die();
									// if(unlink("DocOTReponses/".$otReponse["piecesJointes"])){
									
									move_uploaded_file($_FILES['pieceJointeOTAg']['tmp_name'], 'DocOTReponses/' . basename($_FILES['pieceJointeOTAg']['name']));
							
									$addReponseOT = OTReponses::save((int)$qtiteDepart,(int)$qtiteArrivee,$_FILES['pieceJointeOTAg']['name'],$ot["idOT"],$user['idUser'],date('Y-m-d',date_timestamp_get($otReponse['dateEntree'])),$otReponse['idOTReponses']);
										
										if ($addReponseOT === true) {
											$message = "L'enregistrement a ete bien effectue";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
									
								}
							}

						}else{
							$message = ' Cette element n\'existe pas ';
							$result = array("statuts" => 1, "mes" => $message);
						}
						
				}else{
					
					$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
					$result = array("statuts" => 2, "mes" => $message);
					
				}
					
			}else{
				$message = 'Veuillez renseigner les champs obligatoires 1111';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
		}else{
			$message = 'Veuillez renseigner les champs obligatoires 2222';
			$result = array("statuts" => 1, "mes" => $message);
		}
			
        echo json_encode($result);
    }
	
	public function miseJourOTRep(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['id']) && isset($_POST['qteDepart'])){
				
				$idOT = $_POST['id'];
				$qteDepart = $_POST['qteDepart'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($idOT) &&!empty($qteDepart) ){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
						
							$stmt = OT::searchById($idOT);
								$ot = array();
								while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
									
									$ot = array("idOT"=>$result['idOT'],
											"dateEntree"=>$result['dateEntree'],
											"dateDebut"=>$result['dateDebut'],
											"dateFin"=>$result['dateFin'],
											"description"=>$result['description'],
											"rubrique"=>$result['rubrique'],
											"numDS"=>$result['numDS'],
											"numOT"=>$result['numOT'],
											"superviseur"=>$result['superviseur'],
											"pilotes"=>$result['pilotes'],
											"nomSuperviseur"=>$result['nomSuperviseur'],
											"statut"=>$result['statut'],
											"commentaires"=>$result['commentaires'],
											"observation"=>$result['observation'],
												);
								}
				
					if(!empty($ot)){
							
						$addOTRep = OTReponses::saveQtitDepart((int)$qteDepart,$ot["idOT"],$user['idUser'],$today);
							if ($addOTRep === true) {
								$message = "L'enregistrement a ete bien effectue";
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
					
					$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
					$result = array("statuts" => 2, "mes" => $message);
					
				}
					
			}else{
				$message = 'Veuillez renseigner les champs obligatoires 1111';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
		}else{
			$message = 'Veuillez renseigner les champs obligatoires 2222';
			$result = array("statuts" => 1, "mes" => $message);
		}
			
        echo json_encode($result);
    }
	
	
	public function obsOTAgence(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['idOT']) && isset($_POST['qtiteDepart']) && isset($_POST['qtiteArrivee'])){
				
				$idOT = $_POST['idOT'];
				$qtiteDepart = $_POST['qtiteDepart'];
				$qtiteArrivee = $_POST['qtiteArrivee'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($idOT) &&!empty($qtiteDepart) &&!empty($qtiteArrivee) ){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
						
							$stmt = OT::searchById($idOT);
								$ot = array();
								while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
									
									$ot = array("idOT"=>$result['idOT'],
											"dateEntree"=>$result['dateEntree'],
											"dateDebut"=>$result['dateDebut'],
											"dateFin"=>$result['dateFin'],
											"description"=>$result['description'],
											"rubrique"=>$result['rubrique'],
											"numDS"=>$result['numDS'],
											"numOT"=>$result['numOT'],
											"superviseur"=>$result['superviseur'],
											"pilotes"=>$result['pilotes'],
											"nomSuperviseur"=>$result['nomSuperviseur'],
											"statut"=>$result['statut'],
											"commentaires"=>$result['commentaires'],
											"observation"=>$result['observation'],
												);
								}
				
					if(!empty($ot)){
							
							$stmt1 = OTReponses::compareOT($idOT,$user['idUser']);
								$otReponse = array();
								while ($result1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)){
									
									$otReponse = array("idOTReponses"=>$result1['idOTReponses'],
											"dateEntree"=>$result1['dateEntree'],
											"idOT"=>$result1['idOT'],
											"idUser"=>$result1['idUser'],
											"piecesJointes"=>$result1['piecesJointes'],
												);
								}
								
							if(!empty($otReponse)){
								
								if(unlink("DocOTReponses/".$otReponse["piecesJointes"])){
									
									move_uploaded_file($_FILES['pieceJointeOTAg']['tmp_name'], 'DocOTReponses/' . basename($_FILES['pieceJointeOTAg']['name']));
							
									$addCampagne = OTReponses::save((int)$qtiteDepart,(int)$qtiteArrivee,$_FILES['pieceJointeOTAg']['name'],$ot["idOT"],$user['idUser'],date('Y-m-d',date_timestamp_get($otReponse['dateEntree'])),$otReponse['idOTReponses']);
										if ($addCampagne === true) {
											$message = "L'enregistrement a ete bien effectue";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
									
								}else{
									
									$message = "Erreur lors de l'enregistrement !!!!";
									$result = array("statuts" => 1,"mes" => $message);
									
								}
								
							}else{
								
								move_uploaded_file($_FILES['pieceJointeOTAg']['tmp_name'], 'DocOTReponses/' . basename($_FILES['pieceJointeOTAg']['name']));
							
								$addCampagne = OTReponses::save((int)$qtiteDepart,(int)$qtiteArrivee,$_FILES['pieceJointeOTAg']['name'],$ot["idOT"],$user['idUser'],$today);
									if ($addCampagne === true) {
										$message = "L'enregistrement a ete bien effectue";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
							}

						}else{
							$message = ' Cette element n\'existe pas ';
							$result = array("statuts" => 1, "mes" => $message);
						}
						
						}else{
							
							$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
							$result = array("statuts" => 2, "mes" => $message);
							
						}
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires ccc ';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }
	
	public function reponsesOTCcial(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = OT::searchById($id);
				$Ot = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$Ot = array("idOT"=>$result['idOT'],
							"dateEntree"=>$result['dateEntree'],
							"dateDebut"=>$result['dateDebut'],
							"dateFin"=>$result['dateFin'],
							"description"=>$result['description'],
							"rubrique"=>$result['rubrique'],
							"numDS"=>$result['numDS'],
							"numOT"=>$result['numOT'],
							"butOT"=>$result['butOT'],
							"nomSuperviseur"=>$result['nomSuperviseur'],
							"superviseur"=>$result['superviseur'],
							"pilotes"=>$result['pilotes'],
							"statut"=>$result['statut'],
							"commentaires"=>$result['commentaires'],
							"observation"=>$result['observation'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($Ot)){
				
				$stmtOts = OTReponses::allReponses($Ot['idOT']);
				$reponsesOts = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtOts, SQLSRV_FETCH_ASSOC)) {
					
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
						
							$pers =  array("idOTReponses"=>$result['idOTReponses'],
								"dateEntree"=>$result['dateEntree'],
								"idOT"=>$result['idOT'],
								"login"=>$user1['login'],
								"agence"=>$agence['designation'],
								"piecesJointes"=>$result['piecesJointes'],
							);
							
							$reponsesOts[] = $pers;
						
					}
					
					if (!empty($reponsesOts)){
						
						$listeReponses = ' ';
						
						for($i = 0; $i < sizeof($reponsesOts);$i++){
							
							$piece = "http://192.168.0.13:8088/IncidentsAG2/DocOTReponses/".$reponsesOts[$i]['piecesJointes'];
							
							$listeReponses .= '<div class="col-md-3 style="padding-right: 10px;">
								<a href="'.$piece.'" role="button" class=" green btn btn-primary btn-labeled" data-toggle="modal"> '.$reponsesOts[$i]['agence'].' </a>
							</div>'; 
							
						}
						
						$content = '
								<div class="row">
										'.$listeReponses.'
								</div>
							';


					}else{
						
						$content = '
									
								<span class="infobox-data-number"> Aucune Reponses pour le moment</span>	
								
							';
					}
					
				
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