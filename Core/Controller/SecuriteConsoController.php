<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

use Core\Database\User;
use Core\Database\RelanceClt;
use Core\Database\Campagne;
use Core\Database\Logs;
use Core\Database\Representants1;
use Core\Database\Clients;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\SecuriteConso;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Database\ArticlesPrix;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class SecuriteConsoController extends AppController{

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
		
		$stmtSecuriteConso = SecuriteConso::all();
		$securiteConsos = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtSecuriteConso, SQLSRV_FETCH_ASSOC)) {
			
			 $pers =  array("idSecuriteConso"=>$result['idSecuriteConso'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"stockCritique"=>$result['stockCritique'],
						"stockMin"=>$result['stockMin'],
						"stockMax"=>$result['stockMax'],
					);
				
				$securiteConsos[] = $pers;
			
		}
		
		$this->render('SecuriteConso.index',compact('securiteConsos'));
		
    }
	
	
	public function ajouterSecuriteConsoOld(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
			if(isset($_POST['codeArticle']) && isset($_POST['designationArticle']) && isset($_POST['stockCritique']) 
				&& isset($_POST['stockMin']) && isset($_POST['stockMax'])){
				
				$codeArticle = explode(" ",$_POST['codeArticle']);
				$designationArticle = $_POST['designationArticle'];
				$stockCritique = $_POST['stockCritique'];
				$stockMin = $_POST['stockMin'];
				$stockMax = $_POST['stockMax'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArticle[0]) && !empty($designationArticle) && !empty($stockCritique)
					&& !empty($stockMin) && !empty($stockMax)){
					
					if (strcmp($designationArticle,'undefined') !== 0){
						
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
								$stmt = SecuriteConso::searchArticle($codeArticle[0]);
									$SecuriteConsoExist = array();
									$pers = array();
									
									while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
									
										$SecuriteConsoExist = array("idSecuriteConso"=>$result['idSecuriteConso'],
																"codeArticle"=>$result['codeArticle'],
																"designation"=>$result['designation'],
																"stockCritique"=>$result['stockCritique'],
																"stockMin"=>$result['stockMin'],
																"stockMax"=>$result['stockMax'],
																);
									}
									
									if (empty($SecuriteConsoExist)){
														//       save($codeArticle,$designation,$stockCritique,$stockMin,$stockMax,$id = null)
										$addSecurite = SecuriteConso::save($codeArrivage[0],$designationArticle,$stockCritique,$stockMin,$stockMax);
										
										if ($addSecurite === true) {
											$message = "Le fichier a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}	
										
									}else{
										
																//    save($codeArticle,$designation,$stockCritique,$stockMin,$stockMax,$id = null)
										$addSecurite = SecuriteConso::save($codeArrivage[0],$designationArticle,$stockCritique,$stockMin,$stockMax,$SecuriteConsoExist[idSecuriteConso]);
										
										if ($addSecurite === true) {
											$message = "Le fichier a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}	
										
									}
															
									
								
								}else{
									
									$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
									$result = array("statuts" => 2, "mes" => $message);
									
								}
								
						}else{
							
							$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
							$result = array("statuts" => 1,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires 22';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 11';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }

	public function ajouterSecuriteConso() {
			
			header('content-type: application/json');
			$result = [];
			
			// var_dump('Test Plus');
			
			if(isset($_FILES['fichierSecurite']) && !empty($_FILES['fichierSecurite'])){
			
				$extension = pathinfo($_FILES['fichierSecurite']['name'], PATHINFO_EXTENSION);
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
			if($extension == 'xlsx' || $extension == 'xls'){
				move_uploaded_file($_FILES['fichierSecurite']['tmp_name'], 'Securite/' . basename($_FILES['fichierSecurite']['name']));
					
				$fichierSecurite = $_FILES['fichierSecurite']['name'];
				
				// $excelReader = \PHPExcel_IOFactory::createReaderForFile('Veilles2080Articles/'.$fichierArt);
				
				$excelReader = \PHPExcel_IOFactory::createReaderForFile('Securite/'.$fichierSecurite);
				$excelObj = $excelReader->load('Securite/'.$fichierSecurite);
				$worksheet = $excelObj->getActiveSheet();
				$lastRow = $worksheet->getHighestRow();
				
				$codeArticle = (string)$worksheet->getCell('A1')->getValue();
				$designation = (string)$worksheet->getCell('B1')->getValue();
				$stockCritique = (string)$worksheet->getCell('O1')->getValue();
				$stockMin = (string)$worksheet->getCell('P1')->getValue();
				$stockMax = (string)$worksheet->getCell('Q1')->getValue();
				
				/* var_dump($codeArticle);
				var_dump(strcmp($codeArticle, 'Article'));
				var_dump($designation);
				var_dump(strcmp($designation, 'Designation'));
				var_dump($stockMin);
				var_dump(strcmp($stockMin, 'Seuil minimum (stock de sécurité)'));
				var_dump($stockCritique);
				var_dump(strcmp($stockCritique, 'Stock critique (point de rupture)'));
				var_dump($stockMax);
				var_dump(strcmp($stockMax, 'Seuil minimum (stock de sécurité)'));  */
				
					if(strcmp($codeArticle, 'Article') == 0 && strcmp($designation, 'Designation') == 0 && strcmp($stockMin, 'Seuil minimum (stock de sécurité)') == 0 
					&& strcmp($stockCritique, 'Stock critique (point de rupture)') == 0 && strcmp($stockMax, 'Seuil maximum (commande sur 3 mois)') == 0){
						
						$nbreItem = 0;
						$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
							$nbreItem = $nbreItem + 1;
							
							$codeArticle1 = (string)$worksheet->getCell('A'.$row)->getValue();
							$designation1 = (string)$worksheet->getCell('B'.$row)->getValue();
							$stockCritique1 = (int)$worksheet->getCell('O'.$row)->getCalculatedValue();
							$stockMin1 = (int)$worksheet->getCell('P'.$row)->getCalculatedValue();
							$stockMax1 = (int)$worksheet->getCell('Q'.$row)->getCalculatedValue();
							
							/* var_dump((string)$worksheet->getCell('A'.$row)->getValue());
							var_dump((int)$worksheet->getCell('O'.$row)->getCalculatedValue());
							var_dump((int)$worksheet->getCell('P'.$row)->getCalculatedValue());
							var_dump((int)$worksheet->getCell('Q'.$row)->getCalculatedValue());
							die(); */
							
							$nbreCodeX3 = strlen($codeArticle1);
							
							$ecart = 15 - $nbreCodeX3;
							
							$bonCodeX3 =  $codeArticle1 . str_repeat(" ", $ecart);
							
							$stmt = SecuriteConso::searchArticle($bonCodeX3);
							$SecuriteConsoExist = array();
							$pers = array();
							
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$SecuriteConsoExist = array("idSecuriteConso"=>$result['idSecuriteConso'],
														"codeArticle"=>$result['codeArticle'],
														"designation"=>$result['designation'],
														"stockCritique"=>$result['stockCritique'],
														"stockMin"=>$result['stockMin'],
														"stockMax"=>$result['stockMax'],
														);
							}
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");

							// var_dump($oldArticle);
							// var_dump($codeSage);
							// var_dump($codex3);
							// die();
							
							
							if(empty($SecuriteConsoExist)){

										//       save($codeArticle,$designation,$stockCritique,$stockMin,$stockMax,$id = null)
								$addSecurite = SecuriteConso::save($codeArticle1,$designation1,$stockCritique1,$stockMin1,$stockMax1);
								
								if ($addSecurite === true) {
									$message = "Le fichier a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}	
								
							}else{
												//    save($codeArticle,$designation,$stockCritique,$stockMin,$stockMax,$id = null)
								$addSecurite = SecuriteConso::save($bonCodeX3,$designation1,$stockCritique1,$stockMin1,$stockMax1,$SecuriteConsoExist['idSecuriteConso']);
								
								if ($addSecurite === true) {
									$message = "Le fichier a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}	
										
								
							}
					
						}
							// var_dump('Test de fonctionnement 1');
							
							if ($nbreItem == $nbreItemTotal) {
								// var_dump('Test de fonctionnement 02');
								
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								//var_dump('Test de fonctionnement 03');
								
								$message = "Tout les éléments non pas été enregistré ";
								$result = array("statuts" => 1, "mes" => $message);
							}
						
					}else{
						
						$message = "Le document excel n'est pas conforme, merci de verifier le document ";
						$result = array("statuts" => 1, "mes" => $message);
					}		  
				 
				 }else{
					 
					 $message = "Veuillez entrer un document excel ";
					 $result = array("statuts" => 1, "mes" => $message);
				  
				  }
				
		    }
			
			// var_dump($result);
			
			echo json_encode($result);
		}


	public function miseJourArticleArrivages() {
			
			header('content-type: application/json');
			$result = [];
			
			if(isset($_POST['dateEffectiveArrivage']) && !empty($_POST['dateEffectiveArrivage']) 
				&& isset($_POST['CommentaireMiseJourArrivage']) && !empty($_POST['CommentaireMiseJourArrivage']) 
				&& isset($_FILES['fichierMiseJourArrivage']) && !empty($_FILES['fichierMiseJourArrivage'])){
			
				$extension = pathinfo($_FILES['fichierMiseJourArrivage']['name'], PATHINFO_EXTENSION);
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
			if($extension == 'xlsx' || $extension == 'xls'){
				
				// var_dump($_FILES['fichierArrivage']['name']);
				
				move_uploaded_file($_FILES['fichierMiseJourArrivage']['tmp_name'], 'Arrivages/' . basename($_FILES['fichierMiseJourArrivage']['name']));
					
				$fichierArrivage = $_FILES['fichierMiseJourArrivage']['name'];
				$dateEffectiveArrivage = $_POST['dateEffectiveArrivage'];
				$CommentaireMiseJourArrivage = $_POST['CommentaireMiseJourArrivage'];
				
				// $excelReader = \PHPExcel_IOFactory::createReaderForFile('Veilles2080Articles/'.$fichierArt);
				
				$excelReader = \PHPExcel_IOFactory::createReaderForFile('Arrivages/'.$fichierArrivage);
				$excelObj = $excelReader->load('Arrivages/'.$fichierArrivage);
				$worksheet = $excelObj->getActiveSheet();
				$lastRow = $worksheet->getHighestRow();
				
				$codeSage = (string)$worksheet->getCell('A1')->getValue();
				$codex3 = (string)$worksheet->getCell('B1')->getValue();
				$designation = (string)$worksheet->getCell('C1')->getValue();
				$qtite = (string)$worksheet->getCell('D1')->getValue();
				$statut = (string)$worksheet->getCell('E1')->getValue();
				
					if(strcmp($codeSage, 'CodeSage') == 0 && strcmp($codex3, 'CodeX3') == 0 
					&& strcmp($designation, 'Designation') == 0 && strcmp($qtite, 'QTE') == 0 && strcmp($statut, 'STATUT') == 0){
						
						$nbreItem = 0;
						$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
							$nbreItem = $nbreItem + 1;
							
							$codeSage = (string)$worksheet->getCell('A'.$row)->getValue();
							$codex3 = (string)$worksheet->getCell('B'.$row)->getValue();
							$designation = (string)$worksheet->getCell('C'.$row)->getValue();
							$qtite = (string)$worksheet->getCell('D'.$row)->getValue();
							$statut = (string)$worksheet->getCell('E'.$row)->getValue();
							
							$nbreCodeX3 = strlen($codex3);
							
							$ecart = 15 - $nbreCodeX3;
							
							$bonCodeX3 =  $codex3 . str_repeat(" ", $ecart);
							
											//  miseJourArrivage($statut,$codex3)
							$stmt = Arrivage::searchArticleArrivage('En cours  ',$bonCodeX3);
							
							$oldArticle = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$oldArticle =  array("idArrivage"=>$result['idArrivage'],
												"codeArticle"=>$result['codeArticle'],
												"CodeX3"=>$result['codeX3'],
												"designation"=>$result['designation'],
												"famille"=>$result['famille'],
												"qtite"=>$result['qtite'],
												"dateProbaleArrivee"=>$result['dateProbaleArrivee'],
												"dateEntree"=>$result['dateEntree'],
												"observationsAchat"=>$result['observationsAchat'],
												);
							}
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");
							

							if(!empty($oldArticle)){
								// var_dump($oldArticle);
								// die();
								//       	             ($statut,$observationsArrivage,$dateEffectiveArrivee,$codex3)			
							$addArrivage = Arrivage::miseJourArrivage('Termine',$CommentaireMiseJourArrivage,$dateEffectiveArrivage,$oldArticle['idArrivage']);
										
								if ($addArrivage == TRUE) {
									$message = "L'enregistrement a ete bien effectue";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
								
							}
						}
							// var_dump('Test de fonctionnement 1');
							
							if ($nbreItem == $nbreItemTotal) {
								// var_dump('Test de fonctionnement 02');
								
								$message = "L'enregistrement a ete bien effectue";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								//var_dump('Test de fonctionnement 03');
								
								$message = "Tout les éléments non pas été enregistré ";
								$result = array("statuts" => 1, "mes" => $message);
							}
						
					}else{
						
						$message = "Le document excel n'est pas conforme, merci de verifier le document ";
						$result = array("statuts" => 1, "mes" => $message);
					}		  
				 
				 }else{
					 
					 $message = "Veuillez entrer un document excel ";
					 $result = array("statuts" => 1, "mes" => $message);
				  
				  }
				
		    }
			
			// var_dump($result);
			
			echo json_encode($result);
		}
	
}

?>