<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\RelanceClt;
use Core\Database\Campagne;
use Core\Database\Logs;
use Core\Database\Representants1;
use Core\Database\Clients;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\Accord;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Database\ArticlesPrix;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class AccordController extends AppController{

   public function index(){
	
		//pour la condition de la page d'erreur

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
			
			$stmtAccord = Accord::all();
			$accords = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAccord, SQLSRV_FETCH_ASSOC)) {
				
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
					
					if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
				
						if($agenceUser['id'] == $agence['id']){
							
							$pers =  array("idAccord"=>$result['idAccord'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"pilote"=>$result['pilote'],
								"client"=>$result['client'],
								"prixGrosActuel"=>$result['prixGrosActuel'],
								"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
								"prixSouhaite"=>$result['prixSouhaite'],
								"motivationVendeur"=>$result['motivationVendeur'],
								"dateEntree"=>$result['dateEntree'],
								"dateAccord"=>$result['dateAccord'],
								"prixValide"=>$result['prixValide'],
								"valideur"=>$result['valideur'],
								"observation"=>$result['observation'],
								"observationCcial"=>$result['observationCcial'],
								"statut"=>$result['statut'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
							
							$accords[] = $pers;
						}
					}
					
				 }else{
					 
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$pers =  array("idAccord"=>$result['idAccord'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"pilote"=>$result['pilote'],
								"client"=>$result['client'],
								"prixGrosActuel"=>$result['prixGrosActuel'],
								"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
								"prixSouhaite"=>$result['prixSouhaite'],
								"motivationVendeur"=>$result['motivationVendeur'],
								"dateEntree"=>$result['dateEntree'],
								"dateAccord"=>$result['dateAccord'],
								"prixValide"=>$result['prixValide'],
								"valideur"=>$result['valideur'],
								"observation"=>$result['observation'],
								"observationCcial"=>$result['observationCcial'],
								"statut"=>$result['statut'],
								"agence"=>$agence['designation'],
								"login"=>$user1['login'],
							);
						
						$accords[] = $pers;
						 
					 }
				 }
				
			}
			
			$this->render('accord.index',compact('accords'));
		// }
    }
	
		public function archives(){
		
		    $stmtAccord = Accord::all();
			$accordsArchives = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAccord, SQLSRV_FETCH_ASSOC)) {
				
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
				
					
				if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 || strcmp('Archive        ', $result['statut']) == 0 ){
				
					$pers =  array("idAccord"=>$result['idAccord'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"pilote"=>$result['pilote'],
						"client"=>$result['client'],
						"prixGrosActuel"=>$result['prixGrosActuel'],
						"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
						"prixSouhaite"=>$result['prixSouhaite'],
						"motivationVendeur"=>$result['motivationVendeur'],
						"dateEntree"=>$result['dateEntree'],
						"dateAccord"=>$result['dateAccord'],
						"prixValide"=>$result['prixValide'],
						"valideur"=>$result['valideur'],
						"observation"=>$result['observation'],
						"observationCcial"=>$result['observationCcial'],
						"statut"=>$result['statut'],
						"agence"=>$agence['designation'],
							);
							
					$accordsArchives[] = $pers;
				
				}
				
			}
		
		$this->render('accord.archives',compact('accordsArchives'));
		
	}
	
	public function ajouterAccord(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				 
			if(isset($_POST['codeArtAccord']) && isset($_POST['designationAccord']) && isset($_POST['prixGrosActuel']) && isset($_POST['prixDemiGrosActuel']) && isset($_POST['piloteAccord']) && isset($_POST['ClientAccord']) && isset($_POST['prixSouhaite']) && isset($_POST['motivation'])){
				
				$codeArtAccord = $_POST['codeArtAccord'];
				$designationAccord = $_POST['designationAccord'];
				$prixGrosActuel = $_POST['prixGrosActuel'];
				$prixDemiGrosActuel = $_POST['prixDemiGrosActuel'];
				$piloteAccord = $_POST['piloteAccord'];
				$ClientAccord = $_POST['ClientAccord'];
				$prixSouhaite = $_POST['prixSouhaite'];
				$motivation = $_POST['motivation'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtAccord) && !empty($designationAccord) && !empty($prixGrosActuel) && !empty($prixDemiGrosActuel) && !empty($piloteAccord) && !empty($ClientAccord) && !empty($prixSouhaite) && !empty($motivation)){
					
					if (strcmp($designationAccord,'undefined') !== 0 && strcmp($prixGrosActuel,'undefined') !== 0 && strcmp($prixDemiGrosActuel,'undefined') !== 0){
					
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
															
									$addAccord = Accord::save($codeArtAccord,$designationAccord,$piloteAccord,$ClientAccord,(int)$prixGrosActuel,(int)$prixDemiGrosActuel,(int)$prixSouhaite,$motivation,$today,$user['idUser'],0,'Proposition');
										if ($addAccord === true) {
											$message = "L'accord a bien été enregistré";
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
							
							$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
							$result = array("statuts" => 1,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires 22';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 11';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }


	public function detailsAccord(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($accord)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($accord['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $accord['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $accord['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Prix de Gros </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $accord['prixGrosActuel'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Prix de demi gros </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $accord['prixDemiGrosActuel'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Pilote </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $accord['pilote'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Client </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $accord['client'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Prix souhaite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['prixSouhaite'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Motivation du vendeur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['motivationVendeur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix valide </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['prixValide'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Valideur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['valideur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Ccial </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['observationCcial'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['statut'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $accord['login'] .  '</span>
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
	
	public function miseJourAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
			$id = $_POST['id'];
			
            $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($accord)){
				
                $content = '
					
					<form action="'.App::url('ajax.accord.miseJourAgenceEdit') .'" id="form-miseJourAgence">
						<input type="hidden" id="idAccord" value="'.$accord['idAccord'].'" />
						
						<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8"> Valideur </label>
									
									<input type="Text" class="form-control valideur" id="valideur" name="valideur"  value="'.$accord['valideur'].'"  placeholder="Entrer le nom du valideur " />
									
									<label for="form-field-8"> Prix valide </label>
									
									<input type="Text" class="form-control prixValide" id="prixValide" name="prixValide"  value="'.$accord['prixValide'].'"  placeholder="Entrer les realisations" />
									
									<label for="form-field-8">Observation Valideur</label>

									<textarea class="form-control observationVal" id="observationVal" name="observationVal"  placeholder="Description">'.$accord['observation'].'</textarea>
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
					
						$( "#form-miseJourAgence" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAccord").val();
							var url = $(this).attr("action");
							var valideur = $("#valideur").val();
							var prixValide = $("#prixValide").val();
							var observationVal = $("#observationVal").val();
								
								if (id != " " && url != " " && valideur != " "  && prixValide != " "  && observationVal != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&valideur="+valideur+"&prixValide="+prixValide+"&observationVal="+observationVal,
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
	
 	public function miseJourAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['valideur']) && isset($_POST['prixValide']) && isset($_POST['observationVal'])){
			
            $id = $_POST['id'];
            $valideur = $_POST['valideur'];
            $prixValide = $_POST['prixValide'];
            $observationVal = $_POST['observationVal'];
			
            if(!empty($_POST['id']) && !empty($_POST['valideur']) && !empty($_POST['prixValide']) && !empty($_POST['observationVal'])){
				
                $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($accord)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
											
						$addAccord = Accord::miseJourAgence($prixValide,$valideur,$observationVal,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'Accord','Modification',$prixValide.'-'.$valideur.'-'.$observationVal);
						
							if ($addAccord === true) {
								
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
			
            $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($accord)){
				
                $content = '
					
					<form action="'.App::url('ajax.accord.miseJourCcialEdit') .'" id="form-miseJourCcial">
						<input type="hidden" id="idAccord" value="'.$accord['idAccord'].'" />
						
						<div class="row">
								<div class="col-sm-12">
									
									<label for="form-field-8">Observation Commercial</label>

									<textarea class="form-control observationCcial" id="observationCcial" name="observationCcial"  placeholder="Description">'.$accord['observationCcial'].'</textarea>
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
					
						$( "#form-miseJourCcial" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAccord").val();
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
	
 	public function miseJourCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['observationCcial'])){
			
            $id = $_POST['id'];
            $observationCcial = $_POST['observationCcial'];
			
            if(!empty($_POST['id']) && !empty($_POST['observationCcial'])){
				
                $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($accord)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
											
						$addAccord = Accord::miseJourCcial($observationCcial,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'Accord','Modification',$observationCcial);
						
							if ($addAccord === true) {
								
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
	

	public function statutAccord(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($accord)){
					
						$addAccord = Accord::miseJourStatut($statut,$id);

							if ($addAccord === true) {
								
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
	
	public function miseJourAccordAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($accord)){
				
                $content = '
					
					<form action="'.App::url('ajax.accord.miseJourAccordAgenceEdit') .'" id="form-miseJourAccordAgenceEdit">
						<input type="hidden" id="idAccord" value="'.$accord['idAccord'].'" />
						
							<div class="row">
							<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<input type="Text" class="form-control" id="codeArtAccordEdit" name="codeArtAccord" value="'.$accord['codeArticle'].'"  placeholder="Entrer le code de l\'article" readonly />
											
							</div>
						
							<div class="col-sm-12">
								<label for="form-field-8">Designation Article</label>
							
								<input type="Text" class="form-control" id="designationAccordEdit" name="designationAccord" value="'.$accord['designation'].'"  placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Prix de gros Actuel</label>
							
								<input type="Text" class="form-control" id="prixGrosActuelEdit" name="prixGrosActuel" value="'.$accord['prixGrosActuel'].'"  placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Prix de demi Actuel</label>
							
								<input type="Text" class="form-control" id="prixDemiGrosActuelEdit" name="prixDemiGrosActuel" value="'.$accord['prixDemiGrosActuel'].'"  placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Pilote</label>
								
								<input type="Text" class="form-control" id="piloteAccordEdit" name="piloteAccord" value="'.$accord['pilote'].'"  placeholder="Entrer le nom du pilote"  />
								
								<label for="form-field-8">Client</label>
								
								<input type="Text" class="form-control" id="ClientAccordEdit" name="ClientAccord" value="'.$accord['client'].'"  placeholder="Entrer le nom du client"  />
								
								<label for="form-field-8"> Prix Souhaite </label>
								
								<input type="Text" class="form-control" id="prixSouhaiteEdit" name="prixSouhaite" value="'.$accord['prixSouhaite'].'"  placeholder="Entrer le prix souhaite par le client"  />
							</div>
							
							<div class="col-sm-12">
								
								<label for="form-field-8">Motivation du vendeur</label>
								
								<textarea class="form-control" id="motivationEdit" name="observation" placeholder="Description">'.$accord['motivationVendeur'].'</textarea>
								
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
					
					<script type="text/javascript">
					
						$( "#form-miseJourAccordAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAccord").val();
							var url = $(this).attr("action");
							var piloteAccordEdit = $("#piloteAccordEdit").val();
							var ClientAccordEdit = $("#ClientAccordEdit").val();
							var prixSouhaiteEdit = $("#prixSouhaiteEdit").val();
							var motivationEdit = $("#motivationEdit").val();
								
								if (id != "" && url != "" && piloteAccordEdit != ""  && ClientAccordEdit != ""  && prixSouhaiteEdit != ""  && motivationEdit != "" ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&piloteAccordEdit="+piloteAccordEdit+"&ClientAccordEdit="+ClientAccordEdit+"&prixSouhaiteEdit="+prixSouhaiteEdit+"&motivationEdit="+motivationEdit,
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
	
	public function miseJourAccordAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['piloteAccordEdit']) && isset($_POST['ClientAccordEdit']) && isset($_POST['prixSouhaiteEdit']) && isset($_POST['motivationEdit'])){
			
            $id = $_POST['id'];
            $piloteAccordEdit = $_POST['piloteAccordEdit'];
            $ClientAccordEdit = $_POST['ClientAccordEdit'];
            $prixSouhaiteEdit = $_POST['prixSouhaiteEdit'];
            $motivationEdit = $_POST['motivationEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['piloteAccordEdit']) && !empty($_POST['ClientAccordEdit']) && !empty($_POST['prixSouhaiteEdit']) && !empty($_POST['motivationEdit'])){
				
                $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"idUser"=>$result['idUser'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($accord)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
											
						$addAccord = Accord::save($accord['codeArticle'],$accord['designation'],$piloteAccordEdit,$ClientAccordEdit,$accord['prixGrosActuel'],$accord['prixDemiGrosActuel'],$prixSouhaiteEdit,$motivationEdit,$today,$accord['idUser'],$id);
						
							if ($addAccord === true) {
								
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
				
			  if(isset($_POST['codeArtAccord'])){
			
				$codeArtAccord = $_POST['codeArtAccord'];
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtAccord)){
					
					if (strcmp($codeArtAccord,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($codeArtAccord);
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