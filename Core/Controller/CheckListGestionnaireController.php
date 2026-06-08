<?php

namespace Core\Controller;

use Core\Database\TacheCheckGest;
use Core\Database\User;
use Core\Database\SuiviCargaisons;
use Core\Database\Articles;
use Core\Database\CheckListGestionnaire;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class CheckListGestionnaireController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
			$stmtCheckList = CheckListGestionnaire::all();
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
							
							$stmtTacheCheck = TacheCheckGest::searchById($result['idTache']);
							$tache = array();
							while ($result3= sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
								$tache = array(
									"id" => $result3['idTacheCheckControleur'],
									"designation" => $result3['desgnation'],
									"heure" => $result3['heure'],
									"module" => $result3['module'],
									"designationModule" => $result3['designationModule'],
								);
							}
							
							$pers = array(
								"id" => $result['idCheckListControleur'],
								"dateEntree" => $result['dateEntree'],
								"idTache" => $result['idTache'],
								"idUser" => $result['idUser'],
								"agence" => $agence['designation'],
								"tache" => $tache['designation'],
								"statut" => $result['statut'],
								"module" => $tache['module'],
								"designationModule" => $tache['designationModule'],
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
					
					$stmtTacheCheck = TacheCheckGest::searchById($result['idTache']);
					$tache = array();
					while ($result3= sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
						$tache = array(
							"id" => $result3['idTacheCheckGest'],
							"designation" => $result3['desgnation'],
							"heure" => $result3['heure'],
							"module" => $result3['module'],
							"designationModule" => $result3['designationModule'],
						);
					}
					// var_dump('Test de fonction 01');
					// var_dump($result['idUser']);
					// var_dump($agence); 
					// var_dump('Test de fonction 02');
					
					$pers = array(
						"id" => $result['idCheckListGestionnaire'],
						"dateEntree" => $result['dateEntree'],
						"idTache" => $result['idTache'],
						"idUser" => $result['idUser'],
						"idAgence" => $result['idAgence'],
						"agence" => $agence['designation'],
						"tache" => $tache['designation'],
						"statut" => $result['statut'],
						"module" => $tache['module'],
						"designationModule" => $tache['designationModule'],
						"login" => $user1['login'],
					);
					$checkLists[] = $pers;
				}
			}
			
			// die();
			
			$stmtTacheCheck = TacheCheckGest::selectTaches();
				$taches = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idTacheCheckGest'],
						"designation" => $result['desgnation'],
						"heure" => $result['heure'],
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
				
			$this->render('CheckListGest.index',compact('checkLists','agences','taches'));

		  }

