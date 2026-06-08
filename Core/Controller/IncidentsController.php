<?php

namespace Core\Controller;

use Core\Database\Utilisateur;
use Core\Database\Rupture;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetoursFournisseurs;
use Core\Database\Veille;
use Core\Database\RequeteVentes;
use Core\Database\AutreIncident;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class IncidentsController extends AppController{

    public function index(){
		
			$stmtVentes = RequeteVentes::SelectAll();
			$montantVentes = 0;
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
				$montantVentes = $montantVentes + $result['MONTANT_TTC'];
			}
		
            $this->render('incidents.index',compact('montantVentes'));

    }
	
	public function addIncidents(){
		
        header('content-type: application/json');
        $result = [];
		
			$auth = App::getDBAuth();
			$session = Session::getInstance();

				$user = $_SESSION['user'];
		
			// les informations pour le bloc rupture
			// champ 1
            $codeArtRup1 = $_POST['codeArtRup1'];
            $designationArtRup1 = $_POST['designationArtRup1'];
			// champ 1
			$codeArtRup2 = $_POST['codeArtRup2'];
            $designationArtRup2 = $_POST['designationArtRup2'];
			// champ 1
			$codeArtRup3 = $_POST['codeArtRup3'];
            $designationArtRup3 = $_POST['designationArtRup3'];
			
			// les informations pour le bloc prospection
			// champ 1
			$pbProspection1 = $_POST['pbProspection1'];
            $actionProspection1 = $_POST['actionProspection1'];
			$serviceProsp1 = $_POST['serviceProsp1'];
            $numDSProsp1 = $_POST['numDSProsp1'];
			$delaiProsp1 = $_POST['delaiProsp1'];
			// champ 2
			$pbProspection2 = $_POST['pbProspection2'];
            $actionProspection2 = $_POST['actionProspection2'];
			$serviceProsp2 = $_POST['serviceProsp2'];
            $numDSProsp2 = $_POST['numDSProsp2'];
			$delaiProsp2 = $_POST['delaiProsp2'];
			// champ 3
			$pbProspection3 = $_POST['pbProspection3'];
            $actionProspection3 = $_POST['actionProspection3'];
			$serviceProsp3 = $_POST['serviceProsp3'];
            $numDSProsp3 = $_POST['numDSProsp3'];
			$delaiProsp3 = $_POST['delaiProsp3'];
			
			// les informations pour le bloc Commercialisation
			// champ 1
			$codeArtComm1 = $_POST['codeArtComm1'];
            $designationArtComm1 = $_POST['designationArtComm1'];
			$qtiteComm1 = $_POST['qtiteComm1'];
            $constatComm1 = $_POST['constatComm1'];
			$recommendationComm1 = $_POST['recommendationComm1'];
			// champ 2
			$codeArtComm2 = $_POST['codeArtComm2'];
            $designationArtComm2 = $_POST['designationArtComm2'];
			$qtiteComm2 = $_POST['qtiteComm2'];
            $constatComm2 = $_POST['constatComm2'];
			$recommendationComm2 = $_POST['recommendationComm2'];
			// champ 3
			$codeArtComm3 = $_POST['codeArtComm3'];
            $designationArtComm3 = $_POST['designationArtComm3'];
			$qtiteComm3 = $_POST['qtiteComm3'];
            $constatComm3 = $_POST['constatComm3'];
			$recommendationComm3 = $_POST['recommendationComm3'];
			
			// les informations pour le bloc prospection
			// champ 1
			$pbProspection1 = $_POST['pbProspection1'];
            $actionProspection1 = $_POST['actionProspection1'];
			$serviceProsp1 = $_POST['serviceProsp1'];
            $numDSProsp1 = $_POST['numDSProsp1'];
			$delaiProsp1 = $_POST['delaiProsp1'];
			// champ 2
			$pbProspection2 = $_POST['pbProspection2'];
            $actionProspection2 = $_POST['actionProspection2'];
			$serviceProsp2 = $_POST['serviceProsp2'];
            $numDSProsp2 = $_POST['numDSProsp2'];
			$delaiProsp2 = $_POST['delaiProsp2'];
			// champ 3
			$pbProspection3 = $_POST['pbProspection3'];
            $actionProspection3 = $_POST['actionProspection3'];
			$serviceProsp3 = $_POST['serviceProsp3'];
            $numDSProsp3 = $_POST['numDSProsp3'];
			$delaiProsp3 = $_POST['delaiProsp3'];
			
			// les informations pour le  bloc des promotion et chantiers
			// champ 1
			$Rubrique1 = $_POST['Rubrique1'];
            $constatRubrique1 = $_POST['constatRubrique1'];
			$recommendationRubrique1 = $_POST['recommendationRubrique1'];
            
			// champ 2
			$Rubrique2 = $_POST['Rubrique2'];
            $constatRubrique2 = $_POST['constatRubrique2'];
			$recommendationRubrique2 = $_POST['recommendationRubrique2'];
			
			// champ 3
			$Rubrique3 = $_POST['Rubrique3'];
            $constatRubrique3 = $_POST['constatRubrique3'];
			$recommendationRubrique3 = $_POST['recommendationRubrique3'];
			
			// les informations pour le bloc du Tableau de veille
			// champ 1
			$codeArtVeil1 = $_POST['codeArtVeil1'];
            $designationArtVeil1 = $_POST['designationArtVeil1'];
			$prixVeil1 = $_POST['prixVeil1'];
			$CategorieVeil1 = $_POST['CategorieVeil1'];
            $prixConCurrentVeil11 = $_POST['prixConCurrentVeil11'];
			$prixConCurrentVeil21 = $_POST['prixConCurrentVeil21'];
			// champ 2
			$codeArtVeil2 = $_POST['codeArtVeil2'];
            $designationArtVeil2 = $_POST['designationArtVeil2'];
			$prixVeil2 = $_POST['prixVeil2'];
			$CategorieVeil2 = $_POST['CategorieVeil2'];
            $prixConCurrentVeil12 = $_POST['prixConCurrentVeil12'];
			$prixConCurrentVeil22 = $_POST['prixConCurrentVeil22'];
			// champ 3
			$codeArtVeil3 = $_POST['codeArtVeil3'];
            $designationArtVeil3 = $_POST['designationArtVeil3'];
			$CategorieVeil3 = $_POST['CategorieVeil3'];
			$prixVeil3 = $_POST['prixVeil3'];
            $prixConCurrentVeil13 = $_POST['prixConCurrentVeil13'];
			$prixConCurrentVeil23 = $_POST['prixConCurrentVeil23'];
			
			// les informations pour le bloc des prdts en difficultes
			// champ 1
			$codeArtPrdtsDiff1 = $_POST['codeArtPrdtsDiff1'];
            $designationArtPrdtsDiff1 = $_POST['designationArtPrdtsDiff1'];
			$stockPrdtsDiff1 = $_POST['stockPrdtsDiff1'];
            
			// champ 2
			$codeArtPrdtsDiff2 = $_POST['codeArtPrdtsDiff2'];
            $designationArtPrdtsDiff2 = $_POST['designationArtPrdtsDiff2'];
			$stockPrdtsDiff2 = $_POST['stockPrdtsDiff2'];
			
			// champ 3
			$codeArtPrdtsDiff3 = $_POST['codeArtPrdtsDiff3'];
            $designationArtPrdtsDiff3 = $_POST['designationArtPrdtsDiff3'];
			$stockPrdtsDiff3 = $_POST['stockPrdtsDiff3'];
			
			// les informations pour le bloc autres incidents
			// champ 1
			$pbAutreInc1 = $_POST['pbAutreInc1'];
            $actionAutreInc1 = $_POST['actionAutreInc1'];
			$serviceAutreInc1 = $_POST['serviceAutreInc1'];
            $numDSAutreInc1 = $_POST['numDSAutreInc1'];
			$delaiAutreInc1 = $_POST['delaiAutreInc1'];
			$observationAutreInc1 = $_POST['observationAutreInc1'];
			
			// champ 2
			$pbAutreInc2 = $_POST['pbAutreInc2'];
            $actionAutreInc2 = $_POST['actionAutreInc2'];
			$serviceAutreInc2 = $_POST['serviceAutreInc2'];
            $numDSAutreInc2 = $_POST['numDSAutreInc2'];
			$delaiAutreInc2 = $_POST['delaiAutreInc2'];
			$observationAutreInc2 = $_POST['observationAutreInc2'];
			
			// champ 3
			$pbAutreInc3 = $_POST['pbAutreInc3'];
            $actionAutreInc3 = $_POST['actionAutreInc3'];
			$serviceAutreInc3 = $_POST['serviceAutreInc3'];
            $numDSAutreInc3 = $_POST['numDSAutreInc3'];
			$delaiAutreInc3 = $_POST['delaiAutreInc3'];
			$observationAutreInc3 = $_POST['observationAutreInc1'];
			
			// les informations pour le bloc retours fournisseurs
			// champ 1 
			$familleRetour1 = $_POST['familleRetour1'];
            $codeArtfamilleRetour1 = $_POST['codeArtfamilleRetour1'];
			$designationRetour1 = $_POST['designationRetour1'];
            $qtiteRetour1 = $_POST['qtiteRetour1'];
			
			// champ 2
			$familleRetour2 = $_POST['familleRetour2'];
            $codeArtfamilleRetour2 = $_POST['codeArtfamilleRetour2'];
			$designationRetour2 = $_POST['designationRetour2'];
            $qtiteRetour2 = $_POST['qtiteRetour2'];
			
			// champ 3
			$familleRetour3 = $_POST['familleRetour3'];
            $codeArtfamilleRetour3 = $_POST['codeArtfamilleRetour3'];
			$designationRetour3 = $_POST['designationRetour3'];
            $qtiteRetour3 = $_POST['qtiteRetour3'];
			
			$date = date('d-m-Y');
			$today = date("Y-m-d h:m:s");
			
			// enregistre les ruptures des articles 
            if(!empty($codeArtRup1) && !empty($designationArtRup1)){
				
				$addRupture1 = Rupture::save($codeArtRup1,$designationArtRup1,$today,$user['idUser']);
					if ($addRupture1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtRup2) && !empty($designationArtRup2)){
				
				$addRupture2 = Rupture::save($codeArtRup2,$designationArtRup2,$today,$user['idUser']);
					if ($addRupture2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtRup3) && !empty($designationArtRup3)){
				
				$addRupture3 = Rupture::save($codeArtRup3,$designationArtRup3,$today,$user['idUser']);
					if ($addRupture3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			
			// enregistre les probleme de propections
            if(!empty($pbProspection1) && !empty($actionProspection1) && !empty($serviceProsp1) && !empty($numDSProsp1) && !empty($delaiProsp1)){
				
				$addProspection1 = Prospection::save($pbProspection1,$actionProspection1,$serviceProsp1,$delaiProsp1,$numDSProsp1,$today,$user['idUser']);
					if ($addProspection1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($pbProspection2) && !empty($actionProspection2) && !empty($serviceProsp2) && !empty($numDSProsp2) && !empty($delaiProsp2)){
				
				$addProspection2 = Prospection::save($pbProspection2,$actionProspection2,$serviceProsp2,$delaiProsp2,$numDSProsp2,$today,$user['idUser']);
					if ($addProspection2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($pbProspection3) && !empty($actionProspection3) && !empty($serviceProsp3) && !empty($numDSProsp3) && !empty($delaiProsp3)){
				
				$addProspection3 = Prospection::save($pbProspection3,$actionProspection3,$serviceProsp3,$delaiProsp3,$numDSProsp3,$today,$user['idUser']);
					if ($addProspection3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }

			// enregistre les probleme pour le bloc Commercialisation
			
            if(!empty($codeArtComm1) && !empty($designationArtComm1) && !empty($qtiteComm1) && !empty($constatComm1) && !empty($recommendationComm1)){
				
				$addCommercia1isation1 = Commercialisation::save($codeArtComm1,$designationArtComm1,$qtiteComm1,$constatComm1,$recommendationComm1,$today,$user['idUser']);
					if ($addCommercia1isation1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtComm2) && !empty($designationArtComm2) && !empty($qtiteComm2) && !empty($constatComm2) && !empty($recommendationComm2)){
				
				$addCommercia1isation2 = Commercialisation::save($codeArtComm2,$designationArtComm2,$qtiteComm2,$constatComm2,$recommendationComm2,$today,$user['idUser']);
					if ($addCommercia1isation2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtComm3) && !empty($designationArtComm3) && !empty($qtiteComm3) && !empty($constatComm3) && !empty($recommendationComm3)){
				
				$addCommercia1isation3 = Commercialisation::save($codeArtComm3,$designationArtComm3,$qtiteComm3,$constatComm3,$recommendationComm3,$today,$user['idUser']);
					if ($addCommercia1isation3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            } 
			
			// enregistre les probleme pour le bloc Promotions chantiers
			
            if(!empty($Rubrique1) && !empty($constatRubrique1) && !empty($recommendationRubrique1)){
				
				$addPromotionChantiers1 = PromotionChantier::save($Rubrique1,$constatRubrique1,$recommendationRubrique1,$today,$user['idUser']);
					if ($addPromotionChantiers1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($Rubrique2) && !empty($constatRubrique2) && !empty($recommendationRubrique2)){
				
				$addPromotionChantiers2 = PromotionChantier::save($Rubrique2,$constatRubrique2,$recommendationRubrique2,$today,$user['idUser']);
					if ($addPromotionChantiers2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($Rubrique3) && !empty($constatRubrique3) && !empty($recommendationRubrique3)){
				
				$addPromotionChantiers3 = PromotionChantier::save($Rubrique3,$constatRubrique3,$recommendationRubrique3,$today,$user['idUser']);
					if ($addPromotionChantiers3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			// enregistre le tableau de veille
			
            if(!empty($codeArtVeil1) && !empty($designationArtVeil1) && !empty($prixVeil1) && !empty($CategorieVeil1) && !empty($prixConCurrentVeil11) && !empty($prixConCurrentVeil21)){
			
				$addVeille1 = Veille::save($codeArtVeil1,$designationArtVeil1,$prixVeil1,$prixConCurrentVeil11,$prixConCurrentVeil21,$CategorieVeil1,$today,$user['idUser']);
					if ($addVeille1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtVeil2) && !empty($designationArtVeil2) && !empty($prixVeil2) && !empty($CategorieVeil2) && !empty($prixConCurrentVeil12) && !empty($prixConCurrentVeil22)){
				
				$addVeille2 = Veille::save($codeArtVeil2,$designationArtVeil2,$prixVeil2,$prixConCurrentVeil12,$prixConCurrentVeil22,$CategorieVeil2,$today,$user['idUser']);
					if ($addVeille2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtVeil3) && !empty($designationArtVeil3) && !empty($prixVeil3) && !empty($CategorieVeil3) && !empty($prixConCurrentVeil13) && !empty($prixConCurrentVeil23)){
				
				$addVeille3 = Veille::save($codeArtVeil3,$designationArtVeil3,$prixVeil3,$prixConCurrentVeil13,$prixConCurrentVeil23,$CategorieVeil3,$today,$user['idUser']);
					if ($addVeille3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			// enregistre les probleme pour le bloc produits en difficultes
			
            if(!empty($codeArtPrdtsDiff1) && !empty($designationArtPrdtsDiff1) && !empty($stockPrdtsDiff1)){
				
				$addPrdtsDiff1 = PrdtsDiff::save($codeArtPrdtsDiff1,$designationArtPrdtsDiff1,$stockPrdtsDiff1,$today,$user['idUser']);
					if ($addPrdtsDiff1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtPrdtsDiff2) && !empty($designationArtPrdtsDiff2) && !empty($stockPrdtsDiff2)){
				
				$addPrdtsDiff2 = PrdtsDiff::save($codeArtPrdtsDiff2,$designationArtPrdtsDiff2,$stockPrdtsDiff2,$today,$user['idUser']);
					if ($addPrdtsDiff2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($codeArtPrdtsDiff3) && !empty($designationArtPrdtsDiff3) && !empty($stockPrdtsDiff3)){
				
				$addPrdtsDiff3 = PrdtsDiff::save($codeArtPrdtsDiff3,$designationArtPrdtsDiff3,$stockPrdtsDiff3,$today,$user['idUser']);
					if ($addPrdtsDiff3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			// enregistre les probleme pour le bloc produits en difficultes
			
            if(!empty($pbAutreInc1) && !empty($actionAutreInc1) && !empty($serviceAutreInc1) && !empty($numDSAutreInc1) && !empty($delaiAutreInc1) && !empty($observationAutreInc1)){
			
				$addAutreIncident1 = AutreIncident::save($pbAutreInc1,$actionAutreInc1,$serviceAutreInc1,$delaiAutreInc1,$numDSAutreInc1,$observationAutreInc1,$today,$user['idUser']);
					if ($addAutreIncident1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($pbAutreInc2) && !empty($actionAutreInc2) && !empty($serviceAutreInc2) && !empty($numDSAutreInc2) && !empty($delaiAutreInc2) && !empty($observationAutreInc2)){
			
				$addAutreIncident2 = AutreIncident::save($pbAutreInc2,$actionAutreInc2,$serviceAutreInc2,$delaiAutreInc2,$numDSAutreInc2,$observationAutreInc2,$today,$user['idUser']);
					if ($addAutreIncident2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($pbAutreInc3) && !empty($actionAutreInc3) && !empty($serviceAutreInc3) && !empty($numDSAutreInc3) && !empty($delaiAutreInc3) && !empty($observationAutreInc3)){
			
				$addAutreIncident3 = AutreIncident::save($pbAutreInc3,$actionAutreInc3,$serviceAutreInc3,$delaiAutreInc3,$numDSAutreInc3,$observationAutreInc3,$today,$user['idUser']);
					if ($addAutreIncident3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
       // enregistre les probleme pour le bloc retours fournisseurs
			
            if(!empty($familleRetour1) && !empty($codeArtfamilleRetour1) && !empty($designationRetour1) && !empty($qtiteRetour1)){
			
				$addRetoursFour1 = RetoursFournisseurs::save($familleRetour1,$codeArtfamilleRetour1,$designationRetour1,$qtiteRetour1,$today,$user['idUser']);
					if ($addRetoursFour1 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($familleRetour2) && !empty($codeArtfamilleRetour2) && !empty($designationRetour2) && !empty($qtiteRetour2)){
			
				$addRetoursFour2 = RetoursFournisseurs::save($familleRetour2,$codeArtfamilleRetour2,$designationRetour2,$qtiteRetour2,$today,$user['idUser']);
					if ($addRetoursFour2 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
			
			if(!empty($familleRetour3) && !empty($codeArtfamilleRetour3) && !empty($designationRetour3) && !empty($qtiteRetour3)){
				
				$addRetoursFour3 = RetoursFournisseurs::save($familleRetour3,$codeArtfamilleRetour3,$designationRetour3,$qtiteRetour3,$today,$user['idUser']);
			
					if ($addRetoursFour3 === true) {
						$message = "L'incident a bien étè enregistré";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1,"mes" => $message);
					}
				
            }
       

        echo json_encode($result);
    }

	
}

?>