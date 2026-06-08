<?php

namespace Core\Controller;

use Core\Database\User;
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
use Core\Database\Articles;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class ProspectionController extends AppController{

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
				
        $stmtProspection = Prospection::all();
        $prospections = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtProspection, SQLSRV_FETCH_ASSOC)) {
			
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
						
						$pers =  array("idProspection"=>$result['idProspection'],
						"probleme"=>$result['probleme'],
						"actions"=>$result['actions'],
						"service"=>$result['service'],
						"numDS"=>$result['numDS'],
						"delai"=>$result['delai'],
						"observation"=>$result['observation'],
						"dateEntree"=>$result['dateEntree'],
						"login"=>$agence['designation'],
						"statut"=>$result['statut'], 
					);
				
						$prospections[] = $pers;
						
					}
				}
				
			}else{ 
			
				if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
			
					$pers =  array("idProspection"=>$result['idProspection'],
						"probleme"=>$result['probleme'],
						"actions"=>$result['actions'],
						"service"=>$result['service'],
						"numDS"=>$result['numDS'],
						"delai"=>$result['delai'],
						"observation"=>$result['observation'],
						"dateEntree"=>$result['dateEntree'],
						"login"=>$agence['designation'],
						"statut"=>$result['statut'], 
					);
				
					$prospections[] = $pers;
			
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
		
		/* $stmtArticles = Articles::searchArticle();
		$articles = array();
		$pers1 = array();
		while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
				
			$pers1 =  array("CODE"=>$result['CODE'],
				"CODE_SAGE"=>$result['CODE_SAGE'],
				"DESIGNATION"=>$result['DESIGNATION'],
				"FAMILLE"=>$result['FAMILLE'],
				"DATE_CREA"=>$result['DATE_CREA'],
			);
			
			$articles[] = $pers1;
		} */

        $this->render('prospection.index',compact('prospections','montantVentes','montantVentesAll','objectifAgences'));

    }
	
		public function archives(){
		
				
			$stmtProspection = Prospection::all();
			$prospectionsArchives = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtProspection, SQLSRV_FETCH_ASSOC)) {
			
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
			
					$pers =  array("idProspection"=>$result['idProspection'],
						"probleme"=>$result['probleme'],
						"actions"=>$result['actions'],
						"service"=>$result['service'],
						"numDS"=>$result['numDS'],
						"delai"=>$result['delai'],
						"observation"=>$result['observation'],
						"dateEntree"=>$result['dateEntree'],
						"login"=>$agence['designation'],
						"statut"=>$result['statut'], 
					);
				
					$prospectionsArchives[] = $pers;
			
				}

				
        }
		
		$this->render('prospection.archives',compact('prospectionsArchives'));
		
	}
	
	public function detailProspection(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"statut"=>$result['statut'],
									"dateEntree"=>$result['dateEntree'], 
									"observation"=>$result['observation'], 
									"observationSup"=>$result['observationSup'], 
									"login"=>$user['login'],
								);
				}
				
            if(!empty($prospection)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($prospection['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prospection['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Probleme</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prospection['probleme'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Actions </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospection['actions'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Service </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospection['service'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero DS </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospection['numDS'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Delai </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($prospection['delai'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospection['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospection['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Superviseur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospection['observationSup'] .  '</span>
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
	
	public function miseJourProspectionAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"observation"=>$result['observation'], 
									"login"=>$user['login'],
								);
				}
				
				$listeService = " ";

                if (strcmp($prospection['service'], 'AGENCE') == 0) {
                    $listeService .= " <option value='AGENCE' selected> AGENCE </option>";
                } else {
                    $listeService .= " <option value='AGENCE'> AGENCE </option>";
                }
                if (strcmp($prospection['service'], 'CMIC') == 0) {
                    $listeService .= " <option value='CMIC' selected> CMIC </option>";
                } else {
                    $listeService .= " <option value='CMIC'> CMIC </option>";
                }
                if (strcmp($prospection['service'], 'SCE ACHAT') == 0) {
                    $listeService .= " <option value='SCE ACHAT' selected> SCE ACHAT </option>";
                } else {
                    $listeService .= " <option value='SCE ACHAT'> SCE ACHAT </option>";
                }
                if (strcmp($prospection['service'], 'SCE CCIAL ET MKT') == 0) {
                    $listeService .= " <option value='SCE CCIAL ET MKT' selected> SCE CCIAL ET MKT </option>";
                } else {
                    $listeService .= " <option value='SCE CCIAL ET MKT'> SCE CCIAL ET MKT </option>";
                }
				if (strcmp($prospection['service'], 'SCE CONTRÔLE DE GESTION') == 0) {
                    $listeService .= " <option value='SCE CONTRÔLE DE GESTION' selected> SCE CONTRÔLE DE GESTION </option>";
                } else {
                    $listeService .= " <option value='SCE CONTRÔLE DE GESTION'> SCE CONTRÔLE DE GESTION </option>";
                }
				if (strcmp($prospection['service'], 'SCE LOGISTIQUE') == 0) {
                    $listeService .= " <option value='SCE LOGISTIQUE' selected> SCE LOGISTIQUE </option>";
                } else {
                    $listeService .= " <option value='SCE LOGISTIQUE'> SCE LOGISTIQUE </option>";
                }

				
				if(!empty($prospection)){
						
						$content = '
					
					<form action="'. App::url("ajax.prospection.miseJourProspectionAgenceEdit").'" id="form-miseJourProspectionAgenceEdit">
						<input type="hidden" id="idProspection" value="'.$prospection['idProspection'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Probleme</label>

									<textarea class="form-control" id="pbProsp" name="pbProsp"  placeholder="Description du probleme">' . $prospection['probleme'] .  '</textarea>
									
									<label for="form-field-8">Actions</label>

									<textarea class="form-control" id="actionsProsp" name="actionsProsp"  placeholder="Description de l\'action">' . $prospection['actions'] .  '</textarea>
									
									<label for="form-field-8">Service</label>
									
									<select type="text" class="form-control" id="serviceProsp" name="serviceProsp">
											'.$listeService.'
										</select>
									
									<label for="form-field-8">Num DS</label>
									
									<input type="Text" class="form-control" id="numDSProsp" name="numDSProsp" value="' . $prospection['numDS'] .  '" placeholder="Entrer le numero de la DS" />
									
									<label for="form-field-8">Delai</label>
									
									<input type="date" class="form-control" id="delaiProsp" name="delaiProsp"  value="' . date('d-m-Y',date_timestamp_get($prospection['delai'])) .  '" placeholder="Entrer le delai" />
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
					
						$( "#form-miseJourProspectionAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProspection").val();
							var url = $(this).attr("action");
							var pbProsp = $("#pbProsp").val();
							var actionsProsp = $("#actionsProsp").val();
							var serviceProsp = $("#serviceProsp").val();
							var numDSProsp = $("#numDSProsp").val();
							var delaiProsp = $("#delaiProsp").val();
								
								if (id != " " && url != " " && pbProsp != " " && actionsProsp != " " && serviceProsp != " " && numDSProsp != " " && delaiProsp != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&pbProsp="+pbProsp+"&actionsProsp="+actionsProsp+"&serviceProsp="+serviceProsp+"&numDSProsp="+numDSProsp+"&delaiProsp="+delaiProsp,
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
	
	
	public function miseJourProspection(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"observation"=>$result['observation'], 
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prospection)){
						
						$content = '
					
					<form action="'. App::url("ajax.prospection.miseJourProspectionEdit").'" id="form-miseJourProspection">
						<input type="hidden" id="idProspection" value="'.$prospection['idProspection'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsProspection" id="obsProspection" name="obsProspection"  placeholder="Description">'.$prospection['observation'].'</textarea>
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
					
						$( "#form-miseJourProspection" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProspection").val();
							var url = $(this).attr("action");
							var obsProspection = $("#obsProspection").val();
								
								if (id != " " && url != " " && obsProspection != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsProspection="+obsProspection,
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
	
	public function miseJourProspectionsSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"observation"=>$result['observation'], 
									"observationSup"=>$result['observationSup'], 
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prospection)){
						
						$content = '
					
					<form action="'. App::url("ajax.prospection.miseJourProspectionEditSup").'" id="form-miseJourProspectionSup">
						<input type="hidden" id="idProspection" value="'.$prospection['idProspection'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsProspection" id="obsProspectionSup" name="obsProspectionSup"  placeholder="Description">'.$prospection['observationSup'].'</textarea>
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
					
						$( "#form-miseJourProspectionSup" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProspection").val();
							var url = $(this).attr("action");
							var obsProspectionSup = $("#obsProspectionSup").val();
								
								if (id != " " && url != " " && obsProspectionSup != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsProspectionSup="+obsProspectionSup,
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
	
	public function miseJourProspectionEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsProspection'])){
				
            $id = $_POST['id'];
            $obsProspection = $_POST['obsProspection'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsProspection'])){
				
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				
				if(!empty($prospection)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addProspection = Prospection::miseJour($obsProspection,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Prospection','Modification',$obsProspection);

							if ($addProspection === true) {
								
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
	
	public function miseJourProspectionAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['pbProsp']) && isset($_POST['actionsProsp']) && isset($_POST['serviceProsp']) && isset($_POST['numDSProsp']) && isset($_POST['delaiProsp'])){
            
			$id = $_POST['id'];
            $pbProsp = $_POST['pbProsp'];
            $actionsProsp = $_POST['actionsProsp'];
            $serviceProsp = $_POST['serviceProsp'];
            $numDSProsp = $_POST['numDSProsp'];
            $delaiProsp = $_POST['delaiProsp'];
			
            if(!empty($_POST['id']) && !empty($_POST['pbProsp']) && !empty($_POST['actionsProsp']) && !empty($_POST['serviceProsp']) && !empty($_POST['numDSProsp']) && !empty($_POST['delaiProsp'])){
				
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				
				if(!empty($prospection)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addProspection = Prospection::save($pbProsp,$actionsProsp,$serviceProsp,$delaiProsp,$numDSProsp,date('Y-m-d',date_timestamp_get($prospection['dateEntree'])),$user['idUser'],$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Prospection','Modification',$pbProsp.'-'.$actionsProsp);

							if ($addProspection === true) {
								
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
				
                $message = 'Renseigner tous les champs obligatoires 1111 ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourProspectionEditSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsProspectionSup'])){
				
            $id = $_POST['id'];
            $obsProspection = $_POST['obsProspectionSup'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsProspectionSup'])){
				
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"observationSup"=>$result['observationSup'], 
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				
				if(!empty($prospection)){
						$addProspection = Prospection::miseJourSup($obsProspection,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Prospection','Modification');
							if ($addProspection === true) {
								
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
	
	public function ajouterProspection(){
		
        header('content-type: application/json');
        $result = [];
			
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['pbProspection1']) && isset($_POST['actionProspection1']) && isset($_POST['serviceProsp1']) && isset($_POST['numDSProsp1']) && isset($_POST['delaiProsp1'])){
				
				$pbProspection1 = $_POST['pbProspection1'];
				$actionProspection1 = $_POST['actionProspection1'];
				$serviceProsp1 = $_POST['serviceProsp1'];
				$numDSProsp1 = $_POST['numDSProsp1'];
				$delaiProsp1 = $_POST['delaiProsp1'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les probleme de propections
				if(!empty($pbProspection1) && !empty($actionProspection1) && !empty($serviceProsp1) && !empty($numDSProsp1) && !empty($delaiProsp1)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
						$user = $_SESSION['user'];
					
						$addProspection1 = Prospection::save($pbProspection1,$actionProspection1,$serviceProsp1,$delaiProsp1,$numDSProsp1,$today,$user['idUser']);
							if ($addProspection1 === true) {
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
					$message = 'Une erreur est survenue, réessayer';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function statutProspection(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Prospection::searchById($id);
				$prospection = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$prospection = array("idProspection"=>$result['idProspection'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"numDS"=>$result['numDS'],
									"delai"=>$result['delai'],
									"dateEntree"=>$result['dateEntree'], 
									"statut"=>$result['statut'], 
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prospection)){
						$addProspection = Prospection::miseJourStatut($statut,$id);

							if ($addProspection === true) {
								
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
	
}

?>