<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\ClientsNew2080;
use Core\Database\Logs;
use Core\Database\Articles;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;
use Core\Database\StatsVentes;

class ClientsNew2080Controller extends AppController{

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
				
			$stmtClientsNew2080 = ClientsNew2080::all();
			$clientsNew2080 = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtClientsNew2080, SQLSRV_FETCH_ASSOC)) {
				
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
					
					$stmtAgence1 = Agence::searchById($result['idAgence']);
					$agence1 = array();
					while ($result3= sqlsrv_fetch_array($stmtAgence1, SQLSRV_FETCH_ASSOC)) {
						$agence1 = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
			
				
			$privileges = 'Agence,Ld Alimentaire,Commerciaux,ChefLigne,Superviseur,Controleur';
			
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
					if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
						$pers =  array("idClientsNew2080"=>$result['idClientsNew2080'],
							"dateEntree"=>$result['dateEntree'],
							"nomClient"=>$result['nomClient'],
							"nomVendeur"=>$result['nomVendeur'],
							"telephoneClient"=>$result['telephoneClient'],
							"localisation"=>$result['localisation'],
							"type"=>$result['type'],
							"familleProduits"=>$result['familleProduits'],
							"potentielMensuel"=>$result['potentielMensuel'],
							"observationAg"=>$result['observationAg'],
							"statut"=>$result['statut'],
							"ristourne"=>$result['ristourne'],
							"contrat"=>$result['contrat'],
							"agence"=>$agence1['designation'],
							"login"=>$user1['login'],
						);
						
						$clientsNew2080[] = $pers;
					
					}
					
				}
			
			 }else{
				
				if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
					$pers =  array("idClientsNew2080"=>$result['idClientsNew2080'],
							"dateEntree"=>$result['dateEntree'],
							"nomClient"=>$result['nomClient'],
							"nomVendeur"=>$result['nomVendeur'],
							"telephoneClient"=>$result['telephoneClient'],
							"localisation"=>$result['localisation'],
							"type"=>$result['type'],
							"familleProduits"=>$result['familleProduits'],
							"potentielMensuel"=>$result['potentielMensuel'],
							"observationAg"=>$result['observationAg'],
							"statut"=>$result['statut'],
							"ristourne"=>$result['ristourne'],
							"contrat"=>$result['contrat'],
							"agence"=>$agence1['designation'],
							"login"=>$user1['login'],
						);
					
					$clientsNew2080[] = $pers;
				 
					}
			 }
			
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
			
			// la liste des familles d'articles
			    $stmtArticles2 = Articles::searchFamille();
				$familles = array();
				$pers2 = array();
				
				while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
					$pers2 =  array(
									"TYPE"=>$result5['FAMILLE'],
									"FAMILLE"=>$result5['FAMILLE']);
									
					$familles[] = $pers2 ;				
				}
				
				// la liste des agences 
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
			
        $this->render('clientsNew2080.index',compact('clientsNew2080','representants','familles','familles','agences'));	
		
    }
	
	public function archives(){
		
		$stmtNewClient = ClientsNew2080::all();
        $clientsNew2080Archives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtNewClient, SQLSRV_FETCH_ASSOC)) {
			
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
			
				if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule    ', $result['statut']) == 0 ){
				
					$pers =  array("idClientsNew2080"=>$result['idClientsNew2080'],
							"dateEntree"=>$result['dateEntree'],
							"nomClient"=>$result['nomClient'],
							"nomVendeur"=>$result['nomVendeur'],
							"telephoneClient"=>$result['telephoneClient'],
							"localisation"=>$result['localisation'],
							"type"=>$result['type'],
							"familleProduits"=>$result['familleProduits'],
							"potentielMensuel"=>$result['potentielMensuel'],
							"observationAg"=>$result['observationAg'],
							"agence"=>$agence['designation'],
						);
					
					$clientsNew2080Archives[] = $pers;
				
				}
				
			}
		
		$this->render('clientsNew2080.archives',compact('clientsNew2080Archives'));
		
	}
	
	public function ajouterCltNew2080(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				
				
			/*  'nomClientCltNew2080='+nomClientCltNew2080+'&vendeurCltNew2080='+vendeurCltNew2080+'&typeCltNew2080='+typeCltNew2080+
			  '&telephoneCltNew2080='+telephoneCltNew2080+'&potentielMensuelCltNew2080='+potentielMensuelCltNew2080+'&localisationCltNew2080='+localisationCltNew2080+
			  '&familleArtCltsNew2080='+familleArtCltsNew2080+'&observationCltNew2080='+observationCltNew2080, */
			
			if(isset($_POST['nomClientCltNew2080']) && isset($_POST['vendeurCltNew2080']) && isset($_POST['agenceCltNew2080']) && isset($_POST['typeCltNew2080']) 
			&& isset($_POST['telephoneCltNew2080']) && isset($_POST['potentielMensuelCltNew2080']) && isset($_POST['localisationCltNew2080']) 
			&& isset($_POST['familleArtCltsNew2080']) && isset($_POST['observationCltNew2080']) && isset($_POST['contratCltNew2080']) && isset($_POST['ristourneCltNew2080'])){
			
				$nomClientCltNew2080 = $_POST['nomClientCltNew2080'];
				$vendeurCltNew2080 = $_POST['vendeurCltNew2080'];
				$typeCltNew2080 = $_POST['typeCltNew2080'];
				$telephoneCltNew2080 = $_POST['telephoneCltNew2080'];
				$potentielMensuelCltNew2080 = $_POST['potentielMensuelCltNew2080'];
				$localisationCltNew2080 = $_POST['localisationCltNew2080'];
				$familleArtCltsNew2080 = $_POST['familleArtCltsNew2080'];
				$observationCltNew2080 = $_POST['observationCltNew2080'];
				$codeX3CltNew2080 = $_POST['codeX3CltNew2080'];
				$ristourneCltNew2080 = $_POST['ristourneCltNew2080'];
				$contratCltNew2080 = $_POST['contratCltNew2080'];
				$agenceCltNew2080 = $_POST['agenceCltNew2080'];
				
				$codeClient=NULL;
				
				if(!empty($codeX3CltNew2080) && $codeX3CltNew2080 !== " " ){
					
					$codeClient = $codeX3CltNew2080;
					
				}
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				//$NbreValeur = strlen($valeurAchats);
				
				// enregistre les ruptures des articles 
				if(!empty($nomClientCltNew2080) && !empty($vendeurCltNew2080) && !empty($typeCltNew2080) && !empty($ristourneCltNew2080) 
					&& !empty($telephoneCltNew2080) && !empty($potentielMensuelCltNew2080) && !empty($localisationCltNew2080) 
					&& !empty($familleArtCltsNew2080) && !empty($contratCltNew2080) && !empty($observationCltNew2080) && !empty($agenceCltNew2080)){
					
					$telephoneTrans = explode('-',$telephoneCltNew2080);
					$telephonebien = $telephoneTrans[0].$telephoneTrans[1].$telephoneTrans[2];
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
										// save($dateEntree,$nomClient,$nomVendeur,$telephoneClient,$localisation,$type,$familleProduits,$potentielMensuel,$statut,$observationAg,$idUser,$id = null)
							$addCltNew2080 = ClientsNew2080::save($today,$codeClient,$nomClientCltNew2080,$vendeurCltNew2080,$telephonebien,$localisationCltNew2080,$typeCltNew2080,$familleArtCltsNew2080,$potentielMensuelCltNew2080,'En cours',$ristourneCltNew2080,$contratCltNew2080,$observationCltNew2080,$user['idUser'],$agenceCltNew2080);
							
							if ($addCltNew2080 === true) {
								$message = "Le nouveau client 20/80 a bien été enregistré";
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
				$message = 'Une erreur est survenue, réessayer 11111';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	
	public function updateCltNew2080(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];
			 $id = $_POST['id'];

             $stmt = ClientsNew2080::searchById($id);
				$cltNew2080 = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
									"login"=>$result1['login'],
									"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($result['idAgence']);
				$agence1 = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence1 = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
					$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
							"dateEntree"=>$result['dateEntree'],
							"nomClient"=>$result['nomClient'],
							"nomVendeur"=>$result['nomVendeur'],
							"telephoneClient"=>$result['telephoneClient'],
							"localisation"=>$result['localisation'],
							"type"=>$result['type'],
							"familleProduits"=>$result['familleProduits'],
							"potentielMensuel"=>$result['potentielMensuel'],
							"observationAg"=>$result['observationAg'],
							"observationCcial"=>$result['observationCcial'],
							"ristourne"=>$result['ristourne'],
							"contrat"=>$result['contrat'],
							"codeClientX3"=>$result['codeClientX3'],
							"idAgence"=>$result['idAgence'],
							"agence"=>$agence1['designation'],
							
						);
				}
				
				
				
            if(!empty($cltNew2080)){
				
				$listeVendeur = " ";
				
				$stmtReprVentes = StatsVentes::allRepresentants();
				$representants = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtReprVentes, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"VENDEUR"=>$result['VENDEUR'],
						);
					
					$representants[] = $pers;		
					
				}
					
				if (!empty($representants)) {
						foreach ($representants as $representant) {
							if (strcmp($cltNew2080['nomVendeur'], $representant['VENDEUR']) == 0) {
								$listeVendeur .= ' <option value="' . $representant['VENDEUR'] . '" selected> ' . $representant['VENDEUR'] . ' </option>';
							} else {
								$listeVendeur .= ' <option value="' . $representant['VENDEUR'] . '"> ' . $representant['VENDEUR'] . ' </option>';
							}
						}
					}
					
				// Liste des Agences
				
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
				
				$listeAgence = " ";
				
				if (!empty($agences)) {
						foreach ($agences as $agence) {
							if ($cltNew2080['idAgence'] == $agence['id']) {
								$listeAgence .= ' <option value="' . $agence['id'] . '" selected> ' . $agence['id'] . ' </option>';
							} else {
								$listeAgence .= ' <option value="' . $agence['id'] . '"> ' . $agence['id'] . ' </option>';
							}
						}
					}
				
				
				$listeType = " ";

                if (strcmp($cltNew2080['type'], ' B2R      ') == 0) {
                    $listeType .= " <option value='B2R' selected>  B2R </option>";
                } else {
                    $listeType .= " <option value='B2R'> B2R </option>";
                }
                if (strcmp($cltNew2080['type'], ' B2T      ') == 0) {
                    $listeType .= " <option value='B2T' selected> B2T </option>";
                } else {
                    $listeType .= " <option value='B2T'> B2T </option>";
                } 
				if (strcmp($cltNew2080['type'], ' B2C      ') == 0) {
                    $listeType .= " <option value='B2C' selected> B2C </option>";
                } else {
                    $listeType .= " <option value='B2C'> B2C </option>";
                }
				if (strcmp($cltNew2080['type'], ' B2B      ') == 0) {
                    $listeType .= " <option value='B2B' selected> B2B </option>";
                } else {
                    $listeType .= " <option value='B2B'> B2B </option>";
                }
				
				$listeRistourne = " ";

                if (strcmp($cltNew2080['ristourne'], 'Non  ') == 0) {
                    $listeRistourne .= " <option value='Non' selected>  Non </option>";
                } else {
                    $listeRistourne .= " <option value='Non'> Non </option>";
                }
                if (strcmp($cltNew2080['ristourne'], 'Oui  ') == 0) {
                    $listeRistourne .= " <option value='Oui' selected> Oui </option>";
                } else {
                    $listeRistourne .= " <option value='Oui'> Oui </option>";
                }
				
				$listeContrat = " ";

                if (strcmp($cltNew2080['contrat'], 'Non  ') == 0) {
                    $listeContrat .= " <option value='Non' selected>  Non </option>";
                } else {
                    $listeContrat .= " <option value='Non'> Non </option>";
                }
                if (strcmp($cltNew2080['contrat'], 'Oui  ') == 0) {
                    $listeContrat .= " <option value='Oui' selected> Oui </option>";
                } else {
                    $listeContrat .= " <option value='Oui'> Oui </option>";
                }
				
                $content = '
					
					<form action="'.App::url('ajax.ClientsNew2080.updateCltNew2080Edit') .'" id="form-updateCltNew2080Edit">
						<input type="hidden" id="idcltNew2080Edit" value="'.$cltNew2080['idClientsNew2080'].'" />
						
							<div class="row">
							
								<div class="col-sm-12">
									<label for="form-field-8">Nom Client</label>
									
									<input type="Text" class="form-control" id="nomClientCltNew2080Edit" value="'.$cltNew2080['nomClient'].'" name="nomClientCltNew2080" placeholder="Entrer le nom du Client" />
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Code X3 Client</label>
									
									<input type="Text" class="form-control" id="codeX3CltNew2080Edit" value="'.$cltNew2080['codeClientX3'].'" name="codeX3CltNew2080Edit" placeholder="Entrer le nom du Client" />
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Vendeur</label>
									
									<select class="representCltNew2080Edit form-control add-tooltip" id="vendeurCltNew2080Edit" name="vendeurCltNew2080"  style="width: 100%;" required>
										<option value="">Selectionner le vendeur</option>
										'.$listeVendeur.'
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Type Client</label>
									
									<select type="text" class="form-control" id="typeCltNew2080Edit" name="typeCltNew2080">
										<option selected="selected" value="">Choisir la categorie du client</option>
										'.$listeType.'
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Numero Telephone</label>
									<input type="text" class="form-control input-mask-phone" id="telephoneCltNew2080Edit" value="'.$cltNew2080['telephoneClient'].'" name="telephoneCltNew2080" placeholder="Telephone du client" required />
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Potentiel Mensuel</label>
									<input type="number_format" class="form-control" id="potentielMensuelCltNew2080Edit" value="'.$cltNew2080['potentielMensuel'].'" name="potentielMensuelCltNew2080" placeholder="Entrer Potentiel Mensuel du client" />
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Localisation du client</label>
									<input type="number_format" class="form-control" id="localisationCltNew2080Edit" value="'.$cltNew2080['localisation'].'" name="localisationCltNew2080" placeholder="Entrer la localisation du client" />
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Ristourne</label>
									
									<select type="text" class="form-control" id="ristourneCltNew2080Edit" name="ristourneCltNew2080Edit">
										<option selected="selected" value="">Choisir une option</option>
										'.$listeRistourne.'
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Contrat</label>
									
									<select type="text" class="form-control" id="contratCltNew2080Edit" name="contratCltNew2080Edit">
										<option selected="selected" value="">Choisir une option</option>
										'.$listeRistourne.'
									</select>
								</div>
								
								<div class="col-sm-12">
									<label for="form-field-8">Agence</label>
									
									<select type="text" class="form-control" id="agenceCltNew2080Edit" name="agenceCltNew2080Edit">
										<option selected="selected" value="">Choisir une option</option>
										'.$listeVendeur.'
									</select>
								</div>
								
							</div>
							<div class="row">
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationCltNew2080Edit" name="observationCltNew2080" placeholder="Plus d\'explication ">'.$cltNew2080['observationAg'].'</textarea>
									
								</div>

							
							</div>
						
						<div class="connectRegisterCltNew2080 row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
						<div class="hidden loaderRegisterCltNew2080">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
					</form>
				</div>
					
					<script type="text/javascript">
					
						$( "#form-updateCltNew2080Edit" ).on("submit", function(e) {
							e.preventDefault();
							
							var idcltNew2080Edit = $("#idcltNew2080Edit").val();
							var nomClientCltNew2080Edit = $("#nomClientCltNew2080Edit").val();
							var vendeurCltNew2080Edit = $("#vendeurCltNew2080Edit").val();
							var typeCltNew2080Edit = $("#typeCltNew2080Edit").val();
							var telephoneCltNew2080Edit = $("#telephoneCltNew2080Edit").val();
							var potentielMensuelCltNew2080Edit = $("#potentielMensuelCltNew2080Edit").val();
							var localisationCltNew2080Edit = $("#localisationCltNew2080Edit").val();
							var codeX3CltNew2080Edit = $("#codeX3CltNew2080Edit").val();
							var observationCltNew2080Edit = $("#observationCltNew2080Edit").val();
							var ristourneCltNew2080Edit = $("#ristourneCltNew2080Edit").val();
							var contratCltNew2080Edit = $("#contratCltNew2080Edit").val();
							var agenceCltNew2080Edit = $("#agenceCltNew2080Edit").val();
						
							var url = $(this).attr("action");
						
							if (url != "" && agenceCltNew2080Edit != "" && idcltNew2080Edit != "" && nomClientCltNew2080Edit != "" && vendeurCltNew2080Edit != "" && ristourneCltNew2080Edit != "" && typeCltNew2080Edit != "" 
								&& telephoneCltNew2080Edit != "" && potentielMensuelCltNew2080Edit != "" && localisationCltNew2080Edit != "" && contratCltNew2080Edit != "" && observationCltNew2080Edit != "" ) {
								
								$.ajax({
									type: "post",
									url:  url,
									data: "idcltNew2080Edit="+idcltNew2080Edit+"&nomClientCltNew2080Edit="+nomClientCltNew2080Edit+"&vendeurCltNew2080Edit="+vendeurCltNew2080Edit+
									"&typeCltNew2080Edit="+typeCltNew2080Edit+"&telephoneCltNew2080Edit="+telephoneCltNew2080Edit+"&potentielMensuelCltNew2080Edit="+potentielMensuelCltNew2080Edit+
									"&localisationCltNew2080Edit="+localisationCltNew2080Edit+"&codeX3CltNew2080Edit="+codeX3CltNew2080Edit+"&observationCltNew2080Edit="+observationCltNew2080Edit+
									"&contratCltNew2080Edit="+contratCltNew2080Edit+"&agenceCltNew2080Edit="+agenceCltNew2080Edit+"&ristourneCltNew2080Edit="+ristourneCltNew2080Edit,
									datatype: "json",
									
									beforeSend: function () {
											$(".loaderRegisterCltNew2080").removeClass("hidden");
											$(".connectRegisterCltNew2080").addClass("hidden");
											
										},
										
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
									
									complete: function () {
											$(".connectRegisterCltNew2080").removeClass("hidden");
											$(".loaderRegisterCltNew2080").addClass("hidden");
											
										},
										
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							
							}else{
								alert("Veuillez rensiegner tous les champs obligatoires 111");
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
	
	public function updateCltNew2080Edit(){
		
        header('content-type: application/json');
        $result = [];
				
			$auth = App::getDBAuth();
			$session = Session::getInstance();
			
			/* idcltNew2080Edit = $("#idcltNew2080Edit").val();
			var nomClientCltNew2080Edit = $("#nomClientCltNew2080Edit").val();
			var vendeurCltNew2080Edit = $("#vendeurCltNew2080Edit").val();
			var typeCltNew2080Edit = $("#typeCltNew2080Edit").val();
			var telephoneCltNew2080Edit = $("#telephoneCltNew2080Edit").val();
			var potentielMensuelCltNew2080Edit = $("#potentielMensuelCltNew2080Edit").val();
			var localisationCltNew2080Edit = $("#localisationCltNew2080Edit").val();
			var observationCltNew2080Edit = $("#observationCltNew2080Edit").val(); */
			
			if(isset($_POST['idcltNew2080Edit']) && isset($_POST['nomClientCltNew2080Edit']) && isset($_POST['agenceCltNew2080Edit']) && isset($_POST['vendeurCltNew2080Edit']) 
			&& isset($_POST['typeCltNew2080Edit']) && isset($_POST['telephoneCltNew2080Edit']) && isset($_POST['potentielMensuelCltNew2080Edit']) 
			&& isset($_POST['localisationCltNew2080Edit']) && isset($_POST['observationCltNew2080Edit']) && isset($_POST['contratCltNew2080Edit']) && isset($_POST['ristourneCltNew2080Edit'])){
			
				$idcltNew2080Edit = $_POST['idcltNew2080Edit'];
				$nomClientCltNew2080Edit = $_POST['nomClientCltNew2080Edit'];
				$vendeurCltNew2080Edit = $_POST['vendeurCltNew2080Edit'];
				$typeCltNew2080Edit = $_POST['typeCltNew2080Edit'];
				$telephoneCltNew2080Edit = $_POST['telephoneCltNew2080Edit'];
				$potentielMensuelCltNew2080Edit = $_POST['potentielMensuelCltNew2080Edit'];
				$localisationCltNew2080Edit = $_POST['localisationCltNew2080Edit'];
				$observationCltNew2080Edit = $_POST['observationCltNew2080Edit'];
				$codeX3CltNew2080Edit = $_POST['codeX3CltNew2080Edit'];
				$ristourneCltNew2080Edit = $_POST['ristourneCltNew2080Edit'];
				$contratCltNew2080Edit = $_POST['contratCltNew2080Edit'];
				$agenceCltNew2080Edit = $_POST['agenceCltNew2080Edit'];
				
				$codeClient = NULL;
				
				if(!empty($codeX3CltNew2080Edit) && $codeX3CltNew2080Edit !== " "){
					
					$codeClient = $codeX3CltNew2080Edit;
					
				}
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				//$NbreValeur = strlen($valeurAchats);
				
				// enregistre les ruptures des articles 
				if(!empty($idcltNew2080Edit) && !empty($nomClientCltNew2080Edit) && !empty($vendeurCltNew2080Edit) 
					&& !empty($typeCltNew2080Edit) && !empty($telephoneCltNew2080Edit) && !empty($potentielMensuelCltNew2080Edit) 
				    && !empty($localisationCltNew2080Edit) && !empty($observationCltNew2080Edit) && !empty($agenceCltNew2080Edit) && !empty($ristourneCltNew2080Edit) 
					&& !empty($contratCltNew2080Edit)){
						
						$stmt = ClientsNew2080::searchById($idcltNew2080Edit);
							$cltNew2080 = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$stmt = User::searchById($result['idUser']);
							$user = array();
							while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								$user = array("idUser"=>$result1['idUser'],
												"login"=>$result1['login'],
												"agence"=>$result1['agence'],
								);
							}
							
							$stmtAgence = Agence::searchById($user['agence']);
							$agence = array();
							while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
								$agence = array(
									"id" => $result2['idAgence'],
									"designation" => $result2['designation'],
								);
							}
							
								$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
										"dateEntree"=>$result['dateEntree'],
										"nomClient"=>$result['nomClient'],
										"nomVendeur"=>$result['nomVendeur'],
										"telephoneClient"=>$result['telephoneClient'],
										"localisation"=>$result['localisation'],
										"type"=>$result['type'],
										"familleProduits"=>$result['familleProduits'],
										"potentielMensuel"=>$result['potentielMensuel'],
										"observationAg"=>$result['observationAg'],
										"observationCcial"=>$result['observationCcial'],
										"idUser"=>$result['idUser'],
										"idAgence"=>$result['idAgence'],
										"agence"=>$agence['designation'],
										
									);
							}
							
						if(!empty($cltNew2080)){
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
												// save($dateEntree,$nomClient,$nomVendeur,$telephoneClient,$localisation,$type,$familleProduits,$potentielMensuel,$statut,$observationAg,$idUser,$id = null)
									$addCltNew2080 = ClientsNew2080::save(date('d-m-Y',date_timestamp_get($cltNew2080['dateEntree'])),$codeClient,$nomClientCltNew2080Edit,$vendeurCltNew2080Edit,$telephoneCltNew2080Edit,$localisationCltNew2080Edit,$typeCltNew2080Edit,$cltNew2080['familleProduits'],$potentielMensuelCltNew2080Edit,'En cours',$ristourneCltNew2080Edit,$contratCltNew2080Edit,$observationCltNew2080Edit,$cltNew2080['idUser'],$agenceCltNew2080Edit,$cltNew2080['idClientsNew2080']);
									
									if ($addCltNew2080 === true) {
										$message = "Le nouveau client 20/80 a bien été enregistré";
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
							
							$message = "Ce client n'existe pas";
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
	
	// pour la modification des familles d'article du client new 2080
	public function updateFamilleCltNew2080(){
		
        header('content-type: application/json');
        $result = [];
				
			$auth = App::getDBAuth();
			$session = Session::getInstance();
			
			if(isset($_POST['id']) && isset($_POST['famille'])){
			
				$famille = $_POST['famille'];
				$id = $_POST['id'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				//$NbreValeur = strlen($valeurAchats);
				
				// enregistre les ruptures des articles 
				if(!empty($id) && !empty($famille)){
						
						$stmt = ClientsNew2080::searchById($id);
							$cltNew2080 = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$stmt = User::searchById($result['idUser']);
							$user = array();
							while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								$user = array("idUser"=>$result1['idUser'],
												"login"=>$result1['login'],
												"agence"=>$result1['agence'],
								);
							}
							
							$stmtAgence = Agence::searchById($user['agence']);
							$agence = array();
							while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
								$agence = array(
									"id" => $result2['idAgence'],
									"designation" => $result2['designation'],
								);
							}
							
								$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
										"dateEntree"=>$result['dateEntree'],
										"nomClient"=>$result['nomClient'],
										"nomVendeur"=>$result['nomVendeur'],
										"telephoneClient"=>$result['telephoneClient'],
										"localisation"=>$result['localisation'],
										"type"=>$result['type'],
										"familleProduits"=>$result['familleProduits'],
										"potentielMensuel"=>$result['potentielMensuel'],
										"observationAg"=>$result['observationAg'],
										"observationCcial"=>$result['observationCcial'],
										"idUser"=>$result['idUser'],
										"agence"=>$agence['designation'],
										
									);
							}
							
						if(!empty($cltNew2080)){
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
												
									$addCltNew2080 = ClientsNew2080::miseJourFamille($famille,$cltNew2080['idClientsNew2080']);
									
									if ($addCltNew2080 === true) {
										$message = "Le nouveau client 20/80 a bien été enregistré";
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
							
							$message = "Ce client n'existe pas";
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
	
	
	public function detailsCltNew2080(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = ClientsNew2080::searchById($id);
				$cltNew2080 = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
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
				
					$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
							"dateEntree"=>$result['dateEntree'],
							"codeClientX3"=>$result['codeClientX3'],
							"nomClient"=>$result['nomClient'],
							"nomVendeur"=>$result['nomVendeur'],
							"telephoneClient"=>$result['telephoneClient'],
							"localisation"=>$result['localisation'],
							"type"=>$result['type'],
							"familleProduits"=>$result['familleProduits'],
							"potentielMensuel"=>$result['potentielMensuel'],
							"observationAg"=>$result['observationAg'],
							"observationCcial"=>$result['observationCcial'],
							"ristourne"=>$result['ristourne'],
							"contrat"=>$result['contrat'],
							"agence"=>$agence['designation'],
							
						);
				}
				
				$listeFamillesPrdts = " ";
					
					$familleDetail = explode(',',$cltNew2080['familleProduits']);
					
						for($y = 0; $y < sizeof($familleDetail);$y++){
								
								$listeFamillesPrdts .= $familleDetail[$y]." / ";
						}
				
				
            if(!empty($cltNew2080)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($cltNew2080['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nom Client </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $cltNew2080['nomClient'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code X3 Client </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $cltNew2080['codeClientX3'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Telephone </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $cltNew2080['telephoneClient'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Vendeur </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $cltNew2080['nomVendeur'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Type client </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $cltNew2080['type'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Localisation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $cltNew2080['localisation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Pontentiel Mensuel </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $cltNew2080['potentielMensuel'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Fammile D\'articles </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $listeFamillesPrdts .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Ristourne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $cltNew2080['ristourne'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Contrat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $cltNew2080['contrat'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observations Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $cltNew2080['observationAg'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observations CCIAL </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $cltNew2080['observationCcial'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $cltNew2080['agence'] .  '</span>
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
	
	public function miseJourNewCcialClient2080(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

				$stmt = ClientsNew2080::searchById($id);
				$cltNew2080 = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
										"login"=>$result1['login'],
										"agence"=>$result1['agence'],
						);
					}
					
					$stmtAgence = Agence::searchById($user['agence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
						$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
								"dateEntree"=>$result['dateEntree'],
								"nomClient"=>$result['nomClient'],
								"nomVendeur"=>$result['nomVendeur'],
								"telephoneClient"=>$result['telephoneClient'],
								"localisation"=>$result['localisation'],
								"type"=>$result['type'],
								"familleProduits"=>$result['familleProduits'],
								"potentielMensuel"=>$result['potentielMensuel'],
								"observationAg"=>$result['observationAg'],
								"observationCcial"=>$result['observationCcial'],
								"agence"=>$agence['designation'],
								
							);
				}
				
				
            if(!empty($cltNew2080)){
				
                $content = '
					
					<form action="'.App::url('ajax.clientsNew2080.miseJourNewCcialClient2080Edit').'" method="POST" id="form-miseJourNewCcialClient2080Edit">
						<input type="hidden" class="idCltNew2080" id="idCltNew2080" name="idCltNew2080" value="'.$cltNew2080['idClientsNew2080'].'">
							
						<div class="row">
							<div class="col-sm-12">
							
								<label for="form-field-8">Observation CCIAL</label>

								<textarea class="form-control obsCcialCltNew2080" id="obsCcialCltNew2080" name="obsCcialCltNew2080"  placeholder="Commentaires Ccial">'.$cltNew2080['observationCcial'].'</textarea>
							</div>
						</div>
					
						<div class="space-24"></div>

						<div class="clearfix connectRegisterEdit">
								<button type="submit" class="width-50 pull-right btn btn-sm btn-success">
								<i class="ace-icon fa fa-arrow-right icon-on-right"></i>
								Mise a jour
							</button>
						</div>
						
						<div class="clearfix hidden loaderRegisterEdit">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
					</form>
					
					<script type="text/javascript">

							$( "#form-miseJourNewCcialClient2080Edit" ).on("submit", function(e) {
								e.preventDefault();

								var id = $("#idCltNew2080").val();
								var obsCcialCltNew2080 = $("#obsCcialCltNew2080").val();
								var url = $(this).attr("action");

									if (url != "" && id != "" && obsCcialCltNew2080 !="" ) {
										$.ajax({
											type: "post",
											url: url,
											data: "id="+id+"&obsCcialCltNew2080="+obsCcialCltNew2080,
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
										alert("Veuillez rensiegner tous les champs obligatoires javascript");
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
	
	public function miseJourNewCcialClient2080Edit(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsCcialCltNew2080'])){
				
				$id = $_POST['id'];
				$obsCcialCltNew2080 = $_POST['obsCcialCltNew2080'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsCcialCltNew2080'])){
					
					$stmt = ClientsNew2080::searchById($id);
				$cltNew2080 = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
										"login"=>$result1['login'],
										"agence"=>$result1['agence'],
						);
					}
					
					$stmtAgence = Agence::searchById($user['agence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
						$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
								"dateEntree"=>$result['dateEntree'],
								"nomClient"=>$result['nomClient'],
								"nomVendeur"=>$result['nomVendeur'],
								"telephoneClient"=>$result['telephoneClient'],
								"localisation"=>$result['localisation'],
								"type"=>$result['type'],
								"familleProduits"=>$result['familleProduits'],
								"potentielMensuel"=>$result['potentielMensuel'],
								"observationAg"=>$result['observationAg'],
								"observationCcial"=>$result['observationCcial'],
								"agence"=>$agence['designation'],
								
							);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($cltNew2080)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addCltNew2080 = ClientsNew2080::miseJourCcial($obsCcialCltNew2080,$id);
							// $addLogs = Logs::save($today,$user['idUser'],$id,'NewClient','Modification',$obsNewClient);
							
								if ($addCltNew2080 === true) {
									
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
		
	public function miseJourNewCcialClientEdit(){
			
			header('content-type: application/json');
			$result = [];
				
				if(isset($_POST['id']) && isset($_POST['obsNewClientCcial'])){
				
				$id = $_POST['id'];
				$obsNewClientCcial = $_POST['obsNewClientCcial'];
				
				if(!empty($_POST['id']) && !empty($_POST['obsNewClientCcial'])){
					
					$stmt = NewClient::searchById($id);
				$newClient = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
									"login"=>$result1['login'],
									"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($user['agence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
					$newClient =  array("idNewClient"=>$result['idNewClient'],
						"nomClient"=>$result['nomClient'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"statut"=>$result['statut'],
						"pieceIdentity"=>$result['pieceIdentity'],
						"motivation"=>$result['motivation'],
						"observationCG"=>$result['observationCG'],
						"agence"=>$agence['designation'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
					
					if(!empty($newClient)){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addNewClient = NewClient::miseJourCcial($obsNewClientCcial,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'NewClient','Modification',$obsNewClientCcial);
							
								if ($addNewClient === true) {
									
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
	
	public function statutCltNew2080(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
				$id = $_POST['id'];
				$statut = $_POST['statut'];
				
				if(!empty($_POST['id']) && !empty($_POST['statut'])){
					
					$stmt = ClientsNew2080::searchById($id);
					$cltNew2080 = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
											"login"=>$result1['login'],
											"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
						
							$cltNew2080 =   array("idClientsNew2080"=>$result['idClientsNew2080'],
									"dateEntree"=>$result['dateEntree'],
									"nomClient"=>$result['nomClient'],
									"nomVendeur"=>$result['nomVendeur'],
									"telephoneClient"=>$result['telephoneClient'],
									"localisation"=>$result['localisation'],
									"type"=>$result['type'],
									"familleProduits"=>$result['familleProduits'],
									"potentielMensuel"=>$result['potentielMensuel'],
									"observationAg"=>$result['observationAg'],
									"observationCcial"=>$result['observationCcial'],
									"agence"=>$agence['designation'],
									
								);
					}
				
				if(!empty($cltNew2080)){
					
						$addCltNew2080 = ClientsNew2080::miseJourStatut($statut,$id);

							if ($addCltNew2080 === true) {
								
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