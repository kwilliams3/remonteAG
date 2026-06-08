<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\Logs;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\RequeteVentes;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class PrdtsDiffController extends AppController{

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

        $stmtPrdtsDiff = PrdtsDiff::all();
        $prdtsDiffs = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtPrdtsDiff, SQLSRV_FETCH_ASSOC)) {
			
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
				
					/*$privileges = 'Agence';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
						$pers =  array("idPrdtsDiff"=>$result['idPrdtsDiff'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"stockAgence"=>$result['stockAgence'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"famille"=>$result['famille'],
							"statut"=>$result['statut'],
							"login"=>$agence['designation'],
						);
			
						$prdtsDiffs[] = $pers;
					
					}
					
					}else{*/
						if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
							$pers =  array("idPrdtsDiff"=>$result['idPrdtsDiff'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"stockAgence"=>$result['stockAgence'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"famille"=>$result['famille'],
								"statut"=>$result['statut'],
								"user"=>$result['idUser'],
								"login"=>$agence['designation'],
							);
				
							$prdtsDiffs[] = $pers;
						
						}
						
					//	}
				
            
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

        $this->render('prdtsDiff.index',compact('prdtsDiffs','montantVentes','montantVentesAll','objectifAgences','articles','arts'));

    }
	
	public function archives(){
		
			$stmtPrdtsDiff = PrdtsDiff::all();
        $prdtsDiffsArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtPrdtsDiff, SQLSRV_FETCH_ASSOC)) {
			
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
						$pers =  array("idPrdtsDiff"=>$result['idPrdtsDiff'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"stockAgence"=>$result['stockAgence'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"famille"=>$result['famille'],
							"statut"=>$result['statut'],
							"login"=>$agence['designation'],
						);
			
						$prdtsDiffsArchives[] = $pers;
					
					}
					
				}
		
		$this->render('prdtsDiff.archives',compact('prdtsDiffsArchives'));
		
	}
	
	public function detailPrdtsDiff(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"statut"=>$result['statut'],
									"observation"=>$result['observation'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
            if(!empty($prdtsDiff)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($prdtsDiff['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prdtsDiff['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prdtsDiff['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsDiff['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsDiff['stockAgence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsDiff['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsDiff['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Superviseur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtsDiff['observationSup'] .  '</span>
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
	
	public function miseJourPrdtsDiff(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prdtsDiff)){
					
						
						$content = '
					
					<form action="'. App::url("ajax.prdtsDiff.miseJourPrdtsDiffEdit").'" id="form-miseJourPrdtsDiff">
						<input type="hidden" id="idPrdtsDiff" value="'.$prdtsDiff['idPrdtsDiff'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsPrdtsDiff" id="obsPrdtsDiff" name="obsPrdtsDiff"  placeholder="Description">'.$prdtsDiff['observation'].'</textarea>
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
					
						$( "#form-miseJourPrdtsDiff" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPrdtsDiff").val();
							var url = $(this).attr("action");
							var obsPrdtsDiff = $("#obsPrdtsDiff").val();
								
								if (id != " " && url != " " && obsPrdtsDiff != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsPrdtsDiff="+obsPrdtsDiff,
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
	
	public function miseJourPrdtsDiffSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prdtsDiff)){
					
						
						$content = '
					
					<form action="'. App::url("ajax.prdtsDiff.miseJourPrdtsDiffEditSup").'" id="form-miseJourPrdtsDiffSup">
						<input type="hidden" id="idPrdtsDiff" value="'.$prdtsDiff['idPrdtsDiff'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsPrdtsDiffSup" id="obsPrdtsDiffSup" name="obsPrdtsDiffSup"  placeholder="Description">'.$prdtsDiff['observationSup'].'</textarea>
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
					
						$( "#form-miseJourPrdtsDiffSup" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPrdtsDiff").val();
							var url = $(this).attr("action");
							var obsPrdtsDiffSup = $("#obsPrdtsDiffSup").val();
								
								if (id != " " && url != " " && obsPrdtsDiffSup != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsPrdtsDiffSup="+obsPrdtsDiffSup,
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
	
	public function miseJourPrdtsDiffAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"famille"=>$result['famille'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prdtsDiff)){
					
						
						$content = '
					
					<form action="'. App::url("ajax.prdtsDiff.miseJourPrdtsDiffAgenceEdit").'" id="form-miseJourPrdtsDiffAgenceEdit">
						<input type="hidden" id="idPrdtsDiff" value="'.$prdtsDiff['idPrdtsDiff'].'" />
							
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Code Article</label>
									
									<input type="Text" class="form-control " id="codeArtPrdt" name="codeArtPrdt" value="'.$prdtsDiff['codeArticle'].'" placeholder="entrez le code l\'article" />
												
									<label for="form-field-8">Designation Article</label>
									
									<input type="Text" class="form-control" id="designationArtPrdt" name="designationArtPrdt" value="'.$prdtsDiff['designation'].'" placeholder="Entrer la designation de l\'article" readonly  />
									
									<label for="form-field-8">Famille</label>
									
									<input type="Text" class="form-control" id="familleArtPrdt" name="familleArtPrdt" value="'.$prdtsDiff['famille'].'" placeholder="Entrer la designation de l\'article" readonly  />
									
									<label for="form-field-8">Stock</label>
									
									<input type="Text" class="form-control" id="stockPrdt" name="stockPrdt" value="'.$prdtsDiff['stockAgence'].'" placeholder="Entrer le stock" />			
										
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
					
						$( "#form-miseJourPrdtsDiffAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPrdtsDiff").val();
							var url = $(this).attr("action");
							var codeArtPrdt = $("#codeArtPrdt").val();
							var designationArtPrdt = $("#designationArtPrdt").val();
							var familleArtPrdt = $("#familleArtPrdt").val();
							var stockPrdt = $("#stockPrdt").val();
								
								if (id != " " && url != " " && codeArtPrdt != " " && designationArtPrdt != " " && familleArtPrdt != " " && stockPrdt != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeArtPrdt="+codeArtPrdt+"&designationArtPrdt="+designationArtPrdt+"&familleArtPrdt="+familleArtPrdt+"&stockPrdt="+stockPrdt,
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
	
	public function miseJourPrdtsDiffAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['codeArtPrdt']) && isset($_POST['designationArtPrdt']) && isset($_POST['familleArtPrdt']) && isset($_POST['stockPrdt'])){
				
            $id = $_POST['id'];
            $codeArtPrdt = $_POST['codeArtPrdt'];
            $designationArtPrdt = $_POST['designationArtPrdt'];
            $familleArtPrdt = $_POST['familleArtPrdt'];
            $stockPrdt = $_POST['stockPrdt'];
			
            if(!empty($_POST['id']) && !empty($_POST['codeArtPrdt']) && !empty($_POST['designationArtPrdt']) && !empty($_POST['familleArtPrdt']) && !empty($_POST['stockPrdt'])){
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($prdtsDiff)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
													
						$addPrdtsDiff = PrdtsDiff::save($codeArtPrdt,$designationArtPrdt,$familleArtPrdt,$stockPrdt,date('Y-m-d',date_timestamp_get($prdtsDiff['dateEntree'])),$user['idUser'],$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'PrdtsDiff','Modification',$stockPrdt);
							if ($addPrdtsDiff === true) {
								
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
	
	public function miseJourPrdtsDiffEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsPrdtsDiff'])){
				
            $id = $_POST['id'];
            $obsPrdtsDiff = $_POST['obsPrdtsDiff'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsPrdtsDiff'])){
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($prdtsDiff)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPrdtsDiff = PrdtsDiff::miseJour($obsPrdtsDiff,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'PrdtsDiff','Modification');
							if ($addPrdtsDiff === true) {
								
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
	
	public function miseJourPrdtsDiffEditSup(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsPrdtsDiffSup'])){
				
            $id = $_POST['id'];
            $obsPrdtsDiff = $_POST['obsPrdtsDiffSup'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsPrdtsDiffSup'])){
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"observationSup"=>$result['observationSup'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($prdtsDiff)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPrdtsDiff = PrdtsDiff::miseJourSup($obsPrdtsDiff,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'NewPrdt','Modification',$obsPrdtsDiff);
							if ($addPrdtsDiff === true) {
								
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
	
	public function ajouterPrdtsDiff(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
								
			if(isset($_POST['designationArtPrdtsDiff1']) && isset($_POST['codeArtPrdtsDiff1']) && isset($_POST['stockPrdtsDiff1']) && isset($_POST['familleArtPrdtsDiff1'])){
				
				$codeArtPrdtsDiff1 = explode(" ",$_POST['codeArtPrdtsDiff1']);
				$designationArtPrdtsDiff1 = $_POST['designationArtPrdtsDiff1'];
				$stockPrdtsDiff1 = $_POST['stockPrdtsDiff1'];
				$familleArtPrdtsDiff1 = $_POST['familleArtPrdtsDiff1'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				
				// enregistre les probleme pour le bloc produits en difficultes
				
				if(!empty($codeArtPrdtsDiff1) && !empty($designationArtPrdtsDiff1) && !empty($stockPrdtsDiff1) && !empty($familleArtPrdtsDiff1)){
					
					if (strcmp($designationArtPrdtsDiff1,'undefined') !== 0){
					
						$stmt = PrdtsDiff::searchArticle($codeArtPrdtsDiff1[0]);
							$prdtsDiffExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"stockAgence"=>$result['stockAgence'],
										"dateEntree"=>$result['dateEntree'],
										"observation"=>$result['observation'],
										"idUser"=>$result['idUser'],
									);
									
									$prdtsDiffExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
							
									if (!empty($prdtsDiffExists)){
										
										$verif = false;
											for($i = 0; $i < sizeof($prdtsDiffExists);$i++){
												if($prdtsDiffExists[$i]['idUser'] == $user['idUser']){
													$verif = true;
												}
											}
											
										if($verif == false){
											
												$addPrdtsDiff1 = PrdtsDiff::save($codeArtPrdtsDiff1[0],$designationArtPrdtsDiff1,$familleArtPrdtsDiff1,$stockPrdtsDiff1,$today,$user['idUser']);
													if ($addPrdtsDiff1 === true) {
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
											
											$addPrdtsDiff1 = PrdtsDiff::save($codeArtPrdtsDiff1[0],$designationArtPrdtsDiff1,$familleArtPrdtsDiff1,$stockPrdtsDiff1,$today,$user['idUser']);
												if ($addPrdtsDiff1 === true) {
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
	
	public function statutPrdtsDiff(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = PrdtsDiff::searchById($id);
				$prdtsDiff = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$prdtsDiff = array("idPrdtsDiff"=>$result['idPrdtsDiff'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"stockAgence"=>$result['stockAgence'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($prdtsDiff)){
						$addprdtsDiff = PrdtsDiff::miseJourStatut($statut,$id);

							if ($addprdtsDiff === true) {
								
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