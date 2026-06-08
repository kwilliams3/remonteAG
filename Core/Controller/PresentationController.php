<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Presentation;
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

class PresentationController extends AppController{

   public function index(){
	   
		// la condition de page d'erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			$montantVentes = 1;
			$montantVentesAll = 1;
			$objectifAgences = 1;
			
			$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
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
				
			/* $stmtArt = Articles::searchArticle();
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
				/*
				$pers1 =  array("CODE"=>$result4['CODE'],
					"CODE_SAGE"=>$result4['CODE_SAGE'],
					"DESIGNATION"=>$result4['DESIGNATION'],
					"FAMILLE"=>$result4['FAMILLE'],
					"DATE_CREA"=>$result4['DATE_CREA'],
				); */
				
			/*	$articles[] = $result4['CODE_SAGE'];
				$articles[] = $result4['CODE'];
			}	*/
			
        $stmtPresenations = Presentation::all();
        $presentations = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtPresenations, SQLSRV_FETCH_ASSOC)) {
			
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
						
					$pers =  array("idPresentation"=>$result['idPresentation'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut1"=>$result['statut'],
						"famille"=>$result['famille'],
						"observationGesnat"=>$result['observationGesnat'],
						"observationCcial"=>$result['observationCcial'],
						"observation"=>$result['observation'],
						"statut1"=>$result['statut'],
						"statut"=>$agence['designation'],
					);
					
					$presentations[] = $pers;
					
					}
				}
			 
			 }else{
				 
				 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
				 
					$pers =  array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"observationGesnat"=>$result['observationGesnat'],
							"observationCcial"=>$result['observationCcial'],
							"observation"=>$result['observation'],
							"statut1"=>$result['statut'],
							"statut"=>$agence['designation'],
					); 
				
				$presentations[] = $pers;
				 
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
		
        $this->render('presentation.index',compact('presentations'));
			
		}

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
	
	public function ajouterPresentation(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codeArtPres']) && isset($_POST['designationArtPres']) && isset($_POST['familleArtPres']) && isset($_POST['observationPres'])){
			
				$codeArtPres = explode(" ",$_POST['codeArtPres']);
				$designationArtPres = $_POST['designationArtPres'];
				$familleArtPres = $_POST['familleArtPres'];
				$observationPres = $_POST['observationPres'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtPres) && !empty($designationArtPres) && !empty($familleArtPres) && !empty($observationPres)){
					
					if (strcmp($designationArtPres,'undefined') !== 0){
					
						$stmt = Presentation::searchArticle($codeArtPres[0]);
							$presentationExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idRupture"=>$result['idRupture'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"observationGesnat"=>$result['observationGesnat'],
										"observationCcial"=>$result['observationCcial'],
										"idUser"=>$result['idUser'],
									);
									
									$presentationExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								if (!empty($presentationExists)){
								
								$verif = false;
									for($i = 0; $i < sizeof($presentationExists);$i++){
										if($presentationExists[$i]['idUser'] == $user['idUser']){
											$verif = true;
										}
									}
									
								if($verif == false){
									
										$addRupture1 = Presentation::save($codeArtPres[0],$designationArtPres,$familleArtPres,$observationPres,$today,$user['idUser']);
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
									
								$addRupture1 = Presentation::save($codeArtPres[0],$designationArtPres,$familleArtPres,$observationPres,$today,$user['idUser']);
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
	
	public function detailPresentation(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($presentation)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($presentation['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $presentation['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $presentation['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $presentation['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $presentation['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $presentation['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Gesnat</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $presentation['observationGesnat'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Commeecial </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $presentation['observationChef'] .  '</span>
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
	
	public function miseJourStock(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($presentation)){
				
                $content = '
					
					<form action="'.App::url('ajax.presentation.miseJourStockEdit') .'" id="form-miseJourStockEdit">
						<input type="hidden" id="idPresentation" value="'.$presentation['idPresentation'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsPresentationStock" id="obsPresentationStock" name="obsPresentationStock"  placeholder="Description">'.$presentation['observationGesnat'].'</textarea>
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
					
						$( "#form-miseJourStockEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPresentation").val();
							var url = $(this).attr("action");
							var obsPresentationStock = $("#obsPresentationStock").val();
								
								if (id != " " && url != " " && obsPresentationStock != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsPresentationStock="+obsPresentationStock,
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
	
	public function miseJourStockEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsPresentationStock'])){
			
            $id = $_POST['id'];
            $obsPresentationStock = $_POST['obsPresentationStock'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsPresentationStock'])){
				
				$stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($presentation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPresentation = Presentation::miseJourGesnat($obsPresentationStock,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Presentation','Modification',$obsPresentationStock);
						
							if ($addPresentation === true) {
								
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
	
	public function miseJourCcial(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationCcial"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($presentation)){
				
                $content = '
					
					<form action="'.App::url('ajax.presentation.miseJourCcialEdit') .'" class="miseJourCcialEdit" id="form-miseJourCcialEdit">
						<input type="hidden" id="idPresentation" value="'.$presentation['idPresentation'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsPresentationCcial" id="obsPresentationCcial1" name="obsPresentationCcial"  placeholder="Description">'.$presentation['observationCcial'].'</textarea>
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
					
						$( ".miseJourCcialEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPresentation").val();
							var url = $(this).attr("action");
							var obsPresentationCcial = $(".obsPresentationCcial").val();
							
							alert(obsPresentationCcial);
								
								if (id != " " && url != " " && obsPresentationCcial != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsPresentationCcial="+obsPresentationCcial,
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
	
	public function miseJourCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsPresentationCcial'])){
			
            $id = $_POST['id'];
            $obsPresentationCcial = $_POST['obsPresentationCcial'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsPresentationCcial'])){
				
				$stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($presentation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPresentation = Presentation::miseJourCcial($obsPresentationCcial,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Presentation','Modification',$obsPresentationCcial);
						
							if ($addPresentation === true) {
								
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['codeArtPres'])){
			
				$codeArtPres = $_POST['codeArtPres'];
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtPres)){
					
					if (strcmp($codeArtPres,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($codeArtPres);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
										"PRIXGROS"=>$result['PRIXGROS'],
										"PRIXDEMIGROS"=>$result['PRIXDEMIGROS'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'].'_'.$result['PRIXGROS'].'_'.$result['PRIXDEMIGROS'];
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
									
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

	public function miseJourAchat(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationCcial'],
							"observationAchat"=>$result['observationAchat'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($presentation)){
				
                $content = '
					
					<form action="'.App::url('ajax.presentation.miseJourAchatEdit') .'" id="form-miseJourAchatEdit">
						<input type="hidden" id="idPresentation" value="'.$presentation['idPresentation'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsPresentationAchat" id="obsPresentationAchat" name="obsPresentationAchat"  placeholder="Description">'.$presentation['observationAchat'].'</textarea>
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
					
						$( "#form-miseJourAchatEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPresentation").val();
							var url = $(this).attr("action");
							var obsPresentationAchat = $("#obsPresentationAchat").val();
								
								if (id != " " && url != " " && obsPresentationAchat != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsPresentationAchat="+obsPresentationAchat,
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
	
	public function miseJourAchatEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsPresentationAchat'])){
			
            $id = $_POST['id'];
            $obsPresentationAchat = $_POST['obsPresentationAchat'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsPresentationAchat'])){
				
				$stmt = Presentation::searchById($id);
				$presentation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$presentation = array("idPresentation"=>$result['idPresentation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationCcial'],
							"observationAchat"=>$result['observationAchat'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($presentation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPresentation = Presentation::miseJourAchat($obsPresentationAchat,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Presentation','Modification',$obsPresentationAchat);
						
							if ($addPresentation === true) {
								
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
	
	
}

?>