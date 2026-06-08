<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Obseletes;
use Core\Database\Logs;
use Core\Database\Representants1;
use Core\Database\Clients;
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

class ObseletesController extends AppController{

   public function index(){

	// la condition pour la page d'erreur		
	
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
					/*
					$pers1 =  array("CODE"=>$result4['CODE'],
						"CODE_SAGE"=>$result4['CODE_SAGE'],
						"DESIGNATION"=>$result4['DESIGNATION'],
						"FAMILLE"=>$result4['FAMILLE'],
						"DATE_CREA"=>$result4['DATE_CREA'],
					); */
					
					$articles[] = $result4['CODE_SAGE'];
					$articles[] = $result4['CODE'];
				}	
				
			$stmtObseletes = Obseletes::all();
			$obseletes = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtObseletes, SQLSRV_FETCH_ASSOC)) {
				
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
						
						 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
							
						$pers =  array("idObseletes"=>$result['idObseletes'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
							"observation"=>$result['observation'],
						);
						
						$obseletes[] = $pers;
						
						}
					}
					
					
				 }else{
					 
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$pers =  array("idObseletes"=>$result['idObseletes'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
							"observation"=>$result['observation'],
						);
					
					$obseletes[] = $pers;
					 
					}
				 
				 }
				
			}
			
		/*	$stmtClts = Clients::searchClient();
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
				}  */

			$this->render('obseletes.index',compact('obseletes'));
			
			// }
    }
	
	public function archives(){
		
		$stmtObseletesArchives = Obseletes::all();
        $obseletesArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtObseletesArchives, SQLSRV_FETCH_ASSOC)) {
			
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
				
							$pers =  array("idObseletes"=>$result['idObseletes'],
											"codeArticle"=>$result['codeArticle'],
											"designation"=>$result['designation'],
											"dateEntree"=>$result['dateEntree'],
											"statut1"=>$result['statut'],
											"observation"=>$result['observation'],
										);
							
							$obseletesArchives[] = $pers;
				 
					}
			}
		
		$this->render('obseletes.archives',compact('obseletesArchives'));
		
	}
	
	public function detailObseletes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Obseletes::searchById($id);
				$obselete = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
				   $obselete =  array("idObseletes"=>$result['idObseletes'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"famille"=>$result['famille'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"login"=>$user['login'],
						"observation"=>$result['observation'],
						"observationCcial"=>$result['observationCcial'],
					);
				}
				
            if(!empty($obselete)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($obselete['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $obselete['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $obselete['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $obselete['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $obselete['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $obselete['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $obselete['observationCcial'] .  '</span>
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
	
		public function ajouterObseletes(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codeObselete']) && isset($_POST['familleObselete']) && isset($_POST['designationObselete']) && isset($_POST['qtiteObselete']) && isset($_POST['observationObselete'])){
			
				$codeObs = explode(" ",$_POST['codeObselete']);
				$designationObs = $_POST['designationObselete'];
				$familleObs = $_POST['familleObselete'];
				$qtiteObselete = $_POST['qtiteObselete'];
				$observationObs = $_POST['observationObselete'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeObs) && !empty($designationObs) && !empty($familleObs) && !empty($qtiteObselete) && !empty($observationObs)){
					
					if (strcmp($designationObs,'undefined') !== 0){
					
						$stmt = Obseletes::searchArticle($codeObs[0]);
							$obseletesExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idObseletes"=>$result['idObseletes'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"statut"=>$result['statut'],
										"idUser"=>$result['idUser'],
									);
									
									$obseletesExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								if (!empty($obseletesExists)){
								
								$verif = false;
									for($i = 0; $i < sizeof($obseletesExists);$i++){
										if($obseletesExists[$i]['idUser'] == $user['idUser']){
											$verif = true;
										}
									}
									
								if($verif == false){
										//var_dump('Test de fonctionnement 1');
										$addObselete1 = Obseletes::save($codeObs[0],$designationObs,$familleObs,$qtiteObselete,$today,$observationObs,$user['idUser']);
											if ($addObselete1 === true) {
												$message = "L'incident a bien été enregistré";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}	
									
									}else{
										
										$message = 'Cette article est deja en cours de traitement';
										$result = array("statuts" => 1, "mes" => $message);
										
									}
									
							} else {
								
								$addObselete1 = Obseletes::save($codeObs[0],$designationObs,$familleObs,$qtiteObselete,$today,$observationObs,$user['idUser']);
									if ($addObselete1 === true) {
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
				$message = 'Une erreur est survenue, réessayer 1111';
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
	
	public function miseJourObseletes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Obseletes::searchById($id);
				$obselete = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$obselete = array("idObseletes"=>$result['idObseletes'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
            if(!empty($obselete)){
				
                $content = '
					
					<form action="'.App::url('ajax.obseletes.miseJourObseleteEdit') .'" id="form-miseJourObseleteEdit">
						<input type="hidden" id="idObseletes" value="'.$obselete['idObseletes'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control observationCCial" id="observationCCial" name="observationCCial"  placeholder="Description">'.$obselete['observationCcial'].'</textarea>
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
					
						$( "#form-miseJourObseleteEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idObseletes").val();
							var url = $(this).attr("action");
							var observationCCial = $("#observationCCial").val();
								
								if (id != "" && url != "" && observationCCial != "" ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&observationCCial="+observationCCial,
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
	
	public function miseJourObseleteEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['observationCCial'])){
			
            $id = $_POST['id'];
            $observationCCial = $_POST['observationCCial'];
			
            if(!empty($_POST['id']) && !empty($_POST['observationCCial'])){
				
				$stmt = Obseletes::searchById($id);
				$obselete = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$obselete = array("idObseletes"=>$result['idObseletes'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($obselete)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addRupture = Obseletes::miseJourCcial($observationCCial,$id);
						//$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureAchat);
						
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['codeObselete'])){
			
				$codeObselete = $_POST['codeObselete'];
				
				// enregistre les ruptures des articles 
				if(!empty($codeObselete)){
					
					if (strcmp($codeObselete,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($codeObselete);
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
	
	
}

?>