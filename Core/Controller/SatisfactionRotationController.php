<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\PrdtsRotationLente;
use Core\Database\TypeRotation;
use Core\Database\SatisfactionRotation;
use Core\Database\Rupture;
use Core\Database\TypeArticle;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\BonNonTraite;
use Core\Database\Articles;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class SatisfactionRotationController extends AppController{

   public function index(){

			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			$stmtSatisfactionRotation = SatisfactionRotation::all();
			$satisfactionRotations = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtSatisfactionRotation, SQLSRV_FETCH_ASSOC)) {
				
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
					
					$stmtType = TypeRotation::searchById($result['idType']);
					$typeRotation = array();
					while ($result3= sqlsrv_fetch_array($stmtType, SQLSRV_FETCH_ASSOC)) {
						 $typeRotation = array(
							"id" => $result3['idTypeRotation'],
							"designation" => $result3['designation'],
						);
					}
					
					// prdt rotation lente
						$stmtPrdtRotLente = PrdtsRotationLente::searchById($result['idPrdtRot']);
						$prdtRot = array();
						while ($result4 = sqlsrv_fetch_array($stmtPrdtRotLente, SQLSRV_FETCH_ASSOC)) {
							$prdtRot = array(
								"id" => $result4['idPrdtsRotationLente'],
								"designation" => $result4['designation'],
								"famille" => $result4['famille'],
								"actionsMenes" => $result4['actionsMenes'],
								"codeArticle" => $result4['codeArticle'],
							);
						}
					
						$pers =  array("idSatisfactionRotation"=>$result['idSatisfactionRotation'],
								"observations"=>$result['observations'],
								"typeRotation"=>$typeRotation['designation'],
								"dateEntree"=>$result['dateEntree'],
								"codeArticle"=>$prdtRot['codeArticle'],
								"designation"=>$prdtRot['designation'],
								"user"=>$user1['login'],
								"agence"=>$agence['designation']
							);
							
						$satisfactionRotations[] = $pers;
						 
			 }
						 
			// la liste des type d'articles
				$stmtTypeRotation = TypeRotation::all();
					$typesRotations = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtTypeRotation, SQLSRV_FETCH_ASSOC)) {
						$pers = array(
							"id" => $result['idTypeRotation'],
							"designation" => $result['designation'],
						);
						$typesRotations[] = $pers;
					}

		$this->render('satisfactionRotation.index',compact('satisfactionRotations','typesRotations'));
			
			
    }
	
	public function addSatisfactionRotation(){
		
        header('content-type: application/json');
        $result = [];
			
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				/*       : 'id='+id+'&typeEnquete='+typeEnquete+'&observationEnquete='+observationEnquete     */
						
			if(isset($_POST['id']) && isset($_POST['typeEnquete']) && isset($_POST['observationEnquete'])){
			
				$id = $_POST['id'];
				$typeEnquete = $_POST['typeEnquete'];
				$observationEnquete = $_POST['observationEnquete'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($id) && !empty($typeEnquete) && !empty($observationEnquete)){
				
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
						
						// prdt rotation lente
						$stmtPrdtRotLente = PrdtsRotationLente::searchById($id);
						$prdtRot = array();
						while ($result = sqlsrv_fetch_array($stmtPrdtRotLente, SQLSRV_FETCH_ASSOC)) {
							$prdtRot = array(
								"id" => $result['idPrdtsRotationLente'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"actionsMenes" => $result['actionsMenes'],
								"codeArticle" => $result['codeArticle'],
							);
						}
						
						$date = date('d-m-Y');
						$today = date("Y-m-d");
						
						if(!empty($prdtRot)){
							
								//                           save($dateEntree,$observations,$idType,$idPrdtRot,$idUser,$idAgence,$id = null)
							$addSatisfactionRotation = SatisfactionRotation::save($today,$observationEnquete,$typeEnquete,$id,$user['idUser'],$user['agence']);
							if ($addSatisfactionRotation === true) {
								$message = "L'enquete a ete bien enregistre";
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

}

?>