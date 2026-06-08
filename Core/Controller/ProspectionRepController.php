<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Agence;
use Core\Database\Chauffeurs;
use Core\Database\StatsVentes;
use Core\Database\ProspectionRep;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class ProspectionRepController extends AppController{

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
		
		$stmtReprVentes = StatsVentes::allRepresentants();
				
			$representants = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtReprVentes, SQLSRV_FETCH_ASSOC)) {
			
				$pers =  array(
						"VENDEUR"=>$result['VENDEUR'],
					);
				
				$representants[] = $pers;		
				
			}
			
		$stmtProspectionRep = ProspectionRep::all();
		$prospectionReps = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtProspectionRep, SQLSRV_FETCH_ASSOC)) {
			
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
					
							$pers =  array("idProspectionRep"=>$result['idProspectionRep'],
								"dateEntree"=>$result['dateEntree'],
								"nbreProspectionVisite"=>$result['nbreProspectionVisite'],
								"nbreProspectionTel"=>$result['nbreProspectionTel'],
								"nbreB2C"=>$result['nbreB2C'],
								"nbreB2R"=>$result['nbreB2R'],
								"nbreB2T"=>$result['nbreB2T'],
								"nbreB2B"=>$result['nbreB2B'],
								"nbreCmd"=>$result['nbreCmd'],
								"representant"=>$result['representant'],
								"nbreTotal"=>$result['nbreTotal'],
								"statut"=>$result['statut'],
								"user"=>$user1['login'],
								"agence"=>$agence['designation'],
							);
							
							$prospectionReps[] = $pers;
						}
					
					}
				
			 }else{
				 
				 if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
				 
						$pers =  array("idProspectionRep"=>$result['idProspectionRep'],
									"dateEntree"=>$result['dateEntree'],
									"nbreProspectionVisite"=>$result['nbreProspectionVisite'],
									"nbreProspectionTel"=>$result['nbreProspectionTel'],
									"nbreB2C"=>$result['nbreB2C'],
									"nbreB2R"=>$result['nbreB2R'],
									"nbreB2T"=>$result['nbreB2T'],
									"nbreB2B"=>$result['nbreB2B'],
									"nbreCmd"=>$result['nbreCmd'],
									"representant"=>$result['representant'],
									"nbreTotal"=>$result['nbreTotal'],
									"statut"=>$result['statut'],
									"user"=>$user1['login'],
									"agence"=>$agence['designation'],
								);
								
								$prospectionReps[] = $pers;
				 
					
					}
			 }
		}
	
	$this->render('prospectionRep.index',compact('prospectionReps','agences','representants'));
		
    }
	
	public function archives(){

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
			
		$stmtProspectionRep = ProspectionRep::all();
		$prospectionReps = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtProspectionRep, SQLSRV_FETCH_ASSOC)) {
			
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
					
						if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule   ', $result['statut']) == 0 || strcmp('Archive   ', $result['statut']) == 0 ){
					
							$pers =  array("idProspectionRep"=>$result['idProspectionRep'],
								"dateEntree"=>$result['dateEntree'],
								"nbreProspectionVisite"=>$result['nbreProspectionVisite'],
								"nbreProspectionTel"=>$result['nbreProspectionTel'],
								"nbreB2C"=>$result['nbreB2C'],
								"nbreB2R"=>$result['nbreB2R'],
								"nbreB2T"=>$result['nbreB2T'],
								"nbreB2B"=>$result['nbreB2B'],
								"nbreCmd"=>$result['nbreCmd'],
								"representant"=>$result['representant'],
								"nbreTotal"=>$result['nbreTotal'],
								"statut"=>$result['statut'],
								"user"=>$user1['login'],
								"agence"=>$agence['designation'],
							);
							
							$prospectionReps[] = $pers;
						}
					
					}
				
			 }else{
				 
				 if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule   ', $result['statut']) == 0 || strcmp('Archive   ', $result['statut']) == 0 ){
				 
						$pers =  array("idProspectionRep"=>$result['idProspectionRep'],
									"dateEntree"=>$result['dateEntree'],
									"nbreProspectionVisite"=>$result['nbreProspectionVisite'],
									"nbreProspectionTel"=>$result['nbreProspectionTel'],
									"nbreB2C"=>$result['nbreB2C'],
									"nbreB2R"=>$result['nbreB2R'],
									"nbreB2T"=>$result['nbreB2T'],
									"nbreB2B"=>$result['nbreB2B'],
									"nbreCmd"=>$result['nbreCmd'],
									"representant"=>$result['representant'],
									"nbreTotal"=>$result['nbreTotal'],
									"statut"=>$result['statut'],
									"user"=>$user1['login'],
									"agence"=>$agence['designation'],
								);
								
								$prospectionReps[] = $pers;
				 
					
					}
			 }
		}
	
	$this->render('prospectionRep.archives',compact('prospectionReps'));
		
    }
	
	public  function addProspectionRep(){
		header('content-type: application/json');
        $result = [];
		
        if(isset($_POST['nbreProspectionV']) && isset($_POST['nbreProspectionT'])  
			&& isset($_POST['nbreB2C']) && isset($_POST['nbreB2R']) 
			&& isset($_POST['nbreB2T']) && isset($_POST['nbreB2B']) 
			&& isset($_POST['nbreCmd'])&& isset($_POST['represent'])){
				
			$user = array();
			$session = Session::getInstance();
			$user = $_SESSION['user'];
			
			$date = date('Y-m-d');
			$today = date("Y-m-d h:m:s");	
			//initiation des variables
            $nbreProspectionV = (int)$_POST['nbreProspectionV'];
			$nbreProspectionT = (int)$_POST['nbreProspectionT'];
            $nbreB2C = (int)$_POST['nbreB2C'];
            $nbreB2R = (int)$_POST['nbreB2R'];
            $nbreB2T = (int)$_POST['nbreB2T'];
            $nbreB2B = (int)$_POST['nbreB2B'];
            $nbreCmd = (int)$_POST['nbreCmd'];
			
			$nbreProsp =  $nbreProspectionV + $nbreProspectionT;
			$nbreStatsB =  $nbreB2C + $nbreB2R + $nbreB2T + $nbreB2B;
			
			if($_POST['nbreProspectionV'] == 0){
				// var_dump('Test fonction 1');
				$nbreProspectionV = ' ';
			}
			if($_POST['nbreProspectionT'] == 0){
				// var_dump('Test fonction 2');
				$nbreProspectionT = ' ';
			}
			if($_POST['nbreB2C'] == 0){
				// var_dump('Test fonction 3');
				 $nbreB2C = ' ';
			}
			if($_POST['nbreB2R'] == 0){
				// var_dump('Test fonction 4');
				$nbreB2R = ' ';
			}
			if($_POST['nbreB2T'] == 0){
				// var_dump('Test fonction 5');
				$nbreB2T = ' ';
			}
			if($_POST['nbreB2B'] == 0){
				// var_dump('Test fonction 6');
				$nbreB2B = ' ';
			}
			if($_POST['nbreCmd'] == 0){
				// var_dump('Test fonction 7');
				 $nbreCmd = ' ';
			}
			
            $represent = explode("-",$_POST['represent']);
			$nomRepresent = $represent[0].' '.$represent[1];
            $nbreTotal = $_POST['nbreProspectionV']+$_POST['nbreProspectionT'];
			
			// var_dump($nbreProspectionV);
			// var_dump($nbreProspectionT);
			// var_dump($nbreB2C);
			// var_dump($nbreB2R);
			// var_dump($nbreB2T);
			// var_dump($nbreB2B);
			// var_dump($nbreCmd);
			// die();
			
				$stmt = ProspectionRep::oldCaisseDayId($today,$nomRepresent);
				$prospectionRepOld = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$prospectionRepOld =  array("idProspectionRep"=>$result['idProspectionRep'],
							"dateEntree"=>$result['dateEntree'],
							"nbreProspectionVisite"=>$result['nbreProspectionVisite'],
							"nbreProspectionTel"=>$result['nbreProspectionTel'],
							"nbreB2C"=>$result['nbreB2C'],
							"nbreB2R"=>$result['nbreB2R'],
							"nbreB2T"=>$result['nbreB2T'],
							"nbreB2B"=>$result['nbreB2B'],
							"nbreCmd"=>$result['nbreCmd'],
							"representant"=>$result['representant'],
							"nbreTotal"=>$result['nbreTotal'],
						);
				}	
				
				if(!empty($user)){
					
					if($nbreProsp == $nbreStatsB){
						
						if(empty($prospectionRepOld)){
						
						// save($dateEntree,$nbreProspectionVisite,$nbreProspectionTel,$nbreB2C,$nbreB2R,$nbreB2T,$nbreB2B,$nbreCmd,$representant,$nbreTotal,$idUser,$id = null)
						
						$addUpdate = ProspectionRep::save($today,$nbreProspectionV,$nbreProspectionT,$nbreB2C,$nbreB2R,$nbreB2T,$nbreB2B,$nbreCmd,$nomRepresent,$nbreTotal,'En cours',$user['idUser']);

							if ($addUpdate == TRUE) {
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1, "mes" => $message);
							}
							
						}else{
							
							// save($dateEntree,$nbreProspectionVisite,$nbreProspectionTel,$nbreB2C,$nbreB2R,$nbreB2T,$nbreB2B,$nbreCmd,$representant,$nbreTotal,$idUser,$id = null)
							
							// $addUpdate = ProspectionRep::save(date('Y-m-d',date_timestamp_get($arretCaisseOld['dateEntree'])),$arretCash,$arretOrangeMobile,$arretMtnMobile,$arretTpeMobile,$arretCarte,$arretCheque,$arretVirement,$totalBonPros,$totalCaisse,$user['agence'],$user['idUser'],$arretCaisseOld['idArretsCaisses']);
							
							$addUpdate = ProspectionRep::save(date('Y-m-d',date_timestamp_get($prospectionRepOld['dateEntree'])),$nbreProspectionV,$nbreProspectionT,$nbreB2C,$nbreB2R,$nbreB2T,$nbreB2B,$nbreCmd,$nomRepresent,$nbreTotal,'En cours',$user['idUser'],$prospectionRepOld['idProspectionRep']);
							
							if ($addUpdate == TRUE) {
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1, "mes" => $message);
							}
							
						}
						
					}else{
						$message = "Veuillez remplir les champs correctement (La somme des prospections doit etre egale a la somme des relances des types de clients";
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}else {
					$message = "Erreur lors de l'enregistrement 111";
					$result = array("statuts" => 1, "mes" => $message);
				}
		}else {
			$message = "Erreur lors de l'enregistrement 2222 ";
			$result = array("statuts" => 1, "mes" => $message);
		}
		
		echo json_encode($result);
		
	}
	
	
	public function detailProspectionRep(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = ProspectionRep::searchById($id);
				$prospectionRep = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmtUser = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
					$prospectionRep =  array("idProspectionRep"=>$result['idProspectionRep'],
							"dateEntree"=>$result['dateEntree'],
							"nbreProspectionVisite"=>$result['nbreProspectionVisite'],
							"nbreProspectionTel"=>$result['nbreProspectionTel'],
							"nbreB2C"=>$result['nbreB2C'],
							"nbreB2R"=>$result['nbreB2R'],
							"nbreB2T"=>$result['nbreB2T'],
							"nbreB2B"=>$result['nbreB2B'],
							"nbreCmd"=>$result['nbreCmd'],
							"representant"=>$result['representant'],
							"nbreTotal"=>$result['nbreTotal'],
							"login"=>$user['login'],
						);
				}
				
            if(!empty($prospectionRep)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Entrée  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($prospectionRep['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> nbre Prospection Visite </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prospectionRep['nbreProspectionVisite'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">nbre Prospection Tel</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prospectionRep['nbreProspectionTel'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Nbre B2C </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['nbreB2C'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Nbre B2R </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['nbreB2R'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nbre B2T </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['nbreB2T'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> nbreB2B</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['nbreB2B'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nbre Commande </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['nbreCmd'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> representant </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['representant'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> nbreTotal </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prospectionRep['nbreTotal'].  '</span>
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
	
	
}

?>