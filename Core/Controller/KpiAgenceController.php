<?php

namespace Core\Controller;

use Core\Database\KpiAgence;
use Core\Database\RequeteVentes;
use Core\Database\KpiLivraisons;
use Core\Database\IncidentsAG;
use Core\Database\NonConformite;
use Core\Database\AbscencesAG;
use Core\Database\FrequentationAG;
use Core\Database\MerchandisingAg;
use Core\Database\Kpi;
use Core\Database\User;
use Core\Database\CheckList;
use Core\Database\TacheCheck;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class KpiAgenceController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtKpiAgence = KpiAgence::all();
		$kpiAgences = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtKpiAgence, SQLSRV_FETCH_ASSOC)) {
			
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
						
						$stmtAgence = Agence::searchById($user1['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
						$stmtKpi = Kpi::searchById($result['idKPI']);
						$KPI = array();
						while ($result3= sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
							$KPI = array(
								"id" => $result3['idKpi'],
								"designation" => $result3['designation'],
								"processus" => $result3['processus'],
								"unite" => $result3['unite'],
								"seuil" => $result3['seuil'],
							);
						}
						
						$pers = array(
							"id" => $result['idKpiAgence'],
							"dateEntree" => $result['dateEntree'],
							"agence" => $agence['designation'],
							"kpi" => $KPI['designation'],
							"valeur" => $result['valeur'],
						);
						$kpiAgences[] = $pers;
					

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
						
						$stmtAgence = Agence::searchById($user1['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
						$stmtKpi = Kpi::searchById($result['idKPI']);
						$KPI = array();
						while ($result3= sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
							$KPI = array(
								"id" => $result3['idKpi'],
								"designation" => $result3['designation'],
								"processus" => $result3['processus'],
								"unite" => $result3['unite'],
								"seuil" => $result3['seuil'],
							);
						}
						
						$pers = array(
							"id" => $result['idKpiAgence'],
							"dateEntree" => $result['dateEntree'],
							"agence" => $agence['designation'],
							"kpi" => $KPI['designation'],
							"valeur" => $result['valeur'],
						);
						$kpiAgences[] = $pers;
					  
			  }
						
		}
					
					$stmtKpi = Kpi::all();
					$kpis = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
						
						$pers = array(
							"id" => $result['idKpi'],
							"designation" => $result['designation'],
							"processus" => $result['processus'],
							"unite" => $result['unite'],
							"seuil" => $result['seuil'],
						);
						$kpis[] = $pers;
									
						  }

        $this->render('kpiAgence.index',compact('kpiAgences','kpis'));
	
		}

    public function addKpiAgence()
    {
        header('content-type: application/json');
        $result = [];
		
             if(isset($_POST['kpiAgence']) && !empty($_POST['kpiAgence']) && isset($_POST['valeur']) && !empty($_POST['valeur']) ) {

						$kpiAgence = $_POST['kpiAgence'];
						$valeur = $_POST['valeur'];
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$stmt = KpiAgence::oldCapDay($today,$kpiAgence,$user['idUser']);
							$capOld = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$capOld = array(
									"id" => $result['idKpiAgence'],
									"dateEntree" => $result['dateEntree'],
									"valeur" => $result['valeur'],
									"idUser" => $result['idUser'],
									"idKPI" => $result['idKPI'],
										);
									}
												
							if(empty($capOld)){
								
								$addKpiAgence = KpiAgence::save($today,$valeur,$kpiAgence,$user['idUser']);

								if ($addKpiAgence === true) {
									$message = "le kpi a bien ete enregistre";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
								
							}else{
								
								$addKpiAgence = KpiAgence::save($today,$valeur,$kpiAgence,$user['idUser'],$capOld['id']);

								if ($addKpiAgence === true) {
									$message = "le kpi a bien ete enregistre";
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

   public function etats(){
	   
		if(isset($_POST['dateDebut']) && !empty($_POST['dateDebut']) && isset($_POST['dateFin']) && !empty($_POST['dateFin'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$dateDebut = $_POST['dateDebut'];
				$dateFin = $_POST['dateFin'];
				$contentEtats = '';
				
				$session = new Session();
				$session->write('dateDebut',$dateDebut);
				$session->write('dateFin',$dateFin);
				
				$stmtKpi = Kpi::all();
					$kpis = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
						
						$pers = array(
							"id" => $result['idKpi'],
							"designation" => $result['designation'],
							"processus" => $result['processus'],
							"unite" => $result['unite'],
							"seuil" => $result['seuil'],
						);
						$kpis[] = $pers;
									
						  }
						  
					  $stmtUsers = User::all();
						$users = array();
						$pers = array();
						while ($result = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
							
								if (strcmp($result['privilege'],'Agence') == 0) {
							
								$stmtAgence = Agence::searchById($result['agence']);
								$agence = array();
								while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
									$agence = array(
										"id" => $result1['idAgence'],
										"designation" => $result1['designation'],
										"nomMag" => $result1['nomMag'],
										"objectif" => $result1['objectif'],
									);
								}
							
								$pers =  array("idUser"=>$result['idUser'],
								"login"=>$result['login'],
								"password"=>$result['password'],
								"agence"=>$agence['designation'],
								"nomMag"=>$agence['nomMag'],
								"objectif"=>$agence['objectif'],
								"idAgence"=>$agence['id'],
								"privilege"=>$result['privilege'],
							
								);
								
							$users[] = $pers;
							
							}
						}
						
					//$content1 = '';
					
					$resultEtats = array();
					
					foreach ($kpis as $kpi) {
						
						 foreach ($users as $user) {
							 
						 if(strcmp($kpi['designation'], 'Taux d\'atteinte objectifs ca ') == 0){
								 
								 $stmtVentes = RequeteVentes::SelectAgence($user['nomMag']);
									$montantVentes = 0;
									$pers = array();
									while ($result1 = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
										$montantVentes = $montantVentes + $result1['MONTANT_TTC'];
									}
									
									$pourcentage = round((100*$montantVentes)/$user['objectif'], 2);
									
								 $pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$pourcentage,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
											$resultEtats[] = $pers1;
								 
							 }else if(strcmp($kpi['designation'], 'Nombre de livraison en retard') == 0){
							   
									$stmtLivraisons = KpiLivraisons::SelectAll($dateDebut,$dateFin);
										$NbreLivraisons = 0;
										$pers = array();
										while ($resultLiv = sqlsrv_fetch_array($stmtLivraisons, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultLiv['agence'], $user['agence']) !== FALSE) {
												  
												  $NbreLivraisons = $NbreLivraisons + 1;
												
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreLivraisons,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else if(strcmp($kpi['designation'], 'Taux de panne informatiques') == 0){
							   
									$stmtIncidentsAG = IncidentsAG::SelectAll($dateDebut,$dateFin);
										$NbreIncidents = 0;
										$pers = array();
										while ($resultInc = sqlsrv_fetch_array($stmtIncidentsAG, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultInc['agence'], $user['agence']) !== FALSE) {
												
												  if(strcmp($resultInc['categorie'], 'INFORMATIQUE') == 0){
													  
													   $NbreIncidents = $NbreIncidents + 1;
													  
												  }
												  
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreIncidents,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
											
							   
							   }else if(strcmp($kpi['designation'], 'Taux de rupture agence') == 0){
							   
									$stmtIncidentsAG = IncidentsAG::SelectAll($dateDebut,$dateFin);
										$NbreIncidents = 0;
										$pers = array();
										while ($resultInc = sqlsrv_fetch_array($stmtIncidentsAG, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultInc['agence'], $user['agence']) !== FALSE) {
												
												  if(strcmp($resultInc['categorie'], 'STOCK') == 0){
													  
													   $NbreIncidents = $NbreIncidents + 1;
													  
												  }
												  
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreIncidents,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else if(strcmp($kpi['designation'], 'Nbre dincidents securite et hygiene') == 0){
							   
									$stmtIncidentsAG = IncidentsAG::SelectAll($dateDebut,$dateFin);
										$NbreIncidents = 0;
										$pers = array();
										while ($resultInc = sqlsrv_fetch_array($stmtIncidentsAG, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultInc['agence'], $user['agence']) !== FALSE) {
												
												  if(strcmp($resultInc['categorie'], 'SECURITE ET HYGIENE') == 0){
													  
													   $NbreIncidents = $NbreIncidents + 1;
													  
												  }
												  
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreIncidents,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else if(strcmp($kpi['designation'], 'Taux d\'absenteisme ') == 0){
										
										$timestamp1 = strtotime($dateDebut);
										$timestamp2 = strtotime($dateFin);
										$newDateDebut = date("d-m-Y", $timestamp1 );
										$newDateFin = date("d-m-Y", $timestamp2 );
										
										$stmtAbsencesAG = AbscencesAG::SelectAll($newDateDebut,$newDateFin);
										$NbreAbscences = 0;
										$pers = array();
										while ($resultAbs = sqlsrv_fetch_array($stmtAbsencesAG, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultAbs['agence'], $user['agence']) !== FALSE) {
												
													 $NbreAbscences = $NbreAbscences + 1;
													 
												  
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreAbscences,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else if(strcmp($kpi['designation'], 'taux de frequentation journalieres') == 0){
										
										$timestamp1 = strtotime($dateDebut);
										$timestamp2 = strtotime($dateFin);
										$newDateDebut = date("d-m-Y", $timestamp1 );
										$newDateFin = date("d-m-Y", $timestamp2 );
										
										$stmtFrequentationAG = FrequentationAG::SelectAll($newDateDebut,$newDateFin);
										$NbreFrequentations = 0;
										$pers = array();
										while ($resultFreq = sqlsrv_fetch_array($stmtFrequentationAG, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultFreq['agence'], $user['agence']) !== FALSE) {
												
													 $NbreFrequentations = $NbreFrequentations + 1;
													 
												  
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreFrequentations,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else if(strcmp($kpi['designation'], 'Nbre dincident qualite merchandising') == 0){
										
										$stmtIncidentsMerch = IncidentsAG::SelectAll($dateDebut,$dateFin);
										$NbreMerchandising = 0;
										$pers = array();
									
										while ($resultInc = sqlsrv_fetch_array($stmtIncidentsMerch, SQLSRV_FETCH_ASSOC)) {
											
											if (stripos($resultInc['agence'], $user['agence']) !== FALSE) {
												
												  if(strcmp($resultInc['categorie'], 'MERCHANDISING') == 0){
													  
													   $NbreMerchandising = $NbreMerchandising + 1;
													  
												  }
												  
												}
										}
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreMerchandising,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else if(strcmp($kpi['designation'], 'Taux de conformit&eacute; r&eacute;glementaire ') == 0){
										
										$timestamp1 = strtotime($dateDebut);
										$timestamp2 = strtotime($dateFin);
										$newDateDebut = date("d-m-Y", $timestamp1 );
										$newDateFin = date("d-m-Y", $timestamp2 );
										
										$stmtNonConformite = NonConformite::SelectAll($newDateDebut,$newDateFin);
										$NbreNonConformite = 0;
										$pers = array();
										
										while ($resultCon = sqlsrv_fetch_array($stmtNonConformite, SQLSRV_FETCH_ASSOC)) {
											
											$stmtUser = User::searchById($resultCon['idUser']);
												$user1 = array();
												while ($result1 = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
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
											
											if (strcmp($agence['designation'], $user['agence']) == 0) {
												
												   $NbreNonConformite = $NbreNonConformite + 1;
													  
												}
										}
										
										
										$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>$NbreNonConformite,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
							   
							   }else{
								 
								 $stmtKpiAgence = KpiAgence::searchkPI($dateDebut,$dateFin,$kpi['id'],$user['idUser']);
								
									if(sqlsrv_fetch_array($stmtKpiAgence, SQLSRV_FETCH_ASSOC) == null){
										
											$pers1 = array();
											
											$pers1 =  array("designation"=>$kpi['designation'],
												"Agence"=>$user['agence'],
												"nombre"=>0,
												"seuil"=>$kpi['seuil'],
												"idKpi"=>$kpi['id'],
												"idUser"=>$user['idUser'],
												);	
												
											$resultEtats[] = $pers1;
													
									}else{
										
										$nbre = 0;
										
										$stmtKpiAgence1 = KpiAgence::searchkPI($dateDebut,$dateFin,$kpi['id'],$user['idUser']);
										
										while ($result = sqlsrv_fetch_array($stmtKpiAgence1, SQLSRV_FETCH_ASSOC)) {
												
												$pers2 = array();
												$nbre = $nbre + $result['valeur'];
												
												$pers2 =  array("designation"=>$kpi['designation'],
													"Agence"=>$user['agence'],
													"nombre"=>$nbre,
													"seuil"=>$kpi['seuil'],
													"idKpi"=>$kpi['id'],
												    "idUser"=>$user['idUser'],
													
													);	
													
												$resultEtats[] = $pers2;
												
										}
									
									}
							 }
							 	
						 }
					 }
					 // $message = "Ok";
					 // $result = array("mes" => $message, "resultEtats" => $resultEtats);
					 // echo json_encode($result);
					
					$this->render('kpiAgence.etats',compact('agences','resultEtats'));
					
			}else{
			
				$auth = App::getDBAuth();
					$session = Session::getInstance();

					$user = $_SESSION['user'];
					
					$resultEtats = array();
					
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

					$this->render('kpiAgence.etats',compact('agences','resultEtats'));
				
					}
			}
			
		public function detailKpiAgence(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['idKpi']) && !empty($_POST['idKpi'])) {
			
           $elts = explode("_",$_POST['idKpi']);
		   $content1 ='';
		  

            $stmtTache = TacheCheck::searchKpi($elts[0]);
			
			while ($result = sqlsrv_fetch_array($stmtTache, SQLSRV_FETCH_ASSOC)) {
			
				 $stmtTacheAgence = CheckList::searchTache($elts[2],$elts[3],$result['idTacheCheck'],$elts[1]);
					$nbre = 0 ;
				    while ($result2 = sqlsrv_fetch_array($stmtTacheAgence, SQLSRV_FETCH_ASSOC)) {
						
							$nbre =  $nbre + 1;
				
					}
					
				 $content1 .=' <tr>
									<td class="">'.$result['desgnation'].'</td>

									<td>
										'.$nbre.'
									</td>

									<td class="hidden-480">
										0
									</td>
								</tr> ';	
			}
			
			$content = '
				
				<div class="col-sm-12 widget-container-col" id="widget-container-col-2">
					<div class="widget-box widget-color-blue" id="widget-box-2">
						<div class="widget-header">
							<h5 class="widget-title bigger lighter">
								<i class="ace-icon fa fa-table"></i>
								Details des informations
							</h5>
						</div>

						<div class="widget-body">
							<div class="widget-main no-padding">
								<table class="table table-striped table-bordered table-hover">
									<thead class="thin-border-bottom">
										<tr>
											<th>
												<i class="ace-icon fa fa-user"></i>
												Designation Tache
											</th>
											<th>
												Nombre
											</th>
											<th class="hidden-480">
											Prevision
											</th>
										</tr>
									</thead>

									<tbody>
										'.$content1.'						
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div><!-- /.span -->
			
			
			
			';
			
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard 111 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }
			
			

        echo json_encode($result);

    }
		
		
}

?>