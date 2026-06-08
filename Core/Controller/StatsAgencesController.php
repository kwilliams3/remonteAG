<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\ClientChantier;
use Core\Database\BonNonTraite;
use Core\Database\NewPrdt;
use Core\Database\Obseletes;
use Core\Database\Accord;
use Core\Database\NewClient;
use Core\Database\ClientsNew2080;
use Core\Database\ProspectionRep;
use Core\Database\Veille;
use Core\Database\User;
use Core\Database\AjustCde;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class StatsAgencesController extends AppController{

    public function index(){

		$stmtUser = User::all();
		$users = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
			
			if (strcmp($result['privilege'], "Agence") == 0 || strcmp($result['privilege'], "Ld Alimentaire") == 0) {
				
			$stmtAgence = Agence::searchById($result['agence']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"idUser" => $result['idUser'],
				"login" => $result['login'],
				"agence" => $agence['designation'],
				"privilege" => $result['privilege'],
			);
			$users[] = $pers;
			
			}
		}
		
	$this->render('statsAgences.index',compact('users'));

	}

	public function reset(){
    // Supprimer les variables de session
    if(isset($_SESSION['dateDebut'])){
        unset($_SESSION['dateDebut']);
    }
    if(isset($_SESSION['dateFin'])){
        unset($_SESSION['dateFin']);
    }
    if(isset($_SESSION['regionFiltre'])){
        unset($_SESSION['regionFiltre']);
    }
    
    // Rediriger vers la page index
    App::redirect(App::url('StatsAgences.index'));
}
	
	public function DetailStats(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = (int)$_POST['id'];
			
			    $stmtUser = User::searchById($id);
				$user = array();
				while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
					$user =  array("idUser"=>$result['idUser'],
						"login"=>$result['login'],
						"privilege"=>$result['privilege'],
						"password"=>$result['password'],
						"agence"=>$result['agence'],
						"famille"=>$result['famille'],
						);	
				}
			
			    $stmtAgence = Agence::searchById($user['agence']);
				$agence = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result['idAgence'],
						"designation" => $result['designation'],
						"objectif" => $result['objectif'],
						"nomMag" => $result['nomMag'],
					);
				}
				$today = date("Y-m-d");
		
				$year = substr($today, 0, -6);   
				$month = substr($today, -5, -3);   
				$day = substr($today, -2);   
			 
				// récupère la date du jour
				$date_string = mktime(0,0,0,$month,$day,$year);
			 
				// Supprime les jours
				$timestamp = $date_string - (14 * 86400);
				$nouvelle_date = date("Y-m-d", $timestamp); 
				

				if(!empty($agence)) {
						
					 if(!empty($_POST['dateDebutStat']) && !empty($_POST['dateFinStat'])) {
							 
							 $dateDebutStat = $_POST['dateDebutStat'];
							 $dateFinStat = $_POST['dateFinStat'];
							 
							 // les veilles numberAgenceVeille
						
							$stmtVeillesNumber = Veille::numberAgenceVeille($agence['id'],$dateDebutStat,$dateFinStat);
							$nbresVeilleNumber = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesNumber, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleNumber = $result[''];
							}
							
							$stmtVeillesEncours = Veille::numberVeilleAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
							$nbresVeilleEnCours = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesEncours, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleEnCours = $result[''];
							}

							$stmtVeillesNull = Veille::numberVeilleAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
							$nbresVeilleNull = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesNull, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleNull = $result[''];
							}

							$stmtVeillesTermines = Veille::numberVeilleAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
							$nbresVeilleTermines = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesTermines, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleTermines = $result[''];
							}

							$stmtVeillesAnnules = Veille::numberVeilleAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
							$nbresVeilleAnnules = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesAnnules, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleAnnules = $result[''];
							}
							
							/// Requetes pour Reajustement commande numberAgenceAjustCde
							
								$stmtAjustCdeNumber = AjustCde::numberAgenceAjustCde($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAjustCdeNumber = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeNumber, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeNumber = $result[''];
								}
			
								$stmtAjustCdeEnCours = AjustCde::numberAjustCdeAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAjustCdeEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeEnCours = $result[''];
								}
								
								$stmtAjustCdeNull = AjustCde::numberAjustCdeAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAjustCdeNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeNull, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeNull = $result[''];
								}
								
								$stmtAjustCdeTermines = AjustCde::numberAjustCdeAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAjustCdeTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeTermines = $result[''];
								}
								
								$stmtAjustCdeAnnules = AjustCde::numberAjustCdeAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAjustCdeAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeAnnules = $result[''];
								}
					
							// Requetes pour Produits new Clients
							
								$stmtNewClientNumber = NewClient::numberAgenceNewClient($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewClientNumber = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientNumber, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientNumber = $result[''];
								}
							
								$stmtNewClientEnCours = NewClient::numberNewClientAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewClientEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientEnCours = $result[''];
								}
								
								$stmtNewClientNull = NewClient::numberNewClientAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewClientNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientNull, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientNull = $result[''];
								}
								
								$stmtNewClientTermines = NewClient::numberNewClientAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewClientTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientTermines = $result[''];
								}
								
								$stmtNewClientAnnules = NewClient::numberNewClientAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewClientAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientAnnules = $result[''];
								}
								
								// Requetes pour Accord
			
								$stmtAccordNombre = Accord::numberAccordAgence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAccord = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresAccord = $result[''];
								}
								
								$stmtAccordEnCours = Accord::numberAccordAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAccordEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordEnCours = $result[''];
								}
								
								$stmtAccordNull = Accord::numberAccordAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAccordNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordNull, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordNull = $result[''];
								}
								
								$stmtAccordTermines = Accord::numberAccordAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAccordTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordTermines = $result[''];
								}
								
								$stmtAccordAnnules = Accord::numberAccordAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresAccordAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordAnnules = $result[''];
								}
								
								// Requetes pour Produits Obseletes
			
								$stmtObseletesNombre = Obseletes::numberObseletesAgence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresObseletes = 0;
								
								while ($result = sqlsrv_fetch_array($stmtObseletesNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletes = $result[''];
								}
								
								$stmtObseletesEnCours = Obseletes::numberObseletesAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresObseletesEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtObseletesEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesEnCours = $result[''];
								}
								
								$stmtObseletesNull = Obseletes::numberObseletesAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresObseletesNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtObseletesNull, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesNull = $result[''];
								}
								
								$stmtObseletesTermines = Obseletes::numberObseletesAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresObseletesTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesTermines = $result[''];
								}
								
								$stmtObseletesAnnules = Obseletes::numberObseletesAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresObseletesAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesAnnules = $result[''];
								}
								
								// Requetes pour Produits new prdts
			
								$stmtNewPrdtNombre = NewPrdt::numberNewPrdtAgence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewPrdt = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdt = $result[''];
								}
								
								$stmtNewPrdtEnCours = NewPrdt::numberNewPrdtAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewPrdtEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtEnCours = $result[''];
								}
								
								$stmtNewPrdtNull = NewPrdt::numberNewPrdtAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewPrdtNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtNull, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtNull = $result[''];
								}
								
								$stmtNewPrdtTermines = NewPrdt::numberNewPrdtAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewPrdtTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtTermines = $result[''];
								}
								
								$stmtNewPrdtAnnules = NewPrdt::numberNewPrdtAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresNewPrdtAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtAnnules = $result[''];
								}
								
								// Requetes pour bon non traiter
			
								$stmtBonNonNombre = BonNonTraite::numberBonNonTraiteAgence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresBonNon = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNon = $result[''];
								}
								
								$stmtBonNonEnCours = BonNonTraite::numberBonNonTraiteAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresBonNonEnCours = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonEnCours = $result[''];
								}
								
								$stmtBonNonNull = BonNonTraite::numberBonNonTraiteAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresBonNonNull = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonNull, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonNull = $result[''];
								}
								
								$stmtBonNonTermine = BonNonTraite::numberBonNonTraiteAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresBonNonTermine = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonTermine, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonTermine = $result[''];
								}
								
								$stmtBonNonAnnule = BonNonTraite::numberBonNonTraiteAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresBonNonAnnule = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonAnnule, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonAnnule = $result[''];
								}
								
								// Requetes pour Produits clients chantiers
			
								$stmtClientChantierNombre = ClientChantier::numberClientChantierAgence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientChantier = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantier = $result[''];
								}
								
								$stmtClientChantierEnCours = ClientChantier::numberClientChantierAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientChantierEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierEnCours = $result[''];
								}
								
								$stmtClientChantierNull = ClientChantier::numberClientChantierAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientChantierNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierNull, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierNull = $result[''];
								}
								
								$stmtClientChantierTermines = ClientChantier::numberClientChantierAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientChantierTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierTermines = $result[''];
								}
								
								$stmtClientChantierAnnules = ClientChantier::numberClientChantierAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientChantierAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierAnnules = $result[''];
								}
							
								// Requetes pour les clients 2080 new
			
								$stmtClientsNew2080Nombre = ClientsNew2080::numberClientNew2080Agence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientsNew2080 = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Nombre, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080 = $result[''];
								}
								
								$stmtClientsNew2080EnCours = ClientsNew2080::numberClientNew2080AgenceEncours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientsNew2080EnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080EnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080EnCours = $result[''];
								}
								
								$stmtClientsNew2080Null = ClientsNew2080::numberClientNew2080AgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientsNew2080Null = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Null, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080Null = $result[''];
								}
								
								$stmtClientsNew2080Termines = ClientsNew2080::numberClientNew2080AgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientsNew2080Termines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Termines, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080Termines = $result[''];
								}
								
								$stmtClientsNew2080Annules = ClientsNew2080::numberClientNew2080AgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresClientsNew2080Annules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Annules, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080Annules = $result[''];
								}
								
							    // Requetes pour les Prospections
			
								$stmtProspectionRepNombre = ProspectionRep::numberProspectionRepAgence($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresProspectionRep = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRep = $result[''];
								}
								
								$stmtProspectionRepEnCours = ProspectionRep::numberProspectionRepAgenceCours($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresProspectionRepEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepEnCours = $result[''];
								}
								
								$stmtProspectionRepNull = ProspectionRep::numberProspectionRepAgenceNull($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresProspectionRepNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepNull, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepNull = $result[''];
								}
								
								$stmtProspectionRepTermines = ProspectionRep::numberProspectionRepAgenceTermine($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresProspectionRepTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepTermines = $result[''];
								}
								
								$stmtProspectionRepAnnules = ProspectionRep::numberProspectionRepAgenceAnnule($agence['id'],$dateDebutStat,$dateFinStat);
								$nbresProspectionRepAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepAnnules = $result[''];
								}
							
							$content = '
							
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Prospections Clients
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRep.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Client New 2080
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080EnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080Null.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080Termines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080Annules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Client Chantier
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantier.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantierEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantierNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantierTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonAnnule.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Bon non traite 
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNon.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonTermine.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonAnnule.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										New Prdt
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdt.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Obseletes 
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletes.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
							
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Accords
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccord.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Veilles
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleNumber.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Reajustement Cde
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeNumber.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										New Client 
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientNumber.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientAnnules.'</span>
											<div class="infobox-content">Cde Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>

							';
							
							$result = array("statuts" => 0, "content" => $content);
							 
							 
							 
							 
						 }else{
							 
							 	
						// les veilles numberAgenceVeille
						
							$stmtVeillesNumber = Veille::numberAgenceVeille($agence['id'],$nouvelle_date,$today);
							$nbresVeilleNumber = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesNumber, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleNumber = $result[''];
							}
							
							$stmtVeillesEncours = Veille::numberVeilleAgenceCours($agence['id'],$nouvelle_date,$today);
							$nbresVeilleEnCours = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesEncours, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleEnCours = $result[''];
							}

							$stmtVeillesNull = Veille::numberVeilleAgenceNull($agence['id'],$nouvelle_date,$today);
							$nbresVeilleNull = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesNull, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleNull = $result[''];
							}

							$stmtVeillesTermines = Veille::numberVeilleAgenceTermine($agence['id'],$nouvelle_date,$today);
							$nbresVeilleTermines = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesTermines, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleTermines = $result[''];
							}

							$stmtVeillesAnnules = Veille::numberVeilleAgenceAnnule($agence['id'],$nouvelle_date,$today);
							$nbresVeilleAnnules = 0;
							
							while ($result = sqlsrv_fetch_array($stmtVeillesAnnules, SQLSRV_FETCH_ASSOC)) {
								$nbresVeilleAnnules = $result[''];
							}
							
							
							/// Requetes pour Reajustement commande numberAgenceAjustCde
							
								$stmtAjustCdeNumber = AjustCde::numberAgenceAjustCde($agence['id'],$nouvelle_date,$today);
								$nbresAjustCdeNumber = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeNumber, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeNumber = $result[''];
								}
			
								$stmtAjustCdeEnCours = AjustCde::numberAjustCdeAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresAjustCdeEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeEnCours = $result[''];
								}
								
								$stmtAjustCdeNull = AjustCde::numberAjustCdeAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresAjustCdeNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeNull, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeNull = $result[''];
								}
								
								$stmtAjustCdeTermines = AjustCde::numberAjustCdeAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresAjustCdeTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeTermines = $result[''];
								}
								
								$stmtAjustCdeAnnules = AjustCde::numberAjustCdeAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresAjustCdeAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresAjustCdeAnnules = $result[''];
								}
								
							// Requetes pour Produits new Clients
							
								$stmtNewClientNumber = NewClient::numberAgenceNewClient($agence['id'],$nouvelle_date,$today);
								$nbresNewClientNumber = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientNumber, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientNumber = $result[''];
								}
							
								$stmtNewClientEnCours = NewClient::numberNewClientAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresNewClientEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientEnCours = $result[''];
								}
								
								$stmtNewClientNull = NewClient::numberNewClientAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresNewClientNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientNull, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientNull = $result[''];
								}
								
								$stmtNewClientTermines = NewClient::numberNewClientAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresNewClientTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientTermines = $result[''];
								}
								
								$stmtNewClientAnnules = NewClient::numberNewClientAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresNewClientAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewClientAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresNewClientAnnules = $result[''];
								}
								
								
								// Requetes pour Accord
			
								$stmtAccordNombre = Accord::numberAccordAgence($agence['id'],$nouvelle_date,$today);
								$nbresAccord = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresAccord = $result[''];
								}
								
								$stmtAccordEnCours = Accord::numberAccordAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresAccordEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordEnCours = $result[''];
								}
								
								$stmtAccordNull = Accord::numberAccordAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresAccordNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordNull, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordNull = $result[''];
								}
								
								$stmtAccordTermines = Accord::numberAccordAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresAccordTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordTermines = $result[''];
								}
								
								$stmtAccordAnnules = Accord::numberAccordAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresAccordAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAccordAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresAccordAnnules = $result[''];
								}
								
								// Requetes pour Produits Obseletes
			
								$stmtObseletesNombre = Obseletes::numberObseletesAgence($agence['id'],$nouvelle_date,$today);
								$nbresObseletes = 0;
								
								while ($result = sqlsrv_fetch_array($stmtObseletesNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletes = $result[''];
								}
								
								$stmtObseletesEnCours = Obseletes::numberObseletesAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresObseletesEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtObseletesEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesEnCours = $result[''];
								}
								
								$stmtObseletesNull = Obseletes::numberObseletesAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresObseletesNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtObseletesNull, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesNull = $result[''];
								}
								
								$stmtObseletesTermines = Obseletes::numberObseletesAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresObseletesTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesTermines = $result[''];
								}
								
								$stmtObseletesAnnules = Obseletes::numberObseletesAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresObseletesAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtAjustCdeAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresObseletesAnnules = $result[''];
								}
								
								// Requetes pour Produits new prdts
			
								$stmtNewPrdtNombre = NewPrdt::numberNewPrdtAgence($agence['id'],$nouvelle_date,$today);
								$nbresNewPrdt = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdt = $result[''];
								}
								
								$stmtNewPrdtEnCours = NewPrdt::numberNewPrdtAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresNewPrdtEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtEnCours = $result[''];
								}
								
								$stmtNewPrdtNull = NewPrdt::numberNewPrdtAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresNewPrdtNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtNull, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtNull = $result[''];
								}
								
								$stmtNewPrdtTermines = NewPrdt::numberNewPrdtAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresNewPrdtTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtTermines = $result[''];
								}
								
								$stmtNewPrdtAnnules = NewPrdt::numberNewPrdtAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresNewPrdtAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtNewPrdtAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresNewPrdtAnnules = $result[''];
								}
								
								// Requetes pour bon non traiter
			
								$stmtBonNonNombre = BonNonTraite::numberBonNonTraiteAgence($agence['id'],$nouvelle_date,$today);
								$nbresBonNon = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNon = $result[''];
								}
								
								$stmtBonNonEnCours = BonNonTraite::numberBonNonTraiteAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresBonNonEnCours = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonEnCours = $result[''];
								}
								
								$stmtBonNonNull = BonNonTraite::numberBonNonTraiteAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresBonNonNull = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonNull, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonNull = $result[''];
								}
								
								$stmtBonNonTermine = BonNonTraite::numberBonNonTraiteAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresBonNonTermine = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonTermine, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonTermine = $result[''];
								}
								
								$stmtBonNonAnnule = BonNonTraite::numberBonNonTraiteAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresBonNonAnnule = 0;
								
								 while ($result = sqlsrv_fetch_array($stmtBonNonAnnule, SQLSRV_FETCH_ASSOC)) {
									$nbresBonNonAnnule = $result[''];
								}
								
								// Requetes pour Produits clients chantiers
			
								$stmtClientChantierNombre = ClientChantier::numberClientChantierAgence($agence['id'],$nouvelle_date,$today);
								$nbresClientChantier = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantier = $result[''];
								}
								
								$stmtClientChantierEnCours = ClientChantier::numberClientChantierAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresClientChantierEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierEnCours = $result[''];
								}
								
								$stmtClientChantierNull = ClientChantier::numberClientChantierAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresClientChantierNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierNull, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierNull = $result[''];
								}
								
								$stmtClientChantierTermines = ClientChantier::numberClientChantierAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresClientChantierTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierTermines = $result[''];
								}
								
								$stmtClientChantierAnnules = ClientChantier::numberClientChantierAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresClientChantierAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientChantierAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresClientChantierAnnules = $result[''];
								}
								
								// Requetes pour les clients 2080 new
			
								$stmtClientsNew2080Nombre = ClientsNew2080::numberClientNew2080Agence($agence['id'],$nouvelle_date,$today);
								$nbresClientsNew2080 = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Nombre, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080 = $result[''];
								}
								
								$stmtClientsNew2080EnCours = ClientsNew2080::numberClientNew2080AgenceEncours($agence['id'],$nouvelle_date,$today);
								$nbresClientsNew2080EnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080EnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080EnCours = $result[''];
								}
								
								$stmtClientsNew2080Null = ClientsNew2080::numberClientNew2080AgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresClientsNew2080Null = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Null, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080Null = $result[''];
								}
								
								$stmtClientsNew2080Termines = ClientsNew2080::numberClientNew2080AgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresClientsNew2080Termines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Termines, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080Termines = $result[''];
								}
								
								$stmtClientsNew2080Annules = ClientsNew2080::numberClientNew2080AgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresClientsNew2080Annules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtClientsNew2080Annules, SQLSRV_FETCH_ASSOC)) {
									$nbresClientsNew2080Annules = $result[''];
								}
								
								// Requetes pour les Prospections
			
								$stmtProspectionRepNombre = ProspectionRep::numberProspectionRepAgence($agence['id'],$nouvelle_date,$today);
								$nbresProspectionRep = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepNombre, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRep = $result[''];
								}
								
								$stmtProspectionRepEnCours = ProspectionRep::numberProspectionRepAgenceCours($agence['id'],$nouvelle_date,$today);
								$nbresProspectionRepEnCours = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepEnCours, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepEnCours = $result[''];
								}
								
								$stmtProspectionRepNull = ProspectionRep::numberProspectionRepAgenceNull($agence['id'],$nouvelle_date,$today);
								$nbresProspectionRepNull = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepNull, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepNull = $result[''];
								}
								
								$stmtProspectionRepTermines = ProspectionRep::numberProspectionRepAgenceTermine($agence['id'],$nouvelle_date,$today);
								$nbresProspectionRepTermines = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepTermines, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepTermines = $result[''];
								}
								
								$stmtProspectionRepAnnules = ProspectionRep::numberProspectionRepAgenceAnnule($agence['id'],$nouvelle_date,$today);
								$nbresProspectionRepAnnules = 0;
								
								while ($result = sqlsrv_fetch_array($stmtProspectionRepAnnules, SQLSRV_FETCH_ASSOC)) {
									$nbresProspectionRepAnnules = $result[''];
								}  
							
							$content = '
							
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Prospections Clients
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRep.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresProspectionRepAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
							
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Client New 2080
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080EnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080Null.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080Termines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientsNew2080Annules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
							
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Client Chantier
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantier.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantierEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantierNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar "></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresClientChantierTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonAnnule.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Bon non traite 
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNon.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonTermine.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresBonNonAnnule.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										New Prdt
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdt.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewPrdtAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Obseletes 
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletes.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresObseletesAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
							
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Accords
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccord.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAccordAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Veilles
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleNumber.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresVeilleAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										Reajustement Cde
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeNumber.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresAjustCdeAnnules.'</span>
											<div class="infobox-content">Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>
								
								<div class="col-sm-12 infobox-container">
									<h4 class="smaller lighter green">
										New Client 
									</h4>
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientNumber.'</span>
											<div class="infobox-content">Total</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientEnCours.'</span>
											<div class="infobox-content">En Cours</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientNull.'</span>
											<div class="infobox-content">Null</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientTermines.'</span>
											<div class="infobox-content">Termines</div>
										</div>
									</div>
									
									<div class="infobox infobox-pink">
										<div class="infobox-icon">
											<i class="ace-icon fa fa-chart-bar fa-2x"></i>
										</div>

										<div class="infobox-data">
											<span class="infobox-data-number">'.$nbresNewClientAnnules.'</span>
											<div class="infobox-content">Cde Annules</div>
										</div>
									</div>
									
									<div class="space-12"></div>
									<div class="space-6"></div>
								
								</div>

							';
							
							$result = array("statuts" => 0, "content" => $content);
							 
						 }
				
					
				}else {
					$message = "Une erreur est survenue, r�essayez plus tard !!";
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        echo json_encode($result);

    }


}

?>