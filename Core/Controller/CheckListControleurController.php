<?php

namespace Core\Controller;

use Core\Database\TacheCheckControleur;
use Core\Database\User;
use Core\Database\EspaceVides;
use Core\Database\Articles;
use Core\Database\CheckListControleur;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class CheckListControleurController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
			$stmtCheckList = CheckListControleur::all();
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
							
							$stmtTacheCheck = TacheCheckControleur::searchById($result['idTache']);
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
					
					$stmtTacheCheck = TacheCheckControleur::searchById($result['idTache']);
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
					// var_dump('Test de fonction 01');
					// var_dump($result['idUser']);
					// var_dump($agence); 
					// var_dump('Test de fonction 02');
					
					$pers = array(
						"id" => $result['idCheckListControleur'],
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
			
			$stmtTacheCheck = TacheCheckControleur::selectTaches();
				$taches = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idTacheCheckControleur'],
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
				
				$stmtArticles1 = Articles::searchArticle();
				$articles1 = array();
				$pers1 = array();
				
				while ($result4 = sqlsrv_fetch_array($stmtArticles1, SQLSRV_FETCH_ASSOC)) {
					$pers1 =  array("CODE"=>$result4['CODE'],
									"CODE_SAGE"=>$result4['CODE_SAGE'],
									"DESIGNATION"=>$result4['DESIGNATION']);
									
					$articles1[] = $pers1 ;				
				}
				
			$this->render('CheckListControleur.index',compact('checkLists','agences','taches','articles1'));

		  }
		  
	
	 public function espaceVides(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
			$stmtEspaceVides = EspaceVides::all();
			$espaceVides = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtEspaceVides, SQLSRV_FETCH_ASSOC)) {
				 
				 $privileges = 'Controleur';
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
							
							$pers = array(
								"id" => $result['idEspaceVides'],
								"dateEntree" => $result['dateEntree'],
								"codeArticles" => $result['codeArticles'],
								"numeroBC" => $result['numeroBC'],
								"agence" => $agence['designation'],
								"observations" => $result['observations'],
								"login" => $user1['login'],
							);
							$espaceVides[] = $pers;
							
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
					
					$pers = array(
							"id" => $result['idEspaceVides'],
							"dateEntree" => $result['dateEntree'],
							"codeArticles" => $result['codeArticles'],
							"numeroBC" => $result['numeroBC'],
							"agence" => $agence['designation'],
							"observations" => $result['observations'],
							"login" => $user1['login'],
						);
					$espaceVides[] = $pers;
				}
				
			}
			
			
				
			$this->render('CheckListControleur.espacesVides',compact('espaceVides'));

		  }


    public function addCheckListControleur()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['taches']) && !empty($_POST['taches']) && isset($_POST['agenceCklCon']) && !empty($_POST['agenceCklCon'])) {

					$taches = [];
					$taches = explode(",", $_POST['taches']);
					$agenceCklCon = $_POST['agenceCklCon'];
				
                    for ($i = 0; $i <count($taches); $i++) {
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
						
						$detailTache = explode("_", $taches[$i]);
						
						$stmt = CheckListControleur::oldCapDay($today,$detailTache[0],$agenceCklCon,$user['idUser']);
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
							
							$addCheckList = CheckListControleur::save($today,$detailTache[1],$detailTache[0],$agenceCklCon,$user['idUser']);

							if ($addCheckList === true) {
								$message = "la tache a bien ete enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
							    
							$addCheckList = CheckListControleur::save($today,$detailTache[1],$detailTache[0],$agenceCklCon,$user['idUser'],$capOld['id']);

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

	 public function espaceVideCheckListControleur()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['idCheckList']) && !empty($_POST['idCheckList']) && isset($_POST['idCheckListAg']) && !empty($_POST['idCheckListAg']) 
				&& isset($_POST['codeArtCampControl']) && !empty($_POST['codeArtCampControl']) && isset($_POST['numeroBcCheckList']) && !empty($_POST['numeroBcCheckList']) 
			    && isset($_POST['observationsCheckList']) && !empty($_POST['observationsCheckList'])) {
				
				$idCheckList = $_POST['idCheckList'];
				$idCheckListAg = $_POST['idCheckListAg'];
				$codeArtCampControl = $_POST['codeArtCampControl'];
				$numeroBcCheckList = $_POST['numeroBcCheckList'];
				$observationsCheckList = $_POST['observationsCheckList'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d");
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				
										// ($today,$idChecklist,$idAgence,$id)
				$stmt = EspaceVides::oldCapDay($today,$idCheckList,$idCheckListAg,$user['idUser']);
					$capOld = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$capOld = array(
							"id" => $result['idEspaceVides'],
							"codeArticles" => $result['codeArticles'],
							"numeroBC" => $result['numeroBC'],
							"observations" => $result['observations'],
							"idChecklist" => $result['idChecklist'],
							"dateEntree" => $result['dateEntree'],
							"idAgence" => $result['idAgence'],
							"idUser" => $result['idUser'],
								);
						}
						
					if(empty($capOld)){
						
									// save($codeArticles,$numeroBC,$observations,$dateEntree,$idAgence,$idUser,$idChecklist,$id = null)
						$addEspaceVide = EspaceVides::save($codeArtCampControl,$numeroBcCheckList,$observationsCheckList,$today,$idCheckListAg,$user['idUser'],$idCheckList);
						
						if ($addEspaceVide === true) {
							
							$message = "la tache a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
							
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
					}else{
						
											// save($codeArticles,$numeroBC,$observations,$dateEntree,$idAgence,$idUser,$idChecklist,$id = null)
						$addEspaceVide = EspaceVides::save($codeArtCampControl,$numeroBcCheckList,$observationsCheckList,$today,$idCheckListAg,$user['idUser'],$idCheckList,$capOld['id']);

						if ($addEspaceVide === true) {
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