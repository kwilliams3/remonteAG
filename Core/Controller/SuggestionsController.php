<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\IncidentLogistique;
use Core\Database\Suggestions;
use Core\Database\Rupture;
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
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class SuggestionsController extends AppController{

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

		$stmtSuggestions = Suggestions::all();
		$suggestions = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtSuggestions, SQLSRV_FETCH_ASSOC)) {
			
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
				
			$privileges = 'Agence,Ld Alimentaire';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
					$pers =  array("idSuggestions"=>$result['idSuggestions'],
								"description"=>$result['description'],
								"typeSuggestion"=>$result['typeSuggestion'],
								"justificatifs"=>$result['justificatifs'],
								"proposition"=>$result['proposition'],
								"idUser"=>$result['idUser'],
								"idAgence"=>$result['idAgence'],
								"dateEntree"=>$result['dateEntree'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
							
						$suggestions[] = $pers;
				
					}
					
				}else{
					
					$pers =  array("idSuggestions"=>$result['idSuggestions'],
								"description"=>$result['description'],
								"typeSuggestion"=>$result['typeSuggestion'],
								"justificatifs"=>$result['justificatifs'],
								"proposition"=>$result['proposition'],
								"idUser"=>$result['idUser'],
								"idAgence"=>$result['idAgence'],
								"dateEntree"=>$result['dateEntree'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
							
						$suggestions[] = $pers;
					
				}
			}
			
		$this->render('suggestions.index',compact('suggestions'));
	
	

}
	
	public function archives(){
		
		$stmtIncidentMoyens = IncidentMoyens::all();
        $incidentsMoyens = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtIncidentMoyens, SQLSRV_FETCH_ASSOC)) {
			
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
				
					$pers =  array("idIncidentMoyens"=>$result['idIncidentMoyens'],
								"probleme"=>$result['probleme'],
								"actions"=>$result['actions'],
								"delai"=>$result['delai'],
								"observation"=>$result['observation'],
								"observationPlus"=>$result['observationPlus'],
								"dateEntree"=>$result['dateEntree'],
								"statut"=>$result['statut'],
								"TypeIncidents"=>$result['TypeIncidents'],
								"login"=>$agence['designation'],
								"user"=>$user1['login'],
							);
							
						$incidentsMoyens[] = $pers;
			
					}
				}
		
		$this->render('IncidentMoyens.archives',compact('incidentsMoyens'));
		
	}
	
	public function detailSuggestions(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

                $stmt = Suggestions::searchById($id);
				$suggestion = array();
				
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
					
					$suggestion = array("idSuggestions"=>$result['idSuggestions'],
								"description"=>$result['description'],
								"typeSuggestion"=>$result['typeSuggestion'],
								"justificatifs"=>$result['justificatifs'],
								"proposition"=>$result['proposition'],
								"idUser"=>$result['idUser'],
								"idAgence"=>$result['idAgence'],
								"dateEntree"=>$result['dateEntree'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
				}
				
            if(!empty($suggestion)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($suggestion['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $suggestion['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> User </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $suggestion['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Suggestions</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $suggestion['description'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Justificatifs </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $suggestion['justificatifs'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Propositions de solutions </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $suggestion['proposition'] .  '</span>
							</div>
						</div>
					</div>
                
                ';
                $result = array("statuts" => 0, "content" => $content);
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
	
	public function miseJourSuggestion(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
				$id = $_POST['id'];
			
				$stmt = Suggestions::searchById($id);
				$suggestion = array();
				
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
					
					$suggestion = array("idSuggestions"=>$result['idSuggestions'],
								"description"=>$result['description'],
								"typeSuggestion"=>$result['typeSuggestion'],
								"justificatifs"=>$result['justificatifs'],
								"proposition"=>$result['proposition'],
								"idUser"=>$result['idUser'],
								"idAgence"=>$result['idAgence'],
								"dateEntree"=>$result['dateEntree'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
				}
				
				
				if(!empty($suggestion)){
						
						$content = '
					
					<form action="'. App::url("ajax.suggestions.miseJourSuggestionEdit").'" id="form-miseJourSuggestionEdit">
						<input type="hidden" id="idSuggestion" value="'.$suggestion['idSuggestions'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8"> Description Suggestions </label>

									<textarea class="form-control descriptionSugEdit" id="descriptionSugEdit" name="descriptionSugEdit"  placeholder="Description">'.$suggestion['description'].'</textarea>
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8"> justificatifs </label>

									<textarea class="form-control justificatifsSugEdit" id="justificatifsSugEdit" name="justificatifsSugEdit"  placeholder="Description">'.$suggestion['justificatifs'].'</textarea>
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8"> Proposition </label>

									<textarea class="form-control propositionSugEdit" id="propositionSugEdit" name="propositionSugEdit"  placeholder="Description">'.$suggestion['proposition'].'</textarea>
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
					
						$( "#form-miseJourSuggestionEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idSuggestion").val();
							var url = $(this).attr("action");
							var descriptionSugEdit = $("#descriptionSugEdit").val();
							var justificatifsSugEdit = $("#justificatifsSugEdit").val();
							var propositionSugEdit = $("#propositionSugEdit").val();
								
								if (id != " " && url != " " && justificatifsSugEdit != " " && descriptionSugEdit != " " && propositionSugEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&propositionSugEdit="+propositionSugEdit+"&justificatifsSugEdit="+justificatifsSugEdit+"&descriptionSugEdit="+descriptionSugEdit,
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
	
	public function miseJourSuggestionEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['justificatifsSugEdit']) && isset($_POST['descriptionSugEdit']) && isset($_POST['propositionSugEdit'])){
			
			$id = $_POST['id'];
            $justificatifsSugEdit = $_POST['justificatifsSugEdit'];
            $descriptionSugEdit = $_POST['descriptionSugEdit'];
            $propositionSugEdit = $_POST['propositionSugEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['justificatifsSugEdit']) && !empty($_POST['descriptionSugEdit']) && !empty($_POST['propositionSugEdit'])){
				
				$id = $_POST['id'];
			
				$stmt = Suggestions::searchById($id);
				$suggestion = array();
				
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
					
					$suggestion = array("idSuggestions"=>$result['idSuggestions'],
								"description"=>$result['description'],
								"typeSuggestion"=>$result['typeSuggestion'],
								"justificatifs"=>$result['justificatifs'],
								"proposition"=>$result['proposition'],
								"idUser"=>$result['idUser'],
								"idAgence"=>$result['idAgence'],
								"dateEntree"=>$result['dateEntree'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($suggestion)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
							$user = $_SESSION['user'];
					
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");
							
							//  miseJour($observation,$id)
											
							$addSuggestion = Suggestions::save($today,$descriptionSugEdit,'Type',$justificatifsSugEdit,$propositionSugEdit,$user['idUser'],$user['agence'],$suggestion['idSuggestions']);
							
							IF ($addSuggestion === true) {
								$message = "La suggestion a ete bien mise a jour";
								$result = array("statuts" => 0,"mes" => $message);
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
	
	public function ajouterSuggestion(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['descriptionSug']) && isset($_POST['JustificatifSug']) && isset($_POST['propositionSug'])){
		
				$description = $_POST['descriptionSug'];
				$justificatifs = $_POST['JustificatifSug'];
				$proposition = $_POST['propositionSug'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// ENREGISTRE LES PROBLEME POUR LE BLOC PRODUITS EN DIFFICULTES
				
				if(!empty($description) && !empty($justificatifs) && !empty($proposition)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
						$user = $_SESSION['user'];
						
						// data: 'descriptionSug='+descriptionSug+'&JustificatifSug='+JustificatifSug+'&propositionSug='+propositionSug,
						
						//  							save($dateEntree,$description,$typeSuggestion,$justificatifs,$proposition,$idUser,$idAgence,$id = null)
						
						$addSuggestion = Suggestions::save($today,$description,'Type',$justificatifs,$proposition,$user['idUser'],$user['agence']);
							
							IF ($addSuggestion === true) {
								$message = "La suggestion a ete bien enregistre";
								$result = array("statuts" => 0,"mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
					}else{
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 2,"mes" => $message);
					}
					
				}else{
					$message = 'Une erreur est survenue, réessayer';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			

        echo json_encode($result);
    }
	
	
	public function statutIncidentMoyens(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = IncidentMoyens::searchById($id);
				$IncidentMoyen = array();
				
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
					
					$IncidentMoyen = array("idIncidentMoyens"=>$result['idIncidentMoyens'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"delai"=>$result['delai'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"observationSup"=>$result['observationSup'],
									"TypeIncidents"=>$result['TypeIncidents'],
									"statut"=>$result['statut'],
									"login"=>$user1['login'],
									"agence"=>$agence['designation'],
								);
				}
				
				if(!empty($IncidentMoyen)){
					
						$addAutreIncident = IncidentMoyens::miseJourStatut($statut,$id);

							if ($addAutreIncident === true) {
								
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
	
	public function miseJourIncControleur(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = IncidentLogistique::searchById($id);
				$IncidentLogist = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$IncidentLogist = array("idIncidentLogistique"=>$result['idIncidentLogistique'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observationControleur"=>$result['observationControleur'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"login"=>$user['login'],
								);
				}
				
				
				if(!empty($IncidentLogist)){
						
						$content = '
					
					<form action="'. App::url("ajax.autresIncidents.miseJourIncControleurEdit").'" id="form-miseJourIncControleurEdit">
						<input type="hidden" id="idIncidentLogist" value="'.$IncidentLogist['idIncidentLogistique'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation Controleur</label>

									<textarea class="form-control obsIncidentControleur" id="obsIncidentControleur" name="obsIncidentControleur"  placeholder="Description">'.$IncidentLogist['observationControleur'].'</textarea>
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
					
						$( "#form-miseJourIncControleurEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idIncidentLogist").val();
							var url = $(this).attr("action");
							var obsIncidentControleur = $("#obsIncidentControleur").val();
								
								if (id != " " && url != " " && obsIncidentControleur != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsIncidentControleur="+obsIncidentControleur,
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
	
	
	public function miseJourIncControleurEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsIncidentControleur'])){
				
            $id = $_POST['id'];
            $obsIncidentControleur = $_POST['obsIncidentControleur'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsIncidentControleur'])){
				
				$stmt = IncidentLogistique::searchById($id);
				$IncidentLogist = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$IncidentLogist = array("idIncidentLogistique"=>$result['idIncidentLogistique'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($IncidentLogist)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
				
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addAutreIncident = IncidentLogistique::miseJourControleur($obsIncidentControleur,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$obsIncidentControleur);
						
							if ($addAutreIncident === true) {
								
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
            $message = 'Une erreur est survenue, réessayer 1111111111';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
}

?>