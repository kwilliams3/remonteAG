<?php

namespace Core\Controller;

use Core\Database\ResultatsEnquetes;
use Core\Database\Agence;
use Core\Database\User;
use Core\Database\EnquetesClients;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class ResultatsEnquetesController extends AppController{

    public function index(){
		
		$stmtResultatsEnquetes = ResultatsEnquetes::all();
		$resultatsEnquetes = array();
		
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtResultatsEnquetes, SQLSRV_FETCH_ASSOC)) {
            
                $stmt = EnquetesClients::searchById($result['idEnquete']);
				$enqueteClient = array();
				
				while ($result3 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result3['idUser']);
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
					
					$enqueteClient = array("id" => $result3['idEnquetesClient'],
									"designation" => $result3['designation'],
									"dateDebut" => $result3['dateDebut'],
									"dateFin" => $result3['dateFin'],
									"description" => $result3['description'],
									"dateEntree" => $result3['dateEntree'],
									"statut" => $result3['statut'],
									"user" => $user1['login'],
									"agence" => $agence['designation'],
								);
				}
            
			$pers = array(
				"id" => $result['idResultatsEnquetes'],
				"observations" => $result['observations'],
				"pourcentageInterroges" => $result['pourcentageInterroges'],
				"pourcentageSatisfaction" => $result['pourcentageSatisfaction'],
				"documents" => $result['documents'],
				"dateEntree" => $result['dateEntree'],
				"designation" => $enqueteClient['designation'],
			);
			$resultatsEnquetes[] = $pers;
		}
		
		$this->render('resultatsEnquetes.index',compact('resultatsEnquetes'));

	}

}

?>