public function SuiviCargaisons(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
			$stmtSuiviCargaisons = SuiviCargaisons::all();
			$suiviCargaisons = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtSuiviCargaisons, SQLSRV_FETCH_ASSOC)) {
				 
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
							
							$stmtAgence = Agence::searchById($result['agence']);
							$agence = array();
							while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
								$agence = array(
									"id" => $result2['idAgence'],
									"designation" => $result2['designation'],
								);
							}
							
							$pers = array(
								"id" => $result['idSuiviCargaisons'],
								"dateEntree" => $result['dateEntree'],
								"semiCiment" => $result['semiCiment'],
								"fer" => $result['fer'],
								"toles" => $result['toles'],
								"autres" => $result['autres'],
								"divers" => $result['divers'],
								"total" => $result['total'],
								"designation" => $agence['designation'],
								"login" => $user1['login'],
							);
							
							$suiviCargaisons[] = $pers;
							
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
					
					$stmtAgence = Agence::searchById($result['agence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					$pers = array(
						"id" => $result['idSuiviCargaisons'],
						"dateEntree" => $result['dateEntree'],
						"semiCiment" => $result['semiCiment'],
						"fer" => $result['fer'],
						"toles" => $result['toles'],
						"autres" => $result['autres'],
						"divers" => $result['divers'],
						"total" => $result['total'],
						"designation" => $agence['designation'],
						"login" => $user1['login'],
					);
					
					$suiviCargaisons[] = $pers;
				}
			}
			
			$this->render('CheckListGest.suiviCargaisons',compact('suiviCargaisons'));

		  }


    public function addCheckListGest()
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
						
						$stmt = CheckListGestionnaire::oldCapDay($today,$detailTache[0],$user['agence'],$user['idUser']);
							$capOld = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$capOld = array(
									"id" => $result['idCheckListControleur'],
									"dateEntree" => $result['dateEntree'],
									"idTache" => $result['idTache'],
									"idAgence" => $result['idAgence'],
									"idUser" => $result['idUser'],
										);
								}
									
						if(empty($capOld)){
							
							$addCheckList = CheckListGestionnaire::save($today,$detailTache[1],$detailTache[0],$user['agence'],$user['idUser']);

							if ($addCheckList === true) {
								$message = "la tache a bien ete enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
							    
							$addCheckList = CheckListGestionnaire::save($today,$detailTache[1],$detailTache[0],$user['idAgence'],$user['idUser'],$capOld['id']);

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

	 public function suiviCargaisonCheckListGest()
    {
        header('content-type: application/json');
        $result = [];
			
			/*     'idCheckListGest='+idCheckListGest+'&idCheckListGestAg='+idCheckListGestAg+'&cimentTacheGest='+cimentTacheGest+
								      '&fersTacheGest='+fersTacheGest+'&tolesTacheGest='+tolesTacheGest+'&AutresTacheGest='+AutresTacheGest+
									  '&observationsCheckListGest='+observationsCheckListGest,      */
			
            if(isset($_POST['idCheckListGest']) && !empty($_POST['idCheckListGest']) && isset($_POST['idCheckListGestAg']) && !empty($_POST['idCheckListGestAg']) 
				&& isset($_POST['cimentTacheGest']) && !empty($_POST['cimentTacheGest']) && isset($_POST['fersTacheGest']) && !empty($_POST['fersTacheGest']) 
			    && isset($_POST['tolesTacheGest']) && !empty($_POST['tolesTacheGest']) && isset($_POST['AutresTacheGest']) && !empty($_POST['AutresTacheGest']) 
			    && isset($_POST['DiversTacheGest']) && !empty($_POST['DiversTacheGest']) && isset($_POST['TotalTache']) && !empty($_POST['TotalTache']) 
				&& isset($_POST['observationsCheckListGest']) && !empty($_POST['observationsCheckListGest'])) {
				
				$idCheckListGest = $_POST['idCheckListGest'];
				$idCheckListGestAg = $_POST['idCheckListGestAg'];
				$cimentTacheGest = $_POST['cimentTacheGest'];
				$fersTacheGest = $_POST['fersTacheGest'];
				$tolesTacheGest = $_POST['tolesTacheGest'];
				$AutresTacheGest = $_POST['AutresTacheGest'];
				$DiversTacheGest = $_POST['DiversTacheGest'];
				$TotalTache = $_POST['TotalTache'];
				$observationsCheckListGest = $_POST['observationsCheckListGest'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d");
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
			
										// ($today,$idChecklist,$idAgence,$id)
				$stmt = SuiviCargaisons::oldCapDay($today,$idCheckListGest,$idCheckListGestAg,$user['idUser']);
					$capOld = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$capOld = array(
							"id" => $result['idSuiviCargaisons'],
							"dateEntree" => $result['dateEntree'],
							"semiCiment" => $result['semiCiment'],
							"fer" => $result['fer'],
							"idChecklist" => $result['idChecklist'],
							"toles" => $result['toles'],
							"agence" => $result['agence'],
							"autres" => $result['autres'],
							"idUser" => $result['idUser'],
								);
						}
					
					if(empty($capOld)){
						
									//    save($dateEntree,$semiCiment,$fer,$toles,$autres,$idUser,$agence,$idChecklist,$id = null)
						$addSuiviCargaisons = SuiviCargaisons::save($today,$cimentTacheGest,$fersTacheGest,$tolesTacheGest,$AutresTacheGest,$DiversTacheGest,$TotalTache,$user['idUser'],$idCheckListGestAg,$idCheckListGest,$observationsCheckListGest);

						if ($addSuiviCargaisons === true) {
							$message = "la tache a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
					}else{
						
											//                 save($dateEntree,$semiCiment,$fer,$toles,$autres,$idUser,$agence,$idChecklist,$observations,$id = null)
						$addSuiviCargaisons = SuiviCargaisons::save($today,$cimentTacheGest,$fersTacheGest,$tolesTacheGest,$AutresTacheGest,$DiversTacheGest,$TotalTache,$user['idUser'],$idCheckListGestAg,$idCheckListGest,$observationsCheckListGest,$capOld['id']);

						if ($addSuiviCargaisons === true) {
							$message = "la tache a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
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