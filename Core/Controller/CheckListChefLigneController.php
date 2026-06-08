<?php

namespace Core\Controller;

use Core\Database\TacheChefLigne;
use Core\Database\User;
use Core\Database\CheckListChefLigne;
use Core\Database\IndicateursChefLigne;
use Core\Database\ActionsChecklistChefLigne;
use Core\Database\EspaceVides;
use Core\Database\Articles;
use Core\Database\CheckListControleur;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class CheckListChefLigneController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
			$stmtCheckList = CheckListChefLigne::all();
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
							
							$stmtAgence = Agence::searchById($result['idAgence']);
							$agence = array();
							while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
								$agence = array(
									"id" => $result2['idAgence'],
									"designation" => $result2['designation'],
								);
							}
							
							
							$stmtTacheChefLigne = TacheChefLigne::searchById($result['idTache']);
							$tache = array();
							
							while ($result3 = sqlsrv_fetch_array($stmtTacheChefLigne, SQLSRV_FETCH_ASSOC)) {
								
									$stmtIndicateurs = IndicateursChefLigne::searchById($result['indicateursMajeurs']);
									$indicateur = array();
									while ($result1 = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
										$indicateur = array(
											"id" => $result1['idIndicateursChefLigne'],
											"designation" => $result1['designation'],
										);
									}
									
									$stmtAction = ActionsChecklistChefLigne::searchById($result['actionsChecklist']);
									$action = array();
									while ($result2 = sqlsrv_fetch_array($stmtAction, SQLSRV_FETCH_ASSOC)) {
										$action = array(
											"id" => $result2['idActionsChecklistChefLigne'],
											"designation" => $result2['designation'],
										);
									}
				
				
										$tache = array(
											"id" => $result3['idTacheChefLigne'],
											"designation" => $result3['designation'],
											"indicateursMajeurs" => $indicateur['designation'],
											"actionsChecklist" => $action['designation'],
											"heure" => $result3['heure'],
											"periodicite" => $result3['periodicite'],
										);
								}
						
							
							$pers = array(
								"id" => $result['idCheckListChefLigne'],
								"dateEntree" => $result['dateEntree'],
								"idTache" => $result['idTache'],
								"idUser" => $result['idUser'],
								"agence" => $agence['designation'],
								"tache" => $tache['designation'],
								"statut" => $result['statut'],
								"indicateursMajeurs" => $tache['indicateursMajeurs'],
								"actionsChecklist" => $tache['actionsChecklist'],
								"login" => $user1['login'],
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
							
							$stmtAgence = Agence::searchById($result['idAgence']);
							$agence = array();
							while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
								$agence = array(
									"id" => $result2['idAgence'],
									"designation" => $result2['designation'],
								);
							}
							
							
							$stmtTacheChefLigne = TacheChefLigne::searchById($result['idTache']);
							$tache = array();
							
							while ($result3 = sqlsrv_fetch_array($stmtTacheChefLigne, SQLSRV_FETCH_ASSOC)) {
								
									$stmtIndicateurs = IndicateursChefLigne::searchById($result3['indicateursMajeurs']);
									$indicateur = array();
									while ($result1 = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
										$indicateur = array(
											"id" => $result1['idIndicateursChefLigne'],
											"designation" => $result1['designation'],
										);
									}
									
									$stmtAction = ActionsChecklistChefLigne::searchById($result3['actionsChecklist']);
									$action = array();
									while ($result2 = sqlsrv_fetch_array($stmtAction, SQLSRV_FETCH_ASSOC)) {
										$action = array(
											"id" => $result2['idActionsChecklistChefLigne'],
											"designation" => $result2['designation'],
										);
									}
				
				
										$tache = array(
											"id" => $result3['idTacheChefLigne'],
											"designation" => $result3['designation'],
											"indicateursMajeurs" => $indicateur['designation'],
											"actionsChecklist" => $action['designation'],
											"heure" => $result3['heure'],
											"periodicite" => $result3['periodicite'],
										);
								}
						
							
							$pers = array(
								"id" => $result['idCheckListChefLigne'],
								"dateEntree" => $result['dateEntree'],
								"idTache" => $result['idTache'],
								"idUser" => $result['idUser'],
								"agence" => $agence['designation'],
								"tache" => $tache['designation'],
								"statut" => $result['statut'],
								"indicateursMajeurs" => $tache['indicateursMajeurs'],
								"actionsChecklist" => $tache['actionsChecklist'],
								"login" => $user1['login'],
							);
							$checkLists[] = $pers;
						
					}
			}
			
				$stmtTacheChefLigne = TacheChefLigne::all();
				$taches = array();
				$pers = array();
				while ($result3 = sqlsrv_fetch_array($stmtTacheChefLigne, SQLSRV_FETCH_ASSOC)) {
					
					$stmtIndicateurs = IndicateursChefLigne::searchById($result3['indicateursMajeurs']);
					$indicateur = array();
					while ($result1 = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
						$indicateur = array(
							"id" => $result1['idIndicateursChefLigne'],
							"designation" => $result1['designation'],
						);
					}
					
					$stmtAction = ActionsChecklistChefLigne::searchById($result3['actionsChecklist']);
					$action = array();
					while ($result2 = sqlsrv_fetch_array($stmtAction, SQLSRV_FETCH_ASSOC)) {
						$action = array(
							"id" => $result2['idActionsChecklistChefLigne'],
							"designation" => $result2['designation'],
						);
					}
					
					
					$pers = array(
						"id" => $result3['idTacheChefLigne'],
						"designation" => $result3['designation'],
						"indicateursMajeurs" => $indicateur['designation'],
						"actionsChecklist" => $action['designation'],
						"heure" => $result3['heure'],
						"periodicite" => $result3['periodicite'],
					);
					$taches[] = $pers;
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
				
			$this->render('CheckListChefLigne.index',compact('checkLists','agences','taches'));

		  }


    public function addCheckListChefLigne()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['taches']) && !empty($_POST['taches']) && isset($_POST['agenceCklChef']) && !empty($_POST['agenceCklChef'])) {

					$taches = [];
					$taches = explode(",", $_POST['taches']);
					$agenceCklChef = $_POST['agenceCklChef'];
				
                    for ($i = 0; $i <count($taches); $i++) {
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
						
						$detailTache = explode("_", $taches[$i]);
						
						$stmt = CheckListChefLigne::oldCapDay($today,$detailTache[0],$agenceCklChef,$user['idUser']);
							$capOld = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$capOld = array(
									"id" => $result['idCheckListChefLigne'],
									"dateEntree" => $result['dateEntree'],
									"idTache" => $result['idTache'],
									"idAgence" => $result['idAgence'],
									"idUser" => $result['idUser'],
										);
								}
									
						if(empty($capOld)){
							
							$addCheckList = CheckListChefLigne::save($today,$detailTache[1],$detailTache[0],$agenceCklChef,$user['idUser']);

							if ($addCheckList === true) {
								$message = "la tache a bien ete enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
							
							$addCheckList = CheckListChefLigne::save($today,$detailTache[1],$detailTache[0],$agenceCklChef,$user['idUser'],$capOld['id']);

							if ($addCheckList === true) {
								$message = "la tache a bien ete enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}		
							
					}

            }else{
                $message = "Veuillez renseigner les champs obligatoires";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }
		
}

?>