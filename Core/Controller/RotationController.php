<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

use Core\Database\User;
use Core\Database\Rotation;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class RotationController extends AppController{

   public function index(){
	   
	   if(isset($_POST['lotArt']) && !empty($_POST['lotArt'])){
		   
		   $lotArt = $_POST['lotArt'];
		   
				$session = new Session();
				$session->write('lotArt',$lotArt);
				
				$stmtLotArticle = Rotation::lotArt();
				$lotArts = array();
				$pers = array();
				while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"lotArt" => $result5['lotArt'],
					);
					
					$lotArts[] = $pers;
				}
				
				$stmtLotSearch = Rotation::selectLotArt($lotArt);
				
				$resultEtats = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtLotSearch, SQLSRV_FETCH_ASSOC)) {
					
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
					
					$stmtSite = Agence::searchById($result['idAgence']);
					$site = array();
					while ($result2= sqlsrv_fetch_array($stmtSite, SQLSRV_FETCH_ASSOC)) {
						$site = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					if(strcmp('En Cours            ', $result['statut']) == 0 || $result['statut'] == NULL ){
				
						$pers =  array("idRotation"=>$result['idRotation'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"famille"=>$result['famille'],
								"qtiteDepart"=>$result['qtiteDepart'],
								"lotArt"=>$result['lotArt'],
								"Agence"=>$agence['designation'],
								"user"=>$user1['login'],
								"site"=>$site['designation'],
								"statut"=>$result['statut'],
						); 
						
						$resultEtats[] = $pers;		
					
					}	
				}
				
				$this->render('rotation.index',compact('resultEtats','lotArts'));
		   
	   }else{
		   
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
			
			$stmtLotArticle = Rotation::lotArt();
			$lotArts = array();
			$pers = array();
			while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"lotArt" => $result5['lotArt'],
				);
				
				$lotArts[] = $pers;
			}
			
			$stmtRotation = Rotation::all();
			$rotations = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtRotation, SQLSRV_FETCH_ASSOC)) {
				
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
					
					$stmtSite = Agence::searchById($result['idAgence']);
					$site = array();
					while ($result2= sqlsrv_fetch_array($stmtSite, SQLSRV_FETCH_ASSOC)) {
						$site = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					 
					 if(strcmp('En Cours            ', $result['statut']) == 0 || $result['statut'] == NULL ){
					 
						$pers =  array("idRotation"=>$result['idRotation'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"famille"=>$result['famille'],
								"qtiteDepart"=>$result['qtiteDepart'],
								"lotArt"=>$result['lotArt'],
								"Agence"=>$agence['designation'],
								"user"=>$user1['login'],
								"site"=>$site['designation'],
								"statut"=>$result['statut'],
						); 
					
						$rotations[] = $pers;
					 
					}
				}
					
			$this->render('rotation.index',compact('rotations','lotArts'));
		   
	   }	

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
			
			$stmtLotArticle = Rotation::lotArt();
			$lotArts = array();
			$pers = array();
			while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"lotArt" => $result5['lotArt'],
				);
				
				$lotArts[] = $pers;
			}
			
			$stmtRotation = Rotation::all();
			$rotations = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtRotation, SQLSRV_FETCH_ASSOC)) {
				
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
					
					$stmtSite = Agence::searchById($result['idAgence']);
					$site = array();
					while ($result2= sqlsrv_fetch_array($stmtSite, SQLSRV_FETCH_ASSOC)) {
						$site = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					 
					 if(strcmp('Termine             ', $result['statut']) == 0 || strcmp('Annule              ', $result['statut']) == 0 || strcmp('Archive             ', $result['statut']) == 0 ){
					 
						$pers =  array("idRotation"=>$result['idRotation'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"famille"=>$result['famille'],
								"qtiteDepart"=>$result['qtiteDepart'],
								"lotArt"=>$result['lotArt'],
								"Agence"=>$agence['designation'],
								"user"=>$user1['login'],
								"site"=>$site['designation'],
								"statut"=>$result['statut'],
						); 
					
						$rotations[] = $pers;
					 
					}
				}
					
			$this->render('rotation.archives',compact('rotations','lotArts'));	

    }
	
	public function etatsStats(){
	   
		if(isset($_POST['lotArt']) && !empty($_POST['lotArt'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$lotArt = $_POST['lotArt'];
				$contentEtats = '';
				
				// var_dump($dateDebut);
				// var_dump($dateFin);
				// var_dump($represent);
				// die();
				
				$session = new Session();
				$session->write('lotArt',$lotArt);
				
				$stmtLotArticle = Rotation::lotArt();
				$lotArts = array();
				$pers = array();
				while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"lotArt" => $result5['lotArt'],
					);
					
					$lotArts[] = $pers;
				}
				
				$stmtLotSearch = StatsVentes::searchLotArt($lotArt);
				
				$resultEtats = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtLotSearch, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array("idRotation"=>$result['idRotation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"qtiteDepart"=>$result['qtiteDepart'],
							"lotArt"=>$result['lotArt'],
							"Agence"=>$agence['designation'],
							"site"=>$site['designation'],
							"statut"=>$result['statut'],
					); 
					
					$resultEtats[] = $pers;		
					
				}
				
				$this->render('home.index',compact('resultEtats','lotArts'));
				
			}else{
				
				$stmtLotArticle = Rotation::lotArt();
					$lotArts = array();
					$pers = array();
					while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
						$pers = array(
							"lotArt" => $result5['lotArt'],
						);
						
						$lotArts[] = $pers;
					}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('home.etatsStats',compact('resultEtats','lotArts'));
			}

	}
	
	
	public function ArticlesPrint(){
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$lotArt = $_SESSION['lotArt'];
				
				$stmtLotSearch = Rotation::selectLotArt($lotArt);
				
				$resultEtats = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtLotSearch, SQLSRV_FETCH_ASSOC)) {
					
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
					
					$stmtSite = Agence::searchById($result['idAgence']);
					$site = array();
					while ($result2= sqlsrv_fetch_array($stmtSite, SQLSRV_FETCH_ASSOC)) {
						$site = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
				
					$pers =  array("idRotation"=>$result['idRotation'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"famille"=>$result['famille'],
							"qtiteDepart"=>$result['qtiteDepart'],
							"lotArt"=>$result['lotArt'],
							"Agence"=>$agence['designation'],
							"site"=>$site['designation'],
							"statut"=>$result['statut'],
					); 
					
					$resultEtats[] = $pers;		
					
				}
				
					$classeur = new \PHPExcel;

					$classeur->getProperties()->setCreator("Arlette Aimee");

					$classeur->setActiveSheetIndex(0);

					$feuille=$classeur->getActiveSheet();

				 

					// ajout des données dans la feuille de calcul $sheet->mergeCells('A1:D1');
					
					// pour le titre de la feuille
					$feuille->setTitle('Fort Stock');
					
					// pour la date en cours
					$feuille->SetCellValue('A1', 'Numero Lot');
					$feuille->SetCellValue('B1', 'Code');
					$feuille->SetCellValue('C1', 'Designation');
					$feuille->SetCellValue('D1', 'Famille');
					$feuille->SetCellValue('E1', 'Stock');
					$feuille->SetCellValue('F1', 'Site');
					
					if(!empty($resultEtats)){
							$count = 2;
							/*var_dump($prixArts1);
							die();*/
							
							$countResultEtats = count($resultEtats);
							
							// var_dump($countResultEtats);
							
						for ($y = 0 ; $y < $countResultEtats; $y++) {
					
								$cellule =  strval('A'.$count);
								$cellule1 =  strval('B'.$count);
								$cellule2 =  strval('C'.$count);
								$cellule3 =  strval('D'.$count);
								$cellule4 =  strval('E'.$count);
								$cellule5 =  strval('F'.$count);
								
								$feuille->SetCellValue($cellule, $resultEtats[$y]["lotArt"]);
								$feuille->SetCellValue($cellule1, $resultEtats[$y]["codeArticle"]);
								$feuille->SetCellValue($cellule2, $resultEtats[$y]["designation"]);
								$feuille->SetCellValue($cellule3, $resultEtats[$y]["famille"]);
								$feuille->SetCellValue($cellule4, $resultEtats[$y]["qtiteDepart"]);
								$feuille->SetCellValue($cellule5, $resultEtats[$y]["site"]);
							
								$count = $count + 1;
							} 
							
							
						}
						 // die();
					//}
					
					// $BStyle = array(
						// 'font'=>array(
							// 'bold'=>true
						// ),
					  // 'borders' => array(
						// 'outline' => array(
						  // 'style' => \PHPExcel_Style_Border::BORDER_THIN
						// ),
						// 'inside' => array(
						  // 'style' => \PHPExcel_Style_Border::BORDER_THIN
						// )
					  // )
					// );
					
					
				    // $feuille->getStyle('B1:C1')->applyFromArray($BStyle);
				    // $feuille->getStyle('A2:AO2')->applyFromArray($BStyle);
				    // $feuille->getStyle('A3:AO3')->applyFromArray($BStyle);
				    // $feuille->getStyle('A4:AO'.$count)->applyFromArray($BStyle);

					// envoi du fichier au navigateur
					
					header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); 

					header('Content-Disposition: attachment;filename="fortStock.xls"'); 

					header('Cache-Control: max-age=0'); 

					$writer =  \PHPExcel_IOFactory::createWriter($classeur, 'Excel5'); 

					$writer->save('php://output');
											
				$this->render('rotation.index',compact('writer'));
		
  
    }
	
	
	
	public function archives1(){
		
		$stmtRupturesArchives = Rupture::all();
        $rupturesArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRupturesArchives, SQLSRV_FETCH_ASSOC)) {
			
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
				
					 if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 ){
				
							$pers =  array("idRupture"=>$result['idRupture'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observationGesnat"=>$result['observationGesnat'],
										"observationChef"=>$result['observationChef'],
										"observation"=>$result['observation'],
										"statut1"=>$result['statut'],
										"statut"=>$agence['designation'],
								); 
							
							$rupturesArchives[] = $pers;
				 
					}
			}
		
		$this->render('ruptures.archives',compact('rupturesArchives'));
		
	}
	
	public function detailRupture(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"statut"=>$result['statut'],
							"observationChef"=>$result['observationChef'],
							"observationRup"=>$result['observationRup'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($rupture['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $rupture['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $rupture['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Magasin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observationRup'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Provisoire </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $dateProv.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero du bonCde </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['bonCde'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Gesnat</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observationGesnat'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Chef Ligne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $rupture['observationChef'] .  '</span>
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
	
	public function miseJourRuptureAchat(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['dateProvisoireAchat']) && isset($_POST['bonCdeAchat']) && isset($_POST['obsRuptureAchat'])){
			
            $id = $_POST['id'];
            $obsRuptureAchat = $_POST['obsRuptureAchat'];
            $dateProvisoireAchat = $_POST['dateProvisoireAchat'];
            $bonCdeAchat = $_POST['bonCdeAchat'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsRuptureAchat']) && !empty($_POST['bonCdeAchat']) && !empty($_POST['dateProvisoireAchat'])){
				
				$stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($rupture)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addRupture = Rupture::miseJour($obsRuptureAchat,$bonCdeAchat,$dateProvisoireAchat,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureAchat);
						
							if ($addRupture === true) {
								
								$message = "La mise jour a bien ete enregistre ";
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
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer 11111';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourRuptureGesnat(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsRuptureGesnat'])){
				
				$id = $_POST['id'];
				$obsRuptureGesnat = $_POST['obsRuptureGesnat'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsRuptureGesnat'])){
					
					$stmt = Rupture::searchById($id);
					$rupture = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						
						$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
						$rupture = array("idRupture"=>$result['idRupture'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"login"=>$user['login'],
									);
					}
					
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($rupture)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addRupture = Rupture::miseJourGesnat($obsRuptureGesnat,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureGesnat);

								if ($addRupture === true) {
									
									$message = "La mise jour a bien ete enregistre ";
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
						$message = ' Cette element n\'existe pas ';
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}else{
					
					$message = 'Renseigner tous les champs obligatoires ';
					$result = array("statuts" => 1, "mes" => $message);
				}
			}else{
				$message = 'Une erreur est survenue, réessayer 11111';
				$result = array("statuts" => 1, "mes" => $message);
			}

			echo json_encode($result);

		}

		public function miseJourRuptureChefLigneEdit(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsRuptureChefLigne'])){
				
				$id = $_POST['id'];
				$obsRuptureChefLigne = $_POST['obsRuptureChefLigne'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsRuptureChefLigne'])){
					
					$stmt = Rupture::searchById($id);
					$rupture = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						
						$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					
						$rupture = array("idRupture"=>$result['idRupture'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"login"=>$user['login'],
									);
					}
					
					$auth = App::getDBAuth();
					$session = Session::getInstance();
					
					if(!empty($rupture)){
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
								
								$user = $_SESSION['user'];
								
								$date = date('d-m-Y');
								$today = date("Y-m-d h:m:s");
								
									$addRupture = Rupture::miseJourChef($obsRuptureChefLigne,$id);
									$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsRuptureChefLigne);
									
										if ($addRupture === true) {
											
											$message = "La mise jour a bien ete enregistre ";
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
						$message = ' Cette element n\'existe pas ';
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}else{
					
					$message = 'Renseigner tous les champs obligatoires ';
					$result = array("statuts" => 1, "mes" => $message);
				}
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}

			echo json_encode($result);

		}
	
	public function ajouterRotation(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codeArtRup1']) && isset($_POST['designationArtRup1']) && isset($_POST['familleArtRup1']) && isset($_POST['stockRotation']) && isset($_POST['idAgence'])){
			
				$codeArtRup1 = explode(" ",$_POST['codeArtRup1']);
				$designationArtRup1 = $_POST['designationArtRup1'];
				$familleArtRup1 = $_POST['familleArtRup1'];
				$stockRotation = $_POST['stockRotation'];
				$idAgence = explode('_',$_POST['idAgence']);
				
				$date = date('d-m-Y');
				$today = date("Y-m-d");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtRup1) && !empty($designationArtRup1) && !empty($familleArtRup1) && !empty($stockRotation) && !empty($idAgence)){
					
					if (strcmp($designationArtRup1,'undefined') !== 0){
					
						$stmt = Rotation::searchArticle($codeArtRup1[0],$idAgence[0]);
							$rotationExists = array();
							$pers = array();
							
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idRotation"=>$result['idRotation'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"qtiteDepart"=>$result['qtiteDepart'],
										"lotArt"=>$result['lotArt'],
										"statut"=>$result['statut'],
										"idAgence"=>$result['idAgence'],
										"idUser"=>$result['idUser'],
									);
									
									$rotationExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								if (!empty($rotationExists)){
								
								// $verif = false;
									// for($i = 0; $i < sizeof($rotationExists);$i++){
										// if($rotationExists[$i]['idUser'] == $user['idUser']){
											// $verif = true;
										// }
									// }
									
								// if($verif == false){
									
									// $lot = 'FTS'.$today;
																 
										// $addRotation = Rotation::save($codeArtRup1[0],$designationArtRup1,$familleArtRup1,$stockRotation,$today,'En Cours',$lot,$idAgence[0],$user['idUser']);
											// if ($addRupture1 === true) {
												// $message = "L'article a bien été enregistré";
												// $result = array("statuts" => 0, "mes" => $message);
											// } else {
												// $message = "Erreur lors de l'enregistrement";
												// $result = array("statuts" => 1,"mes" => $message);
											// }	
									
									// }else{
										
										$message = 'Cette article es deja en cours de traitement';
										$result = array("statuts" => 1, "mes" => $message);
										
									// }
									
							} else {
									
								$lot = 'FTS'.$today;
								
								$addRupture1 = Rotation::save($codeArtRup1[0],$designationArtRup1,$familleArtRup1,$stockRotation,$today,'En Cours',$lot,$idAgence[0],$user['idUser']);
									if ($addRupture1 === true) {
										$message = "L'incident a bien été enregistré";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}	
											
								}
								
						}else{
							
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 2,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleRotation'])){
			
				$articleRotation = $_POST['articleRotation'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleRotation)){
					
					if (strcmp($articleRotation,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleRotation);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'];
									
									//var_dump($article);
							}
							
							$stmtSites = Agence::all();
							$agences = '';
							
							while ($result1 = sqlsrv_fetch_array($stmtSites, SQLSRV_FETCH_ASSOC)) {
								
								$agences .= $result1['idAgence'].'_'.$result1['designation'].',';
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
										/*var_dump($article);
										var_dump($articleExists);
										die();*/
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "agences" => $agences);
												
										
									}else{
										
										$message = 'L\'article n\'est pas disponible';
										$result = array("statuts" => 1, "mes" => $message);
										
									}
									
						}else{
							
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 2,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function statutRupture(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($rupture)){
						$addRupture = Rupture::miseJourStatut($statut,$id);

							if ($addRupture === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
						
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourRupture(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureAchat') .'" id="form-miseJourRuptureAchat">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Bon de commande</label>
									
									<input type="Text" class="form-control bonCdeAchat" id="bonCdeAchat" name="bonCde" value="'.$rupture['bonCde'].'" placeholder="Entrer le numero bon de commande" />
									
									<label for="form-field-8">Date arrivee Provisoire</label>
									
									<input type="date" class="form-control dateProvisoireAchat" id="dateProvisoireAchat" value="'.$dateProv.'" name="dateProvisoire" placeholder="Entrer la date" />
									
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureAchat" id="obsRuptureAchat" name="obsRupture"  placeholder="Description">'.$rupture['observation'].'</textarea>
								</div>
							</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourRuptureAchat" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var bonCdeAchat = $("#bonCdeAchat").val();
							var dateProvisoireAchat = $("#dateProvisoireAchat").val();
							var obsRuptureAchat = $("#obsRuptureAchat").val();
								
								if (id != " " && url != " " && obsRuptureAchat != " " && bonCdeAchat != " " && dateProvisoireAchat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&bonCdeAchat="+bonCdeAchat+"&dateProvisoireAchat="+dateProvisoireAchat+"&obsRuptureAchat="+obsRuptureAchat,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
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
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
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
	
	public function miseJourRuptureStock(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureGesnat') .'" id="form-miseJourRuptureGesnat">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureGesnat" id="obsRuptureGesnat" name="obsRupture"  placeholder="Description">'.$rupture['observationGesnat'].'</textarea>
								</div>
							</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourRuptureGesnat" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var obsRuptureGesnat = $("#obsRuptureGesnat").val();
								
								if (id != " " && url != " " && obsRuptureGesnat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRuptureGesnat="+obsRuptureGesnat,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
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
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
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
	
	public function miseJourRuptureChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"observationChef"=>$result['observationChef'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureChefLigneEdit') .'" id="form-miseJourRuptureChefLigne">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureChefLigne" id="obsRuptureChefLigne" name="obsRupture"  placeholder="Description">'.$rupture['observationChef'].'</textarea>
								</div>
							</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourRuptureChefLigne" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var obsRuptureChefLigne = $("#obsRuptureChefLigne").val();
							
								if (id != " " && url != " " && obsRuptureChefLigne != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRuptureChefLigne="+obsRuptureChefLigne,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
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
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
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