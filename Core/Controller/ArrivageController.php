<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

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
use Core\Database\Arrivage;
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

class ArrivageController extends AppController{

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
		
		$stmtArrivage = Arrivage::all();
		$arrivages = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtArrivage, SQLSRV_FETCH_ASSOC)) {
			
			// $stmt = User::searchById($result['idUser']);
				// $user1 = array();
				// while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					// $user1 = array("idUser"=>$result1['idUser'],
						// "login"=>$result1['login'],
						// "agence"=>$result1['agence'],
					// );
				// }
				
				// $stmtAgence = Agence::searchById($user1['agence']);
				// $agence = array();
				// while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					// $agence = array(
						// "id" => $result2['idAgence'],
						// "designation" => $result2['designation'],
					// );
				// }
				 
				 if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
				 
					$pers =  array("idArrivage"=>$result['idArrivage'],
							"codeArticle"=>$result['codeArticle'],
							"codeX3"=>$result['codeX3'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"qtite"=>$result['qtite'],
							"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
							"dateEntree"=>$result['dateEntree'],
							"observationsAchat"=>$result['observationsAchat'],
							"statut"=>$result['statut'],
							//"login"=>$agence['designation'],
						);
					
					$arrivages[] = $pers;
					 
				 }
			
		}
		
		$this->render('arrivage.index',compact('arrivages'));
		
    }
	
		public function archives(){
		
		    $stmtArrivage = Arrivage::all();
			$arrivagesArchives = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtArrivage, SQLSRV_FETCH_ASSOC)) {
				
				// $stmt = User::searchById($result['idUser']);
				// $user1 = array();
				// while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					// $user1 = array("idUser"=>$result1['idUser'],
						// "login"=>$result1['login'],
						// "agence"=>$result1['agence'],
					// );
				// }
				
				// $stmtAgence = Agence::searchById($user1['agence']);
				// $agence = array();
				// while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					// $agence = array(
						// "id" => $result2['idAgence'],
						// "designation" => $result2['designation'],
					// );
				// }
					
				if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule    ', $result['statut']) == 0 ){
				
					$pers =  array("idArrivage"=>$result['idArrivage'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"qtite"=>$result['qtite'],
							"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
							"dateEntree"=>$result['dateEntree'],
							"observationsAchat"=>$result['observationsAchat'],
							"statut"=>$result['statut'],
							//"login"=>$agence['designation'],
							);
							
					$arrivagesArchives[] = $pers;
				
				}
				
			}
		
		$this->render('arrivage.archives',compact('arrivagesArchives'));
		
	}
	
	public function ajouterArrivage(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
				/*   'codeArrivage='+codeArrivage+'&designationArrivage='+designationArrivage+'&familleArrivage='+familleArrivage
				   +'&qtiteArrivage='+qtiteArrivage+'&DateProbableArr='+DateProbableArr+'&observationArrivage='+observationArrivage   */
				 
			if(isset($_POST['codeArrivage']) && isset($_POST['designationArrivage']) && isset($_POST['familleArrivage']) 
				&& isset($_POST['qtiteArrivage']) && isset($_POST['DateProbableArr']) && isset($_POST['observationArrivage'])){
				
				$codeArrivage = explode(" ",$_POST['codeArrivage']);
				$designationArrivage = $_POST['designationArrivage'];
				$familleArrivage = $_POST['familleArrivage'];
				$qtiteArrivage = $_POST['qtiteArrivage'];
				$DateProbableArr = $_POST['DateProbableArr'];
				$observationArrivage = $_POST['observationArrivage'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArrivage) && !empty($designationArrivage) && !empty($familleArrivage)
					&& !empty($qtiteArrivage) && !empty($DateProbableArr) && !empty($observationArrivage) ){
					
					if (strcmp($designationArrivage,'undefined') !== 0 && strcmp($familleArrivage,'undefined') !== 0){
						
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
								$stmt = Arrivage::searchArticle($codeArrivage[0]);
									$ArrivageExists = array();
									$pers = array();
									while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
									
										$ArrivageExists = array("idArrivage"=>$result['idArrivage'],
															"codeArticle"=>$result['codeArticle'],
															"designation"=>$result['designation'],
															"famille"=>$result['famille'],
															"qtite"=>$result['qtite'],
															"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
															"dateEntree"=>$result['dateEntree'],
															"observationsAchat"=>$result['observationsAchat'],
															"statut"=>$result['statut'],
															"login"=>$agence['designation'],
																);
											
									}
									
									if (empty($ArrivageExists)){
														//       save($dateEntree,$code,$designation,$famille,$qtiteArrivage,$observations,$dateProbable,$statut,$idUser,$id = null)
										$addArrivage = Arrivage::save($today,$codeArrivage[0],$designationArrivage,$familleArrivage,$qtiteArrivage,$observationArrivage,$DateProbableArr,'En cours',$user['idUser']);
										if ($addArrivage === true) {
											$message = "L'arrivage a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}	
										
									}else{
										
										$message = 'Cette article est deja en cours de traitement';
										$result = array("statuts" => 1, "mes" => $message);
										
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


	public function detailsArrivage(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Arrivage::searchById($id);
				$arrivage = array();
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
						
							$arrivage =  array("idArrivage"=>$result['idArrivage'],
									"codeArticle"=>$result['codeArticle'],
									"codeX3"=>$result['codeX3'],
									"designation"=>$result['designation'],
									"famille"=>$result['famille'],
									"qtite"=>$result['qtite'],
									"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
									"dateEntree"=>$result['dateEntree'],
									"observationsAchat"=>$result['observationsAchat'],
									"statut"=>$result['statut'],
									"observationsArrivage"=>$result['observationsArrivage'],
									"dateEffectiveArrivee"=>$result['dateEffectiveArrivee'],
									"login"=>$agence['designation'],
								);	
						
				}
				
				$dateEffective = 'Aucune pour le moment';
				
				if(!empty($arrivage['dateEffectiveArrivee'])){
					
					$dateEffective = date('d-m-Y',date_timestamp_get($arrivage['dateEffectiveArrivee']));
				}
				
				
            if(!empty($arrivage)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($arrivage['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $arrivage['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code X3 </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $arrivage['codeX3'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $arrivage['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $arrivage['famille'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Qtite en arrivage </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $arrivage['qtite'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Date probable </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($arrivage['dateProbaleArrivee'])) .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $arrivage['statut'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Observations Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $arrivage['observationsAchat'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Observations Apres arrivage </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $arrivage['observationsArrivage'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Date Effective d\'arrivage </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $dateEffective .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $arrivage['login'] .  '</span>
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
	

	public function statutArrivage(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Arrivage::searchById($id);
				$arrivage = array();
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
						
							$arrivage =  array("idArrivage"=>$result['idArrivage'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"famille"=>$result['famille'],
									"qtite"=>$result['qtite'],
									"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
									"dateEntree"=>$result['dateEntree'],
									"observationsAchat"=>$result['observationsAchat'],
									"statut"=>$result['statut'],
									"login"=>$agence['designation'],
								);	
				}
				
				if(!empty($arrivage)){
					
						$addAccord = Arrivage::miseJourStatut($statut,$id);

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
				
			  if(isset($_POST['codeArtArrivage'])){
			
				$codeArtArrivage = $_POST['codeArtArrivage'];
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtArrivage)){
					
					if (strcmp($codeArtArrivage,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($codeArtArrivage);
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
	
	
	public function ajouterArticleArrivages() {
			
			header('content-type: application/json');
			$result = [];
			
			if(isset($_POST['dateProArrivageArt']) && !empty($_POST['dateProArrivageArt']) 
				&& isset($_POST['CommentaireArrivageArt']) && !empty($_POST['CommentaireArrivageArt']) 
				&& isset($_FILES['fichierArrivage']) && !empty($_FILES['fichierArrivage'])){
			
				$extension = pathinfo($_FILES['fichierArrivage']['name'], PATHINFO_EXTENSION);
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
			if($extension == 'xlsx' || $extension == 'xls'){
				
				// var_dump($_FILES['fichierArrivage']['name']);
				
				move_uploaded_file($_FILES['fichierArrivage']['tmp_name'], 'Arrivages/' . basename($_FILES['fichierArrivage']['name']));
					
				$fichierArrivage = $_FILES['fichierArrivage']['name'];
				$dateProArrivageArt = $_POST['dateProArrivageArt'];
				$CommentaireArrivageArt = $_POST['CommentaireArrivageArt'];
				
				// $excelReader = \PHPExcel_IOFactory::createReaderForFile('Veilles2080Articles/'.$fichierArt);
				
				$excelReader = \PHPExcel_IOFactory::createReaderForFile('Arrivages/'.$fichierArrivage);
				$excelObj = $excelReader->load('Arrivages/'.$fichierArrivage);
				$worksheet = $excelObj->getActiveSheet();
				$lastRow = $worksheet->getHighestRow();
				
				$codeSage = (string)$worksheet->getCell('A1')->getValue();
				$codex3 = (string)$worksheet->getCell('B1')->getValue();
				$designation = (string)$worksheet->getCell('C1')->getValue();
				$qtite = (string)$worksheet->getCell('D1')->getValue();
				
					if(strcmp($codeSage, 'CodeSage') == 0 && strcmp($codex3, 'CodeX3') == 0 
					&& strcmp($designation, 'Designation') == 0 && strcmp($qtite, 'QTE') == 0){
						
						$nbreItem = 0;
						$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
							$nbreItem = $nbreItem + 1;
							
							$codeSage = (string)$worksheet->getCell('A'.$row)->getValue();
							$codex3 = (string)$worksheet->getCell('B'.$row)->getValue();
							$designation = (string)$worksheet->getCell('C'.$row)->getValue();
							$qtite = (string)$worksheet->getCell('D'.$row)->getValue();
							
							$nbreCodeX3 = strlen($codex3);
							
							$ecart = 15 - $nbreCodeX3;
							
							$bonCodeX3 =  $codex3 . str_repeat(" ", $ecart);
							
											//  oldArticle($codex3)
							$stmt = Arrivage::oldArticle($bonCodeX3);
							
							$oldArticle = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$oldArticle =  array("idArrivage"=>$result['idArrivage'],
												"codeArticle"=>$result['codeArticle'],
												"CodeX3"=>$result['codeX3'],
												"designation"=>$result['designation'],
												"famille"=>$result['famille'],
												"qtite"=>$result['qtite'],
												"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
												"dateEntree"=>$result['dateEntree'],
												"observationsAchat"=>$result['observationsAchat'],
												);
							}
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");

							// var_dump($oldArticle);
							// var_dump($codeSage);
							// var_dump($codex3);
							// die();
							
							
							if(empty($oldArticle)){

								//       			save($dateEntree,$codeX3,$code,$designation,$famille,$qtiteArrivage,$observations,$dateProbable,$statut,$idUser,$id = null)	
								$addArrivage = Arrivage::save($today,$codex3,$codeSage,$designation,'',$qtite,$CommentaireArrivageArt,$dateProArrivageArt,'En cours',$user['idUser']);
										
								if ($addArrivage == TRUE) {
									$message = "L'enregistrement a ete bien effectue";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
								
							}else{
								// var_dump('Test de fonctionnement 2');
								//       			save($dateEntree,$codeX3,$code,$designation,$famille,$qtiteArrivage,$observations,$dateProbable,$statut,$idUser,$id = null)	
								$addArrivage = Arrivage::save(date('Y-m-d',date_timestamp_get($oldArticle['dateEntree'])),$codex3,$codeSage,$designation,'',$qtite,$CommentaireArrivageArt,$dateProArrivageArt,'En cours',$user['idUser'],$oldArticle['idArrivage']);
								
								if ($addArrivage == TRUE) {
									$message = "L'enregistrement a ete bien effectue";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
								
							}
					
						}
							// var_dump('Test de fonctionnement 1');
							
							if ($nbreItem == $nbreItemTotal) {
								// var_dump('Test de fonctionnement 02');
								
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								//var_dump('Test de fonctionnement 03');
								
								$message = "Tout les éléments non pas été enregistré ";
								$result = array("statuts" => 1, "mes" => $message);
							}
						
					}else{
						
						$message = "Le document excel n'est pas conforme, merci de verifier le document ";
						$result = array("statuts" => 1, "mes" => $message);
					}		  
				 
				 }else{
					 
					 $message = "Veuillez entrer un document excel ";
					 $result = array("statuts" => 1, "mes" => $message);
				  
				  }
				
		    }
			
			// var_dump($result);
			
			echo json_encode($result);
		}


	public function miseJourArticleArrivages() {
			
			header('content-type: application/json');
			$result = [];
			
			if(isset($_POST['dateEffectiveArrivage']) && !empty($_POST['dateEffectiveArrivage']) 
				&& isset($_POST['CommentaireMiseJourArrivage']) && !empty($_POST['CommentaireMiseJourArrivage']) 
				&& isset($_FILES['fichierMiseJourArrivage']) && !empty($_FILES['fichierMiseJourArrivage'])){
			
				$extension = pathinfo($_FILES['fichierMiseJourArrivage']['name'], PATHINFO_EXTENSION);
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
			if($extension == 'xlsx' || $extension == 'xls'){
				
				// var_dump($_FILES['fichierArrivage']['name']);
				
				move_uploaded_file($_FILES['fichierMiseJourArrivage']['tmp_name'], 'Arrivages/' . basename($_FILES['fichierMiseJourArrivage']['name']));
					
				$fichierArrivage = $_FILES['fichierMiseJourArrivage']['name'];
				$dateEffectiveArrivage = $_POST['dateEffectiveArrivage'];
				$CommentaireMiseJourArrivage = $_POST['CommentaireMiseJourArrivage'];
				
				// $excelReader = \PHPExcel_IOFactory::createReaderForFile('Veilles2080Articles/'.$fichierArt);
				
				$excelReader = \PHPExcel_IOFactory::createReaderForFile('Arrivages/'.$fichierArrivage);
				$excelObj = $excelReader->load('Arrivages/'.$fichierArrivage);
				$worksheet = $excelObj->getActiveSheet();
				$lastRow = $worksheet->getHighestRow();
				
				$codeSage = (string)$worksheet->getCell('A1')->getValue();
				$codex3 = (string)$worksheet->getCell('B1')->getValue();
				$designation = (string)$worksheet->getCell('C1')->getValue();
				$qtite = (string)$worksheet->getCell('D1')->getValue();
				$statut = (string)$worksheet->getCell('E1')->getValue();
				
					if(strcmp($codeSage, 'CodeSage') == 0 && strcmp($codex3, 'CodeX3') == 0 
					&& strcmp($designation, 'Designation') == 0 && strcmp($qtite, 'QTE') == 0 && strcmp($statut, 'STATUT') == 0){
						
						$nbreItem = 0;
						$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
							$nbreItem = $nbreItem + 1;
							
							$codeSage = (string)$worksheet->getCell('A'.$row)->getValue();
							$codex3 = (string)$worksheet->getCell('B'.$row)->getValue();
							$designation = (string)$worksheet->getCell('C'.$row)->getValue();
							$qtite = (string)$worksheet->getCell('D'.$row)->getValue();
							$statut = (string)$worksheet->getCell('E'.$row)->getValue();
							
							$nbreCodeX3 = strlen($codex3);
							
							$ecart = 15 - $nbreCodeX3;
							
							$bonCodeX3 =  $codex3 . str_repeat(" ", $ecart);
							
											//  miseJourArrivage($statut,$codex3)
							$stmt = Arrivage::searchArticleArrivage('En cours  ',$bonCodeX3);
							
							$oldArticle = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$oldArticle =  array("idArrivage"=>$result['idArrivage'],
												"codeArticle"=>$result['codeArticle'],
												"CodeX3"=>$result['codeX3'],
												"designation"=>$result['designation'],
												"famille"=>$result['famille'],
												"qtite"=>$result['qtite'],
												"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
												"dateEntree"=>$result['dateEntree'],
												"observationsAchat"=>$result['observationsAchat'],
												);
							}
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");
							

							if(!empty($oldArticle)){
								// var_dump($oldArticle);
								// die();
								//       	             ($statut,$observationsArrivage,$dateEffectiveArrivee,$codex3)			
							$addArrivage = Arrivage::miseJourArrivage('Termine',$CommentaireMiseJourArrivage,$dateEffectiveArrivage,$oldArticle['idArrivage']);
										
								if ($addArrivage == TRUE) {
									$message = "L'enregistrement a ete bien effectue";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
								
							}
						}
							// var_dump('Test de fonctionnement 1');
							
							if ($nbreItem == $nbreItemTotal) {
								// var_dump('Test de fonctionnement 02');
								
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								//var_dump('Test de fonctionnement 03');
								
								$message = "Tout les éléments non pas été enregistré ";
								$result = array("statuts" => 1, "mes" => $message);
							}
						
					}else{
						
						$message = "Le document excel n'est pas conforme, merci de verifier le document ";
						$result = array("statuts" => 1, "mes" => $message);
					}		  
				 
				 }else{
					 
					 $message = "Veuillez entrer un document excel ";
					 $result = array("statuts" => 1, "mes" => $message);
				  
				  }
				
		    }
			
			// var_dump($result);
			
			echo json_encode($result);
		}
	
}

?>