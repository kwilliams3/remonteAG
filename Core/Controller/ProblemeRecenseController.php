<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\ProblemeRecense;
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
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class ProblemeRecenseController extends AppController{

   public function index(){
	   
	$auth = App::getDBAuth();
	$session = Session::getInstance();

	$user = $_SESSION['user'];
	
	$stmtProblemeRecense = ProblemeRecense::all();
	$problemeRecenses = array();
	$pers = array();
	
	while ($result = sqlsrv_fetch_array($stmtProblemeRecense, SQLSRV_FETCH_ASSOC)) {
		
			$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($result['IdAgence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
		
				$pers = array("idProblemeRecense"=>$result['idProblemeRecense'],
							"dateEntree"=>$result['dateEntree'],
							"typePb"=>$result['typePb'],
							"descriptionPB"=>$result['descriptionPB'],
							"solutionsPB"=>$result['solutionsPB'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
				);
		
				$problemeRecenses[] = $pers;
			}

		$this->render('problemeRecenses.index',compact('problemeRecenses'));
			

    }
	
	
	public function detailProblemeRecense(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

                $stmt = ProblemeRecense::searchById($id);
				$problemeRecense = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
					$stmtAgence = Agence::searchById($result['IdAgence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
				
					
					$problemeRecense = array("idProblemeRecense"=>$result['idProblemeRecense'],
									"dateEntree"=>$result['dateEntree'],
									"typePb"=>$result['typePb'],
									"descriptionPB"=>$result['descriptionPB'],
									"solutionsPB"=>$result['solutionsPB'],
									"agence"=>$agence['designation'],
									"login"=>$user['login'],
				        );
				}
				
            if(!empty($problemeRecense)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($problemeRecense['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $problemeRecense['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Login </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $problemeRecense['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Probleme</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $problemeRecense['descriptionPB'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Solution Proposeé </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $problemeRecense['solutionsPB'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Type Incidents </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $problemeRecense['typePb'] .  '</span>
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
	
	public function ajouterProblemeRecense(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
		

			if(isset($_POST['problemeRepertorie']) && isset($_POST['solutionPb']) && isset($_POST['typePbRepertorie'])){
		
				$problemeRepertorie = $_POST['problemeRepertorie'];
				$solutionPb = $_POST['solutionPb'];
				$typePbRepertorie = $_POST['typePbRepertorie'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// ENREGISTRE LES PROBLEME POUR LE BLOC PRODUITS EN DIFFICULTES
				
				if(!empty($problemeRepertorie) && !empty($solutionPb) && !empty($typePbRepertorie)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
						$user = $_SESSION['user'];
										//                     save($dateEntree,$typePb,$descriptionPB,$solutionsPB,$idUser,$IdAgence,$id = null)
						$addAutreIncident1 = ProblemeRecense::save($today,$typePbRepertorie,$problemeRepertorie,$solutionPb,$user['idUser'],$user['agence']);
							IF ($addAutreIncident1 === true) {
								$message = "la solution a ete bien enregistre";
								$result = array("statuts" => 0,"mes" => $message);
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
	
	
	public function miseJourProblemeRecense(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = ProblemeRecense::searchById($id);
				$problemeRecense = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
					$stmtAgence = Agence::searchById($result['IdAgence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
				
					
					$problemeRecense = array("idProblemeRecense"=>$result['idProblemeRecense'],
									"dateEntree"=>$result['dateEntree'],
									"typePb"=>$result['typePb'],
									"descriptionPB"=>$result['descriptionPB'],
									"solutionsPB"=>$result['solutionsPB'],
									"agence"=>$agence['designation'],
									"login"=>$user['login'],
				        );
				}
				
				$listeTypesPb  = ' ';
				
					$typePb = explode(" ", $problemeRecense['typePb']);
					
                    if (strcmp($typePb[0],'Recharge') == 0) {
                        $listeTypesPb .= " <option value='Recharge' selected> Recharge </option>";
                    } else {
                        $listeTypesPb .= " <option value='Recharge'> Recharge </option>";
                    }
					
                    if (strcmp($typePb[0],'Configuration Carte') == 0) {
                        $listeTypesPb .= " <option value='Configuration Carte' selected> Configuration Carte </option>";
                    } else {
                        $listeTypesPb .= " <option value='Configuration Carte' > Configuration Carte </option>";
                    }
					
					if (strcmp($typePb[0],'Paiement Carte') == 0) {
                        $listeTypesPb .= " <option value='Paiement Carte' selected> Paiement Carte </option>";
                    } else {
                        $listeTypesPb .= " <option value='Paiement Carte' > Paiement Carte </option>";
                    }
					
				
				if(!empty($problemeRecense)){
						
						$content = '
					
					<form action="'. App::url("ajax.problemeRecense.miseJourProblemeRecenseEdit").'" id="form-miseJourProblemeRecenseEdit">
						<input type="hidden" id="idProblemeRecense" value="'.$problemeRecense['idProblemeRecense'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Probleme repertorié</label>

									<textarea class="form-control problemeRepertorieEdit" id="problemeRepertorieEdit" name="problemeRepertorieEdit"  placeholder="Description">'.$problemeRecense['descriptionPB'].'</textarea>
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Solution repertorié</label>

									<textarea class="form-control solutionRepertorieEdit" id="solutionRepertorieEdit" name="solutionRepertorieEdit"  placeholder="Description">'.$problemeRecense['solutionsPB'].'</textarea>
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Type Probleme</label>

									<select type="text" class="form-control" id="typePbEdit" name="typePbEdit">
										<option value="">Choisir le type de probleme</option>
										'.$listeTypesPb.'
									</select>
									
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
					
						$( "#form-miseJourProblemeRecenseEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProblemeRecense").val();
							var url = $(this).attr("action");
							var problemeRepertorieEdit = $("#problemeRepertorieEdit").val();
							var solutionRepertorieEdit = $("#solutionRepertorieEdit").val();
							var typePbEdit = $("#typePbEdit").val();
								
								if (id != " " && url != " " && typePbEdit != " " && solutionRepertorieEdit != " " && problemeRepertorieEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&typePbEdit="+typePbEdit+"&solutionRepertorieEdit="+solutionRepertorieEdit+"&problemeRepertorieEdit="+problemeRepertorieEdit,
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
	
	public function miseJourProblemeRecenseEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['typePbEdit']) && isset($_POST['solutionRepertorieEdit']) && isset($_POST['problemeRepertorieEdit'])){
				
            $id = $_POST['id'];
            $typePbEdit = $_POST['typePbEdit'];
            $solutionRepertorieEdit = $_POST['solutionRepertorieEdit'];
            $problemeRepertorieEdit = $_POST['problemeRepertorieEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['typePbEdit']) && !empty($_POST['solutionRepertorieEdit']) && !empty($_POST['problemeRepertorieEdit'])){
				
				$stmt = ProblemeRecense::searchById($id);
				$problemeRecense = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
					$stmtAgence = Agence::searchById($result['IdAgence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
				
					
					$problemeRecense = array("idProblemeRecense"=>$result['idProblemeRecense'],
									"dateEntree"=>$result['dateEntree'],
									"typePb"=>$result['typePb'],
									"descriptionPB"=>$result['descriptionPB'],
									"solutionsPB"=>$result['solutionsPB'],
									"agence"=>$result['IdAgence'],
									"login"=>$result['idUser'],
				        );
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($problemeRecense)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
				
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
											//             save($dateEntree,$typePb,$descriptionPB,$solutionsPB,$idUser,$IdAgence,$id = null)
						$addAutreIncident = ProblemeRecense::save($today,$typePbEdit,$problemeRepertorieEdit,$solutionRepertorieEdit,$problemeRecense['login'],$problemeRecense['agence'],$id);
						
							if ($addAutreIncident === true) {
								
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
	
	public function miseJourAutresIncidentEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsAutresIncident'])){
				
            $id = $_POST['id'];
            $obsAutresIncident = $_POST['obsAutresIncident'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsAutresIncident'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($AutreIncident)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
				
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addAutreIncident = AutreIncident::miseJour($obsAutresIncident,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$obsAutresIncident);
						
							if ($addAutreIncident === true) {
								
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
	
	public function miseJourAutresIncidentEditSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsAutresIncidentSup'])){
				
            $id = $_POST['id'];
            $obsAutresIncident = $_POST['obsAutresIncidentSup'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsAutresIncidentSup'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($AutreIncident)){
					
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");
				
							$addAutreIncident = AutreIncident::miseJourSup($obsAutresIncident,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$obsAutresIncident);
								if ($addAutreIncident === true) {
									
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
	
	public function statutAutresIncident(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = AutreIncident::searchById($id);
				$AutreIncident = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$AutreIncident = array("idAutreIncident"=>$result['idAutreIncident'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($AutreIncident)){
						$addAutreIncident = AutreIncident::miseJourStatut($statut,$id);

							if ($addAutreIncident === true) {
								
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
	
	public function miseJourIncControleur(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = IncidentLogistique::searchById($id);
				$IncidentLogist = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$IncidentLogist = array("idIncidentLogistique"=>$result['idIncidentLogistique'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observationControleur"=>$result['observationControleur'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"login"=>$user['login'],
								);
				}
				
				
				if(!empty($IncidentLogist)){
						
						$content = '
					
					<form action="'. App::url("ajax.autresIncidents.miseJourIncControleurEdit").'" id="form-miseJourIncControleurEdit">
						<input type="hidden" id="idIncidentLogist" value="'.$IncidentLogist['idIncidentLogistique'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation Controleur</label>

									<textarea class="form-control obsIncidentControleur" id="obsIncidentControleur" name="obsIncidentControleur"  placeholder="Description">'.$IncidentLogist['observationControleur'].'</textarea>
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
					
						$( "#form-miseJourIncControleurEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idIncidentLogist").val();
							var url = $(this).attr("action");
							var obsIncidentControleur = $("#obsIncidentControleur").val();
								
								if (id != " " && url != " " && obsIncidentControleur != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsIncidentControleur="+obsIncidentControleur,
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
	
	
	public function miseJourIncControleurEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsIncidentControleur'])){
				
            $id = $_POST['id'];
            $obsIncidentControleur = $_POST['obsIncidentControleur'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsIncidentControleur'])){
				
				$stmt = IncidentLogistique::searchById($id);
				$IncidentLogist = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$IncidentLogist = array("idIncidentLogistique"=>$result['idIncidentLogistique'],
									"probleme"=>$result['probleme'],
									"actions"=>$result['actions'],
									"service"=>$result['service'],
									"delai"=>$result['delai'],
									"numDS"=>$result['numDS'],
									"observation"=>$result['observation'],
									"dateEntree"=>$result['dateEntree'],
									"observationPlus"=>$result['observationPlus'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				if(!empty($IncidentLogist)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
				
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addAutreIncident = IncidentLogistique::miseJourControleur($obsIncidentControleur,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'AutresIncidents','Modification',$obsIncidentControleur);
						
							if ($addAutreIncident === true) {
								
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
            $message = 'Une erreur est survenue, réessayer 1111111111';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
}

?>