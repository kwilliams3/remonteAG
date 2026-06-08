<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetoursFournisseurs;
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

class RetoursFournisseursController extends AppController{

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
		
        $stmtRetoursFour = RetoursFournisseurs::all();
        $retoursFours = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRetoursFour, SQLSRV_FETCH_ASSOC)) {
			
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
				
					$privileges = 'Agence';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0){
					
							$pers =  array("idRetourFournisseur"=>$result['idRetourFournisseur'],
								"famille"=>$result['famille'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"qtite"=>$result['qtite'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$retoursFours[] = $pers;
					
						}	
					}
					
				
			}else{ 
				
				 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL  || strcmp('               ', $result['statut']) == 0){
					 
						$pers =  array("idRetourFournisseur"=>$result['idRetourFournisseur'],
						"famille"=>$result['famille'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"qtite"=>$result['qtite'],
						"dateEntree"=>$result['dateEntree'],
						"observation"=>$result['observation'],
						"statut"=>$result['statut'],
						"login"=>$agence['designation'],
					);
					
					$retoursFours[] = $pers;
					
				}
			}
            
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

        $this->render('retoursFournisseurs.index',compact('retoursFours','montantVentes','montantVentesAll','objectifAgences','articles','arts'));

    }
	
	public function archives(){
		
		$stmtRetoursFour = RetoursFournisseurs::all();
        $retoursArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRetoursFour, SQLSRV_FETCH_ASSOC)) {
			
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
						 
							$pers =  array("idRetourFournisseur"=>$result['idRetourFournisseur'],
								"famille"=>$result['famille'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"qtite"=>$result['qtite'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$retoursArchives[] = $pers;
					
						}	
					}
		
		$this->render('retoursFournisseurs.archives',compact('retoursArchives'));
		
	}
	
	public function detailRetourFournisseur(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = RetoursFournisseurs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$retoursFour = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"observationAg"=>$result['observationAg'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"statut"=>$result['statut'],
									"agenceRecep"=>$result['agenceRecep'],
									"login"=>$user['login'],
								);
				}
				
				//var_dump($retoursFour);
				
				$stmtAgence = Agence::searchById($retoursFour['agenceRecep']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
				if (empty($agence)){
					
					$agence = array(
						"id" => 0,
						"designation" => 'Aucun',
					);
				}
				
				// var_dump($agence);
				
            if(!empty($retoursFour)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($retoursFour['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $retoursFour['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Famille d\'article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $retoursFour['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $retoursFour['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['qtite'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Ag </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['observationAg'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence Receptrice </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $agence['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $retoursFour['observation'] .  '</span>
							</div>
						</div>
					</div>
                
                ';
				
				/*var_dump('Test de fonctionnement');
				die();*/
				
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
	
	public function miseJourRetourFournisseur(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id'])){
				
            $id = $_POST['id'];
			
            if(!empty($_POST['id'])){
				
				$stmt = RetoursFournisseurs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"agenceRecep"=>$result['agenceRecep'],
									"login"=>$user['login'],
								);
				}
				
				$listeAgence = ' ';
					$stmt = Agence::all();
					$agences = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
						$pers = array("id" => $result['idAgence'],
							"designation" => $result['designation']
						);
						$agences[] = $pers;
					}

					if (!empty($agences)) {
						foreach ($agences as $agence) {
							if (strcmp($retoursFour['agenceRecep'], $agence['id']) == 0) {
								$listeAgence .= ' <option value="' . $agence['id'] . '" selected> ' . $agence['designation'] . ' </option>';
							} else {
								$listeAgence .= ' <option value="' . $agence['id'] . '"> ' . $agence['designation'] . ' </option>';
							}
						}
					}
				
            if(!empty($retoursFour)){
				
                $content = '
				
					<form action="'. App::url('ajax.RetoursFournisseurs.miseJourRetourFournisseurEdit') .'" id="form-miseJourRetourFournisseur">
						<input type="hidden" id="idRetourFournisseur" value="'.$retoursFour['idRetourFournisseur'].'" />
						
							<label for="form-field-8">Agence Receptrice</label>
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<select type="text" class="form-control" id="agenceEdit" name="agence">
										<option value="">Choisir l\'agence</option>
										'.$listeAgence.'
									</select>
									<i class="ace-icon fa fa-user"></i>
								</span>
							</label>
							
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRetourFournisseur" id="obsRetourFournisseur" name="obsRetourFournisseur"  placeholder="Description">'.$retoursFour['observation'].'</textarea>
								</div>
							</div>
							
							<div class="row" style=" margin-top: 20px ">
								<div class="col-sm-12">
									<div class="col-md-4">

									</div>
									<div class="col-md-4">

									</div>
									<div class="col-md-4 right" >
										<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
									</div>
								</div>
							</div>
						</form>
				
					<script type="text/javascript">
					
						$( "#form-miseJourRetourFournisseur" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRetourFournisseur").val();
							var url = $(this).attr("action");
							var agenceEdit = $("#agenceEdit").val();
							var obsRetourFournisseur = $("#obsRetourFournisseur").val();
								
								if (id != " " && url != " " && obsRetourFournisseur != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRetourFournisseur="+obsRetourFournisseur+"&agenceEdit="+agenceEdit,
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
	
	public function miseJourRetoursAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id'])){
				
            $id = $_POST['id'];
			
            if(!empty($_POST['id'])){
				
				$stmt = RetoursFournisseurs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"observationAg"=>$result['observationAg'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"agenceRecep"=>$result['agenceRecep'],
									"login"=>$user['login'],
								);
				}
				
				
            if(!empty($retoursFour)){
				
                $content = '
				
					<form action="'. App::url('ajax.RetoursFournisseurs.miseJourRetoursAgenceEdit') .'" id="form-miseJourRetoursAgenceEdit">
						<input type="hidden" id="idRetourFournisseur" value="'.$retoursFour['idRetourFournisseur'].'" />
						
							<div class="row">
								<div class="col-sm-12">
										<label for="form-field-8">Code Article</label>
										
										<input type="Text" class="form-control" id="codeArticle" name="codeArticle" value="'.$retoursFour['codeArticle'].'" placeholder="Entrer le code de l\'article" readonly />
										
										<label for="form-field-8"> Famille </label>
									
										<input type="Text" class="form-control" id="famille" name="famille" value="'.$retoursFour['famille'].'" placeholder="Entrer le code de l\'article" readonly />
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designation" name="designation" value="'.$retoursFour['designation'].'" placeholder="Entrer la designation de l\'article" readonly />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtite" name="qtite" value="'.$retoursFour['qtite'].'" placeholder="Entrer le stock" />
										
										<label for="form-field-8">Observation Ag</label>
								
										<textarea class="form-control" id="obserRetour1Edit" name="obserRetour1Edit" placeholder="Description de la solution" required >'.$retoursFour['observationAg'].'</textarea>
								</div>
							</div>
							
							<div class="row" style=" margin-top: 20px ">
								<div class="col-sm-12">
									<div class="col-md-4">

									</div>
									<div class="col-md-4">

									</div>
									<div class="col-md-4 right" >
										<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
									</div>
								</div>
							</div>
						</form>
				
					<script type="text/javascript">
					
						$( "#form-miseJourRetoursAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRetourFournisseur").val();
							var url = $(this).attr("action");
							var codeArticle = $("#codeArticle").val();
							var famille = $("#famille").val();
							var designation = $("#designation").val();
							var qtite = $("#qtite").val();
							var obserRetour1Edit = $("#obserRetour1Edit").val();
								
								if (id != " " && url != " " && codeArticle != " " && famille != " " && designation != " " && qtite != " " && obserRetour1Edit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeArticle="+codeArticle+"&famille="+famille+"&designation="+designation+"&qtite="+qtite+"&obserRetour1Edit="+obserRetour1Edit,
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
	
	public function miseJourRetoursAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['codeArticle']) && isset($_POST['famille']) && isset($_POST['designation']) && isset($_POST['qtite']) && isset($_POST['obserRetour1Edit'])){
				
            $id = $_POST['id'];
            $codeArticle = $_POST['codeArticle'];
            $famille = $_POST['famille'];
            $designation = $_POST['designation'];
            $qtite = $_POST['qtite'];
            $obserRetour1Edit = $_POST['obserRetour1Edit'];
			
            if(!empty($_POST['id']) && !empty($_POST['codeArticle']) && !empty($_POST['famille']) && !empty($_POST['designation']) && !empty($_POST['qtite']) && !empty($_POST['obserRetour1Edit'])){
				
				$stmt = RetoursFournisseurs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($retoursFour)){
					
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
					
							$addRetoursFour = RetoursFournisseurs::save($famille,$codeArticle,$designation,$qtite,$obserRetour1Edit,date('Y-m-d',date_timestamp_get($retoursFour['dateEntree'])),$user['idUser'],$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'RetoursFournisseurs','Modification',$qtite);

								if ($addRetoursFour === true) {
									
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
	
	public function miseJourRetourFournisseurEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsRetourFournisseur'])){
				
            $id = $_POST['id'];
            $obsRetourFournisseur = $_POST['obsRetourFournisseur'];
            $agenceEdit = $_POST['agenceEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsRetourFournisseur'])){
				
				$stmt = RetoursFournisseurs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($retoursFour)){
					
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
							$addRetoursFour = RetoursFournisseurs::miseJour($obsRetourFournisseur,$agenceEdit,$id);
							$addLogs = Logs::save($today,$user['idUser'],$id,'RetoursFournisseurs','Modification',$obsRetourFournisseur);
								
								if ($addRetoursFour === true) {
									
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
	
	public function ajouterRetour(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
								
			if(isset($_POST['familleRetour1']) && isset($_POST['codeArtfamilleRetour1']) && isset($_POST['designationRetour1']) && isset($_POST['qtiteRetour1']) && isset($_POST['obserRetour1'])){
		
				$familleRetour1 = $_POST['familleRetour1'];
				$codeArtfamilleRetour1 = explode(" ",$_POST['codeArtfamilleRetour1']);
				$designationRetour1 = $_POST['designationRetour1'];
				$qtiteRetour1 = $_POST['qtiteRetour1'];
				$obserRetour1 = $_POST['obserRetour1'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($familleRetour1) && !empty($codeArtfamilleRetour1) && !empty($designationRetour1) && !empty($qtiteRetour1) && !empty($obserRetour1)){
					
					if (strcmp($designationRetour1,'undefined') !== 0){
						
						$stmt = RetoursFournisseurs::searchArticle($codeArtfamilleRetour1[0]);
							$RetoursExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
										"famille"=>$result['famille'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"qtite"=>$result['qtite'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"agenceRecep"=>$result['agenceRecep'],
										"idUser"=>$result['idUser'],
									);
									
									$RetoursExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
								
								$user = $_SESSION['user'];
								
									if (!empty($RetoursExists)){
										
										$verif = false;
											for($i = 0; $i < sizeof($RetoursExists);$i++){
												if($RetoursExists[$i]['idUser'] == $user['idUser']){
													$verif = true;
												}
											}
											
										if($verif == false){
											
												$addRetoursFour1 = RetoursFournisseurs::save($familleRetour1,$codeArtfamilleRetour1[0],$designationRetour1,$qtiteRetour1,$obserRetour1,$today,$user['idUser']);
													if ($addRetoursFour1 === true) {
														$message = "L'incident a bien été enregistré";
														$result = array("statuts" => 0, "mes" => $message);
													} else {
														$message = "Erreur lors de l'enregistrement";
														$result = array("statuts" => 1,"mes" => $message);
													}
											
											}else{
												
												$message = 'Cette article es deja en cours de traitement';
												$result = array("statuts" => 1, "mes" => $message);
												
											}
											
									} else {
											
											$addRetoursFour1 = RetoursFournisseurs::save($familleRetour1,$codeArtfamilleRetour1[0],$designationRetour1,$qtiteRetour1,$obserRetour1,$today,$user['idUser']);
												if ($addRetoursFour1 === true) {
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
	
	public function statutRetour(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = RetoursFournisseurs::searchById($id);
				$retoursFour = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$retoursFour = array("idRetourFournisseur"=>$result['idRetourFournisseur'],
									"famille"=>$result['famille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"qtite"=>$result['qtite'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($retoursFour)){
						$addRetour = RetoursFournisseurs::miseJourStatut($statut,$id);

							if ($addRetour === true) {
								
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