<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class CommercialisationController extends AppController{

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

        $stmtCommercialisation = Commercialisation::all();
        $commercialisations = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtCommercialisation, SQLSRV_FETCH_ASSOC)) {
			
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
					
					 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
							$pers =  array("idCommercialisation"=>$result['idCommercialisation'],
								"codeArticle"=>$result['codeArticle'],
								"qtite"=>$result['qtite'],
								"recommandations"=>$result['recommandations'],
								"designationArticle"=>$result['designationArticle'],
								"constats"=>$result['constats'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$commercialisations[] = $pers;
					
						}
					}
					
					}else{
						
						 if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
							$pers =  array("idCommercialisation"=>$result['idCommercialisation'],
								"codeArticle"=>$result['codeArticle'],
								"qtite"=>$result['qtite'],
								"recommandations"=>$result['recommandations'],
								"designationArticle"=>$result['designationArticle'],
								"constats"=>$result['constats'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$commercialisations[] = $pers;
						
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

        $this->render('commercialisation.index',compact('commercialisations','montantVentes','objectifAgences','montantVentesAll','articles','arts'));

    }
	
	public function archives(){
		
		$stmtCommercialisation = Commercialisation::all();
        $commercialisationsArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtCommercialisation, SQLSRV_FETCH_ASSOC)) {
			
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
				
						$pers =  array("idCommercialisation"=>$result['idCommercialisation'],
							"codeArticle"=>$result['codeArticle'],
							"qtite"=>$result['qtite'],
							"recommandations"=>$result['recommandations'],
							"designationArticle"=>$result['designationArticle'],
							"constats"=>$result['constats'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"statut"=>$result['statut'],
							"login"=>$agence['designation'],
						);
						
						$commercialisationsArchives[] = $pers;
				
					}
				}
					
		
		$this->render('commercialisation.archives',compact('commercialisationsArchives'));
		
	}
	
	public function detailcommercialisation(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Commercialisation::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation"=>$result['idCommercialisation'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"statut"=>$result['statut'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
            if(!empty($commercialisation)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($commercialisation['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $commercialisation['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $commercialisation['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['designationArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['qtite'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Recommandations </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['recommandations'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Constats </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['constats'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $commercialisation['observation'] .  '</span>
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
	
	public function miseJourCommercialisation(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = Commercialisation::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation"=>$result['idCommercialisation'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($commercialisation)){
						
						$content = '
					
					<form action="'. App::url("ajax.commercialisation.miseJourCommercialisationEdit").'" id="form-miseJourCommercialisation">
						<input type="hidden" id="idCommercialisation" value="'.$commercialisation['idCommercialisation'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsCommercialisation" id="obsCommercialisation" name="obsCommercialisation"  placeholder="Description">'.$commercialisation['observation'].'</textarea>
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
					
						$( "#form-miseJourCommercialisation" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idCommercialisation").val();
							var url = $(this).attr("action");
							var obsCommercialisation = $("#obsCommercialisation").val();
								
								if (id != " " && url != " " && obsCommercialisation != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsCommercialisation="+obsCommercialisation,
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
	
	public function miseJourCommAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = Commercialisation::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation"=>$result['idCommercialisation'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"famille"=>$result['famille'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($commercialisation)){
						
						$content = '
					
					<form action="'. App::url("ajax.commercialisation.miseJourCommAgenceEdit").'" id="form-miseJourCommAgenceEdit">
						<input type="hidden" id="idCommercialisation" value="'.$commercialisation['idCommercialisation'].'" />
							
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Code Article</label>
										
										<input class="form-control" id="codeArtComm" name="codeArtComm" type="text" value="'.$commercialisation['codeArticle'].'" placeholder="entrez le code l\'article" readonly />
													
										</label>
										
										<label for="form-field-8">Designation Article</label>
										
										<input type="Text" class="form-control" id="designationArtComm" name="designationArtComm" value="'.$commercialisation['designationArticle'].'" placeholder="Entrer la designation de l\'article" readonly />
										
										<label for="form-field-8">Famille</label>
										
										<input type="Text" class="form-control" id="familleArtComm" name="familleArtComm" value="'.$commercialisation['famille'].'" placeholder="Entrer la designation de l\'article" readonly />
										
										<label for="form-field-8">Quantite</label>
										
										<input type="Text" class="form-control" id="qtiteComm" name="qtiteComm" value="'.$commercialisation['qtite'].'" placeholder="Entrer la quantite" />
										
										<label for="form-field-8">Constats</label>

										<textarea class="form-control" id="constatComm" name="constatComm" placeholder="Description"> '.$commercialisation['constats'].' </textarea>
										
										<label for="form-field-8">Recommendation</label>

										<textarea class="form-control" id="recommendationComm" name="recommendationComm" placeholder="Description"> '.$commercialisation['recommandations'].' </textarea>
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
					
						$( "#form-miseJourCommAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idCommercialisation").val();
							var url = $(this).attr("action");
							var codeArtComm = $("#codeArtComm").val();
							var designationArtComm = $("#designationArtComm").val();
							var familleArtComm = $("#familleArtComm").val();
							var qtiteComm = $("#qtiteComm").val();
							var constatComm = $("#constatComm").val();
							var recommendationComm = $("#recommendationComm").val();
								
								if (id != " " && url != " " && codeArtComm != " " && designationArtComm != " " && familleArtComm != " " && qtiteComm != " " && constatComm != " " && recommendationComm != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeArtComm="+codeArtComm+"&designationArtComm="+designationArtComm+"&familleArtComm="+familleArtComm+"&qtiteComm="+qtiteComm+"&constatComm="+constatComm+"&recommendationComm="+recommendationComm,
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
	
	public function miseJourCommAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			
			if(isset($_POST['id']) && isset($_POST['codeArtComm']) && isset($_POST['designationArtComm']) && isset($_POST['familleArtComm']) && isset($_POST['qtiteComm']) && isset($_POST['constatComm']) && isset($_POST['recommendationComm'])){
				
				$id = $_POST['id'];
				$codeArtComm = $_POST['codeArtComm'];
				$designationArtComm = $_POST['designationArtComm'];
				$familleArtComm = $_POST['familleArtComm'];
				$qtiteComm = $_POST['qtiteComm'];
				$constatComm = $_POST['constatComm'];
				$recommendationComm = $_POST['recommendationComm'];
			
            if(!empty($_POST['id']) && !empty($_POST['codeArtComm']) && !empty($_POST['designationArtComm']) && !empty($_POST['familleArtComm']) && !empty($_POST['qtiteComm']) && !empty($_POST['constatComm']) && !empty($_POST['recommendationComm'])){
				
				$stmt = Commercialisation::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation"=>$result['idCommercialisation'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($commercialisation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
														
						$addCommercialisation = Commercialisation::save($codeArtComm,$designationArtComm,$familleArtComm,$qtiteComm,$constatComm,$recommendationComm,date('Y-m-d',date_timestamp_get($commercialisation['dateEntree'])),$user['idUser'],$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Commercialisation','Modification',$recommendationComm);
							if ($addCommercialisation === true) {
								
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
	
	public function miseJourCommercialisationEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsCommercialisation'])){
				
            $id = $_POST['id'];
            $obsCommercialisation = $_POST['obsCommercialisation'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsCommercialisation'])){
				
				$stmt = Commercialisation::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation"=>$result['idCommercialisation'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($commercialisation)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addCommercialisation = Commercialisation::miseJour($obsCommercialisation,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Commercialisation','Modification',$obsCommercialisation);
							if ($addCommercialisation === true) {
								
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
	
	public function ajouterComm(){
		
        header('content-type: application/json');
        $result = [];
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();
		
			if(isset($_POST['codeArtComm1']) && isset($_POST['designationArtComm1']) && isset($_POST['familleArtComm1']) && isset($_POST['qtiteComm1']) && isset($_POST['constatComm1']) && isset($_POST['recommendationComm1'])){
				
				$codeArtComm1 = explode(" ",$_POST['codeArtComm1']);
				$designationArtComm1 = $_POST['designationArtComm1'];
				$familleArtComm1 = explode(" ",$_POST['familleArtComm1']);
				$qtiteComm1 = $_POST['qtiteComm1'];
				$constatComm1 = $_POST['constatComm1'];
				$recommendationComm1 = $_POST['recommendationComm1'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les probleme pour le bloc Commercialisation
				
				if(!empty($codeArtComm1) && !empty($designationArtComm1)  && !empty($familleArtComm1) && !empty($qtiteComm1) && !empty($constatComm1) && !empty($recommendationComm1)){
					
					if (strcmp($designationArtComm1,'undefined') !== 0){
						
						$stmt = Commercialisation::searchArticle($codeArtComm1[0]);
							$commercialisationExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idCommercialisation"=>$result['idCommercialisation'],
										"codeArticle"=>$result['codeArticle'],
										"qtite"=>$result['qtite'],
										"recommandations"=>$result['recommandations'],
										"designationArticle"=>$result['designationArticle'],
										"constats"=>$result['constats'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"idUser"=>$result['idUser'],
									);
									
									$commercialisationExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
							
								if (!empty($commercialisationExists)){
									
									$verif = false;
										for($i = 0; $i < sizeof($commercialisationExists);$i++){
											if($commercialisationExists[$i]['idUser'] == $user['idUser']){
												$verif = true;
											}
										}
										
									if($verif == false){
										
											$addCommercia1isation1 = Commercialisation::save($codeArtComm1[0],$designationArtComm1,$familleArtComm1[0],$qtiteComm1,$constatComm1,$recommendationComm1,$today,$user['idUser']);
												if ($addCommercia1isation1 === true) {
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
										
										$addCommercia1isation1 = Commercialisation::save($codeArtComm1[0],$designationArtComm1,$familleArtComm1[0],$qtiteComm1,$constatComm1,$recommendationComm1,$today,$user['idUser']);
											if ($addCommercia1isation1 === true) {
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
	
	public function statutCommercialisation(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Commercialisation::searchById($id);
				$commercialisation = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$commercialisation = array("idCommercialisation"=>$result['idCommercialisation'],
									"codeArticle"=>$result['codeArticle'],
									"qtite"=>$result['qtite'],
									"recommandations"=>$result['recommandations'],
									"designationArticle"=>$result['designationArticle'],
									"constats"=>$result['constats'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($commercialisation)){
						$addCommercialisation = Commercialisation::miseJourStatut($statut,$id);

							if ($addCommercialisation === true) {
								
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