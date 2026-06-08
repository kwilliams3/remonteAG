<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

use Core\Database\Veilles2080;
use Core\Database\Concurrent;
use Core\Database\ReponsesVeilles2080;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class Veilles2080Controller extends AppController{

    public function index(){

		$stmtVeilles2080 = Veilles2080::all();
		$veilles2080 = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtVeilles2080, SQLSRV_FETCH_ASSOC)) {
			
			if (is_null($result['dateEntree'])){ 
			
					$pers = array(
						"id" => $result['idVielles2080'],
						"dateEntree" => 'Aucune',
						"codex3" => $result['codex3'],
						"designation" => $result['designation'],
						"famille" => $result['famille'],
						"familleDetail" => $result['familleDetail'],
						"priorite" => $result['priorite'],
					);
				
				$veilles2080[] = $pers;
			
			}else{
				
				$pers = array(
					"id" => $result['idVielles2080'],
					"dateEntree" => date('d-m-Y',date_timestamp_get($result['dateEntree'])),
					"codex3" => $result['codex3'],
					"designation" => $result['designation'],
					"famille" => $result['famille'],
					"familleDetail" => $result['familleDetail'],
					"priorite" => $result['priorite'],
				);
				
				$veilles2080[] = $pers;
				
				
			}
			
		}
		
		$stmtConcurrents = Concurrent::all();
			$concurrents = array();
			$pers2 = array();
			while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array("id"=>$result4['idConcurrent'],
								"designation"=>$result4['designation'], );
				
				$concurrents[] = $pers2;
			}
	
	    $this->render('veilles2080.index',compact('veilles2080','concurrents'));

		}
		
		public function MiseJourArticles() {
			
			header('content-type: application/json');
			$result = [];
		
			if(isset($_FILES['fichierArt']) && !empty($_FILES['fichierArt'])){
				
				$extension = pathinfo($_FILES['fichierArt']['name'], PATHINFO_EXTENSION);
				
			if($extension == 'xlsx' || $extension == 'xls'){
				
				move_uploaded_file($_FILES['fichierArt']['tmp_name'], 'Veilles2080Articles/' . basename($_FILES['fichierArt']['name']));
						
				$fichierArt = $_FILES['fichierArt']['name'];

				$excelReader = \PHPExcel_IOFactory::createReaderForFile('Veilles2080Articles/'.$fichierArt);
				$excelObj = $excelReader->load('Veilles2080Articles/'.$fichierArt);
				$worksheet = $excelObj->getActiveSheet();
				$lastRow = $worksheet->getHighestRow();
				
				$codex3 = (string)$worksheet->getCell('C1')->getValue();
				$designation = (string)$worksheet->getCell('D1')->getValue();
				$famille = (string)$worksheet->getCell('A1')->getValue();
				$familleDetail = (string)$worksheet->getCell('B1')->getValue();
				$priorite = (string)$worksheet->getCell('E1')->getValue();
				
				/* var_dump($codex3);
				var_dump($designation);
				var_dump($famille);
				var_dump($familleDetail);
				var_dump($priorite);
				die(); */
				
					if(strcmp($codex3, 'CODE') == 0 && strcmp($designation, 'DESIGNATION') == 0 && strcmp($famille, 'FAMILLE PDG') == 0 && strcmp($familleDetail, 'FAMILLE DETAILS') == 0 && strcmp($priorite, 'Priorité') == 0){
						
						$nbreItem = 0;
						$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
							$nbreItem = $nbreItem + 1;
							
							$codex3 = (string)$worksheet->getCell('C'.$row)->getValue();
							$designation = (string)$worksheet->getCell('D'.$row)->getValue();
							$famille = (string)$worksheet->getCell('A'.$row)->getValue();
							$familleDetail = (string)$worksheet->getCell('B'.$row)->getValue();
							$priorite = (int)$worksheet->getCell('E'.$row)->getValue();
							
							$stmt = Veilles2080::oldArticle($codex3);
							
							$oldArticle = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$oldArticle =  array("idVielles2080"=>$result['idVielles2080'],
										"codex3"=>$result['codex3'],
										"designation"=>$result['designation'],
										"famille"=>$result['famille'],
										"familleDetail"=>$result['familleDetail'],
										"priorite"=>$result['priorite'],
									);
							}
							
							$date = date('d-m-Y');
							$today = date("Y-m-d h:m:s");
							

							if(empty($oldArticle)){
								
								$addArticles = Veilles2080::save($today,$codex3,$designation,$famille,$familleDetail,$priorite);

								if ($addArticles == TRUE) {
									$message = "L'enregistrement a ete bien effectue";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
								
							}else{
								
								$addArticles = Veilles2080::save($today,$codex3,$designation,$famille,$familleDetail,$priorite,$oldArticle['idVielles2080']);

								if ($addArticles == TRUE) {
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
			
			echo json_encode($result);
		}
		
		
}

?>