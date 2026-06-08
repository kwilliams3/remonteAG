<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rotation;
use Core\Database\Rupture;
use Core\Database\Concurrent;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\VeilleFamille;
use Core\Database\RequeteVentes;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class VeilleFamilleController extends AppController{

   public function index(){
	   
	   if(isset($_POST['dateDebutStat']) && !empty($_POST['dateDebutStat']) 
		&& isset($_POST['dateFinStat']) && !empty($_POST['dateFinStat']) 
	    && isset($_POST['agenceFamille']) && !empty($_POST['agenceFamille'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$dateDebut = $_POST['dateDebutStat'];
				$dateFin = $_POST['dateFinStat'];
				$agenceFamille = $_POST['agenceFamille'];
				$contentEtats = '';
				
				// var_dump($dateDebut);
				// var_dump($dateFin);
				// var_dump($represent);
				// die();
				
				$session = new Session();
				$session->write('dateDebut',$dateDebut);
				$session->write('dateFin',$dateFin);
				$session->write('agenceFamille',$agenceFamille);
		
				$stmtFamille = Articles::searchFamille();
				$familles = array();
				$pers1 = array();
				while ($result4 = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
					$pers1 =  array("FAMILLE"=>$result4['FAMILLE']
					);
					
					$familles[] = $pers1;
				}
				
				$stmtAgence = Agence::all();
				$agences = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idAgence'],
						"designation" => $result['designation'],
						"objectif" => $result['objectif'],
						"nomMag" => $result['nomMag'],
					);
					$agences[] = $pers;
				}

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

				$stmtVeilleFamille = veilleFamille::searchVeilleFamilleByAgByPeriod($dateDebut,$dateFin,$agenceFamille);
				$VeillesFamilles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVeilleFamille, SQLSRV_FETCH_ASSOC)) {
				
				$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
				
				$stmtAgence = Agence::searchById($result['idAgence']);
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
							
							
						//	if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
								
								/*    [dateEntree] = ?,[famille] = ?,[observations] = ?,[idUser] = ?,[idAgence] = ? WHERE [idVeilleFamille] = ?' */
								
									$pers =  array("idVeilleFamille"=>$result['idVeilleFamille'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observations"=>$result['observations'],
										"agence"=>$agence['designation'],
										"user"=>$user1['login'],
									);
									
									$VeillesFamilles[] = $pers;
								
							// }
						
					}
						
					}else{ 
						
						 // if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
									
									$pers =  array("idVeilleFamille"=>$result['idVeilleFamille'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observations"=>$result['observations'],
										"agence"=>$agence['designation'],
										"user"=>$user1['login'],
									);
									
									$VeillesFamilles[] = $pers;
								
								
						//	}
						
					}
						
					
				}

				$this->render('veilleFamille.index',compact('VeillesFamilles','familles','agences'));
					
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

				$stmtVeilleFamille = veilleFamille::all();
				$VeillesFamilles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVeilleFamille, SQLSRV_FETCH_ASSOC)) {
				
				$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
				
				$stmtAgence = Agence::searchById($result['idAgence']);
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
							
							
						//	if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
								
								/*    [dateEntree] = ?,[famille] = ?,[observations] = ?,[idUser] = ?,[idAgence] = ? WHERE [idVeilleFamille] = ?' */
								
									$pers =  array("idVeilleFamille"=>$result['idVeilleFamille'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observations"=>$result['observations'],
										"agence"=>$agence['designation'],
										"user"=>$user1['login'],
									);
									
									$VeillesFamilles[] = $pers;
								
							// }
						
					}
						
					}else{ 
						
						 // if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
									
									$pers =  array("idVeilleFamille"=>$result['idVeilleFamille'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observations"=>$result['observations'],
										"agence"=>$agence['designation'],
										"user"=>$user1['login'],
									);
									
									$VeillesFamilles[] = $pers;
								
								
						//	}
						
					}
						
					
				}
				
					$stmtFamille = Articles::searchFamille();
					$familles = array();
					$pers1 = array();
					while ($result4 = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
						$pers1 =  array("FAMILLE"=>$result4['FAMILLE']
						);
						
						$familles[] = $pers1;
					}
					
					$stmtAgence = Agence::all();
					$agences = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$pers = array(
							"id" => $result['idAgence'],
							"designation" => $result['designation'],
							"objectif" => $result['objectif'],
							"nomMag" => $result['nomMag'],
						);
						$agences[] = $pers;
					}

				$this->render('veilleFamille.index',compact('VeillesFamilles','familles','agences'));
				
			}
    }
	
	public function detailVeilleFamille(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmtVeilleFamille = veilleFamille::searchById($id);
				$veilleFamille = array();
				while ($result = sqlsrv_fetch_array($stmtVeilleFamille, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
					
					$stmtAgence = Agence::searchById($result['idAgence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					$veilleFamille =  array("idVeilleFamille"=>$result['idVeilleFamille'],
								"dateEntree"=>$result['dateEntree'],
								"famille"=>$result['famille'],
								"observations"=>$result['observations'],
								"agence"=>$agence['designation'],
								"user"=>$user1['login'],
							);
				}
				
            if(!empty($veilleFamille)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($veilleFamille['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veilleFamille['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">User</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veilleFamille['user'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veilleFamille['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Observations Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veilleFamille['observations'] .  '</span>
							</div>
						</div>
					</div>
                
                ';
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function ajouterVeilleFamille(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				// var_dump($_POST);
				// die();
		
			if(isset($_POST['viellefamillePrdt']) && isset($_POST['observationsVeilleFamille'])){
				
				$familleVeille = $_POST['viellefamillePrdt'];
				$observationsFamille = $_POST['observationsVeilleFamille'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($observationsFamille) && !empty($familleVeille)){
					
					if (strcmp($familleVeille,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							// verification deja enregistrer 
							
							 $stmtVeilleFamille = veilleFamille::searchVeilleFamilleByAg($familleVeille,$user['agence']);
								$veilleFamille = array();
								while ($result = sqlsrv_fetch_array($stmtVeilleFamille, SQLSRV_FETCH_ASSOC)){
									
									$stmt = User::searchById($result['idUser']);
									$user1 = array();
									while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
										$user1 = array("idUser"=>$result1['idUser'],
											"login"=>$result1['login'],
											"agence"=>$result1['agence'],
										);
									}
									
									$stmtAgence = Agence::searchById($result['idAgence']);
									$agence = array();
									while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
										$agence = array(
											"id" => $result2['idAgence'],
											"designation" => $result2['designation'],
										);
									}
									
									$veilleFamille =  array("idVeilleFamille"=>$result['idVeilleFamille'],
												"dateEntree"=>$result['dateEntree'],
												"famille"=>$result['famille'],
												"observations"=>$result['observations'],
												"agence"=>$agence['designation'],
												"user"=>$user1['login'],
											);
								}
								
								
								if(empty($veilleFamille)){
									
												                    // save($dateEntree,$famille,$observations,$idUser,$idAgence,$id = null)
									$addVeilleFamille = VeilleFamille::save($today,$familleVeille,$observationsFamille,$user['idUser'],$user['agence'],'En cours');
									
									if ($addVeilleFamille === true) {
										$message = "La veille sur la famille a bien été enregistré";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
									
								}else{
									
									$message = "Une veille sur cette famille a déjà été enregistré";
									$result = array("statuts" => 2,"mes" => $message);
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
	
	public function miseJourVeilleFamilleAG(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
			$stmtVeilleFamille = veilleFamille::searchById($id);
			$veilleFamille = array();
			while ($result = sqlsrv_fetch_array($stmtVeilleFamille, SQLSRV_FETCH_ASSOC)){
				
				$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($result['idAgence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
				$veilleFamille =  array("idVeilleFamille"=>$result['idVeilleFamille'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"user"=>$user1['login'],
						);
				}
				
				$stmtFamille = Articles::searchFamille();
				$familles = array();
				$pers1 = array();
				while ($result4 = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
					$pers1 =  array("FAMILLE"=>$result4['FAMILLE']
					);
					
					$familles[] = $pers1;
				}
				
				if(!empty($veilleFamille)){
					
					$listeFamilles = " ";
					
					for($i = 0; $i < sizeof($familles);$i++){
						
						$famille = explode(' ',$veilleFamille['famille']);

						if (strcmp($familles[$i]['FAMILLE'],$famille[0]) == 0) {	
							$listeFamilles .= " <option value='".$familles[$i]['FAMILLE']."' selected> ".$familles[$i]['FAMILLE']." </option>";
						} else {
							$listeFamilles .= " <option value='".$familles[$i]['FAMILLE']."'> ".$familles[$i]['FAMILLE']." </option>";
						}
					
					}
					
						$content = '
					
					<form action="'. App::url("ajax.veilleFamille.miseJourVeilleFamilleEdit").'" id="form-miseJourVeilleFamilleEdit">
						<input type="hidden" id="idVeilleFamille" value="'.$veilleFamille['idVeilleFamille'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Famille</label>
								
									<select type="text" class="form-control" id="VeilleFamilleEdit" name="VeilleFamilleEdit">
										'.$listeFamilles.'
									</select>
								
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Observations</label>

									<textarea class="form-control obsVeilleFamilleEdit" id="obsVeilleFamilleEdit" name="obsVeille"  placeholder="Description">'.$veilleFamille['observations'].'</textarea>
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
					
						$( "#form-miseJourVeilleFamilleEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idVeilleFamille").val();
							var url = $(this).attr("action");
							var VeilleFamilleEdit = $("#VeilleFamilleEdit").val();
							var obsVeilleFamilleEdit = $("#obsVeilleFamilleEdit").val();
								
								if (id != " " && url != " " && obsVeilleFamilleEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&VeilleFamilleEdit="+VeilleFamilleEdit+"&obsVeilleFamilleEdit="+obsVeilleFamilleEdit,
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
	
	public function miseJourVeilleFamilleEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['VeilleFamilleEdit']) && isset($_POST['obsVeilleFamilleEdit'])){
				
            $id = $_POST['id'];
            $VeilleFamilleEdit = $_POST['VeilleFamilleEdit'];
            $obsVeilleFamilleEdit = $_POST['obsVeilleFamilleEdit'];
				
            if(!empty($_POST['id']) && !empty($_POST['VeilleFamilleEdit']) && !empty($_POST['obsVeilleFamilleEdit'])){
				
				$stmtVeilleFamille = veilleFamille::searchById($id);
					$veilleFamille = array();
					while ($result = sqlsrv_fetch_array($stmtVeilleFamille, SQLSRV_FETCH_ASSOC)){
						
						$stmt = User::searchById($result['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($result['idAgence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
						$veilleFamille =  array("idVeilleFamille"=>$result['idVeilleFamille'],
									"dateEntree"=>$result['dateEntree'],
									"famille"=>$result['famille'],
									"observations"=>$result['observations'],
									"agence"=>$result['idAgence'],
									"user"=>$result['idUser'],
								);
						}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veilleFamille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
									
													//     save($dateEntree,$famille,$observations,$idUser,$idAgence,$id = null)
						$addVeilleFamille = veilleFamille::save(date('Y-m-d',date_timestamp_get($veilleFamille['dateEntree'])),$VeilleFamilleEdit,$obsVeilleFamilleEdit,$veilleFamille['user'],$veilleFamille['agence'],$id);
						
						if ($addVeilleFamille === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement 222";
								$result = array("statuts" => 1,"mes" => $message);
							}
						}else{
					
					$message = "Erreur lors de l'enregistrement 1111";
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
	
	public function miseJourVeilleEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsVeille'])){
				
            $id = $_POST['id'];
            $obsVeille = $_POST['obsVeille'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsVeille'])){
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addVeille = Veille::miseJour($obsVeille,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsVeille);

							if ($addVeille === true) {
								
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
	
	public function ajouterVeille(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				// var_dump($_POST);
				// die();
		
			if(isset($_POST['codeArtVeil1']) && isset($_POST['designationArtVeil1']) && isset($_POST['familleArtVeil1']) && isset($_POST['prixVeil1']) && isset($_POST['CategorieVeil1']) && isset($_POST['nomConcurrent'])  && isset($_POST['prixConCurrentVeil21'])){
				
				$codeArtVeil1 = explode("_",$_POST['codeArtVeil1']);
				$designationArtVeil1 = $_POST['designationArtVeil1'];
				$familleArtVeil1 = $_POST['familleArtVeil1'];
				$prixVeil1 = $_POST['prixVeil1'];
				$CategorieVeil1 = $_POST['CategorieVeil1'];
				$nomConcurrent = $_POST['nomConcurrent'];
				$prixConCurrentVeil21 = (int)$_POST['prixConCurrentVeil21'];
				$observationAg = $_POST['observationAg'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($codeArtVeil1) && !empty($designationArtVeil1) && !empty($familleArtVeil1) && !empty($prixVeil1) && !empty($CategorieVeil1) && !empty($nomConcurrent) && !empty($prixConCurrentVeil21)){
					
					if (strcmp($designationArtVeil1,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							$addVeille1 = Veille::save($codeArtVeil1[0],$designationArtVeil1,$familleArtVeil1,$prixVeil1,$nomConcurrent,$prixConCurrentVeil21,$CategorieVeil1,$today,$user['idUser'],$observationAg,'Proposition');
								
								if ($addVeille1 === true) {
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
	
	public function statutVeille(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				if(!empty($veille)){
						$addVeille = Veille::miseJourStatut($statut,$id);

							if ($addVeille === true) {
								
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleVeille'])){
			
				$articleVeille = $_POST['articleVeille'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleVeille)){
					
					if (strcmp($articleVeille,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleVeille);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'];
							}
							
							$stmtConcurrents = Concurrent::all();
							$concurrents = '';
							
							while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
								
								$concurrents .= $result4['idConcurrent'].'_'.$result4['designation'].',';
							}
							
							$stmtLotArticle = Rotation::lotArt();
							$lotArts = '';
							
							while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
								$detail = explode(' ',$result5['lotArt']);
								$lotArts .= $detail[0].',';
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
										
										$message = "Article trouvé";
										
										/*var_dump($article);
										var_dump($message);
										die();*/
										
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "concurrents" => $concurrents, "lotArts" => $lotArts);
												
										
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