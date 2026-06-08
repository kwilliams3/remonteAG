<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\TypeArticle;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\BonNonTraite;
use Core\Database\Articles;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class BonNonTraiteController extends AppController{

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
				
			$stmtBonNonTraite = BonNonTraite::all();
			$bonNonTraites = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtBonNonTraite, SQLSRV_FETCH_ASSOC)) {
				
				/* var_dump($result['idUser']);
				var_dump($result['idBonNonTraite']);  */
				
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
						
							$pers =  array("idBonNonTraite"=>$result['idBonNonTraite'],
								"numBon"=>$result['numBon'],
								"dateEmission"=>$result['dateEmission'],
								"dateEntree"=>$result['dateEntree'],
								"observationAg"=>$result['observationAg'],
								"observationDir"=>$result['observationDir'],
								"statut"=>$agence['designation'],
								"login"=>$user1['login'],
								"statut1"=>$result['statut'],
							);
							
							$bonNonTraites[] = $pers;
						}
						
					}
					
				 }else{
					 
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$pers =  array("idBonNonTraite"=>$result['idBonNonTraite'],
								"numBon"=>$result['numBon'],
								"dateEmission"=>$result['dateEmission'],
								"dateEntree"=>$result['dateEntree'],
								"observationAg"=>$result['observationAg'],
								"observationDir"=>$result['observationDir'],
								"statut"=>$agence['designation'],
								"login"=>$user1['login'],
								"statut1"=>$result['statut'],
							);
							
							$bonNonTraites[] = $pers;
						 
						 }
					 }
			}
			
			// la liste des type d'articles
				$stmtTypeArticles = TypeArticle::all();
					$TypeArticles = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtTypeArticles, SQLSRV_FETCH_ASSOC)) {
						$pers = array(
							   "id" => $result['idTypeArticle'],
								"designation" => $result['designation'],
								"idUser" => $result['idUser'],
								"dateEntree" => $result['dateEntree'],
							);
							
						$TypeArticles[] = $pers;
					}
		//	die();
			
		$this->render('bonNonTraite.index',compact('bonNonTraites','TypeArticles'));
			
			
    }
	
	public function archives(){
		
		$stmtBonNonTraite = BonNonTraite::all();
        $bonNonTraitesArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtBonNonTraite, SQLSRV_FETCH_ASSOC)) {
			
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
					
						$pers =  array("idBonNonTraite"=>$result['idBonNonTraite'],
							"numBon"=>$result['numBon'],
							"dateEmission"=>$result['dateEmission'],
							"dateEntree"=>$result['dateEntree'],
							"observationAg"=>$result['observationAg'],
							"observationDir"=>$result['observationDir'],
							"statut"=>$agence['designation'],
							"statut1"=>$result['statut'],
						);
						
						$bonNonTraitesArchives[] = $pers;
					}
					
				}
		
		$this->render('bonNonTraite.archives',compact('bonNonTraitesArchives'));
		
	}
	
	public function detailBonNonTraite(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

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
						"statut"=>$result['statut'],
						"observationDir"=>$result['observationDir'],
						"observationControl"=>$result['observationControl'],
						"login"=>$user['login'],
								);
				}
				
            if(!empty($bonNonTraite)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($bonNonTraite['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero Bon Commande </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $bonNonTraite['numBon'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'emission  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($bonNonTraite['dateEmission'])) .'</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonTraite['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonTraite['observationAg'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Direction </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonTraite['observationDir'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Controleur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $bonNonTraite['observationControl'] .  '</span>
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
	
	public function miseJourBonNonTraite(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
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
					
						$content = '
					
					<form action="'. App::url("ajax.bonNonTraite.miseJourBonNonTraiteEdit").'" id="form-addObserBonNonTraite">
						<input type="hidden" id="idBonNonTraite" value="'.$bonNonTraite['idBonNonTraite'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNonTraiteDir" id="obsNonTraiteDir" name="obsNonTraiteDir"  placeholder="Description">'.$bonNonTraite['observationDir'].'</textarea>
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
					
						$( "#form-addObserBonNonTraite" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idBonNonTraite").val();
							var url = $(this).attr("action");
							var obsNonTraiteDir = $("#obsNonTraiteDir").val();
								
								if (id != " " && url != " " && obsNonTraiteDir != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNonTraiteDir="+obsNonTraiteDir,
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

	public function miseJourBonAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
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
					
						$content = '
					
					<form action="'. App::url("ajax.bonNonTraite.miseJourBonAgenceEdit").'" id="form-miseJourBonAgenceTraite">
						<input type="hidden" id="idBonNonTraite" value="'.$bonNonTraite['idBonNonTraite'].'" />
							
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Bon de commande</label>
									
									<input type="Text" class="form-control bonCde" id="bonCdeNonTrait" value="'.$bonNonTraite['numBon'].'" name="bonCdeNonTraite" placeholder="Entrer le numero bon de commande" />
									
									<label for="form-field-8">Date emission</label>
									
									<input type="date" class="form-control dateProvisoire" id="dateNonTraite" value="'.date('Y-m-d',date_timestamp_get($bonNonTraite['dateEmission'])).'" name="dateNonTraite" placeholder="Entrer la date" />
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRupture" id="obsNonTraite" name="obsNonTraite"  placeholder="Description">'.$bonNonTraite['observationAg'].'</textarea>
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
					
						$( "#form-miseJourBonAgenceTraite" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idBonNonTraite").val();
							var url = $(this).attr("action");
							var bonCdeNonTrait = $("#bonCdeNonTrait").val();
							var dateNonTraite = $("#dateNonTraite").val();
							var obsNonTraite = $("#obsNonTraite").val();
								
								if (id != " " && url != " " && bonCdeNonTrait != " " && dateNonTraite != " " && obsNonTraite != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&bonCdeNonTrait="+bonCdeNonTrait+"&dateNonTraite="+dateNonTraite+"&obsNonTraite="+obsNonTraite,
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

	public function miseJourBonAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['bonCdeNonTrait']) && isset($_POST['dateNonTraite']) && isset($_POST['obsNonTraite'])){
				
            $id = $_POST['id'];
            $bonCdeNonTrait = $_POST['bonCdeNonTrait'];
            $dateNonTraite = $_POST['dateNonTraite'];
            $obsNonTraite = $_POST['obsNonTraite'];
			
            if(!empty($_POST['id']) && !empty($_POST['bonCdeNonTrait']) && !empty($_POST['dateNonTraite']) && !empty($_POST['obsNonTraite'])){
				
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
															
						$addBonNonTraite = BonNonTraite::save($bonCdeNonTrait,$dateNonTraite,$obsNonTraite,date('Y-m-d',date_timestamp_get($bonNonTraite['dateEntree'])),$user['idUser'],$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'BonNonTraite','Modification',$obsNonTraite);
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
	
	/* Fonction pour les commentaires des controleurs */ 
	
	public function miseJourBonNonTraiteCon(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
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
						"observationControl"=>$result['observationControl'],
						"login"=>$user['login'],
								);
				}
				
				if(!empty($bonNonTraite)){
					
						$content = '
					
					<form action="'. App::url("ajax.bonNonTraite.miseJourBonNonTraiteConEdit").'" id="form-addObserBonNonConTraite">
						<input type="hidden" id="idBonNonTraiteCon" value="'.$bonNonTraite['idBonNonTraite'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNonTraiteCon" id="obsNonTraiteCon" name="obsNonTraiteCon"  placeholder="Description">'.$bonNonTraite['observationControl'].'</textarea>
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
					
						$( "#form-addObserBonNonConTraite" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idBonNonTraiteCon").val();
							var url = $(this).attr("action");
							var obsNonTraiteCon = $("#obsNonTraiteCon").val();
								
								if (id != " " && url != " " && obsNonTraiteCon != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNonTraiteCon="+obsNonTraiteCon,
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
	
	public function miseJourBonNonTraiteConEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsNonTraiteCon'])){
				
            $id = $_POST['id'];
            $obsBonNonTraite = $_POST['obsNonTraiteCon'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsNonTraiteCon'])){
				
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
						"observationControl"=>$result['observationControl'],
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
					
						$addBonNonTraite = BonNonTraite::miseJourCon($obsBonNonTraite,$id);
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

	public function addBonNonTraite(){
		
        header('content-type: application/json');
        $result = [];
			
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['dateNonTraite']) && isset($_POST['bonCdeNonTraite']) && isset($_POST['dateLivraison']) && isset($_POST['typeArticleNonTraite']) && isset($_POST['obsNonTraite'])){
			
				$dateNonTraite = $_POST['dateNonTraite'];
				$bonCdeNonTraite = $_POST['bonCdeNonTraite'];
				$obsNonTraite = $_POST['obsNonTraite'];
				$dateLivraison = $_POST['dateLivraison'];
				$typeArticleNonTraite = $_POST['typeArticleNonTraite'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($dateNonTraite) && !empty($bonCdeNonTraite) && !empty($obsNonTraite) && !empty($typeArticleNonTraite) && !empty($dateLivraison)){
				
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
								
								//                           save($numBon,$date,$observation,$delaiLivraison,$dateEntree,$TypePrdt,$idUser,$id = null)
						$addBonNonTraite = BonNonTraite::save($bonCdeNonTraite,$dateNonTraite,$obsNonTraite,$dateLivraison,$today,$typeArticleNonTraite,$user['idUser']);
							if ($addBonNonTraite === true) {
								$message = "Le bon a ete bien enregistre";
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
}

?>