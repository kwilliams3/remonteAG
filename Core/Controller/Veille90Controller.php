<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\Logs;
use Core\Database\Concurrent;
use Core\Database\Clients;
use Core\Database\Representants;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille90;
use Core\Database\Invendu90Jrs;
use Core\Database\RequeteVentes;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class Veille90Controller extends AppController{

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
					"nomMag" => $result3['nomMag'],
				);
			}
			
        $stmtVeille = Veille90::all();
        $veilles = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtVeille, SQLSRV_FETCH_ASSOC)) {
			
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
						"nomMag" => $result2['nomMag'],
					);
				}
				
					$privileges = 'Agence';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
					if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
							$pers =  array("idVeille90"=>$result['idVeille90'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"prixSRPC"=>$result['prixSRPC'],
								"nomConcurrent"=>$result['nomConcurrent'],
								"Concurrent"=>$result['idConcurrent'],
								"prixConcurrent"=>$result['prixConcurrent'],
								"categorie"=>$result['categorie'],
								"famille"=>$result['famille'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$veilles[] = $pers;
					
						}
					}
				
			}else{ 
				
				if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){ 
				
						$pers =  array("idVeille90"=>$result['idVeille90'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"prixSRPC"=>$result['prixSRPC'],
						"nomConcurrent"=>$result['nomConcurrent'],
						"Concurrent"=>$result['idConcurrent'],
						"prixConcurrent"=>$result['prixConcurrent'],
						"categorie"=>$result['categorie'],
						"dateEntree"=>$result['dateEntree'],
						"observation"=>$result['observation'],
						"famille"=>$result['famille'],
						"statut"=>$result['statut'],
						"login"=>$agence['designation'],
					);
					
					$veilles[] = $pers;
			
				}
			}
				
            
        }
		
		$stmtArt = Invendu90Jrs::searchArticle($agenceUser['nomMag']);
			$arts = array();
			$pers1 = array();
			while ($result4 = sqlsrv_fetch_array($stmtArt, SQLSRV_FETCH_ASSOC)) {
				
				$arts[] = $result4['CODE_SAGE']."_".$result4['FAMILLE']."_".$result4['DESIGNATION']."_".$result4['CODE_X3'];
			}	
			
			$stmtArticles = Invendu90Jrs::searchArticle($agenceUser['nomMag']);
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
				$articles[] = $result4['CODE_X3'];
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

			$stmtFamille = Articles::searchFamille();
			$familles = array();
			$pers1 = array();
			while ($result4 = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("FAMILLE"=>$result4['FAMILLE']
				);
				
				$familles[] = $pers1;
			}
			
			$stmtConcurrents = Concurrent::all();
			$concurrents = array();
			$pers2 = array();
			while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array("id"=>$result4['idConcurrent'],
								"designation"=>$result4['designation'], );
				
				$concurrents[] = $pers2;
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

        $this->render('veille90.index',compact('veilles','montantVentes','montantVentesAll','objectifAgences','articles','arts','clts','clients','represents','familles','concurrents'));

    }
	
	 public function archives(){
		 
		 $stmtVeille = Veille90::all();
        $veillesArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtVeille, SQLSRV_FETCH_ASSOC)) {
			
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
						 
							$pers =  array("idVeille90"=>$result['idVeille90'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"prixSRPC"=>$result['prixSRPC'],
								"nomConcurrent"=>$result['nomConcurrent'],
								"prixConcurrent"=>$result['prixConcurrent'],
								"categorie"=>$result['categorie'],
								"famille"=>$result['famille'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$veillesArchives[] = $pers;
					
						}
				}
		 
		 $this->render('veille90.archives',compact('veillesArchives'));
	 }
	
	public function detailVeille(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Veille90::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$veille = array("idVeille90"=>$result['idVeille90'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"prixSRPC"=>$result['prixSRPC'],
									"nomConcurrent"=>$result['nomConcurrent'],
									"prixConcurrent"=>$result['prixConcurrent'],
									"categorie"=>$result['categorie'],
									"dateEntree"=>$result['dateEntree'], 
									"statut"=>$result['statut'], 
									"observation"=>$result['observation'], 
									"observationAg"=>$result['observationAg'], 
									"login"=>$user['login'],
								);
				}
				
            if(!empty($veille)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($veille['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix SRPC </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixSRPC'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nom Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['nomConcurrent'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixConcurrent'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['statut'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observation'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observationAg'].  '</span>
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
	
	public function miseJourVeille(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = Veille90::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90"=>$result['idVeille90'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				if(!empty($veille)){
					
						$content = '
					
					<form action="'. App::url("ajax.veille90.miseJourVeille90Edit").'" id="form-miseJourVeille90">
						<input type="hidden" id="idVeille90" value="'.$veille['idVeille90'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsVeille90" id="obsVeille90" name="obsVeille90"  placeholder="Description">'.$veille['observation'].'</textarea>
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
					
						$( "#form-miseJourVeille90" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idVeille90").val();
							var url = $(this).attr("action");
							var obsVeille = $("#obsVeille90").val();
								
								if (id != " " && url != " " && obsVeille != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsVeille="+obsVeille,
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
	
	public function miseJourVeilleAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = Veille90::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90"=>$result['idVeille90'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"famille"=>$result['famille'],
							"observationAg"=>$result['observationAg'], 
							"login"=>$user['login'],
						);
				}
				
				$listeCategorie = " ";

                if (strcmp($veille['categorie'], 'B2C') == 0) {
                    $listeCategorie .= " <option value='B2C' selected> B2C </option>";
                } else {
                    $listeCategorie .= " <option value='B2C'> B2C </option>";
                }
                if (strcmp($veille['categorie'], 'B2R') == 0) {
                    $listeCategorie .= " <option value='B2R' selected> B2R </option>";
                } else {
                    $listeCategorie .= " <option value='B2R'> B2R </option>";
                }
                

				
				if(!empty($veille)){
					
						$content = '
					
					<form action="'. App::url("ajax.veille90.miseJourVeille90AgenceEdit").'" id="form-miseJourVeille90AgenceEdit">
						<input type="hidden" id="idVeille90" value="'.$veille['idVeille90'].'" />
							<div class="row">
						<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<input type="Text" class="form-control" id="codeArt" name="codeArt"  value="'.$veille['codeArticle'].'" placeholder="Entrer code l\'article " readonly />
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArt" name="designationArt"  value="'.$veille['designation'].'" placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArt" name="familleArt"  value="'.$veille['famille'].'" placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Categorie Client</label>
								
								<select type="text" class="form-control" id="Categorie" name="CategorieVeil1">
									'.$listeCategorie.'
								</select>
								
								<label for="form-field-8">Prix SOREPCO</label>
								
								<input type="Text" class="form-control" id="prix" name="prixVeil1"  value="'.$veille['prixSRPC'].'" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Nom Concurrent</label>
								
								<input type="Text" class="form-control" id="nomConcurrent" name="nomConcurrent"  value="'.$veille['nomConcurrent'].'" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Prix Concurrent </label>
								
								<input type="Text" class="form-control" id="prixConCurrent" name="prixConCurrent"  value="'.$veille['prixConcurrent'].'" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationAg" name="observationAg" placeholder="Description"> '.$veille['observationAg'].'</textarea>
									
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
					
						$( "#form-miseJourVeille90AgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idVeille90").val();
							var url = $(this).attr("action");
							var codeArt = $("#codeArt").val();
							var designationArt = $("#designationArt").val();
							var familleArt = $("#familleArt").val();
							var Categorie = $("#Categorie").val();
							var prix = $("#prix").val();
							var nomConcurrent = $("#nomConcurrent").val();
							var prixConCurrent = $("#prixConCurrent").val();
							var observationAg = $("#observationAg").val();
								
								if (id != " " && url != " " && codeArt != " " && Categorie != " " && designationArt != " " && prix != " " && nomConcurrent != " " && prixConCurrent != " " && observationAg != " " && familleArt != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeArt="+codeArt+"&Categorie="+Categorie+"&designationArt="+designationArt+"&prix="+prix+"&nomConcurrent="+nomConcurrent+"&prixConCurrent="+prixConCurrent+"&observationAg="+observationAg+"&familleArt="+familleArt,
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
	
	public function miseJourVeille90AgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['codeArt']) && isset($_POST['designationArt']) && isset($_POST['Categorie']) && isset($_POST['prix']) && isset($_POST['nomConcurrent']) && isset($_POST['familleArt']) && isset($_POST['prixConCurrent']) && isset($_POST['observationAg'])){
				
            $id = $_POST['id'];
            $codeArt = $_POST['codeArt'];
            $designationArt = $_POST['designationArt'];
            $Categorie = $_POST['Categorie'];
            $familleArt = $_POST['familleArt'];
            $prix = $_POST['prix'];
            $nomConcurrent = $_POST['nomConcurrent'];
            $prixConCurrent = $_POST['prixConCurrent'];
            $observationAg = $_POST['observationAg'];
				
            if(!empty($_POST['id']) && !empty($_POST['codeArt']) && !empty($_POST['designationArt']) && !empty($_POST['Categorie']) && !empty($_POST['prix']) && !empty($_POST['familleArt']) && !empty($_POST['nomConcurrent']) && !empty($_POST['prixConCurrent'])&& !empty($_POST['observationAg'])){
				
				$stmt = Veille90::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90"=>$result['idVeille90'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addVeille = Veille90::save($codeArt,$designationArt,$familleArt,$prix,$nomConcurrent,$prixConCurrent,$Categorie,date('Y-m-d',date_timestamp_get($veille['dateEntree'])),$user['idUser'],$observationAg,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Veille','Modification',$observationAg);
						
							if ($addVeille === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement 222";
								$result = array("statuts" => 1,"mes" => $message);
							}
						}else{
					
					$message = "Erreur lors de l'enregistrement 1111";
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
	
	public function miseJourVeille90Edit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsVeille'])){
				
            $id = $_POST['id'];
            $obsVeille = $_POST['obsVeille'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsVeille'])){
				
				$stmt = Veille90::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90"=>$result['idVeille90'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addVeille = Veille90::miseJour($obsVeille,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsVeille);

							if ($addVeille === true) {
								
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
	
	public function ajouterVeille(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
		
			if(isset($_POST['codeArtVeil1']) && isset($_POST['designationArtVeil1']) && isset($_POST['familleArtVeil1']) && isset($_POST['prixVeil1']) && isset($_POST['CategorieVeil1']) && isset($_POST['nomConcurrent']) && isset($_POST['prixConCurrentVeil21'])){
				
				$codeArtVeil1 = explode("_",$_POST['codeArtVeil1']);
				$designationArtVeil1 = $_POST['designationArtVeil1'];
				$familleArtVeil1 = $_POST['familleArtVeil1'];
				$prixVeil1 = $_POST['prixVeil1'];
				$CategorieVeil1 = $_POST['CategorieVeil1'];
				$nomConcurrent = $_POST['nomConcurrent'];
				$prixConCurrentVeil21 = (int)$_POST['prixConCurrentVeil21'];
				$observationAg = $_POST['observationAg'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($codeArtVeil1) && !empty($designationArtVeil1) && !empty($familleArtVeil1) && !empty($prixVeil1) && !empty($CategorieVeil1) && !empty($nomConcurrent) && !empty($prixConCurrentVeil21)){
					
					if (strcmp($designationArtVeil1,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							$addVeille1 = Veille90::save($codeArtVeil1[0],$designationArtVeil1,$familleArtVeil1,$prixVeil1,$nomConcurrent,$prixConCurrentVeil21,$CategorieVeil1,$today,$user['idUser'],$observationAg);
								
								if ($addVeille1 === true) {
									$message = "L'incident a bien été enregistré";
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
	
	public function statutVeille(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Veille90::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille90"=>$result['idVeille90'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				if(!empty($veille)){
						$addVeille = Veille90::miseJourStatut($statut,$id);

							if ($addVeille === true) {
								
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