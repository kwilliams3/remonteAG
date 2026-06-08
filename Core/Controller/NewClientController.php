<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\NewClient;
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

class NewClientController extends AppController{

   public function index(){

		// condition pour afficher la page d'erreur
		
		/*$stmtVentes = RequeteVentes::SelectAll();
		
			if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{ */
				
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
				
			$stmtNewClient = NewClient::all();
			$newClients = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtNewClient, SQLSRV_FETCH_ASSOC)) {
				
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
			$privileges1 = 'Controle Gestion';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
					if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
						$pers =  array("idNewClient"=>$result['idNewClient'],
							"nomClient"=>$result['nomClient'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"pieceIdentity"=>$result['pieceIdentity'],
							"motivation"=>$result['motivation'],
							"observationCG"=>$result['observationCG'],
							"observationCcial"=>$result['observationCcial'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
						);
						
						$newClients[] = $pers;
					
					}
					
				}
				
				
			 }elseif(in_array($user['privilege'] ,explode(',',$privileges1))) {
				 
				 if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
					if(!empty($result['observationCcial'])){
						
						$pers =  array("idNewClient"=>$result['idNewClient'],
							"nomClient"=>$result['nomClient'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"pieceIdentity"=>$result['pieceIdentity'],
							"motivation"=>$result['motivation'],
							"observationCG"=>$result['observationCG'],
							"observationCcial"=>$result['observationCcial'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
						);
						
						$newClients[] = $pers;
					}
				}
				
			 }else{
				
				if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
					$pers =  array("idNewClient"=>$result['idNewClient'],
							"nomClient"=>$result['nomClient'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"pieceIdentity"=>$result['pieceIdentity'],
							"motivation"=>$result['motivation'],
							"observationCG"=>$result['observationCG'],
							"observationCcial"=>$result['observationCcial'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
						);
					
					$newClients[] = $pers;
				 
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

        $this->render('newClient.index',compact('newClients'));	
		
		//}
		
    }
	
	public function archives(){
		
		$stmtNewClient = NewClient::all();
        $newClientsArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtNewClient, SQLSRV_FETCH_ASSOC)) {
			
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
				
					$pers =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"observationCcial"=>$result['observationCcial'],
						"agence"=>$agence['designation'],
					);
					
					$newClientsArchives[] = $pers;
				
				}
				
			}
		
		$this->render('newClient.archives',compact('newClientsArchives'));
		
	}
	
	public function ajouterNewClient(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['nomClient']) && isset($_POST['Categorie']) && isset($_POST['motivationClient']) && isset($_POST['telephone']) && isset($_FILES['pieceIdentite'])){
			
				$nomClient = $_POST['nomClient'];
				$Categorie = $_POST['Categorie'];
				$motivationClient = $_POST['motivationClient'];
				$telephone = $_POST['telephone'];
				$email = $_POST['email'];
				$pieceIdentite = $_FILES['pieceIdentite'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($nomClient) && !empty($Categorie) && !empty($motivationClient) && !empty($telephone) && !empty($pieceIdentite)){
					
					$telephoneTrans = explode('-',$telephone);
					$telephonebien = $telephoneTrans[0].$telephoneTrans[1].$telephoneTrans[2];
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
					
						//$image = $_FILES['pieceIdentite']['name'];
						//copy($_FILES['pieceIdentite']['tmp_name'],'../Photos/'.$_FILES['pieceIdentite']['name'] );
						 move_uploaded_file($_FILES['pieceIdentite']['tmp_name'], 'Photos/' . basename($_FILES['pieceIdentite']['name']));
						 
						$addNewClt = NewClient::save($today,$nomClient,$Categorie,$_FILES['pieceIdentite']['name'],$motivationClient,$telephonebien,$email,$user['idUser']);
							if ($addNewClt === true) {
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
	
	public function detailNewClient(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"observationCcial"=>$result['observationCcial'],
						"telephone"=>$result['telephone'],
						"email"=>$result['email'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newClient)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($newClient['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Emetteur </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $newClient['nomClient'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Telephone </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $newClient['telephone'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Email </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $newClient['email'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $newClient['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newClient['statut'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Motivation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newClient['motivation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation CG</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newClient['observationCG'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Commercial</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newClient['observationCcial'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newClient['agence'] .  '</span>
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
	
	public function detailPhoto(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newClient)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						
						 <img src="Photos\\'.$newClient['pieceIdentity'].'" width="150" height="150"> 
						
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
	
	public function miseJourNewCcialClient(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"observationCcial"=>$result['observationCcial'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newClient)){
				
                $content = '
					
					<form action="'.App::url('ajax.newClient.miseJourNewCcialClientEdit') .'" id="form-miseJourNewCcialClientEdit">
						<input type="hidden" id="idNewClient" value="'.$newClient['idNewClient'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNewPrdt" id="obsNewClientCcial" name="obsNewClientCcial"  placeholder="Description">'.$newClient['observationCcial'].'</textarea>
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
					
						$( "#form-miseJourNewCcialClientEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idNewClient").val();
							var url = $(this).attr("action");
							var obsNewClientCcial = $("#obsNewClientCcial").val();
								
								if (id != " " && url != " " && obsNewClientCcial != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNewClientCcial="+obsNewClientCcial,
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
	
	public function miseJourNewClientCG(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newClient)){
				
                $content = '
					
					<form action="'.App::url('ajax.newClient.miseJourNewClient') .'" id="form-miseJourNewPrdt">
						<input type="hidden" id="idNewClient" value="'.$newClient['idNewClient'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNewPrdt" id="obsNewClient" name="obsNewClient"  placeholder="Description">'.$newClient['observationCG'].'</textarea>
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
					
						$( "#form-miseJourNewPrdt" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idNewClient").val();
							var url = $(this).attr("action");
							var obsNewClient = $("#obsNewClient").val();
								
								if (id != " " && url != " " && obsNewClient != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNewClient="+obsNewClient,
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
	
	public function miseJourNewClient(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsNewClient'])){
				
				$id = $_POST['id'];
				$obsNewClient = $_POST['obsNewClient'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsNewClient'])){
					
					$stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"agence"=>$agence['designation'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($newClient)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addNewClient = NewClient::miseJourCG($obsNewClient,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'NewClient','Modification',$obsNewClient);
							
								if ($addNewClient === true) {
									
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
		
	public function miseJourNewCcialClientEdit(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsNewClientCcial'])){
				
				$id = $_POST['id'];
				$obsNewClientCcial = $_POST['obsNewClientCcial'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsNewClientCcial'])){
					
					$stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"agence"=>$agence['designation'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($newClient)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addNewClient = NewClient::miseJourCcial($obsNewClientCcial,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'NewClient','Modification',$obsNewClientCcial);
							
								if ($addNewClient === true) {
									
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
	
	public function statutNewClient(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
				$id = $_POST['id'];
				$statut = $_POST['statut'];
				
				if(!empty($_POST['id']) && !empty($_POST['statut'])){
					
					$stmt = NewClient::searchById($id);
				$newClient = array();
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
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"agence"=>$agence['designation'],
						);
				}
				
				if(!empty($newClient)){
						$addnewClient = NewClient::miseJourStatut($statut,$id);

							if ($addnewClient === true) {
								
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