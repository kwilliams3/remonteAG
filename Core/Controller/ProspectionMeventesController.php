<?php

namespace Core\Controller;

require 'Core\Classes\PHPExcel.php';
require 'Core\Classes\PHPExcel\IOFactory.php';

use Core\Database\User;
use Core\Database\ProspectionMeventes;
use Core\Database\Logs;
use Core\Database\Representants;
use Core\Database\Clients;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\Pilotes;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Database\ReponsesProspection;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
//use Core\Classes\PHPExcel;

class ProspectionMeventesController extends AppController{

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
				
			$stmtArt = Articles::searchArticle();
			$arts = array();
			$pers1 = array();
			while ($result4 = sqlsrv_fetch_array($stmtArt, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("CODE"=>$result4['CODE'],
					"CODE_SAGE"=>$result4['CODE_SAGE'],
					"DESIGNATION"=>$result4['DESIGNATION'],
					"FAMILLE"=>$result4['FAMILLE'],
					"DATE_CREA"=>$result4['DATE_CREA'],
				);
				
				$arts[] = $result4['CODE_SAGE']."_".$result4['FAMILLE']."_".$result4['DESIGNATION']."_".$result4['CODE'];
			}	
			
			$stmtArticles = Articles::searchArticle();
			$articles = array();
			$pers1 = array();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
				/*
				$pers1 =  array("CODE"=>$result4['CODE'],
					"CODE_SAGE"=>$result4['CODE_SAGE'],
					"DESIGNATION"=>$result4['DESIGNATION'],
					"FAMILLE"=>$result4['FAMILLE'],
					"DATE_CREA"=>$result4['DATE_CREA'],
				); */
				
				$articles[] = $result4['CODE_SAGE'];
				$articles[] = $result4['CODE'];
			}	
			
