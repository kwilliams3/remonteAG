<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Logs;
use Core\Database\NewPrdt;
use Core\Database\Clients;
use Core\Database\Representants;
use Core\Database\Representants1;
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

class NewPrdtController extends AppController{

   public function index(){

		// Condition pour affiche le message d'erreur
		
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
			
				$stmtNewPrdt = NewPrdt::all();
				$newPrdts = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtNewPrdt, SQLSRV_FETCH_ASSOC)) {
					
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
					
					if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
						$pers =  array("idNewPrdt"=>$result['idNewPrdt'],
							"nomEmetteur"=>$result['nomEmetteur'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"famille"=>$result['famille'],
							"motivation"=>$result['motivation'],
							"imagePrdt"=>$result['imagePrdt'],
							"observationChefLigne"=>$result['observationChefLigne'],
							"observationAchat"=>$result['observationAchat'],
							"prixVenteCompetitif"=>$result['prixVenteCompetitif'],
							"veille"=>$result['veille'],
							"bonCde"=>$result['bonCde'],
							"agence"=>$agence['designation'],
							"login" => $user1['login'],
						);
						
						$newPrdts[] = $pers;
					}
				
				}
				
				
			 }elseif(in_array($user['privilege'] ,explode(',',$privileges1))) {
				 
				 if(strcmp('En Cours       ', $result['statut']) == 0){
					
					$pers =  array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"imagePrdt"=>$result['imagePrdt'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"observationAchat"=>$result['observationAchat'],
						"prixVenteCompetitif"=>$result['prixVenteCompetitif'],
						"veille"=>$result['veille'],
						"bonCde"=>$result['bonCde'],
						"agence"=>$agence['designation'],
						"login" => $user1['login'],
					);
					
					$newPrdts[] = $pers;
				}
				
			 }else{
				 
				 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
				 
					$pers =  array("idNewPrdt"=>$result['idNewPrdt'],
							"nomEmetteur"=>$result['nomEmetteur'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"famille"=>$result['famille'],
							"motivation"=>$result['motivation'],
							"imagePrdt"=>$result['imagePrdt'],
							"observationChefLigne"=>$result['observationChefLigne'],							
							"observationAchat"=>$result['observationAchat'],
							"prixVenteCompetitif"=>$result['prixVenteCompetitif'],
							"veille"=>$result['veille'],
							"bonCde"=>$result['bonCde'],
							"agence"=>$agence['designation'],
							"login" => $user1['login'],
						);
					
					$newPrdts[] = $pers;
					 
				 }
				 
			 }
			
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
				
				$arts[] = $result4['FAMILLE'];
			} */

			$stmtFamille = Articles::searchFamille();
			$familles = array();
			$pers1 = array();
			while ($result4 = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("FAMILLE"=>$result4['FAMILLE']
				);
				
				$familles[] = $pers1;
			}


			

        $this->render('newPrdt.index',compact('newPrdts','familles'));
		

     }
	
	public function archives(){
		
		$stmtNewPrdt = NewPrdt::all();
        $newPrdtsArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtNewPrdt, SQLSRV_FETCH_ASSOC)) {
			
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
					
					if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0  || strcmp('Archive   ', $result['statut']) == 0 ){
					
						$pers =  array("idNewPrdt"=>$result['idNewPrdt'],
							"nomEmetteur"=>$result['nomEmetteur'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$result['statut'],
							"famille"=>$result['famille'],
							"motivation"=>$result['motivation'],
							"observationChefLigne"=>$result['observationChefLigne'],
							"agence"=>$agence['designation'],
						);
						
						$newPrdtsArchives[] = $pers;
					}
					
				}
		
		$this->render('newPrdt.archives',compact('newPrdtsArchives'));
		
	}
	
	public function ajouterNewPrdt(){
		
        header('content-type: application/json');
        $result = [];
		
			$auth = App::getDBAuth();
			$session = Session::getInstance();
			
			if(isset($_POST['famillePrdt']) && isset($_POST['designationPrdt']) && isset($_POST['emetteurPrdt']) && isset($_POST['motivationPrdt']) 
				&& isset($_POST['caracteristiquesPrdt']) && isset($_POST['qtiteCmdPrdt']) && isset($_POST['clientsPrdt']) 
			    && isset($_POST['prixVenteNewPrdt']) && isset($_POST['veilleNewPrdt']) && isset($_FILES['imagePrdt']) && isset($_FILES['bonCdeNewPrdt'])){
			
				$famillePrdt = explode(" ",$_POST['famillePrdt']);
				$designationPrdt = $_POST['designationPrdt'];
				$emetteurPrdt = $_POST['emetteurPrdt'];
				$motivationPrdt = $_POST['motivationPrdt'];
				$caracteristiquesPrdt = $_POST['caracteristiquesPrdt'];
				$qtiteCmdPrdt = $_POST['qtiteCmdPrdt'];
				$clientsPrdt = $_POST['clientsPrdt'];
				$prixVenteNewPrdt = $_POST['prixVenteNewPrdt'];
				$veilleNewPrdt = $_POST['veilleNewPrdt'];
				$bonCdeNewPrdt = $_FILES['bonCdeNewPrdt'];
				$imagePrdt = $_FILES['imagePrdt'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($famillePrdt) && !empty($designationPrdt) && !empty($emetteurPrdt) && !empty($motivationPrdt) && !empty($caracteristiquesPrdt) 
					&& !empty($qtiteCmdPrdt) && !empty($clientsPrdt) && !empty($prixVenteNewPrdt) && !empty($veilleNewPrdt)
					&& !empty($bonCdeNewPrdt) && !empty($imagePrdt)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
							
							// contraindre l'extenxion de l'image
							$extension = explode('.',$_FILES['imagePrdt']['name']);
							
							$extensions = 'jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF';
							
							// contraindre l'extenxion du bon de commande
							$extensionBon = explode('.',$_FILES['bonCdeNewPrdt']['name']);
							
							$extensionsBon = 'pdf,PDF';
							
							// var_dump($extension);
							
							if(in_array($extension[1] ,explode(',',$extensions)) && in_array($extensionBon[1] ,explode(',',$extensionsBon))) {
								
								// pour telecharger la piece jointe pour le nouveau produit 
								move_uploaded_file($_FILES['imagePrdt']['tmp_name'], 'PhotosNewPrdts/' . basename($_FILES['imagePrdt']['name']));
								
								// pour telecharger la piece jointe pour le bon de commande 
								move_uploaded_file($_FILES['bonCdeNewPrdt']['tmp_name'], 'BonsNewPrdts/' . basename($_FILES['bonCdeNewPrdt']['name']));
								
													// save($dateEntree,$designation,$famille,$nomEmetteur,$idUser,$motivation,$imagePrdt,$caracteristiques,$qtiteCmd,$clientsPotentiel,$prixVenteCompetitif,$veille,$bonCde,$id = null)
								$addNewPrdt = NewPrdt::save($today,$designationPrdt,$famillePrdt[0],$emetteurPrdt,$user['idUser'],$motivationPrdt,$_FILES['imagePrdt']['name'],$caracteristiquesPrdt,(int)$qtiteCmdPrdt,$clientsPrdt,(int)$prixVenteNewPrdt,$veilleNewPrdt,$_FILES['bonCdeNewPrdt']['name']);
									if ($addNewPrdt === true) {
										$message = "L'article a bien été enregistré";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
								
							}else{
								
								$message = 'Veuillez renseigner une image avec la bonne extension ';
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
				$message = 'Une erreur est survenue, réessayer Plus ';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function detailNewPrdt(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],							
						"observationAchat"=>$result['observationAchat'],
						"agence"=>$result['designation'],
						"caracteristiques"=>$result['caracteristiques'],
						"qtiteCmd"=>$result['qtiteCmd'],
						"clientsPotentiel"=>$result['clientsPotentiel'],
						"prixVenteCompetitif"=>$result['prixVenteCompetitif'],
						"veille"=>$result['veille'],
						
							);
				}
				
				
            if(!empty($newPrdt)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($newPrdt['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Emetteur </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $newPrdt['nomEmetteur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $newPrdt['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Motivation</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['motivation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Caracterisques </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['caracteristiques'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite a commander </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['qtiteCmd'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix Vente Competitif </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['prixVenteCompetitif'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Clients Potentiels </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['clientsPotentiel'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Veilles effectuées </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['veille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Chef Ligne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['observationChefLigne'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $newPrdt['observationAchat'] .  '</span>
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

            $stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"imagePrdt"=>$result['imagePrdt'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newPrdt)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						
						 <img src="PhotosNewPrdts\\'.$newPrdt['imagePrdt'].'" width="300" height="300"> 
						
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
	
	public function miseJourNewPrdtChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newPrdt)){
				
                $content = '
					
					<form action="'.App::url('ajax.newPrdt.miseJourNewPrdt') .'" id="form-miseJourNewPrdt">
						<input type="hidden" id="idNewPrdt" value="'.$newPrdt['idNewPrdt'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNewPrdt" id="obsNewPrdt" name="obsNewPrdt"  placeholder="Description">'.$newPrdt['observationChefLigne'].'</textarea>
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
							
							var id = $("#idNewPrdt").val();
							var url = $(this).attr("action");
							var obsNewPrdt = $("#obsNewPrdt").val();
								
								if (id != " " && url != " " && obsNewPrdt != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNewPrdt="+obsNewPrdt,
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
	
	public function miseJourNewPrdt(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsNewPrdt'])){
				
				$id = $_POST['id'];
				$obsNewPrdt = $_POST['obsNewPrdt'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsNewPrdt'])){
					
					$stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"agence"=>$agence['designation'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($newPrdt)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addNewPrdt = NewPrdt::miseJourChef($obsNewPrdt,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'NewPrdt','Modification',$obsNewPrdt);
								if ($addNewPrdt === true) {
									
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
		
		public function statutNewPrdt(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
				$id = $_POST['id'];
				$statut = $_POST['statut'];
				
				if(!empty($_POST['id']) && !empty($_POST['statut'])){
					
					$stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"agence"=>$agence['designation'],
								);
				}
				
				if(!empty($newPrdt)){
						$addnewPrdt = NewPrdt::miseJourStatut($statut,$id);

							if ($addnewPrdt === true) {
								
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
	
	
	public function miseJourNewPrdtAchat(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"observationAchat"=>$result['observationAchat'],
						"agence"=>$agence['designation'],
								);
				}
				
				
            if(!empty($newPrdt)){
				
                $content = '
					
					<form action="'.App::url('ajax.newPrdt.miseJourNewPrdtAchatEdit') .'" id="form-miseJourNewPrdtAchatEdit">
						<input type="hidden" id="idNewPrdt" value="'.$newPrdt['idNewPrdt'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsNewPrdtAchat" id="obsNewPrdtAchat" name="obsNewPrdtAchat"  placeholder="Description">'.$newPrdt['observationAchat'].'</textarea>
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
					
						$( "#form-miseJourNewPrdtAchatEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idNewPrdt").val();
							var url = $(this).attr("action");
							var obsNewPrdtAchat = $("#obsNewPrdtAchat").val();
								
								if (id != " " && url != " " && obsNewPrdtAchat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsNewPrdtAchat="+obsNewPrdtAchat,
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
	
	public function miseJourNewPrdtAchatEdit(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsNewPrdtAchat'])){
				
				$id = $_POST['id'];
				$obsNewPrdtAchat = $_POST['obsNewPrdtAchat'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsNewPrdtAchat'])){
					
					$stmt = NewPrdt::searchById($id);
				$newPrdt = array();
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
				
					$newPrdt = array("idNewPrdt"=>$result['idNewPrdt'],
						"nomEmetteur"=>$result['nomEmetteur'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"famille"=>$result['famille'],
						"motivation"=>$result['motivation'],
						"observationChefLigne"=>$result['observationChefLigne'],
						"observationAchat"=>$result['observationAchat'],
						"agence"=>$agence['designation'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($newPrdt)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addNewPrdt = NewPrdt::miseJourAchat($obsNewPrdtAchat,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'NewPrdt','Modification',$obsNewPrdtAchat);
								if ($addNewPrdt === true) {
									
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
	

	
}

?>