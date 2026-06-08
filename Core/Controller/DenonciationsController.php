<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Agence;
use Core\Database\Chauffeurs;
use Core\Database\Denonciations;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class DenonciationsController extends AppController{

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
			
		$stmtAgence = Agence::all();
		$agences = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idAgence'],
				"designation" => $result['designation'],
			);
			$agences[] = $pers;
		}
		
		$stmtChauffeur = Chauffeurs::all();
		$chauffeurs = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idChauffeurs'],
				"nomChauffeurs" => $result['nomChauffeurs'],
				"region" => $result['region'],
			);
			$chauffeurs[] = $pers;
		}
			
		$stmtDenonciation = Denonciations::all();
		$denonciations = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtDenonciation, SQLSRV_FETCH_ASSOC)) {
			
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
					
					if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
						$stmtAgenceCon = Agence::searchById($result['idAgenceConserne']);
						$agenceCon = array();
						while ($result3= sqlsrv_fetch_array($stmtAgenceCon, SQLSRV_FETCH_ASSOC)) {
							$agenceCon = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
						
						$stmtChauffeur = Chauffeurs::searchById($result['idChauffeurs']);
						$chauffeur = array();
						while ($result3= sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
							$chauffeur = array(
								"id" => $result3['idChauffeurs'],
								"nomChauffeurs" => $result3['nomChauffeurs'],
								"region" => $result3['region'],
							);
						}
						
      
						$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateArrivee"=>$result['dateArrivee'],
							"observations"=>$result['observations'],
							"nomConstatateur"=>$result['nomConstatateur'],
							"agenceCon"=>$agenceCon['designation'],
							"agence"=>$agence['designation'],
							"chauffeur"=>$chauffeur['nomChauffeurs'],
							"statut"=>$result['statut'],
							"login"=>$user1['login'],
						);
						
						$denonciations[] = $pers;
					}
					
				}
				
			 }else{
				 
				 if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
						$stmtAgenceCon = Agence::searchById($result['idAgenceConserne']);
						$agenceCon = array();
						while ($result3= sqlsrv_fetch_array($stmtAgenceCon, SQLSRV_FETCH_ASSOC)) {
							$agenceCon = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
						
						$stmtChauffeur = Chauffeurs::searchById($result['idChauffeurs']);
						$chauffeur = array();
						while ($result3= sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
							$chauffeur = array(
								"id" => $result3['idChauffeurs'],
								"nomChauffeurs" => $result3['nomChauffeurs'],
								"region" => $result3['region'],
							);
						}
						
      
						$pers =  array("idDenonciations"=>$result['idDenonciations'],
							"dateEntree"=>$result['dateEntree'],
							"dateArrivee"=>$result['dateArrivee'],
							"observations"=>$result['observations'],
							"nomConstatateur"=>$result['nomConstatateur'],
							"agenceCon"=>$agenceCon['designation'],
							"agence"=>$agence['designation'],
							"chauffeur"=>$chauffeur['nomChauffeurs'],
							"statut"=>$result['statut'],
							"login"=>$user1['login'],
						);
						
						$denonciations[] = $pers;
					}
				 }
		}
	
	$this->render('denonciations.index',compact('denonciations','agences','chauffeurs'));
		
    }
	
	public function archives(){
		
		$stmtBonNonLivre = BonNonLivre::all();
        $BonNonLivresArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtBonNonLivre, SQLSRV_FETCH_ASSOC)) {
			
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
				
				$stmtAgenceL = Agence::searchById($result['agenceDestinatrice']);
				$agenceL = array();
				while ($result3= sqlsrv_fetch_array($stmtAgenceL, SQLSRV_FETCH_ASSOC)) {
					$agenceL = array(
						"id" => $result3['idAgence'],
						"designation" => $result3['designation'],
					);
				}
				
					 if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 ){
					
						$pers =  array("idBonNonLivre"=>$result['idBonNonLivre'],
							"dateEntree"=>$result['dateEntree'],
							"dateEmission"=>$result['dateEmission'],
							"numeroBon"=>$result['numeroBon'],
							"agenceDestinatrice"=>$agenceL['designation'],
							"agence"=>$agence['designation'],
							"dateLivraison"=>$result['dateLivraison'],
							"dateSaisie"=>$result['dateSaisie'],
							"chaffeur"=>$result['chaffeur'],
							"observationLivraison"=>$result['observationLivraison'],
							"statut"=>$result['statut'],
							"observation"=>$result['observation'],
						);
						
						$BonNonLivresArchives[] = $pers;
					}
					
				}
		
		$this->render('BonNonLivre.archives',compact('BonNonLivresArchives'));
		
	}
	
	public function detailDenonciations(){
        header('content-type: application/json');
        $result = [];
        
        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];
			
                $stmt = Denonciations::searchById($id);
				$denonciation = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					    $stmtAgenceCon = Agence::searchById($result['idAgenceConserne']);
						$agenceCon = array();
						while ($result3= sqlsrv_fetch_array($stmtAgenceCon, SQLSRV_FETCH_ASSOC)) {
							$agenceCon = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
						
						$stmtChauffeur = Chauffeurs::searchById($result['idChauffeurs']);
						$chauffeur = array();
						while ($result3= sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
							$chauffeur = array(
								"id" => $result3['idChauffeurs'],
								"nomChauffeurs" => $result3['nomChauffeurs'],
								"region" => $result3['region'],
							);
						}
						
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
						
      
						$denonciation =  array("idDenonciations"=>$result['idDenonciations'],
							"dateEntree"=>$result['dateEntree'],
							"dateArrivee"=>$result['dateArrivee'],
							"observations"=>$result['observations'],
							"nomConstatateur"=>$result['nomConstatateur'],
							"agenceCon"=>$agenceCon['designation'],
							"agence"=>$agence['designation'],
							"chauffeur"=>$chauffeur['nomChauffeurs'],
							"justifications"=>$result['justifications'],
							"obsJustificatifs"=>$result['obsJustificatifs'],
							"statut"=>$result['statut'],
						);
				}
				
                if(!empty($denonciation)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($denonciation['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'arrivée </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($denonciation['dateArrivee'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Chauffeur </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $denonciation['chauffeur'] .'</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence Conserne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $denonciation['agenceCon'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence Emettrice </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $denonciation['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $denonciation['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Justifications </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $denonciation['justifications'] . '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $denonciation['observations'] . '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation jutificatifs </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $denonciation['obsJustificatifs'] . '</span>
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
	
	public function addDenonciation(){
		
        header('content-type: application/json');
        $result = [];
			
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['dateArrivee']) && isset($_POST['nomConstatateur']) && isset($_POST['agenceConserne'])&& isset($_POST['chauffeur'])&& isset($_POST['obsDenonciation'])){
				
				//'dateArrivee='+dateArrivee+'&nomConstatateur='+nomConstatateur+'&agenceConserne='+agenceConserne+'&chauffeur='+chauffeur+'&obsDenonciation='+obsDenonciation,
			
				$dateArrivee = $_POST['dateArrivee'];
				$nomConstatateur = $_POST['nomConstatateur'];
				$agenceConserne = $_POST['agenceConserne'];
				$chauffeur = $_POST['chauffeur'];
				$obsDenonciation = $_POST['obsDenonciation'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($dateArrivee) && !empty($nomConstatateur) && !empty($agenceConserne) && !empty($chauffeur) && !empty($obsDenonciation)){
				
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
						
						// save($dateEntree,$dateArrivee,$observations,$nomConstatateur,$idAgenceConserne,$idChauffeurs,$statut,$idUser,$id = null)
						
						$addBonNonLivre = Denonciations::save($today,$dateArrivee,$obsDenonciation,$nomConstatateur,$agenceConserne,$chauffeur,'En cours',$user['idUser']);
							if ($addBonNonLivre === true) {
								$message = "L'element a été bien enregistre";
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
				
				$message = 'Une erreur est survenue, réessayer 1111';
				$result = array("statuts" => 1, "mes" => $message);
			}
       
			}else{
				$message = 'Une erreur est survenue, réessayer 22222 ';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function miseJourDenonciations(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
				$id = $_POST['id'];
                $stmt = Denonciations::searchById($id);
				$denonciation = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					    $stmtAgenceCon = Agence::searchById($result['idAgenceConserne']);
						$agenceCon = array();
						while ($result3= sqlsrv_fetch_array($stmtAgenceCon, SQLSRV_FETCH_ASSOC)) {
							$agenceCon = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
						
						$stmtChauffeur = Chauffeurs::searchById($result['idChauffeurs']);
						$chauffeur = array();
						while ($result3= sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
							$chauffeur = array(
								"id" => $result3['idChauffeurs'],
								"nomChauffeurs" => $result3['nomChauffeurs'],
								"region" => $result3['region'],
							);
						}
						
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
						
      
						$denonciation =  array("idDenonciations"=>$result['idDenonciations'],
							"dateEntree"=>$result['dateEntree'],
							"dateArrivee"=>$result['dateArrivee'],
							"observations"=>$result['observations'],
							"nomConstatateur"=>$result['nomConstatateur'],
							"agenceCon"=>$agenceCon['designation'],
							"agence"=>$agence['designation'],
							"chauffeur"=>$chauffeur['nomChauffeurs'],
							"justifications"=>$result['justifications'],
							"obsJustificatifs"=>$result['obsJustificatifs'],
							"statut"=>$result['statut'],
						);
				}
				
				$listeStatut  = ' ';
				
                    if (strcmp($denonciation['statut'],'En cours  ') == 0) {
                        $listeStatut .= " <option value='En cours' selected> En cours </option>";
                    } else {
                        $listeStatut .= " <option value='En cours'> En cours </option>";
                    }
					
					if (strcmp($denonciation['statut'],'Termine   ') == 0) {
                        $listeStatut .= " <option value='Termine' selected> Termine </option>";
                    } else {
                        $listeStatut .= " <option value='Termine'> Termine </option>";
                    }
					
					if (strcmp($denonciation['statut'],'Annule    ') == 0) {
                        $listeStatut .= " <option value='Annule' selected> Annule </option>";
                    } else {
                        $listeStatut .= " <option value='Annule'> Annule </option>";
                    }
				
				if(!empty($denonciation)){
					
						$content = '
					
					<form action="'. App::url("ajax.denonciations.miseJourDenonciationsEdit").'" id="form-miseJourDenonciationsEdit" enctype="multipart/form-data">
						<input type="hidden" id="idDenonciations" name="idDenonciations" value="'.$denonciation['idDenonciations'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Justifications</label>
									<input type="file" class="form-control" id="justifications" name="justifications" placeholder="piece jointes" required/>
								</div>
								<div class="col-sm-12">
									<label for="form-field-8">Statut</label>
										<select type="text" class="form-control" id="statutDenonciations" name="statutDenonciations" required>
											<option value="">Choisir le Statut</option>
											'.$listeStatut.'
										</select>
								</div>
								<div class="col-sm-12">
									<label for="form-field-8">Observation justifications</label>

									<textarea class="form-control obsJustificatifs" id="obsJustificatifs" name="obsJustificatifs"  placeholder="Description" required>'.$denonciation['obsJustificatifs'].'</textarea>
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
					
						$( "#form-miseJourDenonciationsEdit" ).on("submit", function(e) {
							e.preventDefault();
							
								var url = $(this).attr("action");
								var $form = $(this);
								var formdata = (window.FormData) ? new FormData($form[0]) : null;
								var data = (formdata !== null) ? formdata : $form.serialize();
								
								if (idDenonciations != " " && url != " " && obsJustificatifs != " " && statutDenonciations != " "){
									
								$.ajax({
									type: "post",
									url:  url,
									data: data,
									contentType: false,
									processData: false,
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


	public function miseJourDenonciationsEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['idDenonciations']) && isset($_POST['obsJustificatifs']) && isset($_POST['statutDenonciations'])){
				
            $id = $_POST['idDenonciations'];
            $justifications = $_FILES['justifications'];
            $obsJustificatifs = $_POST['obsJustificatifs'];
            $statutDenonciations = $_POST['statutDenonciations'];
			
			if(!empty($_POST['idDenonciations']) && !empty($_POST['obsJustificatifs']) && !empty($_POST['statutDenonciations'])){
				
				$id = $_POST['idDenonciations'];
                $stmt = Denonciations::searchById($id);
				$denonciation = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					    $stmtAgenceCon = Agence::searchById($result['idAgenceConserne']);
						$agenceCon = array();
						while ($result3= sqlsrv_fetch_array($stmtAgenceCon, SQLSRV_FETCH_ASSOC)) {
							$agenceCon = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
						
						$stmtChauffeur = Chauffeurs::searchById($result['idChauffeurs']);
						$chauffeur = array();
						while ($result3= sqlsrv_fetch_array($stmtChauffeur, SQLSRV_FETCH_ASSOC)) {
							$chauffeur = array(
								"id" => $result3['idChauffeurs'],
								"nomChauffeurs" => $result3['nomChauffeurs'],
								"region" => $result3['region'],
							);
						}
						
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
						
      
						$denonciation =  array("idDenonciations"=>$result['idDenonciations'],
							"dateEntree"=>$result['dateEntree'],
							"dateArrivee"=>$result['dateArrivee'],
							"observations"=>$result['observations'],
							"nomConstatateur"=>$result['nomConstatateur'],
							"agenceCon"=>$agenceCon['designation'],
							"agence"=>$agence['designation'],
							"chauffeur"=>$chauffeur['nomChauffeurs'],
							"justifications"=>$result['justifications'],
							"obsJustificatifs"=>$result['obsJustificatifs'],
							"statut"=>$result['statut'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($denonciation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
							
							if(empty($denonciation['justifications'])){
								
										move_uploaded_file($_FILES['justifications']['tmp_name'], 'DocumentsJutifs/' . basename($_FILES['justifications']['name']));
									//	public static function miseJour($justifications,$obsJustificatifs,$statut,$id)
										$addUpdate = Denonciations::miseJour($_FILES['justifications']['name'].'!',$obsJustificatifs,$statutDenonciations,$id);
										
										if ($addUpdate == TRUE) {
											$message = "L'enregistrement a ete bien effectue";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1, "mes" => $message);
											}
										
										
									}else{
										$jutificatifs = explode("!",$denonciation['justifications']);
										
										unlink('DocumentsJutifs/'.$jutificatifs[0]);
										
										move_uploaded_file($_FILES['justifications']['tmp_name'], 'DocumentsJutifs/' . basename($_FILES['justifications']['name']));
										// public static function miseJour($justifications,$obsJustificatifs,$statut,$id)
										$addUpdate = Denonciations::miseJour($_FILES['justifications']['name'].'!',$obsJustificatifs,$statutDenonciations,$id);
										
										if ($addUpdate == TRUE) {
											$message = "L'enregistrement a ete bien effectue";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1, "mes" => $message);
											}
										
										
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