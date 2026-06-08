<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\RelanceClt;
use Core\Database\Campagne;
use Core\Database\Logs;
use Core\Database\Representants;
use Core\Database\Representants1;
use Core\Database\Clients;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\CampagnesReponses;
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

class CampagneController extends AppController{

   public function index(){

		// pour la condition de page d'erreur
		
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
			
			$stmtCampagne = Campagne::all();
			$campagnes = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtCampagne, SQLSRV_FETCH_ASSOC)) {
				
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
					
					// $statut = explode(' ',$result['statut']);
					// var_dump(strcmp('En Cours', $statut[0]));
					// var_dump($statut[0]);
						 
					//if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
						if(strcmp('En cours  ',$result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$pers = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"agence"=>$agence['designation'],
							);
						
						$campagnes[] = $pers;
					 
					}
					
			}
			
			// var_dump($campagnes);
			 // die();
			
			$stmtArt = Articles::searchArticle();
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
				
				$articles[] = $result4['CODE_SAGE'];
				$articles[] = $result4['CODE'];
			}
			
			$stmtArticles1 = Articles::searchArticle();
			$articles1 = array();
			$pers1 = array();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles1, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("CODE"=>$result4['CODE'],
								"CODE_SAGE"=>$result4['CODE_SAGE'],
								"DESIGNATION"=>$result4['DESIGNATION']);
								
				$articles1[] = $pers1 ;				
			}
			
			$stmtArticles2 = Articles::searchFamille();
			$familles = array();
			$pers2 = array();
			
			while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array(
								"TYPE"=>$result5['FAMILLE'],
								"FAMILLE"=>$result5['FAMILLE']);
								
				$familles[] = $pers2 ;				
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

		/*$stmtClts = Clients::searchClient();
		$clts = array();
		while ($result4 = sqlsrv_fetch_array($stmtClts, SQLSRV_FETCH_ASSOC)) {
			
			$clts[] = $result4['CODE']."_".$result4['NOM']."_".$result4['FAM_STAT'];
		}	
		
		$stmtClients = Clients::searchClient();
		$clients = array();
		
		while ($result4 = sqlsrv_fetch_array($stmtClients, SQLSRV_FETCH_ASSOC)) {
			
			$nomTrans = explode(' ',$result4['NOM']);
			$nomBien = $nomTrans[0];
			
			$clients[] = $result4['NOM'];
		}	
		
		$stmtRepresents = Representants1::searchRepresant();
			$represents = array();
			while ($result4 = sqlsrv_fetch_array($stmtRepresents, SQLSRV_FETCH_ASSOC)) {
				
				$represents[] = $result4['REPNAM_0'];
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
				} */
			
			$this->render('campagne.index',compact('campagnes','articles1','articles','arts','agences','familles'));
				
		// }

    }
	
		public function archives(){
			
			$stmtVentes = RequeteVentes::SelectAll();
		
			if(strcmp('Non Connection',(string)$stmtVentes) == 0){
		
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
			$stmtCampagne = Campagne::all();
			$campagnesArchives = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtCampagne, SQLSRV_FETCH_ASSOC)) {
				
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
				
					
				if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule    ', $result['statut']) == 0 ){
				
					$pers = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"principe"=>$result['principe'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"agence"=>$agence['designation'],
							);
						
						$campagnesArchives[] = $pers;
				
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
						}*/

		
		$this->render('campagne.archives',compact('campagnesArchives','objectifAgences','montantVentesAll','montantVentes'));
				
			}
		
	}
	
	public function ajouterCampagne(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codeArtCamp']) && isset($_POST['categorie']) && isset($_POST['portee']) && isset($_POST['dateDebut']) && isset($_POST['dateFin']) && isset($_POST['principe'])
				&& isset($_POST['objectif']) && isset($_POST['butCampagne']) && isset($_POST['noteImportance']) && isset($_POST['sitesConcernes']) && isset($_POST['typeCam']) 
				&& isset($_POST['gagetsCamp'])){
				
				$codeArtCamp = $_POST['codeArtCamp'];
				$categorie = $_POST['categorie'];
				$portee = $_POST['portee'];
				$typeCam = $_POST['typeCam'];
				$dateDebut = $_POST['dateDebut'];
				$dateFin = $_POST['dateFin'];
				$principe = $_POST['principe'];
				$objectif = $_POST['objectif'];
				$butCampagne = $_POST['butCampagne'];
				$noteImportance = $_POST['noteImportance'];
				$sitesConcernes = $_POST['sitesConcernes'];
				$gagetsCamp = $_POST['gagetsCamp'];
				
				/*var_dump($codeArtCamp);
				var_dump($designationCamp);
				die();*/
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
			
				// enregistre les ruptures des articles 
				if(!empty($codeArtCamp) && !empty($categorie) && !empty($portee) && !empty($dateDebut) && !empty($dateFin) && !empty($principe) 
					&& !empty($objectif) && !empty($butCampagne) && !empty($noteImportance) && !empty($sitesConcernes) && !empty($typeCam) 
					&& !empty($gagetsCamp)){
					
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

							$user = $_SESSION['user'];
							$codePromo = 'Promo0001';
								
								// move_uploaded_file($_FILES['pieceCamp']['tmp_name'], 'DocsCampagne/' . basename($_FILES['pieceCamp']['name']));
								
								$addCampagne = Campagne::save($today,$codePromo,$categorie,$codeArtCamp,$principe,$sitesConcernes,$dateDebut,$dateFin,$objectif,$butCampagne,$portee,$noteImportance,$typeCam,$gagetsCamp,$user['idUser']);
									if ($addCampagne === true) {
										$message = "L'incident a bien été enregistré";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}	
							
							}else{
								
								$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
								$result = array("statuts" => 2, "mes" => $message);
								
							}
								
					}else{
						$message = 'Veuillez renseigner les champs obligatoires 111';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 222';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }
	
	public function detailsCampagne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"type"=>$result['type'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"login"=>$user['login'],
								);
				}
				
					$listeArticles = " ";
					
					$codeDetail = explode(',',$campagne['code_designation_famille']);
					
						for($y = 0; $y < sizeof($codeDetail);$y++){
													
							$detail = explode('_',$codeDetail[$y]);
								
								$listeArticles .= $detail[0]." / ".$detail[1]."</br>";
						}
						
						$listeAgences = " ";
				
						$codeAgence = explode(',',$campagne['agencesConcernes']);
						
							for($y = 0; $y < sizeof($codeAgence);$y++){
								
								$stmtAgence = Agence::searchById($codeAgence[$y]);
								$agence = array();
								while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
									$agence = array(
										"id" => $result['idAgence'],
										"designation" => $result['designation'],
										"objectif" => $result['objectif'],
										"nomMag" => $result['nomMag'],
									);
								}
									
									$listeAgences .= $agence['designation']."</br>";
							}	
							
					$listeGagetsCamp = " ";
					
					if($campagne['gagetsCamp'] === NULL){
						
						$listeGagetsCamp = "Aucun";
						
					}else{
						
						$gagets = explode(',',$campagne['gagetsCamp']);
						
						for($y = 0; $y < sizeof($gagets);$y++){
								
								$listeGagetsCamp .= $gagets[$y]."</br>";
						}
						
					}
					
					
						
            if(!empty($campagne)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($campagne['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $listeArticles .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> principe </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['principe'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Type </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['type'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> portee </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['portee'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> But Campagne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['but'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Debut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .  date('d-m-Y',date_timestamp_get($campagne['dateDebut'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Fin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($campagne['dateFin'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> objectif </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['objectif'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Appreciation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['appreciation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Sites Concernes </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .$listeAgences.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Accessoires </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .$listeGagetsCamp.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Note Importante</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['noteImportante'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['login'] .  '</span>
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
	
	public function miseJourCampagneChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$user['login'],
								);
				}
				
				
            if(!empty($campagne)){
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourCampagneChefLigneEdit') .'" id="form-miseJourCampagneChefLigne">
						<input type="hidden" id="idRupture" value="'.$campagne['idCampagne'].'" />
							<div class="row">
								<div class="col-sm-12">
									
									<label for="form-field-8"> Observations </label>
									
									<textarea type="Text" class="form-control observationCamp" id="observationCamp" name="observationCamp" placeholder="Entrer les observation">'.$campagne['observation'].'</textarea>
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
					
						$( "#form-miseJourCampagneChefLigne" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var observationCamp = $("#observationCamp").val();
								
								if (id != " " && url != " " && observationCamp != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&observationCamp="+observationCamp,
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
	
	public function miseJourCampagneCcial(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"type"=>$result['type'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"login"=>$user['login'],
								);
				}
				
				
            if(!empty($campagne)){
				
				$listeArticles = " ";
				
				$codeDetail = explode(',',$campagne['code_designation_famille']);
				
					for($y = 0; $y < sizeof($codeDetail);$y++){
												
						$detail = explode('_',$codeDetail[$y]);
							
							$listeArticles .= $detail[0]." / ".$detail[1].";";
					}
				
				$listeAgences = " ";
				
				$codeAgence = explode(',',$campagne['agencesConcernes']);
				
					for($y = 0; $y < sizeof($codeAgence);$y++){
						
						$stmtAgence = Agence::searchById($codeAgence[$y]);
						$agence = array();
						while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result['idAgence'],
								"designation" => $result['designation'],
								"objectif" => $result['objectif'],
								"nomMag" => $result['nomMag'],
							);
						}
							
							$listeAgences .= $agence['designation']."/";
					}
					
				$listeGagetsCamp = " ";
					
					if($campagne['gagetsCamp'] === NULL){
						
						$listeGagetsCamp = "Aucun";
						
					}else{
						
						$gagets = explode(',',$campagne['gagetsCamp']);
						
						for($y = 0; $y < sizeof($gagets);$y++){
								
								$listeGagetsCamp .= $gagets[$y]."/";
						}
						
					}
				
				$listeCategorie = " ";

                if (strcmp($campagne['categorie'], 'Prix Barre          ') == 0) {
                    $listeCategorie .= " <option value='Prix Barre' selected> Prix Barre </option>";
                } else {
                    $listeCategorie .= " <option value='Prix Barre'> Prix Barre </option>";
                }
                if (strcmp($campagne['categorie'], 'Packs               ') == 0) {
                    $listeCategorie .= " <option value='Packs' selected> Packs </option>";
                } else {
                    $listeCategorie .= " <option value='Packs'> Packs </option>";
                }
                if (strcmp($campagne['categorie'], 'Offre Cadeaux       ') == 0) {
                    $listeCategorie .= " <option value='Offre Cadeaux' selected> Offre Cadeaux </option>";
                } else {
                    $listeCategorie .= " <option value='Offre Cadeaux'> Offre Cadeaux </option>";
                }
				
				$listePortee = " ";

                if (strcmp($campagne['portee'], 'B2R/B2C   ') == 0) {
                    $listePortee .= " <option value='B2R/B2C' selected> B2R/B2C </option>";
                } else {
                    $listePortee .= " <option value='B2R/B2C'> B2R/B2C </option>";
                }
                if (strcmp($campagne['portee'], 'B2R       ') == 0) {
                    $listePortee .= " <option value='B2R' selected> B2R </option>";
                } else {
                    $listePortee .= " <option value='B2R'> B2R </option>";
                }
                if (strcmp($campagne['portee'], 'B2C       ') == 0) {
                    $listePortee .= " <option value='B2C' selected> B2C </option>";
                } else {
                    $listePortee .= " <option value='B2C'> B2C </option>";
                }
                if (strcmp($campagne['portee'], 'Autres    ') == 0) {
                    $listePortee .= " <option value='Autres' selected> Autres </option>";
                } else {
                    $listePortee .= " <option value='Autres'> Autres </option>";
                }
				
				$listeType = " ";

                if (strcmp($campagne['type'], 'PROMOTION      ') == 0) {
                    $listeType .= " <option value='PROMOTION' selected> PROMOTION </option>";
                } else {
                    $listeType .= " <option value='PROMOTION'> PROMOTION</option>";
                }
                if (strcmp($campagne['type'], 'CAMPAGNE') == 0) {
                    $listeType .= " <option value='CAMPAGNE       ' selected> CAMPAGNE </option>";
                } else {
                    $listeType .= " <option value='CAMPAGNE'> CAMPAGNE </option>";
                }
				
				$sitesConcernes = " ";

                if (strcmp($campagne['agencesConcernes'], 'Toutes les agences  ') == 0) {
                    $sitesConcernes .= " <option value='Toutes les agences' selected> Toutes les agences </option>";
                } else {
                    $sitesConcernes .= " <option value='Toutes les agences'> Toutes les agences </option>";
                }
                if (strcmp($campagne['agencesConcernes'], 'Littoral            ') == 0) {
                    $sitesConcernes .= " <option value='Littoral' selected> Littoral </option>";
                } else {
                    $sitesConcernes .= " <option value='Littoral'> Littoral </option>";
                }
                if (strcmp($campagne['agencesConcernes'], 'Centre              ') == 0) {
                    $sitesConcernes .= " <option value='Centre' selected> Centre </option>";
                } else {
                    $sitesConcernes .= " <option value='Centre'> Centre </option>";
                }
                if (strcmp($campagne['agencesConcernes'], 'Ouest               ') == 0) {
                    $sitesConcernes .= " <option value='Ouest' selected> Ouest </option>";
                } else {
                    $sitesConcernes .= " <option value='Ouest'> Ouest </option>";
                }
				if (strcmp($campagne['agencesConcernes'], 'Est/Nord            ') == 0) {
                    $sitesConcernes .= " <option value='Est/Nord' selected> Est/Nord </option>";
                } else {
                    $sitesConcernes .= " <option value='Est/Nord'> Est/Nord </option>";
                }
				if (strcmp($campagne['agencesConcernes'], 'Agence B2C          ') == 0) {
                    $sitesConcernes .= " <option value='Agence B2C' selected> Agence B2C </option>";
                } else {
                    $sitesConcernes .= " <option value='Agence B2C'> Agence B2C </option>";
                }
				if (strcmp($campagne['agencesConcernes'], 'Agence B2R          ') == 0) {
                    $sitesConcernes .= " <option value='Agence B2R' selected> Agence B2R </option>";
                } else {
                    $sitesConcernes .= " <option value='Agence B2R'> Agence B2R </option>";
                }
				
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourCampagneCcialEdit') .'" id="form-miseJourCampagneCcialEdit">
						<input type="hidden" id="idCampagne" value="'.$campagne['idCampagne'].'" />
						
							<div class="row">
							
							<div class="col-sm-12">
								<label for="form-field-8">Articles</label>
								
								<textarea class="form-control" id="articleCampEdit" name="articleCampEdit" readonly>
									'.$listeArticles.'
								</textarea>
								
								<label for="form-field-8">Categorie</label>
								
								<select type="text" class="form-control" id="categorieEdit" name="categorie">
									'.$listeCategorie.'
								</select>
								
								<label for="form-field-8">Portee</label>
								
								<select type="text" class="form-control" id="porteeEdit" name="porteeEdit">
									'.$listePortee.'
								</select>
								
								<label for="form-field-8">Date de Debut</label>
								
								<input type="date" class="form-control" id="dateDebutEdit" name="dateDebutEdit" value="'. date('Y-m-d',date_timestamp_get($campagne['dateDebut'])) .'" placeholder="Entrer la date de debut"  />
								
								<label for="form-field-8">Date de Fin</label>
								
								<input type="date" class="form-control" id="dateFinEdit" name="dateFinEdit" value="'. date('Y-m-d',date_timestamp_get($campagne['dateFin'])) .'" placeholder="Entrer la date de fin"  />
								
							</div>
							
							<div class="col-sm-12">
							
								<label for="form-field-8">principe</label>
								
								<textarea class="form-control" id="principeEdit" name="principe" placeholder="Description">'.$campagne['principe'].'</textarea>
							
								<label for="form-field-8">Objectif</label>
								
								<input type="Text" class="form-control" id="objectifEdit" name="objectif"  value="'.$campagne['objectif'].'" placeholder="Entrer l\'objectif"  />
								
								<label for="form-field-8">Type</label>
								
								<select type="text" class="form-control" id="typeEdit" name="typeEdit">
									'.$listeType.'
								</select>
								
								<label for="form-field-8">But de la campagne</label>
								
								<textarea class="form-control" id="butCampagneEdit" name="butCampagne" placeholder="Description">'.$campagne['but'].'</textarea>
								
								<label for="form-field-8">Sites Concernes</label>
								
								<textarea class="form-control" id="articleCampEdit" name="articleCampEdit" readonly>
									'.$listeAgences.'
								</textarea>
								
								<label for="form-field-8">Accessoires</label>
								
								<textarea class="form-control" id="articleCampEdit" name="articleCampEdit" readonly>
									'.$listeGagetsCamp.'
								</textarea>
								
								<label for="form-field-8">Note Importante</label>
								
								<textarea class="form-control" id="noteImportanceEdit" name="noteImportance" placeholder="Note Importante">'.$campagne['noteImportante'].'</textarea>
								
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
					
						$( "#form-miseJourCampagneCcialEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idCampagne").val();
							var categorieEdit = $("#categorieEdit").val();
							var porteeEdit = $("#porteeEdit").val();
							var dateDebutEdit = $("#dateDebutEdit").val();
							var dateFinEdit = $("#dateFinEdit").val();
							var principeEdit = $("#principeEdit").val();
							var objectifEdit = $("#objectifEdit").val();
							var butCampagneEdit = $("#butCampagneEdit").val();
							var noteImportanceEdit = $("#noteImportanceEdit").val();
							var sitesConcernesEdit = $("#sitesConcernesEdit").val();
							var typeEdit = $("#typeEdit").val();
						
						var url = $(this).attr("action");
						
							if (url != "" && categorieEdit != "" && porteeEdit != "" && dateDebutEdit != "" && dateFinEdit != "" && principeEdit != "" && objectifEdit != "" && butCampagneEdit != "" && noteImportanceEdit != "" && sitesConcernesEdit != ""  && id != "" && typeEdit != "") {
								
								$.ajax({
									type: "post",
									url:  url,
									data: "id="+id+"&categorieEdit="+categorieEdit+"&porteeEdit="+porteeEdit+"&dateDebutEdit="+dateDebutEdit+"&dateFinEdit="+dateFinEdit+"&principeEdit="+principeEdit+"&objectifEdit="+objectifEdit+"&butCampagneEdit="+butCampagneEdit+"&noteImportanceEdit="+noteImportanceEdit+"&sitesConcernesEdit="+sitesConcernesEdit+"&typeEdit="+typeEdit,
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
	
	public function miseJourCampagneCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['categorieEdit']) && isset($_POST['porteeEdit']) && isset($_POST['dateDebutEdit']) && isset($_POST['dateFinEdit']) && isset($_POST['principeEdit']) && isset($_POST['objectifEdit']) && isset($_POST['butCampagneEdit']) && isset($_POST['noteImportanceEdit']) && isset($_POST['sitesConcernesEdit']) && isset($_POST['typeEdit'])){
			
				$id = $_POST['id'];
				$categorie = $_POST['categorieEdit'];
				$portee = $_POST['porteeEdit'];
				$dateDebut = $_POST['dateDebutEdit'];
				$dateFin = $_POST['dateFinEdit'];
				$principe = $_POST['principeEdit'];
				$objectif = $_POST['objectifEdit'];
				$butCampagne = $_POST['butCampagneEdit'];
				$noteImportance = $_POST['noteImportanceEdit'];
				$sitesConcernes = $_POST['sitesConcernesEdit'];
				$typeEdit = $_POST['typeEdit'];
				
			
            if(!empty($typeEdit) && !empty($id) && !empty($categorie) && !empty($portee) && !empty($dateDebut) && !empty($dateFin) && !empty($principe) && !empty($objectif) && !empty($butCampagne) && !empty($noteImportance) && !empty($sitesConcernes)){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"type"=>$result['type'],
								"codePromo"=>$result['codePromo'],
								"user"=>$result['idUser'],
								);
				//}
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($campagne)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addCampagne = Campagne::save(date('Y-m-d',date_timestamp_get($campagne['dateEntree'])),$campagne['codePromo'] ,$categorie,$campagne['code_designation_famille'],$principe,$campagne['agencesConcernes'],$dateDebut,$dateFin,$objectif,$butCampagne,$portee,$noteImportance,$typeEdit,$campagne['gagetsCamp'],$campagne['user'],$id);
						
							if ($addCampagne === true) {
								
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
	
	public function miseJourCampagneChefLigneEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['observationCamp'])){
			
            $id = $_POST['id'];
            $observationCamp = $_POST['observationCamp'];
			
            if(!empty($_POST['id']) && !empty($_POST['observationCamp'])){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"user"=>$result['idUser'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($campagne)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addCampagne = Campagne::miseJourChef($observationCamp,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'Campagne','Modification',$observationCamp);
						
							if ($addCampagne === true) {
								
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
	
	public function obsCampagneAgence(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['problemeRencontrer']) && isset($_POST['obsCampAgence'])){
				
				$problemeRencontrer = $_POST['problemeRencontrer'];
				$obsCampAgence = $_POST['obsCampAgence'];
				$idCampagne = $_POST['idCampagne'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($problemeRencontrer) && !empty($obsCampAgence) && !empty($idCampagne)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
						
							$stmt = Campagne::searchById($idCampagne);
							$campagne = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$stmt = User::searchById($result['idUser']);
							$user = array();
							while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								$user = array("idUser"=>$result1['idUser'],
									"login"=>$result1['login'],
								);
							}
							
								$campagne = array("idCampagne"=>$result['idCampagne'],
											"dateEntree"=>$result['dateEntree'],
											"code_designation_famille"=>$result['code_designation_famille'],
											"principe"=>$result['principe'],
											"categorie"=>$result['categorie'],
											"portee"=>$result['portee'],
											"but"=>$result['but'],
											"dateDebut"=>$result['dateDebut'],
											"dateFin"=>$result['dateFin'],
											"objectif"=>$result['objectif'],
											"agencesConcernes"=>$result['agencesConcernes'],
											"noteImportante"=>$result['noteImportante'],
											"observation"=>$result['observation'],
											"statut"=>$result['statut'],
											"login"=>$user['login'],
											);
							}
				
					if(!empty($campagne)){
						
							$addCampagne = CampagnesReponses::save($problemeRencontrer,$obsCampAgence,$campagne["idCampagne"],$user['idUser'],$today);
								if ($addCampagne === true) {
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
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 1111 ';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }
	
	
	public function statutCampagne1(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"login"=>$user['login'],
								);
				}
				
				// var_dump($campagne['statut']);
				// var_dump($campagne['appreciation']);
				// die();
				$piece = "Aucun";
				
				if (!empty($campagne['impactPromo'])) {
                    $piece = "http://192.168.0.13:8088/IncidentsAG2/impactPromo/".$campagne['impactPromo'];
                } 
				
				$listeStatut = " ";
                if (strcmp($campagne['statut'], 'En cours  ') == 0) {
                    $listeStatut .= " <option value='En cours' selected> En cours </option>";
                } else {
                    $listeStatut .= " <option value='En cours'> En cours</option>";
                }
                if (strcmp($campagne['statut'], 'Termine   ') == 0) {
                    $listeStatut .= " <option value='Termine' selected> Termine </option>";
                } else {
                    $listeStatut .= " <option value='Termine'> Termine </option>";
                } 
				if (strcmp($campagne['statut'], 'Annule    ') == 0) {
                    $listeStatut .= " <option value='Annule' selected> Annule </option>";
                } else {
                    $listeStatut .= " <option value='Annule'> Annule </option>";
                }
				if ($campagne['statut'] === NULL) {
                    $listeStatut .= " <option value='' selected> Choisir le statut </option>";
                }
				
				$listeAppreciation = " ";

                if (strcmp($campagne['appreciation'], 'Mediocre       ') == 0) {
                    $listeAppreciation .= " <option value='Mediocre' selected> Mediocre </option>";
                } else {
                    $listeAppreciation .= " <option value='Mediocre'> Mediocre</option>";
                }
                if (strcmp($campagne['appreciation'], 'Passable       ') == 0) {
                    $listeAppreciation .= " <option value='Passable' selected> Passable </option>";
                } else {
                    $listeAppreciation .= " <option value='Passable'> Passable </option>";
                }
				if (strcmp($campagne['appreciation'], 'Bien           ') == 0) {
                    $listeAppreciation .= " <option value='Bien ' selected> Bien </option>";
                } else {
                    $listeAppreciation .= " <option value='Bien'> Bien </option>";
                }
				if (strcmp($campagne['appreciation'], 'Assez Bien     ') == 0) {
                    $listeAppreciation .= " <option value='Assez Bien' selected> Assez Bien </option>";
                } else {
                    $listeAppreciation .= " <option value='Assez Bien'> Assez Bien </option>";
                }
				if (strcmp($campagne['appreciation'], 'Tres Bien      ') == 0) {
                    $listeAppreciation .= " <option value='Tres Bien' selected> Tres Bien </option>";
                } else {
                    $listeAppreciation .= " <option value='Tres Bien'> Tres Bien </option>";
                }
				if (strcmp($campagne['appreciation'], 'Excellent      ') == 0) {
                    $listeAppreciation .= " <option value='Excellent' selected> Excellent </option>";
                } else {
                    $listeAppreciation .= " <option value='Excellent'> Excellent </option>";
                }
				if ($campagne['appreciation'] === NULL) {
                    $listeAppreciation .= " <option value='' selected> Choisir l\'appreciation </option>";
                }
				
				
            if(!empty($campagne)){
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourStatutEdit') .'" id="form-miseJourStatutEdit" enctype="multipart/form-data">
						
						<div class="row">
							
								<div class="col-md-12">
									<label for="form-field-8">Statut</label>
									<input type="hidden" id="idCampagne" name="idCampagne" value="'.$campagne['idCampagne'].'" />
									<select type="text" class="form-control" id="editStatut" name="editStatut" required>
										'.$listeStatut.'
									</select>
								</div>	
								<div class="col-md-12">
									<label for="form-field-8">Apprecition</label>
									
									<select type="text" class="form-control" id="editApprecition" name="editApprecition" required>
										'.$listeAppreciation.'
									</select>
								</div>
								<div class="col-md-12">
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="ObservationEdit" name="ObservationEdit" placeholder="Observation" required>'.$campagne['observation'].'</textarea>
								</div>
								<div class="col-md-12">
									<label for="form-field-8">Impact Promo</label>
									<a href="'.$piece.'" download="'.$campagne['impactPromo'].'" target="_blank"> Pieces jointes </a>
									<input type="file" class="form-control" id="impactPromo" name="impactPromo" placeholder="Selectionner le fichier" value="'.$campagne['impactPromo'].'"  />
								</div>
							<div class="row">
								<div class="col-md-4">

								</div>
								<div class="col-md-4 right" >
									<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
								</div>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourStatutEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var url = $(this).attr("action");
							var $form = $(this);
							var formdata = (window.FormData) ? new FormData($form[0]) : null;
							var data = (formdata !== null) ? formdata : $form.serialize();
						
								if (url != ""){
									
								$.ajax({
									type: "post",
									url:  url,
									data: data,
									contentType: false,
									processData: false,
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
	
	public function miseJourStatutEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			// var_dump($_POST);
			// die();
			
			if(isset($_POST['idCampagne']) && isset($_POST['editStatut']) && isset($_POST['editApprecition']) && isset($_POST['ObservationEdit']) && isset($_FILES['impactPromo'])){
				
            $id = $_POST['idCampagne'];
            $statut = $_POST['editStatut'];
            $apprecition = $_POST['editApprecition'];
            $ObservationEdit = $_POST['ObservationEdit'];
            $ImpactPromo = $_FILES['impactPromo'];
			
            if(!empty($_POST['idCampagne']) && !empty($_POST['editStatut']) && !empty($_POST['editApprecition'])&& !empty($_POST['ObservationEdit'])){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"principe"=>$result['principe'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"login"=>$user['login'],
								);
				}
				
					// var_dump($_FILES['impactPromo']['name']);
					// die();
					
				if(!empty($campagne)){
						
						if($campagne['impactPromo'] !== NULL){
							
							if(unlink("impactPromo/".$campagne["impactPromo"])){
								
								move_uploaded_file($_FILES['impactPromo']['tmp_name'], 'impactPromo/' . basename($_FILES['impactPromo']['name']));
								
									$addCampagne = Campagne::miseJourStatut($statut,$apprecition,$ObservationEdit,$_FILES['impactPromo']['name'],$id);

										if ($addCampagne === true) {
											
											$message = "La mise jour a bien ete enregistre ";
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
							
							move_uploaded_file($_FILES['impactPromo']['tmp_name'], 'impactPromo/' . basename($_FILES['impactPromo']['name']));
								
								$addCampagne = Campagne::miseJourStatut($statut,$apprecition,$ObservationEdit,$_FILES['impactPromo']['name'],$id);

									if ($addCampagne === true) {
										
										$message = "La mise jour a bien ete enregistre ";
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
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer 222';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function miseJourPV(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"pvValidation"=>$result['pvValidation'],
								"login"=>$user['login'],
								);
				}
				
				// var_dump($campagne['statut']);
				// var_dump($campagne['appreciation']);
				// die();
				$piece = "Aucun";
				
				if (!empty($campagne['pvValidation'])) {
                    $piece = "http://192.168.0.13:8088/IncidentsAG2/DocsCampagne/".$campagne['pvValidation'];
                } 
				
				
            if(!empty($campagne)){
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourPVEdit') .'" id="form-miseJourPVEdit" enctype="multipart/form-data">
						
						<div class="row">
								<div class="col-md-12">
									<label for="form-field-8">PV Validation</label>
									<input type="hidden" id="idCampagne" name="idCampagne" value="'.$campagne['idCampagne'].'" />
									<a href="'.$piece.'" download="'.$campagne['pvValidation'].'" target="_blank"> PV Validation </a>
									<input type="file" class="form-control" id="pvValidationEdit" name="pvValidationEdit" placeholder="Selectionner le fichier"/>
								</div>
							<div class="row">
								<div class="col-md-4">

								</div>
								<div class="col-md-4 right" >
									<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
								</div>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourPVEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var url = $(this).attr("action");
							var $form = $(this);
							var formdata = (window.FormData) ? new FormData($form[0]) : null;
							var data = (formdata !== null) ? formdata : $form.serialize();
						
								if (url != ""){
									
								$.ajax({
									type: "post",
									url:  url,
									data: data,
									contentType: false,
									processData: false,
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
	
	
	public function miseJourPVEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			// var_dump($_POST);
			// die();
			
			if(isset($_POST['idCampagne']) && isset($_FILES['pvValidationEdit'])){
				
            $id = $_POST['idCampagne'];
            $pvValidationEdit = $_FILES['pvValidationEdit'];
			
            if(!empty($_POST['idCampagne'])){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"principe"=>$result['principe'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"pvValidation"=>$result['pvValidation'],
								"login"=>$user['login'],
								);
				}
				
					// var_dump($_FILES['impactPromo']['name']);
					// die();
					
				if(!empty($campagne)){
						
						if($campagne['pvValidation'] !== NULL){
							
							if(unlink("DocsCampagne/".$campagne["pvValidation"])){
								
								move_uploaded_file($_FILES['pvValidationEdit']['tmp_name'], 'DocsCampagne/' . basename($_FILES['pvValidationEdit']['name']));
								
									$addCampagne = Campagne::miseJourPVValidation($_FILES['pvValidationEdit']['name'],$id);

										if ($addCampagne === true) {
											
											$message = "La mise jour a bien ete enregistre ";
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
							
							move_uploaded_file($_FILES['pvValidationEdit']['tmp_name'], 'DocsCampagne/' . basename($_FILES['pvValidationEdit']['name']));
								
									$addCampagne = Campagne::miseJourPVValidation($_FILES['pvValidationEdit']['name'],$id);

									if ($addCampagne === true) {
										
										$message = "La mise jour a bien ete enregistre ";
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
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer 222';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function allReponses(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"type"=>$result['type'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"login"=>$user['login'],
								);
				}
				
					$listeArticles = " Aucun";
					
					$stmtReponsesCampagne = CampagnesReponses::allReponses($id);
					$reponsesCampagnes = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtReponsesCampagne, SQLSRV_FETCH_ASSOC)) {
						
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
						
							$pers = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"ProblemeRencontrer"=>$result['ProblemeRencontrer'],
								"Observation"=>$result['Observation'],
								"idCampagne"=>$result['idCampagne'],
								"idUser"=>$result['idUser'],
								"agence"=>$agence['designation'],
								);
								
								
							$listeArticles = '
								
								<div class="profile-info-row">
									<div class="profile-info-name"> ' . $agence['designation'] .  ' </div>

									<div class="profile-info-value">
										<span class="editable" id="username">' . $result['ProblemeRencontrer'] .  '</span>
										
										<span class="editable" id="username">' . $result['Observation'] .  '</span>
									</div>
								</div>
							
							';
							
						}
					
					
					
						
            if(!empty($campagne)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						
						'.$listeArticles.'
						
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
	
	
}

?>