        $stmtProspectionMeventes = ProspectionMeventes::all();
        $prospectionMeventes = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtProspectionMeventes, SQLSRV_FETCH_ASSOC)) {
			
			 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
				
				$pers =  array("idProspectionMeventes"=>$result['idProspectionMeventes'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"dateEntree"=>$result['dateEntree'],
						"stock"=>$result['stock'],
						"famille"=>$result['famille'], 
						"statut"=>$result['statut']
						
					); 
				
				$prospectionMeventes[] = $pers;
				 
					}
				
				
        }
		
		$stmtClts = Clients::searchClient();
		$clts = array();
		while ($result4 = sqlsrv_fetch_array($stmtClts, SQLSRV_FETCH_ASSOC)) {
			
			$clts[] = $result4['CODE']."_".$result4['NOM']."_".$result4['FAM_STAT'];
		}	
		
		$stmtClients = Clients::searchClient();
		$clients = array();
		
		while ($result4 = sqlsrv_fetch_array($stmtClients, SQLSRV_FETCH_ASSOC)) {
			
			$nomTrans = explode(' ',$result4['NOM']);
			$nomBien = $nomTrans[0];
			
			$clients[] = $result4['NOM'];
		}	
		
		$stmtRepresents = Representants::searchRepresant();
			$represents = array();
			while ($result4 = sqlsrv_fetch_array($stmtRepresents, SQLSRV_FETCH_ASSOC)) {
				
				$represents[] = $result4['REPNAM_0'];
			}

			$stmtVentes = RequeteVentes::SelectAll();
			$montantVentes = 0;
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
				$montantVentes = $montantVentes + $result['MONTANT_TTC'];
			}
			
			// bout de code pour l'objectif d'atteinte globale
				// le montantVentes toutes ventes
				$stmtVentesAll = RequeteVentes::SelectAllAgence();
				$montantVentesAll = 0;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVentesAll, SQLSRV_FETCH_ASSOC)) {
					$montantVentesAll = $montantVentesAll + $result['MONTANT_TTC'];
				}
				
				// les objectifs ventes
				$stmtVentesAll = Agence::searchByAgence();
				$objectifAgences = 0;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVentesAll, SQLSRV_FETCH_ASSOC)) {
					$objectifAgences = $objectifAgences + $result['objectif'];
				}	


        $this->render('prospectionMeventes.index',compact('prospectionMeventes','articles','montantVentesAll','montantVentes','objectifAgences','arts','clts','clients','represents'));

    }
	
	public function archives(){
		
		$stmtProspectionArchives = ProspectionMeventes::all();
        $prospectionsArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtProspectionArchives, SQLSRV_FETCH_ASSOC)) {
			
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
				
							$pers =  array("idProspectionMeventes"=>$result['idProspectionMeventes'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"dateEntree"=>$result['dateEntree'],
									"stock"=>$result['stock'],
									"famille"=>$result['famille'], 
									"statut"=>$result['statut']
									
								); 
							
							$prospectionsArchives[] = $pers;
				 
					}
			}
		
		$this->render('prospectionMeventes.archives',compact('prospectionsArchives'));
		
	}
	
	public function ajouterProspectionMevente(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_FILES['fichierExcel'])){
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($_FILES['fichierExcel'])){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
					
						//$image = $_FILES['pieceIdentite']['name'];
						//copy($_FILES['pieceIdentite']['tmp_name'],'../Photos/'.$_FILES['pieceIdentite']['name'] );
						 $download = move_uploaded_file($_FILES['fichierExcel']['tmp_name'], basename($_FILES['fichierExcel']['name']));
						 if ($download === true) {
							 $fichierExcel = $_FILES['fichierExcel']['name'];
								$excelReader = \PHPExcel_IOFactory::createReaderForFile($fichierExcel);
								$excelObj = $excelReader->load($fichierExcel);
								$worksheet = $excelObj->getActiveSheet();
								$lastRow = $worksheet->getHighestRow();
								
								for ($row = 2; $row <= $lastRow; $row++){
									
									$addProposition = ProspectionMeventes::save($worksheet->getCell('A'.$row)->getValue(),$worksheet->getCell('B'.$row)->getValue(),$worksheet->getCell('C'.$row)->getValue(),(int)$worksheet->getCell('D'.$row)->getValue(),$today,$user['idUser']);
									
								}
								
								$message = "L'article a bien été enregistré";
								$result = array("statuts" => 0, "mes" => $message); 
								
						 }else{
						
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 2,"mes" => $message);
						}
						/* $addNewClt = NewClient::save($today,$nomClient,$Categorie,$_FILES['pieceIdentite']['name'],$motivationClient,$telephonebien,$email,$user['idUser']);
							if ($addNewClt === true) {
								$message = "L'article a bien été enregistré";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}	*/
							
					}else{
						
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 2,"mes" => $message);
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
	
	public function miseJourProspectionMeventes(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
				$id = $_POST['id'];
			
				$stmt = ProspectionMeventes::searchById($id);
				$propositionMevente = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
						
					$propositionMevente = array("idProspectionMeventes"=>$result['idProspectionMeventes'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"stock"=>$result['stock'],
								"famille"=>$result['famille'], 
								"statut"=>$result['statut'],
								"login"=>$user['login'],
								);
				}
				
				if(!empty($propositionMevente)){
					
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$stmtProspection = ReponsesProspection::searchIdProspection($propositionMevente['idProspectionMeventes'], $user['idUser']);
						$reponsesProspection = array();
						 while ($result2 = sqlsrv_fetch_array($stmtProspection, SQLSRV_FETCH_ASSOC)){
							
							$reponsesProspection = array("idReponsesProspection"=>$result2['idReponsesProspection'],
										"qtiteVendues"=>$result2['valeursVendues'],
										"RaisonMevente"=>$result2['RaisonMevente'],
										"ActionsCorrections"=>$result2['ActionsCorrections'],
										"pilotes"=>$result2['pilotes'],
										"delai"=>$result2['delai'],
										"valeursRealises"=>$result2['valeursRealises'],
										"idProspectionMeventes"=>$result2['idProspectionMeventes'],
										"idUser"=>$result2['idUser'],
										);
						}
					
					if($reponsesProspection){
						
						$listePilotes = " ";
						$stmtPilotes = Pilotes::all();
							$pilotes = array();
							$pers2 = array();
							while ($result4 = sqlsrv_fetch_array($stmtPilotes, SQLSRV_FETCH_ASSOC)) {
								$pers2 =  array("id"=>$result4['idPilotes'],
												"designation"=>$result4['designation'], );
								
								$pilotes[] = $pers2;
							}
							
						if (!empty($pilotes)) {
								foreach ($pilotes as $pilote) {
									if (strcmp($reponsesProspection['pilotes'], $pilote['id']) == 0) {
										$listePilotes .= ' <option value="' . $pilote['id'] . '" selected> ' . $pilote['designation'] . ' </option>';
									} else {
										$listePilotes .= ' <option value="' . $pilote['id'] . '"> ' . $pilote['designation'] . ' </option>';
									}
								}
							}
						
						$content = '
					
					<form action="'. App::url("ajax.prospectionMeventes.miseJourProspectionMeventesEdit").'" id="form-miseJourProspectionMeventesEdit">
						<input type="hidden" id="idProspectionMeventes" value="'.$propositionMevente['idProspectionMeventes'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Quantite vendu</label>
									
									<input class="form-control qtiteVenduesEdit" id="qtiteVenduesEdit" name="qtiteVenduesEdit" value="'.$reponsesProspection['qtiteVendues'].'" type="text" placeholder="entrez la quantite vendu"  />
									
									<label for="form-field-8">Raison Mevente</label>
									
									<textarea class="form-control raisonMeventeEdit" id="raisonMeventeEdit" name="raisonMeventeEdit"  placeholder="Description des observations">'.$reponsesProspection['RaisonMevente'].'</textarea>
									
									<label for="form-field-8">Pilotes</label>
										<select type="text" class="form-control" id="pilotesEdit" name="pilotesEdit">
										'.$listePilotes.'
										</select>
									
									<label for="form-field-8">Delai</label>
									
									<input type="date" class="form-control delaiEdit" id="delaiEdit" name="delaiEdit" value="'.date('Y-m-d',date_timestamp_get($reponsesProspection['delai'])).'" placeholder="Entrer le delai de traitement" />
									
									<label for="form-field-8">Quantite Realises</label>
									
									<input type="Text" class="form-control qtiteRealisesEdit" id="qtiteRealisesEdit" name="qtiteRealisesEdit" value="'.$reponsesProspection['valeursRealises'].'" placeholder="Entrer la quantite realises" />
									
									<label for="form-field-8">Actions Corrections</label>

									<textarea class="form-control" id="actionsCorrectionsEdit" name="actionsCorrectionsEdit"  placeholder="Description des observations">'.$reponsesProspection['ActionsCorrections'].'</textarea>
									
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
					
						$( "#form-miseJourProspectionMeventesEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProspectionMeventes").val();
							var url = $(this).attr("action");
							var qtiteVenduesEdit = $("#qtiteVenduesEdit").val();
							var raisonMeventeEdit = $("#raisonMeventeEdit").val();
							var pilotesEdit = $("#pilotesEdit").val();
							var delaiEdit = $("#delaiEdit").val();
							var qtiteRealisesEdit = $("#qtiteRealisesEdit").val();
							var actionsCorrectionsEdit = $("#actionsCorrectionsEdit").val();
								
								if (id != " " && url != " " && qtiteVenduesEdit != " " && raisonMeventeEdit != " " && pilotesEdit != " " && delaiEdit != " " && qtiteRealisesEdit != " " && actionsCorrectionsEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&qtiteVenduesEdit="+qtiteVenduesEdit+"&raisonMeventeEdit="+raisonMeventeEdit+"&pilotesEdit="+pilotesEdit+"&delaiEdit="+delaiEdit+"&qtiteRealisesEdit="+qtiteRealisesEdit+"&actionsCorrectionsEdit="+actionsCorrectionsEdit,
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
						
					}else{
						
						$listePilotes = "<option value='' selected> Choisir un pilote </option>";
						$stmtPilotes = Pilotes::all();
							$pilotes = array();
							$pers2 = array();
							while ($result4 = sqlsrv_fetch_array($stmtPilotes, SQLSRV_FETCH_ASSOC)) {
								$pers2 =  array("id"=>$result4['idPilotes'],
												"designation"=>$result4['designation'], );
								
								$pilotes[] = $pers2;
							}
							
						if (!empty($pilotes)) {
								foreach ($pilotes as $pilote) {
										
										$listePilotes .= ' <option value="' . $pilote['id'] . '"> ' . $pilote['designation'] . ' </option>';
									
								}
							}
						
						$content = '
					
					<form action="'. App::url("ajax.prospectionMeventes.miseJourProspectionMeventesEdit").'" id="form-miseJourProspectionMeventesEdit">
						<input type="hidden" id="idProspectionMeventes" value="'.$id.'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Quantite vendu</label>
									
									<input class="form-control qtiteVenduesEdit" id="qtiteVenduesEdit" name="qtiteVenduesEdit" value=" " type="text" placeholder="entrez la quantite vendu"  />
									
									<label for="form-field-8">Raison Mevente</label>
									
									<textarea class="form-control raisonMeventeEdit" id="raisonMeventeEdit" name="raisonMeventeEdit"  placeholder="Description des observations"> </textarea>
									
									<label for="form-field-8">Pilotes</label>
										<select type="text" class="form-control" id="pilotesEdit" name="pilotesEdit">
										'.$listePilotes.'
										</select>
									
									<label for="form-field-8">Delai</label>
									
									<input type="date" class="form-control delaiEdit" id="delaiEdit" name="delaiEdit" value="" placeholder="Entrer le delai de traitement" />
									
									<label for="form-field-8">Quantite Realises</label>
									
									<input type="Text" class="form-control qtiteRealisesEdit" id="qtiteRealisesEdit" name="qtiteRealisesEdit" value="" placeholder="Entrer la quantite realises" />
									
									<label for="form-field-8">Actions Corrections</label>

									<textarea class="form-control" id="actionsCorrectionsEdit" name="actionsCorrectionsEdit"  placeholder="Description des observations"></textarea>
									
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
					
						$( "#form-miseJourProspectionMeventesEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProspectionMeventes").val();
							var url = $(this).attr("action");
							var qtiteVenduesEdit = $("#qtiteVenduesEdit").val();
							var raisonMeventeEdit = $("#raisonMeventeEdit").val();
							var pilotesEdit = $("#pilotesEdit").val();
							var delaiEdit = $("#delaiEdit").val();
							var qtiteRealisesEdit = $("#qtiteRealisesEdit").val();
							var actionsCorrectionsEdit = $("#actionsCorrectionsEdit").val();
								
								if (id != " " && url != " " && qtiteVenduesEdit != " " && raisonMeventeEdit != " " && pilotesEdit != " " && delaiEdit != " " && qtiteRealisesEdit != " " && actionsCorrectionsEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&qtiteVenduesEdit="+qtiteVenduesEdit+"&raisonMeventeEdit="+raisonMeventeEdit+"&pilotesEdit="+pilotesEdit+"&delaiEdit="+delaiEdit+"&qtiteRealisesEdit="+qtiteRealisesEdit+"&actionsCorrectionsEdit="+actionsCorrectionsEdit,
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
					}
						
						
					}else{
			
						$message = "Erreur lors de l'enregistrement ";
						$result = array("statuts" => 2,"mes" => $message);
					}
					
				
					
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
			
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourProspectionMeventesEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['qtiteVenduesEdit']) && isset($_POST['raisonMeventeEdit']) && isset($_POST['pilotesEdit']) && isset($_POST['delaiEdit']) && isset($_POST['qtiteRealisesEdit']) && isset($_POST['actionsCorrectionsEdit'])){
            
			$id = $_POST['id'];
            $qtiteVenduesEdit = $_POST['qtiteVenduesEdit'];
            $raisonMeventeEdit = $_POST['raisonMeventeEdit'];
            $pilotesEdit = $_POST['pilotesEdit'];
            $delaiEdit = $_POST['delaiEdit'];
            $qtiteRealisesEdit = $_POST['qtiteRealisesEdit'];
            $actionsCorrectionsEdit = $_POST['actionsCorrectionsEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['qtiteVenduesEdit']) && !empty($_POST['raisonMeventeEdit']) && !empty($_POST['pilotesEdit']) && !empty($_POST['delaiEdit']) && !empty($_POST['qtiteRealisesEdit']) && !empty($_POST['actionsCorrectionsEdit'])){
				
				$stmt = ProspectionMeventes::searchById($id);
				$propositionMevente = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
						
					$propositionMevente = array("idProspectionMeventes"=>$result['idProspectionMeventes'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"stock"=>$result['stock'],
								"famille"=>$result['famille'], 
								"statut"=>$result['statut'],
								"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				
				if(!empty($propositionMevente)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						
						$stmt2 = ReponsesProspection::searchIdProspection($propositionMevente['idProspectionMeventes'],$user['idUser']);
						$reponsesProspection = array();
						
						while ($result2 = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)){
							
							$reponsesProspection = array("idReponsesProspection"=>$result2['idReponsesProspection'],
										"qtiteVendues"=>$result2['valeursVendues'],
										"RaisonMevente"=>$result2['RaisonMevente'],
										"ActionsCorrections"=>$result2['ActionsCorrections'],
										"pilotes"=>$result2['pilotes'],
										"delai"=>$result2['delai'],
										"valeursRealises"=>$result2['valeursRealises'],
										"idProspectionMeventes"=>$result2['idProspectionMeventes'],
										"idUser"=>$result2['idUser'],
										);
						}
						
						$addPropositionMevente = false;
						
							if(!empty($reponsesProspection)){
								
							$addPropositionMevente = ReponsesProspection::save($qtiteVenduesEdit,$raisonMeventeEdit,$pilotesEdit,$delaiEdit,$qtiteRealisesEdit,$actionsCorrectionsEdit,$propositionMevente['idProspectionMeventes'],$user['idUser'],$reponsesProspection['idReponsesProspection']);		
							
							}else{
								
								$addPropositionMevente = ReponsesProspection::save($qtiteVenduesEdit,$raisonMeventeEdit,$pilotesEdit,$delaiEdit,$qtiteRealisesEdit,$actionsCorrectionsEdit,$id,$user['idUser']);
							}
						
							if ($addPropositionMevente === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement 11";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
			
						$message = "Erreur lors de l'enregistrement 22";
						$result = array("statuts" => 2,"mes" => $message);
					}
					
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires 1111 ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function detailsPropositionMeventes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = ProspectionMeventes::searchById($id);
				$propositionMevente = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
						
					$propositionMevente = array("idProspectionMeventes"=>$result['idProspectionMeventes'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"stock"=>$result['stock'],
								"famille"=>$result['famille'], 
								"statut"=>$result['statut'],
								"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
            if(!empty($propositionMevente)){
				
				if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
					$stmt2 = ReponsesProspection::responsesProspection($propositionMevente['idProspectionMeventes']);
						$reponsesProspections = array();
						
						while ($result2 = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)){
							
							$stmt = User::searchById($result2['idUser']);
							$user1 = array();
							while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								$user1 = array("idUser"=>$result1['idUser'],
									"login"=>$result1['login'],
									"agence"=>$result1['agence'],
								);
							}
							
							$pers = array("idReponsesProspection"=>$result2['idReponsesProspection'],
										"qtiteVendues"=>$result2['valeursVendues'],
										"RaisonMevente"=>$result2['RaisonMevente'],
										"ActionsCorrections"=>$result2['ActionsCorrections'],
										"pilotes"=>$result2['pilotes'],
										"delai"=>$result2['delai'],
										"valeursRealises"=>$result2['valeursRealises'],
										"idProspectionMeventes"=>$result2['idProspectionMeventes'],
										"login"=>$user1['login'],
										);
										
								$reponsesProspections[] = $pers;		
						}
						
						$contentReponses = ' ';
						
						for($i = 0; $i < sizeof($reponsesProspections);$i++){
							
							$stmtPilote = Pilotes::searchById($reponsesProspections[$i]['pilotes']);
							$pilote = array();
							while ($result1 = sqlsrv_fetch_array($stmtPilote, SQLSRV_FETCH_ASSOC)){
								$pilote = array("idPilotes"=>$result1['idPilotes'],
									"designation"=>$result1['designation'],
								);
							}
							
							$contentReponses .= ' 
									
									<div class="row">
										<div class="col-xs-11 label label-lg label-info arrowed-in arrowed-right">
											<b>'.$reponsesProspections[$i]['login'].'</b>
										</div>
									</div>
									<div class="profile-info-row">
										<div class="profile-info-name"> Raison Mevente </div>

										<div class="profile-info-value">
											<span class="editable" id="city">' . $reponsesProspections[$i]['RaisonMevente'].  '</span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Quantite vendu </div>

										<div class="profile-info-value">
											<span class="editable" id="city">' . $reponsesProspections[$i]['qtiteVendues'] .  '</span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Actions Corrections </div>

										<div class="profile-info-value">
											<span class="editable" id="city">' . $reponsesProspections[$i]['ActionsCorrections'] .  '</span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Pilotes </div>

										<div class="profile-info-value">
											<span class="editable" id="city">' . $pilote['designation'] .  '</span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Valeurs Realises </div>

										<div class="profile-info-value">
											<span class="editable" id="city">' . $reponsesProspections[$i]['valeursRealises'] .  '</span>
										</div>
									</div>
									
									<div class="profile-info-row">
										<div class="profile-info-name"> Delai </div>

										<div class="profile-info-value">
											<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($reponsesProspections[$i]['delai'])) .  '</span>
										</div>
									</div>
									
									
								';
							
						}
						
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($propositionMevente['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $propositionMevente['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Designation</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $propositionMevente['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $propositionMevente['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Stock </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $propositionMevente['stock'] .  '</span>
							</div>
						</div>
						
						'.$contentReponses;
                $result = array("statuts" => 0, "content" => $content);	
						
						
				}else{
		
					$message = "Erreur lors de l'enregistrement ";
					$result = array("statuts" => 2,"mes" => $message);
				}
				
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
	
		public function statutProspectionMeventes(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = ProspectionMeventes::searchById($id);
				$propositionMevente = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
						
					$propositionMevente = array("idProspectionMeventes"=>$result['idProspectionMeventes'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"dateEntree"=>$result['dateEntree'],
								"stock"=>$result['stock'],
								"famille"=>$result['famille'], 
								"statut"=>$result['statut'],
								"login"=>$user['login'],
								);
				}
				
				if(!empty($propositionMevente)){
						$addRupture = ProspectionMeventes::miseJourStatut($statut,$id);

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
	
	
}

?>