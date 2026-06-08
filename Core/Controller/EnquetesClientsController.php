<?php

namespace Core\Controller;

use Core\Database\EnquetesClients;
use Core\Database\ResultatsEnquetes;
use Core\Database\User;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class EnquetesClientsController extends AppController{

    public function index(){
		
		$stmtEnquetesClients = EnquetesClients::all();
		$enquetesClients = array();
		
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtEnquetesClients, SQLSRV_FETCH_ASSOC)) {
			
			$stmtResultatEnquete = ResultatsEnquetes::searchBy($result['idEnquetesClient']);
			
			$resultat = ' ';
			
			while ($result1 = sqlsrv_fetch_array($stmtResultatEnquete, SQLSRV_FETCH_ASSOC)) {
				
				$resultat = $result1['idResultatsEnquetes'].'_'.$result1['observations'].'_'.$result1['pourcentageInterroges'].'_'.$result1['pourcentageSatisfaction'].'_'.$result1['documents'];
				
			}
			
			$pers = array(
				"id" => $result['idEnquetesClient'],
				"designation" => $result['designation'],
				"dateDebut" => $result['dateDebut'],
				"dateFin" => $result['dateFin'],
				"description" => $result['description'],
				"dateEntree" => $result['dateEntree'],
				"statut" => $result['statut'],
				"resultat" => $resultat,
			);
			
			$enquetesClients[] = $pers;
		}
	
		$this->render('enquetesClients.index',compact('enquetesClients'));

	}


    public function addEnquetesClients()
    {
        header('content-type: application/json');
        $result = [];
		
			$auth = App::getDBAuth();
			$session = Session::getInstance();
		
            if(isset($_POST['designationEnquete']) && !empty($_POST['designationEnquete']) && isset($_POST['dateDebutEnquete']) && !empty($_POST['dateDebutEnquete']) 
				&& isset($_POST['dateFinEnquete']) && !empty($_POST['dateFinEnquete']) && isset($_POST['obsEnqueteClient']) && !empty($_POST['obsEnqueteClient'])) {

                $designation = $_POST['designationEnquete'];
                $dateDebut = $_POST['dateDebutEnquete'];
                $dateFin = $_POST['dateFinEnquete'];
                $description = $_POST['obsEnqueteClient'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
					
					$user = $_SESSION['user'];
				
										//      save($designation,$dateDebut,$dateFin,$description,$dateEntree,$idUser,$statut,$id = null)
                    $addEnqueteClient = EnquetesClients::save($designation,$dateDebut,$dateFin,$description,$today,$user['idUser'],'En cours');

                    if ($addEnqueteClient === true) {
                        $message = "l'enquete a bien ete enregistre";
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
                $message = "Veuillez renseigner les champs obligatoires";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }
	
	public function detailEnqueteClient(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

                $stmt = EnquetesClients::searchById($id);
				$enqueteClient = array();
				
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
					
					$enqueteClient = array("id" => $result['idEnquetesClient'],
									"designation" => $result['designation'],
									"dateDebut" => $result['dateDebut'],
									"dateFin" => $result['dateFin'],
									"description" => $result['description'],
									"dateEntree" => $result['dateEntree'],
									"statut" => $result['statut'],
									"user" => $user1['login'],
									"agence" => $agence['designation'],
								);
				}
				
            if(!empty($enqueteClient)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($enqueteClient['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $enqueteClient['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> User </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $enqueteClient['user'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
						
							<div class="profile-info-name">Designation</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $enqueteClient['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Date Debut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($enqueteClient['dateDebut'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date de fin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($enqueteClient['dateFin'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $enqueteClient['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Description de l\'enquete </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $enqueteClient['description'] .  '</span>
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
	
	public function addResultatEnquete(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			//  nbreClientInterroge != '' && nbreClientSatisfait != '' && pieceJointe != '' && descriptionResultatEnq
						
			if(isset($_POST['idEnqClt']) && isset($_POST['nbreClientInterroge']) && isset($_POST['nbreClientSatisfait']) && isset($_FILES['pieceJointe']) && isset($_POST['descriptionResultatEnq'])){
			
				$nbreClientInterroge = $_POST['nbreClientInterroge'];
				$nbreClientSatisfait = $_POST['nbreClientSatisfait'];
				$pieceJointe = $_FILES['pieceJointe'];
				$descriptionResultatEnq = $_POST['descriptionResultatEnq'];
				$idEnqClt = $_POST['idEnqClt'];
				//$image = $_FILES['pieceIdentite']['name'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($nbreClientInterroge) && !empty($nbreClientSatisfait) && !empty($pieceJointe) && !empty($descriptionResultatEnq) && !empty($idEnqClt)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
						
						if(isset($_POST['idResultatEnq']) && !empty($_POST['idResultatEnq']) && strcmp($_POST['idResultatEnq'], " ") !== 0){
							
							/* var_dump('Test 01');
							var_dump($_POST['idResultatEnq']);
							die(); */
							
							$idResult = $_POST['idResultatEnq'];
							
							$stmtResultatsEnquetes = ResultatsEnquetes::searchById($idResult);
							$resultatEnq = array();
							
							while ($result = sqlsrv_fetch_array($stmtResultatsEnquetes, SQLSRV_FETCH_ASSOC)) {
									$resultatEnq = array(
										"id" => $result['idResultatsEnquetes'],
										"observations" => $result['observations'],
										"pourcentageInterroges" => $result['pourcentageInterroges'],
										"pourcentageSatisfaction" => $result['pourcentageSatisfaction'],
										"documents" => $result['documents'],
										"dateEntree" => $result['dateEntree'],
									);
								}
							
							 // unlink($resultatEnq['documents'], 'ResultatsEnq/' . basename($resultatEnq['documents']));
							 
							 unlink("ResultatsEnq/".$resultatEnq["documents"]);
							 
							 move_uploaded_file($_FILES['pieceJointe']['tmp_name'], 'ResultatsEnq/' . basename($_FILES['pieceJointe']['name']));
							 
							$addResultatEnquete = ResultatsEnquetes::save($today,$descriptionResultatEnq,$nbreClientInterroge,$nbreClientSatisfait,$_FILES['pieceJointe']['name'],$idEnqClt,$user['idUser'],$idResult);
								
								if ($addResultatEnquete === true) {
									$message = "L'article a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}	
							
						}else{
							
							 /* var_dump('Test 02');
							die();   */
						
							 move_uploaded_file($_FILES['pieceJointe']['tmp_name'], 'ResultatsEnq/' . basename($_FILES['pieceJointe']['name']));
							 
							 //                                      save($dateEntree,$observations,$pourcentageInterroges,$pourcentageSatisfaction,$documents,$idEnquete,$idUser,$id = null)
							 
							$addResultatEnquete = ResultatsEnquetes::save($today,$descriptionResultatEnq,$nbreClientInterroge,$nbreClientSatisfait,$_FILES['pieceJointe']['name'],$idEnqClt,$user['idUser']);
								if ($addResultatEnquete === true) {
									$message = "Le resultat a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}	
						}
							
					}else{
						
						$message = "Erreur lors de l'enregistrement 00002";
						$result = array("statuts" => 2,"mes" => $message);
					}
					
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 00003';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer 00001';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }

    public function updateAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtAgence = Agence::searchById($id);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result['idAgence'],
                    "designation" => $result['designation'],
                    "objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
                );
            }


            $add = false;

            if(!empty($agence)){

                $content = '

                <form action="'.App::url('ajax.agence.editAgence').'" method="POST" id="form-EditAgence">
                    <input type="hidden" class="idAgence1" name="idAgence" value="'.$agence['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designation1 form-control add-tooltip" id="designation1" value="'.$agence['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="objectif1 form-control add-tooltip" id="objectif1" value="'.$agence['objectif'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="site1 form-control add-tooltip" id="site1" value="'.$agence['nomMag'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-offset-9 col-md-3" style="padding-top: 25px;">
                            <button type="submit" class="register btn btn-primary ">Enregistrer</button>
                        </div>
                    </div>
                    <div class="clearfix hidden loader">
                        <center>
                            <h2 class="header smaller lighter grey">
                                <i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
                            </h2>
                        </center>
                    </div>
                </form>

                    <script type="text/javascript">

                        $( "#form-EditAgence" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idAgence = $(".idAgence1").val();
                            var designation = $(".designation1").val();
                            var objectif = $(".objectif1").val();
                            var site = $(".site1").val();

                                if (url != " " && idAgence != " " && designation != " " && objectif != " " && site != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idAgence+"&designation="+designation+"&objectif="+objectif+"&site="+site,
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
                                    alert("Veuillez rensiegner tous les champs obligatoires");
                                }

                        });


                    </script>

                ';
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, r�essayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }

    public function editAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['objectif']) && !empty($_POST['objectif']) && isset($_POST['site']) && !empty($_POST['site'])) {

            $designation = ($_POST['designation']);
            $objectif = ($_POST['objectif']);
            $site = ($_POST['site']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtAgence = Agence::searchById($id);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result['idAgence'],
                    "designation" => $result['designation'],
                    "objectif" => $result['objectif'],
                    "nomMag" => $result['nomMag'],
                );
            }

            if(!empty($agence)){
                $addUpdate = Agence::save($designation,$objectif,$site,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de l'agence a ete bien enregistre";
                    $result = array("statuts" => 0, "mes" => $message);
                } else {
                    $message = "Erreur lors de l'enregistrement";
                    $result = array("statuts" => 1, "mes" => $message);
                }
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, r�essayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }

    public function deleteAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtAgence = Agence::searchById($id);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result['idAgence'],
                    "titre" => $result['titre'],
                );
            }
            if(!empty($agence)){
                $addUpdate = Agence::delete($id);

                if ($addUpdate == TRUE) {
                    $message = "La suppression a ete bien effectue";
                    $result = array("statuts" => 0, "mes" => $message);
                } else {
                    $message = "Erreur lors de l'enregistrement";
                    $result = array("statuts" => 1, "mes" => $message);
                }
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, r�essayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }

}

?>