<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

use Core\Database\PrdtsAccordFact;
use Core\Database\Articles;
use Core\Database\Agence;
use Core\Database\User;
use Core\Database\Accord;
use Core\Database\RequeteVentes3Mois;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class PrdtsAccordFactController extends AppController{
	
    public function index(){

		$stmtPrdtsAccordFact = PrdtsAccordFact::all();
		$PrdtsAccordFact = array();
		$pers = array();
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFact, SQLSRV_FETCH_ASSOC)) {
				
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
				
				 if(strcmp('En cours  ', $result['statut']) == 0){
				
					$pers = array(
						"id" => $result['idPrdtsAccordFact'],
						"dateEntree" => $result['dateEntree'],
						"dateDebut" => $result['dateDebut'],
						"dateFin" => $result['dateFin'],
						"codeArticle" => $result['codeArticle'],
						"designation" => $result['designation'],
						"famille" => $result['famille'],
						"statut" => $result['statut'],
						"agence" => $agence['designation'],
						"login" => $user1['login'],
					);
					
					$PrdtsAccordFact[] = $pers;
					}
			}
		
	      $this->render('PrdtsAccordFact.index',compact('PrdtsAccordFact'));

		} 
		
		public function archives(){

		$stmtPrdtsAccordFact = PrdtsAccordFact::all();
		$PrdtsAccordFact = array();
		$pers = array();
			while ($result = sqlsrv_fetch_array($stmtPrdtsAccordFact, SQLSRV_FETCH_ASSOC)) {
				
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
				
				 if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule   ', $result['statut']) == 0 || strcmp('Archive   ', $result['statut']) == 0){
				
					$pers = array(
						"id" => $result['idPrdtsAccordFact'],
						"dateEntree" => $result['dateEntree'],
						"dateDebut" => $result['dateDebut'],
						"dateFin" => $result['dateFin'],
						"codeArticle" => $result['codeArticle'],
						"designation" => $result['designation'],
						"famille" => $result['famille'],
						"statut" => $result['statut'],
						"agence" => $agence['designation'],
						"login" => $user1['login'],
					);
					
					$PrdtsAccordFact[] = $pers;
					}
			}
		
	      $this->render('PrdtsAccordFact.archives',compact('PrdtsAccordFact'));

		}
		
		public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articlePrdtAccord'])){
			
				$articlePrdtAccord = $_POST['articlePrdtAccord'];
				
				// enregistre les ruptures des articles 
				if(!empty($articlePrdtAccord)){
					
					if (strcmp($articlePrdtAccord,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articlePrdtAccord);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								// var_dump($result);
								// die();
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
										"PRIXGROS"=>$result['PRIXGROS'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE']."_".$result['PRIXGROS'];
							}
							
							 // var_dump($articleExists);
							 // die();
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
										
										$stmtAgence = Agence::searchById($user['agence']);
										$agence = array();
										while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
											$agence = array(
												"id" => $result2['idAgence'],
												"designation" => $result2['designation'],
												"objectif" => $result2['objectif'],
												"nomMag" => $result2['nomMag'],
											);
										}
															
									if (!empty($articleExists)){
										
										$stmtRequeteVentes3Mois = RequeteVentes3Mois::SelectByAgenceCde($articleExists['CODE'],$agence['nomMag']);
		
										$QteArt = 0;
										while ($result3 = sqlsrv_fetch_array($stmtRequeteVentes3Mois, SQLSRV_FETCH_ASSOC)) {
											
											$QteArt = $QteArt + $result3['QTE'];
											
										}
										
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "QteArt" => $QteArt);
												
										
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
		
		public function AjouterPrdtAccord() {
			
			header('content-type: application/json');
			$result = [];
			
			// on recupere l'utilisateur connecter
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			// recuperer la date du jour
			$date = date('d-m-Y');
			$today = date("Y-m-d h:m:s");
		
			if(isset($_POST['codePrdtAccord']) && !empty($_POST['codePrdtAccord'])
			   && isset($_POST['designationPrdtAccord']) && !empty($_POST['designationPrdtAccord'])
		       && isset($_POST['famillePrdtAccord']) && !empty($_POST['famillePrdtAccord']) 
			   && isset($_POST['dateDebutAccordPrdt']) && !empty($_POST['dateDebutAccordPrdt'])
			   && isset($_POST['dateFinAccordPrdt']) && !empty($_POST['dateFinAccordPrdt'])
			   && isset($_POST['observationPrdtAccordPrdt']) && !empty($_POST['observationPrdtAccordPrdt'])){
				   
			      $codePrdtAccord = $_POST['codePrdtAccord'];
				  $designationPrdtAccord = $_POST['designationPrdtAccord'];
				  $famillePrdtAccord = $_POST['famillePrdtAccord'];
				  $dateDebutAccordPrdt = $_POST['dateDebutAccordPrdt'];
				  $dateFinAccordPrdt = $_POST['dateFinAccordPrdt'];
				  $observationPrdtAccordPrdt = $_POST['observationPrdtAccordPrdt'];
				  
				  
				   $stmt = PrdtsAccordFact::oldArticle($codePrdtAccord,$dateDebutAccordPrdt,$dateFinAccordPrdt,'En cours  ');
							
						$oldArticle = array();
						while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
							$oldArticle =  array("id" => $result['idPrdtsAccordFact'],
										"dateEntree" => $result['dateEntree'],
										"dateDebut" => $result['dateDebut'],
										"dateFin" => $result['dateFin'],
										"codeArticle" => $result['codeArticle'],
										"designation" => $result['designation'],
										"famille" => $result['famille'],
										"statut" => $result['statut'],
								);
						}
						
						if(empty($oldArticle)){
							
														// save($dateEntree,$dateDebut,$dateFin,$codeArticle,$designation,$famille,$agence,$statut,$idPrdtRotationLent,$idUser,$id = null)
							$addArticles = PrdtsAccordFact::save($today,$dateDebutAccordPrdt,$dateFinAccordPrdt,$codePrdtAccord,$designationPrdtAccord,$famillePrdtAccord,$user['agence'],'En cours',NULL,$user['idUser']);
							
							if ($addArticles == TRUE) {
									$message = "L'artilce pour remonte d'accord facturation a été bien effectué";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
							
						}else{
							
							$message = "Cette article est déjà en cours pour une demande accord facturation";
					        $result = array("statuts" => 1, "mes" => $message);
							
						}

								
				   
				   
				}else{
						 
					 $message = "Une erreur est survenu, Réessayer ulterieurement";
					 $result = array("statuts" => 1, "mes" => $message);
				  
			  }
			
			echo json_encode($result);
		}	   
				   
		
		public function MiseJourArticles() {
			
			header('content-type: application/json');
			$result = [];
			
			// on recupere l'utilisateur connecter
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
			
			// recuperer la date du jour
			$date = date('d-m-Y');
			$today = date("Y-m-d h:m:s");
		
			if(isset($_FILES['fichierPrdtsAccord']) && !empty($_FILES['fichierPrdtsAccord'])
			   && isset($_POST['dateFinAccord']) && !empty($_POST['dateFinAccord'])
		       && isset($_POST['dateDebutAccord']) && !empty($_POST['dateDebutAccord'])){
				   
				  $dateDebut = $_POST['dateDebutAccord'];
				  $dateFin = $_POST['dateFinAccord'];
				  
				$extension = pathinfo($_FILES['fichierPrdtsAccord']['name'], PATHINFO_EXTENSION);
				
			if($extension == 'xlsx' || $extension == 'xls'){
				
				move_uploaded_file($_FILES['fichierPrdtsAccord']['tmp_name'], 'PrdtsAccordFact/' . basename($_FILES['fichierPrdtsAccord']['name']));
						
				$fichierArt = $_FILES['fichierPrdtsAccord']['name'];

				$excelReader = \PHPExcel_IOFactory::createReaderForFile('PrdtsAccordFact/'.$fichierArt);
				$excelObj = $excelReader->load('PrdtsAccordFact/'.$fichierArt);
				$worksheet = $excelObj->getActiveSheet();
				$lastRow = $worksheet->getHighestRow();
				
				$codex3 = (string)$worksheet->getCell('A1')->getValue();
				$designation = (string)$worksheet->getCell('B1')->getValue();
				$famille = (string)$worksheet->getCell('C1')->getValue();
				
					if(strcmp($codex3, 'CODE') == 0 && strcmp($designation, 'DESIGNATION') == 0 && strcmp($famille, 'FAMILLE') == 0){
						
						$nbreItem = 0;
						$nbreItemTotal = $lastRow - 2;
						
							for ($row = 2; $row < $lastRow; $row++){
							
							$nbreItem = $nbreItem + 1;
							
							$codex3 = (string)$worksheet->getCell('A'.$row)->getValue();
							$designation = (string)$worksheet->getCell('B'.$row)->getValue();
							$famille = (string)$worksheet->getCell('C'.$row)->getValue();
							
							$stmt = PrdtsAccordFact::oldArticle($codex3,$dateDebut,$dateFin);
							
							$oldArticle = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$oldArticle =  array("id" => $result['idPrdtsAccordFact'],
											"dateEntree" => $result['dateEntree'],
											"dateDebut" => $result['dateDebut'],
											"dateFin" => $result['dateFin'],
											"codeArticle" => $result['codeArticle'],
											"designation" => $result['designation'],
											"famille" => $result['famille'],
											"statut" => $result['statut'],
									);
							} 

							if(empty($oldArticle)){
												 // save($dateEntree,$dateDebut,$dateFin,$codeArticle,$designation,$famille,$agence,$statut,$idUser,$id = null)
								$addArticles = PrdtsAccordFact::save($today,$dateDebut,$dateFin,$codex3,$designation,$famille,$user['agence'],'En cours',$user['idUser']);

								if ($addArticles == TRUE) {
									$message = "L'enregistrement a ete bien effectue";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1, "mes" => $message);
								}
								
							}else{
											 // save($dateEntree,$dateDebut,$dateFin,$codeArticle,$designation,$famille,$agence,$idUser,$id = null)
								$addArticles = PrdtsAccordFact::save($today,$dateDebut,$dateFin,$codex3,$designation,$famille,$user['agence'],'En cours',$user['idUser'],$oldArticle['id']);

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
				
		    }else{
					 
				 $message = "Une erreur est survenu, Réessayer ulterieurement";
				 $result = array("statuts" => 1, "mes" => $message);
				  
				  }
			
			echo json_encode($result);
		}
		
		
	public function detailsPrdtsAccordFact(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = PrdtsAccordFact::searchById($id);
			
				$prdtsAccordFact = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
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
						
							$prdtsAccordFact = array(
								"id" => $result['idPrdtsAccordFact'],
								"dateEntree" => $result['dateEntree'],
								"dateDebut" => $result['dateDebut'],
								"dateFin" => $result['dateFin'],
								"codeArticle" => $result['codeArticle'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"statut" => $result['statut'],
								"agence" => $agence['designation'],
								"login" => $user1['login'],
							);
							
				    }
				
					
						
            if(!empty($prdtsAccordFact)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($prdtsAccordFact['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prdtsAccordFact['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsAccordFact['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsAccordFact['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsAccordFact['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Debut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .  date('d-m-Y',date_timestamp_get($prdtsAccordFact['dateDebut'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Fin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($prdtsAccordFact['dateFin'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsAccordFact['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> User </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsAccordFact['login'] .  '</span>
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

	public function ajouterReponseAccord(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
			$id = $_POST['id'];
			
             $stmt = PrdtsAccordFact::searchById($id);
			
				$prdtsAccordFact = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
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
						
							$prdtsAccordFact = array(
								"id" => $result['idPrdtsAccordFact'],
								"dateEntree" => $result['dateEntree'],
								"dateDebut" => $result['dateDebut'],
								"dateFin" => $result['dateFin'],
								"codeArticle" => $result['codeArticle'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"statut" => $result['statut'],
								"agence" => $agence['designation'],
								"login" => $user1['login'],
							);
							
				    }
					
					$code = explode(' ',$prdtsAccordFact['codeArticle']);
					
				 if(!empty($prdtsAccordFact)){
					 
					 $stmtArticles = Articles::searchSingleArticle($code[0]);
						$articleExists = array();
						$article = "";
						
						while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
							
							$articleExists = array("FAMILLE"=>$result['FAMILLE'],
									"DESIGNATION"=>$result['DESIGNATION'],
									"CODE"=>$result['CODE'],
									"CODE_SAGE"=>$result['CODE_SAGE'],
									"PRIXGROS"=>$result['PRIXGROS'],
									"PRIXDEMIGROS"=>$result['PRIXDEMIGROS'],
								);
						 		
						 }
						 
				
                $content = '
					
					<form action="'.App::url('ajax.PrdtsAccordFact.ajouterReponseAccordEdit') .'" id="form-ajouterReponseAccordEdit">
						<input type="hidden" id="idPrdtsAccordFact" value="'.$prdtsAccordFact['id'].'" />
							<div class="row">
								<div class="col-sm-12">
								
								<label for="form-field-8">Code Article</label>
				
								<input type="Text" class="form-control" id="codeAccordEdit" name="codeAccordEdit" value="'.$articleExists['CODE'].'" placeholder="Entrer le code de l\'article" readonly />
								
								<label for="form-field-8">Famille</label>
			
								<input type="Text" class="form-control familleAccordEdit" id="familleAccordEdit" value="'.$articleExists['FAMILLE'].'" name="familleArtVeil1" placeholder="Entrer la famille de l\'article" readonly />
								
								<label for="form-field-8">Designation</label>
			
								<input type="Text" class="form-control designationAccordEdit" id="designationAccordEdit" value="'.$articleExists['DESIGNATION'].'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />
					
								<label for="form-field-8">Prix de gros Actuel </label>
								
								<input type="Text" class="form-control prixGrosAccordEdit" id="prixGrosAccordEdit" value="'.$articleExists['PRIXGROS'].'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />
					
								<label for="form-field-8">Prix de demi gros Actuel </label>
								
								<input type="Text" class="form-control prixDemiGrosAccordEdit" id="prixDemiGrosAccordEdit" value="'.$articleExists['PRIXDEMIGROS'].'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />
					
								<label for="form-field-8">Pilote </label>
								
								<input type="Text" class="form-control" id="piloteAccordEdit" name="piloteAccordEdit" placeholder="Entrer le pilote" />
								
								<label for="form-field-8">Client</label>
									
								<input type="Text" class="form-control" id="clientAccordEdit" name="clientAccordEdit" placeholder="Entrer le pilote" />
								
								<label for="form-field-8">Prix Souhaité</label>
									
								<input type="Text" class="form-control" id="prixAccordEdit" name="prixAccordEdit" placeholder="Entrer le pilote" />
								
								<label for="form-field-8">Observation</label>
									
								<textarea class="form-control" id="observationAccordEdit" name="observationAccordEdit" placeholder="Description"></textarea>
									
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
					
						$( "#form-ajouterReponseAccordEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPrdtsAccordFact").val();
							var url = $(this).attr("action");
							var codeAccordEdit = $("#codeAccordEdit").val();
							var familleAccordEdit = $("#familleAccordEdit").val();
							var designationAccordEdit = $("#designationAccordEdit").val();
							var prixGrosAccordEdit = $("#prixGrosAccordEdit").val();
							var prixDemiGrosAccordEdit = $("#prixDemiGrosAccordEdit").val();
							var piloteAccordEdit = $("#piloteAccordEdit").val();
							var clientAccordEdit = $("#clientAccordEdit").val();
							var prixAccordEdit = $("#prixAccordEdit").val();
							var observationAccordEdit = $("#observationAccordEdit").val();
								
								if (id != " " && url != " " && familleAccordEdit != " "  && designationAccordEdit != " "  && prixGrosAccordEdit != " "  
								 && prixDemiGrosAccordEdit != " "  && piloteAccordEdit != " "  && clientAccordEdit != " "  && prixAccordEdit != " "  
								 && observationAccordEdit != " " && codeAccordEdit != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&familleAccordEdit="+familleAccordEdit+"&designationAccordEdit="+designationAccordEdit+"&prixGrosAccordEdit="+prixGrosAccordEdit+
										  "&prixDemiGrosAccordEdit="+prixDemiGrosAccordEdit+"&piloteAccordEdit="+piloteAccordEdit+"&clientAccordEdit="+clientAccordEdit+
										  "&prixAccordEdit="+prixAccordEdit+"&codeAccordEdit="+codeAccordEdit+"&observationAccordEdit="+observationAccordEdit,
									datatype: "json",
									success: function (json) {
										if (json.statuts == 0){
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
	
	public function ajouterReponseAccordEdit(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
			/*   "id="+id+"&familleAccordEdit="+familleAccordEdit+"&designationAccordEdit="+designationAccordEdit+"&prixGrosAccordEdit="+prixGrosAccordEdit+
										  "&prixDemiGrosAccordEdit="+prixDemiGrosAccordEdit+"&piloteAccordEdit="+piloteAccordEdit+"&clientAccordEdit="+clientAccordEdit+
										  "&prixAccordEdit="+prixAccordEdit+"&codeAccordEdit="+codeAccordEdit+"&observationAccordEdit="+observationAccordEdit,  */	
		
			if(isset($_POST['id']) && isset($_POST['familleAccordEdit']) && isset($_POST['designationAccordEdit']) && isset($_POST['prixGrosAccordEdit']) 
				&& isset($_POST['prixDemiGrosAccordEdit']) && isset($_POST['piloteAccordEdit']) && isset($_POST['clientAccordEdit'])  && isset($_POST['prixAccordEdit']) 
			    && isset($_POST['codeAccordEdit']) && isset($_POST['observationAccordEdit'])){
				
				$id = $_POST['id'];
				$familleAccordEdit = $_POST['familleAccordEdit'];
				$designationAccordEdit = $_POST['designationAccordEdit'];
				$prixGrosAccordEdit = $_POST['prixGrosAccordEdit'];
				$prixDemiGrosAccordEdit = $_POST['prixDemiGrosAccordEdit'];
				$piloteAccordEdit = $_POST['piloteAccordEdit'];
				$clientAccordEdit = $_POST['clientAccordEdit'];
				$prixAccordEdit = (int)$_POST['prixAccordEdit'];
				$codeAccordEdit = $_POST['codeAccordEdit'];
				$observationAccordEdit = $_POST['observationAccordEdit'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($id) && !empty($familleAccordEdit) && !empty($designationAccordEdit) && !empty($prixGrosAccordEdit) && !empty($prixDemiGrosAccordEdit) 
					&& !empty($piloteAccordEdit) && !empty($clientAccordEdit) && !empty($prixAccordEdit)  && !empty($codeAccordEdit) && !empty($observationAccordEdit)){
					
					if (strcmp($designationAccordEdit,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							// save($codeArticle,$designation,$pilote,$client,$prixGrosActuel,$prixDemiGrosActuel,$prixSouhaite,$motivationVendeur,$dateEntree,$idUser,$idPrdtsAccordFact,$typeAccord,$id = null)
							$addReponseAccord = Accord::save($codeAccordEdit,$designationAccordEdit,$piloteAccordEdit,$clientAccordEdit,(int)$prixGrosAccordEdit,(int)$prixDemiGrosAccordEdit,(int)$prixAccordEdit,$observationAccordEdit,$today,$user['idUser'],$id,'Demande');
								
								if ($addReponseAccord === true) {
									$message = "L'accord facturation a bien été enregistré";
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
		
		
}

?>