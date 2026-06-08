<?php

namespace Core\Controller;

use Core\Database\TacheCheck;
use Core\Database\User;
use Core\Database\CheckList;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class CheckListController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		// Plage de date par defaut de la requete
		
		$today = date("Y-m-d");
		
		$year = substr($today, 0, -6);   
		$month = substr($today, -5, -3);   
		$day = substr($today, -2);   
	 
		// récupère la date du jour
		$date_string = mktime(0,0,0,$month,$day,$year);
	 
		// Supprime les jours
		$timestamp = $date_string - (14 * 86400);
		$nouvelle_date = date("Y-m-d", $timestamp); 
				

		$user = $_SESSION['user'];
		
		if(isset($_POST['dateDebutCheck']) && !empty($_POST['dateDebutCheck']) && isset($_POST['dateFinCheck']) && !empty($_POST['dateFinCheck'])){
		
			$dateDebut = $_POST['dateDebutCheck'];
			$dateFin = $_POST['dateFinCheck'];
			
			$session = new Session();
			$session->write('dateDebut',$dateFin);
			$session->write('dateFin',$dateDebut);
				
			$stmtCheckList = CheckList::selectPeriod($dateDebut,$dateFin);
			$checkLists = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtCheckList, SQLSRV_FETCH_ASSOC)) {
				 
				 $privileges = 'Agence';
				  if(in_array($user['privilege'] ,explode(',',$privileges))) {
					  
					  if($result['idUser'] == $user['idUser']){
							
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
							
							$stmtTacheCheck = TacheCheck::searchById($result['idTache']);
							$tache = array();
							while ($result3= sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
								$tache = array(
									"id" => $result3['idTacheCheck'],
									"designation" => $result3['desgnation'],
									"heure" => $result3['heure'],
								);
							}
							
							// var_dump($result['idUser']);
							// var_dump($agence); 
							
							$pers = array(
								"id" => $result['idCheckList'],
								"dateEntree" => $result['dateEntree'],
								"idTache" => $result['idTache'],
								"idUser" => $result['idUser'],
								"agence" => $agence['designation'],
								"tache" => $tache['designation'],
								"statut" => $result['statut'],
							);
							$checkLists[] = $pers;
							
						}
					  
				  }else{
					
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
					
					$stmtTacheCheck = TacheCheck::searchById($result['idTache']);
					$tache = array();
					while ($result3= sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
						$tache = array(
							"id" => $result3['idTacheCheck'],
							"designation" => $result3['desgnation'],
							"heure" => $result3['heure'],
						);
					}
					
					// var_dump($result['idUser']);
					// var_dump($agence); 
					
					$pers = array(
						"id" => $result['idCheckList'],
						"dateEntree" => $result['dateEntree'],
						"idTache" => $result['idTache'],
						"idUser" => $result['idUser'],
						"agence" => $agence['designation'],
						"tache" => $tache['designation'],
						"statut" => $result['statut'],
					);
					$checkLists[] = $pers;
				}
			}
			
			// die();
			
			$stmtTacheCheck = TacheCheck::selectTaches();
				$taches = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idTacheCheck'],
						"designation" => $result['desgnation'],
						"heure" => $result['heure'],
					);
					$taches[] = $pers;
				}
				
			$this->render('CheckList.index',compact('checkLists','taches'));	
		  
		  
		  }else{
			  
			$stmtCheckList = CheckList::selectPeriod($nouvelle_date,$today);
			$checkLists = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtCheckList, SQLSRV_FETCH_ASSOC)) {
				 
				 $privileges = 'Agence';
				  if(in_array($user['privilege'] ,explode(',',$privileges))) {
					  
					  if($result['idUser'] == $user['idUser']){
							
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
							
							$stmtTacheCheck = TacheCheck::searchById($result['idTache']);
							$tache = array();
							while ($result3= sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
								$tache = array(
									"id" => $result3['idTacheCheck'],
									"designation" => $result3['desgnation'],
									"heure" => $result3['heure'],
								);
							}
							
							$pers = array(
								"id" => $result['idCheckList'],
								"dateEntree" => $result['dateEntree'],
								"idTache" => $result['idTache'],
								"idUser" => $result['idUser'],
								"agence" => $agence['designation'],
								"tache" => $tache['designation'],
								"statut" => $result['statut'],
							);
							$checkLists[] = $pers;
							
						}
					  
				  }else{
					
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
					
					$stmtTacheCheck = TacheCheck::searchById($result['idTache']);
					$tache = array();
					while ($result3= sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
						$tache = array(
							"id" => $result3['idTacheCheck'],
							"designation" => $result3['desgnation'],
							"heure" => $result3['heure'],
						);
					}
					// var_dump('Test de fonction 01');
					// var_dump($result['idCheckList']);
					// var_dump($result['idUser']);
					// var_dump($agence); 
					// var_dump('Test de fonction 02');
					
					$pers = array(
						"id" => $result['idCheckList'],
						"dateEntree" => $result['dateEntree'],
						"idTache" => $result['idTache'],
						"idUser" => $result['idUser'],
						"agence" => $agence['designation'],
						"tache" => $tache['designation'],
						"statut" => $result['statut'],
					);
					$checkLists[] = $pers;
				}
			}
			
			// die();
			
			$stmtTacheCheck = TacheCheck::selectTaches();
				$taches = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idTacheCheck'],
						"designation" => $result['desgnation'],
						"heure" => $result['heure'],
					);
					$taches[] = $pers;
				}
				
			$this->render('CheckList.index',compact('checkLists','taches'));

		  }

		}

    public function addCheckList()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['taches']) && !empty($_POST['taches'])) {

					$taches = [];
					$taches = explode(",", $_POST['taches']);
				
                    for ($i = 0; $i <count($taches); $i++) {
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
						
						$detailTache = explode("_", $taches[$i]);
						
						$stmt = CheckList::oldCapDay($today,$detailTache[0],$user['idUser']);
							$capOld = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$capOld = array(
									"id" => $result['idCheckList'],
									"dateEntree" => $result['dateEntree'],
									"idTache" => $result['idTache'],
									"idUser" => $result['idUser'],
										);
									}
									
						if(empty($capOld)){
							
							$addCheckList = CheckList::save($today,$detailTache[1],$detailTache[0],$user['idUser']);

							if ($addCheckList === true) {
								$message = "la tache a bien ete enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
							    
							$message = "la tache a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
							
						}		
							
					}

            }else{
                $message = "Veuillez renseigner les champs obligatoires";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }

    public function updateTacheCheck(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTacheCheck = TacheCheck::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheck'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                );
            }


            $add = false;

            if(!empty($tache)){

                $content = '

                <form action="'.App::url('ajax.TacheCheck.editTacheCheck').'" method="POST" id="form-EditTacheCheck">
                    <input type="hidden" class="idTacheCheck" name="idTacheCheck" value="'.$tache['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEdit form-control add-tooltip" id="designationEdit" value="'.$tache['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Heure</label>
                            <input type="text" class="heureEdit form-control add-tooltip" id="heureEdit" value="'.$tache['heure'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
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

                        $( "#form-EditTacheCheck" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idTacheCheck = $(".idTacheCheck").val();
                            var designationEdit = $(".designationEdit").val();
                            var heureEdit = $(".heureEdit").val();

                                if (url != " " && idTacheCheck != " " && designationEdit != " " && heureEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idTacheCheck+"&designation="+designationEdit+"&heure="+heureEdit,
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

    public function editTacheCheck(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['heure']) && !empty($_POST['heure'])) {

            $designation = ($_POST['designation']);
            $heure = ($_POST['heure']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTacheCheck = TacheCheck::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheck'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                );
            }

            if(!empty($tache)){
                $addUpdate = TacheCheck::save($designation,$heure,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de la tache a ete bien enregistre";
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