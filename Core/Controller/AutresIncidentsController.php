<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\IncidentLogistique;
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

class AutresIncidentsController extends AppController{

   public function index(){
	   
		//condition la page d'erreur
		/* $stmtVentes = RequeteVentes::SelectAll();
		
			if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				*/ 
				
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

				$stmtAutreIncident = AutreIncident::all();
				$AutreIncidents = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtAutreIncident, SQLSRV_FETCH_ASSOC)) {
					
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
							
							if(strcmp('En Cours       ', $result['statut']) == 0 || strcmp('               ', $result['statut']) == 0 || $result['statut'] == NULL ){ 
							
								$pers =  array("idAutreIncident"=>$result['idAutreIncident'],
											"probleme"=>$result['probleme'],
											"actions"=>$result['actions'],
											"service"=>$result['service'],
											"delai"=>$result['delai'],
											"numDS"=>$result['numDS'],
											"observation"=>$result['observation'],
											"dateEntree"=>$result['dateEntree'],
											"observationPlus"=>$result['observationPlus'],
											"observationSup"=>$result['observationSup'],
											"TypeIncidents"=>$result['TypeIncidents'],
											"statut"=>$result['statut'],
											"agence"=>$agence['designation'],
											"login"=>$user1['login'],
										);
										
									$AutreIncidents[] = $pers;
						
								}
							}
							
						}else{
							
							if(strcmp('En Cours       ', $result['statut']) == 0 || strcmp('               ', $result['statut']) == 0 || $result['statut'] == NULL ){ 
							
								$pers = array("idAutreIncident"=>$result['idAutreIncident'],
											"probleme"=>$result['probleme'],
											"actions"=>$result['actions'],
											"service"=>$result['service'],
											"delai"=>$result['delai'],
											"numDS"=>$result['numDS'],
											"observation"=>$result['observation'],
											"dateEntree"=>$result['dateEntree'],
											"observationPlus"=>$result['observationPlus'],
											"observationSup"=>$result['observationSup'],
											"TypeIncidents"=>$result['TypeIncidents'],
											"statut"=>$result['statut'],
											"agence"=>$agence['designation'],
											"login"=>$user1['login'],
								);
						
								$AutreIncidents[] = $pers;

							}
							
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

				$this->render('AutresIncidents.index',compact('AutreIncidents'));
			
			// }

    }
	
	public function archives(){
		
		$stmtAutreIncident = AutreIncident::all();
        $AutresIncidentsArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtAutreIncident, SQLSRV_FETCH_ASSOC)) {
			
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
				
					$pers =  array("idAutreIncident"=>$result['idAutreIncident'],
								"probleme"=>$result['probleme'],
								"actions"=>$result['actions'],
								"service"=>$result['service'],
								"delai"=>$result['delai'],
								"numDS"=>$result['numDS'],
								"observation"=>$result['observation'],
								"observationPlus"=>$result['observationPlus'],
								"dateEntree"=>$result['dateEntree'],
								"statut"=>$result['statut'],
								"TypeIncidents"=>$result['TypeIncidents'],
								"login"=>$agence['designation'],
							);
							
						$AutresIncidentsArchives[] = $pers;
			
					}
				}
		
		$this->render('AutresIncidents.archives',compact('AutresIncidentsArchives'));
		
	}
	
	public function detailAutresIncident(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

                $stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"observationSup"=>$result['observationSup'],
									"TypeIncidents"=>$result['TypeIncidents'],
									"statut"=>$result['statut'],
									"login"=>$user['login'],
								);
				}
				
            if(!empty($AutreIncident)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($AutreIncident['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $AutreIncident['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Probleme</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $AutreIncident['probleme'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Actions </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['actions'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Type Incidents </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['TypeIncidents'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Service </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['service'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero DS </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['numDS'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Delai </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($AutreIncident['delai'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Technicien </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['observationPlus'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Superviseur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $AutreIncident['observationSup'] .  '</span>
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
	
	public function miseJourAutresIncident(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"TypeIncidents"=>$result['TypeIncidents'],
									"login"=>$user['login'],
								);
				}
				
				
				if(!empty($AutreIncident)){
						
						$content = '
					
					<form action="'. App::url("ajax.autresIncidents.miseJourAutresIncidentEdit").'" id="form-miseJourAutresIncident">
						<input type="hidden" id="idAutresIncident" value="'.$AutreIncident['idAutreIncident'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsAutresIncident" id="obsAutresIncident" name="obsAutresIncident"  placeholder="Description">'.$AutreIncident['observationPlus'].'</textarea>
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
					
						$( "#form-miseJourAutresIncident" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAutresIncident").val();
							var url = $(this).attr("action");
							var obsAutresIncident = $("#obsAutresIncident").val();
								
								if (id != " " && url != " " && obsAutresIncident != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsAutresIncident="+obsAutresIncident,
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
	
	public function miseJourAutresIncidentSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
				
				if(!empty($AutreIncident)){
						
						$content = '
					
					<form action="'. App::url("ajax.autresIncidents.miseJourAutresIncidentEditSup").'" id="form-miseJourAutresIncidentSup">
						<input type="hidden" id="idAutresIncident" value="'.$AutreIncident['idAutreIncident'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsAutresIncidentSup" id="obsAutresIncidentSup" name="obsAutresIncidentSup"  placeholder="Description">'.$AutreIncident['observationSup'].'</textarea>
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
					
						$( "#form-miseJourAutresIncidentSup" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAutresIncident").val();
							var url = $(this).attr("action");
							var obsAutresIncidentSup = $("#obsAutresIncidentSup").val();
								
								if (id != " " && url != " " && obsAutresIncidentSup != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsAutresIncidentSup="+obsAutresIncidentSup,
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
	
	public function miseJourIncidentsAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"observationSup"=>$result['observationSup'],
									"TypeIncidents"=>$result['TypeIncidents'],
									"login"=>$user['login'],
								);
				}
				
				
				$listeService = " ";

                if (strcmp($AutreIncident['service'], 'MOYENS GENERAUX') == 0) {
                    $listeService .= " <option value='MOYENS GENERAUX' selected> MOYENS GENERAUX </option>";
                } else {
                    $listeService .= " <option value='MOYENS GENERAUX'> MOYENS GENERAUX </option>";
                }
                if (strcmp($AutreIncident['service'], 'REX') == 0) {
                    $listeService .= " <option value='REX' selected> REX </option>";
                } else {
                    $listeService .= " <option value='REX'> REX </option>";
                }
                if (strcmp($AutreIncident['service'], 'SCE INFO') == 0) {
                    $listeService .= " <option value='SCE INFO' selected> SCE INFO </option>";
                } else {
                    $listeService .= " <option value='SCE INFO'> SCE INFO </option>";
                }
                if (strcmp($AutreIncident['service'], 'SCE ACHAT') == 0) {
                    $listeService .= " <option value='SCE ACHAT' selected> SCE ACHAT </option>";
                } else {
                    $listeService .= " <option value='SCE ACHAT'> SCE ACHAT </option>";
                }
                if (strcmp($AutreIncident['service'], 'SCE CCIAL ET MKT') == 0) {
                    $listeService .= " <option value='SCE CCIAL ET MKT' selected> SCE CCIAL ET MKT </option>";
                } else {
                    $listeService .= " <option value='SCE CCIAL ET MKT'> SCE CCIAL ET MKT </option>";
                }
                if (strcmp($AutreIncident['service'], 'CONTROLE DE GESTION') == 0) {
                    $listeService .= " <option value='CONTROLE DE GESTION' selected> CONTROLE DE GESTION </option>";
                } else {
                    $listeService .= " <option value='CONTROLE DE GESTION'> CONTROLE DE GESTION </option>";
                }
                if (strcmp($AutreIncident['service'], 'SCE CONTROLE ET AUDIT') == 0) {
                    $listeService .= " <option value='SCE CONTROLE ET AUDIT' selected> SCE CONTROLE ET AUDIT </option>";
                } else {
                    $listeService .= " <option value='SCE CONTROLE ET AUDIT'> SCE CONTROLE ET AUDIT </option>";
                }
				if (strcmp($AutreIncident['service'], 'GESTION STOCK') == 0) {
                    $listeService .= " <option value='GESTION STOCK' selected> GESTION STOCK </option>";
                } else {
                    $listeService .= " <option value='GESTION STOCK'> GESTION STOCK </option>";
                }
				if (strcmp($AutreIncident['service'], 'SCE JURIDIQUE') == 0) {
                    $listeService .= " <option value='SCE JURIDIQUE' selected> SCE JURIDIQUE </option>";
                } else {
                    $listeService .= " <option value='SCE JURIDIQUE'> SCE JURIDIQUE </option>";
                }
				if (strcmp($AutreIncident['service'], 'SCE LOGISTIQUE') == 0) {
                    $listeService .= " <option value='SCE LOGISTIQUE' selected> SCE LOGISTIQUE </option>";
                } else {
                    $listeService .= " <option value='SCE LOGISTIQUE'> SCE LOGISTIQUE </option>";
                }
				if (strcmp($AutreIncident['service'], 'SCE RH') == 0) {
                    $listeService .= " <option value='SCE RH' selected> SCE RH </option>";
                } else {
                    $listeService .= " <option value='SCE RH'> SCE RH </option>";
                }
                if (strcmp($AutreIncident['service'], 'SCE TECHNIQUE') == 0) {
                    $listeService .= " <option value='SCE TECHNIQUE' selected> SCE TECHNIQUE </option>";
                } else {
                    $listeService .= " <option value='SCE TECHNIQUE'> SCE TECHNIQUE </option>";
                }
				
				
				$listeTypes = " ";

                if (strcmp($AutreIncident['TypeIncidents'], 'Personnel') == 0) {
                    $listeTypes .= " <option value='Personnel' selected> Personnel </option>";
                } else {
                    $listeTypes .= " <option value='Personnel'> Personnel </option>";
                }
                if (strcmp($AutreIncident['TypeIncidents'], 'Deratisation') == 0) {
                    $listeTypes .= " <option value='Deratisation' selected> Deratisation </option>";
                } else {
                    $listeTypes .= " <option value='Deratisation'> Deratisation </option>";
                }
                if (strcmp($AutreIncident['TypeIncidents'], 'Application Bancaire') == 0) {
                    $listeTypes .= " <option value='Application Bancaire' selected> Application Bancaire </option>";
                } else {
                    $listeTypes .= " <option value='Application Bancaire'> Application Bancaire </option>";
                }
                if (strcmp($AutreIncident['TypeIncidents'], 'Carte Sorepco') == 0) {
                    $listeTypes .= " <option value='Carte Sorepco' selected> Carte Sorepco </option>";
                } else {
                    $listeTypes .= " <option value='Carte Sorepco'> Carte Sorepco </option>";
                }
                if (strcmp($AutreIncident['TypeIncidents'], 'Sanitaire') == 0) {
                    $listeTypes .= " <option value='Sanitaire' selected> Sanitaire </option>";
                } else {
                    $listeTypes .= " <option value='Sanitaire'> Sanitaire </option>";
                }
                if (strcmp($AutreIncident['TypeIncidents'], 'Ameublement') == 0) {
                    $listeTypes .= " <option value='Ameublement' selected> Ameublement </option>";
                } else {
                    $listeTypes .= " <option value='Ameublement'> Ameublement </option>";
                }
				if (strcmp($AutreIncident['TypeIncidents'], 'Consommables') == 0) {
                    $listeTypes .= " <option value='Consommables' selected> Consommables </option>";
                } else {
                    $listeTypes .= " <option value='Consommables'> Consommables </option>";
                }
				if (strcmp($AutreIncident['TypeIncidents'], 'Autres') == 0) {
                    $listeTypes .= " <option value='Autres' selected> Autres </option>";
                } else {
                    $listeTypes .= " <option value='Autres'> Autres </option>";
                }
				if (strcmp($AutreIncident['TypeIncidents'], 'Informatique') == 0) {
                    $listeTypes .= " <option value='Informatique' selected> Informatique </option>";
                } else {
                    $listeTypes .= " <option value='Informatique'> Informatique </option>";
                }
				if (strcmp($AutreIncident['TypeIncidents'], 'Reclamation Client') == 0) {
                    $listeTypes .= " <option value='Reclamation Client' selected> Reclamation Client </option>";
                } else {
                    $listeTypes .= " <option value='Reclamation Client'> Reclamation Client </option>";
                }
                
                
				
				
				if(!empty($AutreIncident)){
						
						$content = '
					
					<form action="'. App::url("ajax.autresIncidents.miseJourIncidentsAgenceEdit").'" id="form-miseJourIncidentsAgenceEdit">
						<input type="hidden" id="idAutresIncident" value="'.$AutreIncident['idAutreIncident'].'" />
							
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Probleme</label>

									<textarea class="form-control" id="pbAutre" name="pbAutre"  placeholder="Description du probleme"> '.$AutreIncident['probleme'].' </textarea>
									
									<label for="form-field-8">Actions</label>

									<textarea class="form-control" id="actionAutre" name="actionsAutre"  placeholder="Description de l\'action"> '.$AutreIncident['actions'].' </textarea>
									
									<label for="form-field-8">Service</label>
									
									<select type="text" class="form-control" id="serviceAutre" name="serviceAutreInc1">
											'.$listeService.'
										</select>
									
									<label for="form-field-8">Type Incident</label>
									
									<select type="text" class="form-control" id="TypeIncidentEdit" name="TypeIncidentEdit">
											'.$listeTypes.'
										</select>
									
									<label for="form-field-8">Num DS</label>
									
									<input type="Text" class="form-control" id="numDSAutre" name="numDSAutre" value="'.$AutreIncident['numDS'].'" placeholder="Entrer le numero de la DS" />
									
									<label for="form-field-8">Delai</label>
									
									<input type="date" class="form-control" id="delaiAutre" name="delaiAutre" value="'.date('Y-m-d',date_timestamp_get($AutreIncident['delai'])).'" placeholder="Entrer le delai" />
									
									<label for="form-field-8">Observation</label>

									<textarea class="form-control" id="observationAutre" name="observationAutre"  placeholder="Description"> '.$AutreIncident['observation'].' </textarea>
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
					
						$( "#form-miseJourIncidentsAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAutresIncident").val();
							var url = $(this).attr("action");
							var pbAutre = $("#pbAutre").val();
							var actionAutre = $("#actionAutre").val();
							var serviceAutre = $("#serviceAutre").val();
							var delaiAutre = $("#delaiAutre").val();
							var numDSAutre = $("#numDSAutre").val();
							var observationAutre = $("#observationAutre").val();
							var TypeIncidentEdit = $("#TypeIncidentEdit").val();
								
								if (id != " " && url != " " && pbAutre != " " && actionAutre != " " && serviceAutre != " " && delaiAutre != " " && numDSAutre != " " && observationAutre != " " && TypeIncidentEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&pbAutre="+pbAutre+"&actionAutre="+actionAutre+"&serviceAutre="+serviceAutre+"&delaiAutre="+delaiAutre+"&numDSAutre="+numDSAutre+"&observationAutre="+observationAutre+"&TypeIncidentEdit="+TypeIncidentEdit,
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
	
	public function miseJourIncidentsAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['pbAutre']) && isset($_POST['actionAutre']) && isset($_POST['serviceAutre']) && isset($_POST['delaiAutre']) && isset($_POST['observationAutre']) && isset($_POST['numDSAutre']) && isset($_POST['TypeIncidentEdit'])){
				
            $id = $_POST['id'];
            $pbAutre = $_POST['pbAutre'];
            $actionAutre = $_POST['actionAutre'];
            $serviceAutre = $_POST['serviceAutre'];
            $delaiAutre = $_POST['delaiAutre'];
            $observationAutre = $_POST['observationAutre'];
            $numDSAutre = $_POST['numDSAutre'];
            $TypeIncidentEdit = $_POST['TypeIncidentEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['pbAutre']) && !empty($_POST['actionAutre']) && !empty($_POST['serviceAutre']) && !empty($_POST['delaiAutre']) && !empty($_POST['observationAutre']) && !empty($_POST['numDSAutre']) && !empty($_POST['TypeIncidentEdit'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"TypeIncidents"=>$result['TypeIncidents'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($AutreIncident)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
				
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
											
						$addAutreIncident = AutreIncident::save($pbAutre,$actionAutre,$TypeIncidentEdit,$serviceAutre,$delaiAutre,$numDSAutre,$observationAutre,date('Y-m-d',date_timestamp_get($AutreIncident['dateEntree'])),$user['idUser'],$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$observationAutre);
						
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
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourAutresIncidentEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsAutresIncident'])){
				
            $id = $_POST['id'];
            $obsAutresIncident = $_POST['obsAutresIncident'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsAutresIncident'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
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

				if(!empty($AutreIncident)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
				
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addAutreIncident = AutreIncident::miseJour($obsAutresIncident,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$obsAutresIncident);
						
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
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourAutresIncidentEditSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsAutresIncidentSup'])){
				
            $id = $_POST['id'];
            $obsAutresIncident = $_POST['obsAutresIncidentSup'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsAutresIncidentSup'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($AutreIncident)){
					
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");
				
							$addAutreIncident = AutreIncident::miseJourSup($obsAutresIncident,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$obsAutresIncident);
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
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function ajouterAutres(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();

			if(isset($_POST['pbAutreInc1']) && isset($_POST['actionAutreInc1']) && isset($_POST['serviceAutreInc1']) && isset($_POST['numDSAutreInc1']) && isset($_POST['delaiAutreInc1']) && isset($_POST['observationAutreInc1']) && isset($_POST['typeIncident'])){
		
				$pbAutreInc1 = $_POST['pbAutreInc1'];
				$actionAutreInc1 = $_POST['actionAutreInc1'];
				$serviceAutreInc1 = $_POST['serviceAutreInc1'];
				$numDSAutreInc1 = $_POST['numDSAutreInc1'];
				$delaiAutreInc1 = $_POST['delaiAutreInc1'];
				$observationAutreInc1 = $_POST['observationAutreInc1'];
				$typeIncident = $_POST['typeIncident'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// ENREGISTRE LES PROBLEME POUR LE BLOC PRODUITS EN DIFFICULTES
				
				if(!empty($pbAutreInc1) && !empty($typeIncident) && !empty($actionAutreInc1) && !empty($serviceAutreInc1) && !empty($numDSAutreInc1) && !empty($delaiAutreInc1) && !empty($observationAutreInc1)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
						$user = $_SESSION['user'];
						
						$addAutreIncident1 = AutreIncident::save($pbAutreInc1,$actionAutreInc1,$typeIncident,$serviceAutreInc1,$delaiAutreInc1,$numDSAutreInc1,$observationAutreInc1,$today,$user['idUser']);
							IF ($addAutreIncident1 === true) {
								$message = "l'incident a ete bien enregistre";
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
	
	
	public function statutAutresIncident(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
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
				
				if(!empty($AutreIncident)){
						$addAutreIncident = AutreIncident::miseJourStatut($statut,$id);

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