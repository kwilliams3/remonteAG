<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\User;
use Core\Database\TachesActivites;
use Core\Database\RapportActivitesAG;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class RapportActiviteController extends AppController{

    public function index(){
		
		// Plage de date par defaut de la requete
		
		$today = date("Y-m-d");
		
		$year = substr($today, 0, -6);   
		$month = substr($today, -5, -3);   
		$day = substr($today, -2);   
	 
		// récupère la date du jour
		$date_string = mktime(0,0,0,$month,$day,$year);
	 
		// Supprime les jours
		$timestamp = $date_string - (30 * 86400);
		$nouvelle_date = date("Y-m-d", $timestamp); 
		
		
		// recuperation des elements de la personne connecter
		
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
		
		// Recupere la liste des taches d'activité
		
		$stmtTachesActivites = TachesActivites::SelectAll();
		$tachesActivites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idTachesActivites'],
				"designation" => $result['designation'],
				"standard" => $result['standard'],
			);
			$tachesActivites[] = $pers;
		}

	// Recupere la liste des rapport des taches d'activité des agences
		$stmtRapportActivite = RapportActivitesAg::selectPeriod($nouvelle_date,$today);
		
		$rapportActivites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtRapportActivite, SQLSRV_FETCH_ASSOC)) {
			
			// les elements
			
			$stmtTachesActivite = TachesActivites::searchById($result['idTache']);
            $tacheActivite = array();
            while ($result0 = sqlsrv_fetch_array($stmtTachesActivite, SQLSRV_FETCH_ASSOC)) {
                $tacheActivite = array(
                    "id" => $result0['idTachesActivites'],
					"designation" => $result0['designation'],
					"standard" => $result0['standard'],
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
			
			$stmtAgence = Agence::searchById($result['idAgence']);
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
					
						$pers = array(
							"id" => $result['idRapportActivitesAG2'],
							"dateEntree" => $result['dateEntree'],
							"commentaires" => $result['commentaires'],
							"nombre" => $result['nombre'],
							"agence" => $agence['designation'],
							"user" => $user1['login'],
							"tacheActivite" => $tacheActivite['designation'],
						);
						
						$rapportActivites[] = $pers;
				
					}
				
				
			}else{
				
					$pers = array(
					"id" => $result['idRapportActivitesAG2'],
					"dateEntree" => $result['dateEntree'],
					"commentaires" => $result['commentaires'],
					"nombre" => $result['nombre'],
					"agence" => $agence['designation'],
					"user" => $user1['login'],
					"tacheActivite" => $tacheActivite['designation'],
				);
				
				// var_dump($result['idRapportActivitesAG2']);
				// var_dump($user1['login']);
			
				$rapportActivites[] = $pers;
				
				
			}
			
			
		}
		
		 // die();
	
	$this->render('RapportActivite.index',compact('rapportActivites','tachesActivites'));

  }

	public function addActiviteAg()
	{
		header('content-type: application/json');
		$result = [];
		
			$stmtTachesActivites = TachesActivites::all();
			$tachesActivites = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idTachesActivites'],
					"designation" => $result['designation'],
					"standard" => $result['standard'],
				);
				$tachesActivites[] = $pers;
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
			
			$date = date('d-m-Y');
			$today = date("Y-m-d h:m:s");
			
			for ($i = 0; $i < sizeof($tachesActivites); $i++) {
				
				if(isset($_POST[$tachesActivites[$i]['id'].'number']) && isset($_POST[$tachesActivites[$i]['id'].'Com'])){
					
															// searchByAgence($idAgence,$dateEntree,$idTache){
					$stmtRapportActivite = RapportActivitesAg::searchByAgence($agenceUser['id'],$today,$tachesActivites[$i]['id']);
					$rapportActivite = array();
					while ($result = sqlsrv_fetch_array($stmtRapportActivite, SQLSRV_FETCH_ASSOC)) {
						
						$rapportActivite = array(
							"id" => $result['idRapportActivitesAG'],
							"dateEntree" => $result['dateEntree'],
							"commentaires" => $result['commentaires'],
							"agence" => $result['idAgence'],
							"user" => $result['idUser'],
							"tacheActivite" => $result['idTache'],
							"nombre" => $result['nombre'],
						);
								
					}		
					
					if(!empty($rapportActivite)){
						
						//var_dump('Test 01');
						
						$number = $_POST[$tachesActivites[$i]['id'].'number'];
						$commentaires = $_POST[$tachesActivites[$i]['id'].'Com'];
					
										//	save($dateEntree,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
						$addRapport = RapportActivitesAg::save($today,$commentaires,$user['idUser'],$agenceUser['id'],$tachesActivites[$i]['id'],$number,$rapportActivite['id']);

						if ($addRapport === true) {
							$message = "le rapport a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
						
					}else{
						
						/// var_dump('Test 02');
						
						$number = $_POST[$tachesActivites[$i]['id'].'number'];
						$commentaires = $_POST[$tachesActivites[$i]['id'].'Com'];
					
										//	save($dateEntree,$commentaires,$idUser,$idAgence,$idTache,$id = null)
						$addRapport = RapportActivitesAg::save($today,$commentaires,$user['idUser'],$agenceUser['id'],$tachesActivites[$i]['id'],$number);

						if ($addRapport === true) {
							$message = "le rapport a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
					}
					
					
				 }
				
			}

		echo json_encode($result); 
	}

}

?>