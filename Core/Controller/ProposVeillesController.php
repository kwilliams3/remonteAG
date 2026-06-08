<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\RelanceClt;
use Core\Database\ProposVeilles;
use Core\Database\Logs;
use Core\Database\Representants;
use Core\Database\Representants1;
use Core\Database\Clients;
use Core\Database\Concurrent;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\CampagnesReponses;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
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

class ProposVeillesController extends AppController{

   public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];
			
			$stmtProposVeilles = ProposVeilles::all();
			$proposVeilles = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtProposVeilles, SQLSRV_FETCH_ASSOC)) {
				
						
					if(strcmp('En cours  ',$result['statut']) == 0 || $result['statut'] == NULL ){
				 
					$pers = array("idProposVeilles"=>$result['idProposVeilles'],
							"dateEntree"=>$result['dateEntree'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"observation"=>$result['Observation'],
							"actions"=>$result['actions'],
							"statut"=>$result['statut'],
						);
					
					$proposVeilles[] = $pers;
				 
				}
					
			}
			
			$stmtArticles1 = Articles::searchArticle();
			$articles1 = array();
			$pers1 = array();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles1, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("CODE"=>$result4['CODE'],
								"CODE_SAGE"=>$result4['CODE_SAGE'],
								"DESIGNATION"=>$result4['DESIGNATION'],
								"FAMILLE"=>$result4['FAMILLE']);
								
				$articles1[] = $pers1 ;				
			}
			
			$this->render('proposVeilles.index',compact('proposVeilles','articles1'));
			
    }
	
	public function archives(){
		
		$stmtProposVeilles = ProposVeilles::all();
		$proposVeilles = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtProposVeilles, SQLSRV_FETCH_ASSOC)) {
			
				if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule    ', $result['statut']) == 0 ){
			 
				$pers = array("idProposVeilles"=>$result['idProposVeilles'],
						"dateEntree"=>$result['dateEntree'],
						"codeArticle"=>$result['codeArticle'],
						"designation"=>$result['designation'],
						"famille"=>$result['famille'],
						"observation"=>$result['Observation'],
						"actions"=>$result['actions'],
						"statut"=>$result['statut'],
					);
				
				$proposVeilles[] = $pers;
			 
			}
				
		}
		 
		 $this->render('proposVeilles.archives',compact('proposVeilles'));
	 }
	 
	 public function allReponsesVeilles(){
	   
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

			$stmtVeille = Veille::all();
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
					);
				}
				
					$privileges = 'Agence,Ld Alimentaire';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
					if($result['idProposVeille'] !== NULL){
					
					if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
						
							$pers =  array("idVeille"=>$result['idVeille'],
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
			}
				
			}else{ 
				
				if($result['idProposVeille'] !== NULL){
					
					if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL || strcmp('               ', $result['statut']) == 0 ){
								
								$pers =  array("idVeille"=>$result['idVeille'],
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
				
            
        }	

        $this->render('proposVeilles.allReponses',compact('veilles'));
		
	}
	
	public function ajouterProposVeilles(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['codeArtVeille']) && isset($_POST['observationVeille']) && isset($_POST['actionsProposVeille']) ){
				
				$codeArtVeille = $_POST['codeArtVeille'];
				$observationVeille = $_POST['observationVeille'];
				$actionsProposVeille = $_POST['actionsProposVeille'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
			
				// enregistre les ruptures des articles 
				if(!empty($codeArtVeille) && !empty($observationVeille) && !empty($actionsProposVeille)){
					
						$user = $_SESSION['user'];
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$detail1 = explode(",", $codeArtVeille);
							
							for($i = 0; $i < sizeof($detail1);$i++){
								
								$detail2 = explode("_", $detail1[$i]);
								
								 $stmt = ProposVeilles::searchArticle($detail2[0]);
									$proposVeille = array();
									while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
										
										if(strcmp($result['statut'], 'En cours  ') == 0){
											
											$proposVeille = array("idProposVeilles"=>$result['idProposVeilles'],
														"dateEntree"=>$result['dateEntree'],
														"codeArticle"=>$result['codeArticle'],
														"designation"=>$result['designation'],
														"famille"=>$result['famille'],
														"observation"=>$result['Observation'],
														"statut"=>$result['statut'],
													);
											}
											
											
										}
								
								if(empty($proposVeille)){
									
									$today = date("Y-m-d");
									
									$year = substr($today, 0, -6);   
									$month = substr($today, -5, -3);   
									$day = substr($today, -2);   
								 
									// récupère la date du jour
									$date_string = mktime(0,0,0,$month,$day,$year);
								 
									// Supprime les jours
									$timestamp = $date_string + (14 * 86400);
									$nouvelle_date = date("Y-m-d", $timestamp); 
			
									
											// 					      save($dateEntree,$codeArticle,$designation,$famille,$statut,$action,$dateDebut,$dateFin,$idPrdtRotationLent,$observation,$idUser)
									$addProposVeille = ProposVeilles::save($today,$detail2[0],$detail2[1],$detail2[2],'En cours',$actionsProposVeille,$today,$nouvelle_date,NULL,$observationVeille,$user['idUser']);
									if ($addProposVeille === true) {
										$message = "L'enregistrement a bien été enregistré";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
									
								}else{
									
									$message = 'Cette article est deja en cours';
									$result = array("statuts" => 1, "mes" => $message);
								
								}
								
							}		
							
						}else{
							
							$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
							$result = array("statuts" => 2, "mes" => $message);
							
						}
								
					}else{
						$message = 'Veuillez renseigner les champs obligatoires 111';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 222';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }
	
	public function reponseVeille(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = ProposVeilles::searchById($id);
				$proposVeille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
				
					$proposVeille = array("idProposVeilles"=>$result['idProposVeilles'],
											"dateEntree"=>$result['dateEntree'],
											"codeArticle"=>$result['codeArticle'],
											"designation"=>$result['designation'],
											"famille"=>$result['famille'],
											"observation"=>$result['Observation'],
											"statut"=>$result['statut'],
										);
				}
				
				$stmtConcurrents = Concurrent::all();
				$listeConcurrents = " ";
				
				while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
					$pers2 =  array("id"=>$result4['idConcurrent'],
									"designation"=>$result4['designation'], );
					
					$listeConcurrents .= '<option value="'.$result4['idConcurrent'].'"> '.$result4['designation'].' </option>';
				}
				
            if(!empty($proposVeille)){
				
                $content = '
					
					<form action="'.App::url('ajax.proposVeilles.ajoutReponseVeille') .'" id="form-ajouterReponseVeille">
						<input type="hidden" id="idProposVeille" value="'.$proposVeille['idProposVeilles'].'" />
							<div class="row">
								<div class="col-sm-12">
								
								<label for="form-field-8">Code Article</label>
				
								<input type="Text" class="form-control" id="codeVeil" name="codeVeil" value="'.$proposVeille['codeArticle'].'" placeholder="Entrer le code de l\'article" readonly />
								
								<label for="form-field-8">Famille</label>
			
								<input type="Text" class="form-control familleVeil" id="familleVeil" value="'.$proposVeille['famille'].'" name="familleArtVeil1" placeholder="Entrer la famille de l\'article" readonly />
								
								<label for="form-field-8">Designation</label>
			
								<input type="Text" class="form-control designationVeil" id="designationVeil" value="'.$proposVeille['designation'].'"  name="designationArtRup1" placeholder="Entrer la designation de l\'article" readonly />
					
								<label for="form-field-8">Categorie Client</label>
								
								<select type="text" class="form-control" id="CategorieVeil" name="CategorieVeil">
									<option selected="selected" value="">Choisir la categorie du client</option>
									<option value=" B2C"> B2C</option>
									<option value=" B2R"> B2R</option>
								</select>
								
								<label for="form-field-8">Prix SOREPCO</label>
								
								<input type="Text" class="form-control" id="prixVeil" name="prixVeil" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Nom Concurrent</label>
								
								<select type="text" class="form-control" id="nomConcurrent" name="nomConcurrent">
									'.$listeConcurrents.'	
										
								</select>
								
								<label for="form-field-8">Prix Concurrent </label>
								
								<input type="Text" class="form-control" id="prixConCurrentVeil" name="prixConCurrentVeil" placeholder="Entrer le prix" />
								
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationVeil" name="observationVeil" placeholder="Description"></textarea>
									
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
					
						$( "#form-ajouterReponseVeille" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idProposVeille").val();
							var url = $(this).attr("action");
							var codeVeil = $("#codeVeil").val();
							var familleVeil = $("#familleVeil").val();
							var designationVeil = $("#designationVeil").val();
							var CategorieVeil = $("#CategorieVeil").val();
							var prixVeil = $("#prixVeil").val();
							var nomConcurrent = $("#nomConcurrent").val();
							var prixConCurrentVeil = $("#prixConCurrentVeil").val();
							var observationVeil = $("#observationVeil").val();
								
								if (id != " " && url != " " && codeVeil != " "  && familleVeil != " "  && designationVeil != " "  
								 && CategorieVeil != " "  && prixVeil != " "  && nomConcurrent != " "  && prixConCurrentVeil != " "  
								 && observationVeil != " "  && observationVeil != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeVeil="+codeVeil+"&familleVeil="+familleVeil+"&designationVeil="+designationVeil+
										  "&CategorieVeil="+CategorieVeil+"&prixVeil="+prixVeil+"&nomConcurrent="+nomConcurrent+
										  "&prixConCurrentVeil="+prixConCurrentVeil+"&observationVeil="+observationVeil,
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
	
	public function ajoutReponseVeille(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
		
			if(isset($_POST['id']) && isset($_POST['codeVeil']) && isset($_POST['familleVeil']) && isset($_POST['designationVeil']) && isset($_POST['CategorieVeil']) 
				&& isset($_POST['prixVeil']) && isset($_POST['nomConcurrent'])  && isset($_POST['prixConCurrentVeil']) 
			    && isset($_POST['observationVeil'])){
				
				$id = $_POST['id'];
				$codeVeil = $_POST['codeVeil'];
				$familleVeil = $_POST['familleVeil'];
				$designationVeil = $_POST['designationVeil'];
				$prixVeil = $_POST['prixVeil'];
				$CategorieVeil = $_POST['CategorieVeil'];
				$nomConcurrent = $_POST['nomConcurrent'];
				$prixConCurrentVeil = (int)$_POST['prixConCurrentVeil'];
				$observationVeil = $_POST['observationVeil'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($id) && !empty($codeVeil) && !empty($familleVeil) && !empty($designationVeil) && !empty($prixVeil) && !empty($CategorieVeil) 
					&& !empty($nomConcurrent) && !empty($prixConCurrentVeil)  && !empty($observationVeil)){
					
					if (strcmp($designationVeil,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							$addVeille1 = Veille::save($codeVeil,$designationVeil,$familleVeil,$prixVeil,$nomConcurrent,$prixConCurrentVeil,$CategorieVeil,$today,$user['idUser'],$observationVeil,'Demande');
								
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
	
	public function detailsCampagne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"type"=>$result['type'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"login"=>$user['login'],
								);
				}
				
					$listeArticles = " ";
					
					$codeDetail = explode(',',$campagne['code_designation_famille']);
					
						for($y = 0; $y < sizeof($codeDetail);$y++){
													
							$detail = explode('_',$codeDetail[$y]);
								
								$listeArticles .= $detail[0]." / ".$detail[1]."</br>";
						}
						
						$listeAgences = " ";
				
						$codeAgence = explode(',',$campagne['agencesConcernes']);
						
							for($y = 0; $y < sizeof($codeAgence);$y++){
								
								$stmtAgence = Agence::searchById($codeAgence[$y]);
								$agence = array();
								while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
									$agence = array(
										"id" => $result['idAgence'],
										"designation" => $result['designation'],
										"objectif" => $result['objectif'],
										"nomMag" => $result['nomMag'],
									);
								}
									
									$listeAgences .= $agence['designation']."</br>";
							}	
							
					$listeGagetsCamp = " ";
					
					if($campagne['gagetsCamp'] === NULL){
						
						$listeGagetsCamp = "Aucun";
						
					}else{
						
						$gagets = explode(',',$campagne['gagetsCamp']);
						
						for($y = 0; $y < sizeof($gagets);$y++){
								
								$listeGagetsCamp .= $gagets[$y]."</br>";
						}
						
					}
					
					
						
            if(!empty($campagne)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($campagne['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $listeArticles .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> principe </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['principe'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Type </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['type'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> portee </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['portee'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> But Campagne </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['but'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Debut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .  date('d-m-Y',date_timestamp_get($campagne['dateDebut'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Fin </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . date('d-m-Y',date_timestamp_get($campagne['dateFin'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> objectif </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['objectif'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Appreciation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['appreciation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Sites Concernes </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .$listeAgences.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Accessoires </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' .$listeGagetsCamp.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['observation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Note Importante</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['noteImportante'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $campagne['login'] .  '</span>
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
	
	public function miseJourCampagneChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$user['login'],
								);
				}
				
				
            if(!empty($campagne)){
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourCampagneChefLigneEdit') .'" id="form-miseJourCampagneChefLigne">
						<input type="hidden" id="idRupture" value="'.$campagne['idCampagne'].'" />
							<div class="row">
								<div class="col-sm-12">
									
									<label for="form-field-8"> Observations </label>
									
									<textarea type="Text" class="form-control observationCamp" id="observationCamp" name="observationCamp" placeholder="Entrer les observation">'.$campagne['observation'].'</textarea>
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
					
						$( "#form-miseJourCampagneChefLigne" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var observationCamp = $("#observationCamp").val();
								
								if (id != " " && url != " " && observationCamp != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&observationCamp="+observationCamp,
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
	
	public function miseJourCampagneCcial(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"type"=>$result['type'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"login"=>$user['login'],
								);
				}
				
				
            if(!empty($campagne)){
				
				$listeArticles = " ";
				
				$codeDetail = explode(',',$campagne['code_designation_famille']);
				
					for($y = 0; $y < sizeof($codeDetail);$y++){
												
						$detail = explode('_',$codeDetail[$y]);
							
							$listeArticles .= $detail[0]." / ".$detail[1].";";
					}
				
				$listeAgences = " ";
				
				$codeAgence = explode(',',$campagne['agencesConcernes']);
				
					for($y = 0; $y < sizeof($codeAgence);$y++){
						
						$stmtAgence = Agence::searchById($codeAgence[$y]);
						$agence = array();
						while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result['idAgence'],
								"designation" => $result['designation'],
								"objectif" => $result['objectif'],
								"nomMag" => $result['nomMag'],
							);
						}
							
							$listeAgences .= $agence['designation']."/";
					}
					
				$listeGagetsCamp = " ";
					
					if($campagne['gagetsCamp'] === NULL){
						
						$listeGagetsCamp = "Aucun";
						
					}else{
						
						$gagets = explode(',',$campagne['gagetsCamp']);
						
						for($y = 0; $y < sizeof($gagets);$y++){
								
								$listeGagetsCamp .= $gagets[$y]."/";
						}
						
					}
				
				$listeCategorie = " ";

                if (strcmp($campagne['categorie'], 'Prix Barre          ') == 0) {
                    $listeCategorie .= " <option value='Prix Barre' selected> Prix Barre </option>";
                } else {
                    $listeCategorie .= " <option value='Prix Barre'> Prix Barre </option>";
                }
                if (strcmp($campagne['categorie'], 'Packs               ') == 0) {
                    $listeCategorie .= " <option value='Packs' selected> Packs </option>";
                } else {
                    $listeCategorie .= " <option value='Packs'> Packs </option>";
                }
                if (strcmp($campagne['categorie'], 'Offre Cadeaux       ') == 0) {
                    $listeCategorie .= " <option value='Offre Cadeaux' selected> Offre Cadeaux </option>";
                } else {
                    $listeCategorie .= " <option value='Offre Cadeaux'> Offre Cadeaux </option>";
                }
				
				$listePortee = " ";

                if (strcmp($campagne['portee'], 'B2R/B2C   ') == 0) {
                    $listePortee .= " <option value='B2R/B2C' selected> B2R/B2C </option>";
                } else {
                    $listePortee .= " <option value='B2R/B2C'> B2R/B2C </option>";
                }
                if (strcmp($campagne['portee'], 'B2R       ') == 0) {
                    $listePortee .= " <option value='B2R' selected> B2R </option>";
                } else {
                    $listePortee .= " <option value='B2R'> B2R </option>";
                }
                if (strcmp($campagne['portee'], 'B2C       ') == 0) {
                    $listePortee .= " <option value='B2C' selected> B2C </option>";
                } else {
                    $listePortee .= " <option value='B2C'> B2C </option>";
                }
                if (strcmp($campagne['portee'], 'Autres    ') == 0) {
                    $listePortee .= " <option value='Autres' selected> Autres </option>";
                } else {
                    $listePortee .= " <option value='Autres'> Autres </option>";
                }
				
				$listeType = " ";

                if (strcmp($campagne['type'], 'PROMOTION      ') == 0) {
                    $listeType .= " <option value='PROMOTION' selected> PROMOTION </option>";
                } else {
                    $listeType .= " <option value='PROMOTION'> PROMOTION</option>";
                }
                if (strcmp($campagne['type'], 'CAMPAGNE') == 0) {
                    $listeType .= " <option value='CAMPAGNE       ' selected> CAMPAGNE </option>";
                } else {
                    $listeType .= " <option value='CAMPAGNE'> CAMPAGNE </option>";
                }
				
				$sitesConcernes = " ";

                if (strcmp($campagne['agencesConcernes'], 'Toutes les agences  ') == 0) {
                    $sitesConcernes .= " <option value='Toutes les agences' selected> Toutes les agences </option>";
                } else {
                    $sitesConcernes .= " <option value='Toutes les agences'> Toutes les agences </option>";
                }
                if (strcmp($campagne['agencesConcernes'], 'Littoral            ') == 0) {
                    $sitesConcernes .= " <option value='Littoral' selected> Littoral </option>";
                } else {
                    $sitesConcernes .= " <option value='Littoral'> Littoral </option>";
                }
                if (strcmp($campagne['agencesConcernes'], 'Centre              ') == 0) {
                    $sitesConcernes .= " <option value='Centre' selected> Centre </option>";
                } else {
                    $sitesConcernes .= " <option value='Centre'> Centre </option>";
                }
                if (strcmp($campagne['agencesConcernes'], 'Ouest               ') == 0) {
                    $sitesConcernes .= " <option value='Ouest' selected> Ouest </option>";
                } else {
                    $sitesConcernes .= " <option value='Ouest'> Ouest </option>";
                }
				if (strcmp($campagne['agencesConcernes'], 'Est/Nord            ') == 0) {
                    $sitesConcernes .= " <option value='Est/Nord' selected> Est/Nord </option>";
                } else {
                    $sitesConcernes .= " <option value='Est/Nord'> Est/Nord </option>";
                }
				if (strcmp($campagne['agencesConcernes'], 'Agence B2C          ') == 0) {
                    $sitesConcernes .= " <option value='Agence B2C' selected> Agence B2C </option>";
                } else {
                    $sitesConcernes .= " <option value='Agence B2C'> Agence B2C </option>";
                }
				if (strcmp($campagne['agencesConcernes'], 'Agence B2R          ') == 0) {
                    $sitesConcernes .= " <option value='Agence B2R' selected> Agence B2R </option>";
                } else {
                    $sitesConcernes .= " <option value='Agence B2R'> Agence B2R </option>";
                }
				
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourCampagneCcialEdit') .'" id="form-miseJourCampagneCcialEdit">
						<input type="hidden" id="idCampagne" value="'.$campagne['idCampagne'].'" />
						
							<div class="row">
							
							<div class="col-sm-12">
								<label for="form-field-8">Articles</label>
								
								<textarea class="form-control" id="articleCampEdit" name="articleCampEdit" readonly>
									'.$listeArticles.'
								</textarea>
								
								<label for="form-field-8">Categorie</label>
								
								<select type="text" class="form-control" id="categorieEdit" name="categorie">
									'.$listeCategorie.'
								</select>
								
								<label for="form-field-8">Portee</label>
								
								<select type="text" class="form-control" id="porteeEdit" name="porteeEdit">
									'.$listePortee.'
								</select>
								
								<label for="form-field-8">Date de Debut</label>
								
								<input type="date" class="form-control" id="dateDebutEdit" name="dateDebutEdit" value="'. date('Y-m-d',date_timestamp_get($campagne['dateDebut'])) .'" placeholder="Entrer la date de debut"  />
								
								<label for="form-field-8">Date de Fin</label>
								
								<input type="date" class="form-control" id="dateFinEdit" name="dateFinEdit" value="'. date('Y-m-d',date_timestamp_get($campagne['dateFin'])) .'" placeholder="Entrer la date de fin"  />
								
							</div>
							
							<div class="col-sm-12">
							
								<label for="form-field-8">principe</label>
								
								<textarea class="form-control" id="principeEdit" name="principe" placeholder="Description">'.$campagne['principe'].'</textarea>
							
								<label for="form-field-8">Objectif</label>
								
								<input type="Text" class="form-control" id="objectifEdit" name="objectif"  value="'.$campagne['objectif'].'" placeholder="Entrer l\'objectif"  />
								
								<label for="form-field-8">Type</label>
								
								<select type="text" class="form-control" id="typeEdit" name="typeEdit">
									'.$listeType.'
								</select>
								
								<label for="form-field-8">But de la campagne</label>
								
								<textarea class="form-control" id="butCampagneEdit" name="butCampagne" placeholder="Description">'.$campagne['but'].'</textarea>
								
								<label for="form-field-8">Sites Concernes</label>
								
								<textarea class="form-control" id="articleCampEdit" name="articleCampEdit" readonly>
									'.$listeAgences.'
								</textarea>
								
								<label for="form-field-8">Accessoires</label>
								
								<textarea class="form-control" id="articleCampEdit" name="articleCampEdit" readonly>
									'.$listeGagetsCamp.'
								</textarea>
								
								<label for="form-field-8">Note Importante</label>
								
								<textarea class="form-control" id="noteImportanceEdit" name="noteImportance" placeholder="Note Importante">'.$campagne['noteImportante'].'</textarea>
								
							</div>
						</div>
						
						<div class="connectRegisterCamp row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
						
						<div class="hidden loaderRegisterCamp">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
					</form>
				</div>
					
					<script type="text/javascript">
					
						$( "#form-miseJourCampagneCcialEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idCampagne").val();
							var categorieEdit = $("#categorieEdit").val();
							var porteeEdit = $("#porteeEdit").val();
							var dateDebutEdit = $("#dateDebutEdit").val();
							var dateFinEdit = $("#dateFinEdit").val();
							var principeEdit = $("#principeEdit").val();
							var objectifEdit = $("#objectifEdit").val();
							var butCampagneEdit = $("#butCampagneEdit").val();
							var noteImportanceEdit = $("#noteImportanceEdit").val();
							var sitesConcernesEdit = $("#sitesConcernesEdit").val();
							var typeEdit = $("#typeEdit").val();
						
						var url = $(this).attr("action");
						
							if (url != "" && categorieEdit != "" && porteeEdit != "" && dateDebutEdit != "" && dateFinEdit != "" && principeEdit != "" && objectifEdit != "" && butCampagneEdit != "" && noteImportanceEdit != "" && sitesConcernesEdit != ""  && id != "" && typeEdit != "") {
								
								$.ajax({
									type: "post",
									url:  url,
									data: "id="+id+"&categorieEdit="+categorieEdit+"&porteeEdit="+porteeEdit+"&dateDebutEdit="+dateDebutEdit+"&dateFinEdit="+dateFinEdit+"&principeEdit="+principeEdit+"&objectifEdit="+objectifEdit+"&butCampagneEdit="+butCampagneEdit+"&noteImportanceEdit="+noteImportanceEdit+"&sitesConcernesEdit="+sitesConcernesEdit+"&typeEdit="+typeEdit,
									datatype: "json",
									
									beforeSend: function () {
											$(".loaderRegisterCamp").removeClass("hidden");
											$(".connectRegisterCamp").addClass("hidden");
											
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
											$(".connectRegisterCamp").removeClass("hidden");
											$(".loaderRegisterCamp").addClass("hidden");
											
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
	
	public function miseJourCampagneCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['categorieEdit']) && isset($_POST['porteeEdit']) && isset($_POST['dateDebutEdit']) && isset($_POST['dateFinEdit']) && isset($_POST['principeEdit']) && isset($_POST['objectifEdit']) && isset($_POST['butCampagneEdit']) && isset($_POST['noteImportanceEdit']) && isset($_POST['sitesConcernesEdit']) && isset($_POST['typeEdit'])){
			
				$id = $_POST['id'];
				$categorie = $_POST['categorieEdit'];
				$portee = $_POST['porteeEdit'];
				$dateDebut = $_POST['dateDebutEdit'];
				$dateFin = $_POST['dateFinEdit'];
				$principe = $_POST['principeEdit'];
				$objectif = $_POST['objectifEdit'];
				$butCampagne = $_POST['butCampagneEdit'];
				$noteImportance = $_POST['noteImportanceEdit'];
				$sitesConcernes = $_POST['sitesConcernesEdit'];
				$typeEdit = $_POST['typeEdit'];
				
			
            if(!empty($typeEdit) && !empty($id) && !empty($categorie) && !empty($portee) && !empty($dateDebut) && !empty($dateFin) && !empty($principe) && !empty($objectif) && !empty($butCampagne) && !empty($noteImportance) && !empty($sitesConcernes)){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"type"=>$result['type'],
								"codePromo"=>$result['codePromo'],
								"user"=>$result['idUser'],
								);
				//}
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($campagne)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addCampagne = Campagne::save(date('Y-m-d',date_timestamp_get($campagne['dateEntree'])),$campagne['codePromo'] ,$categorie,$campagne['code_designation_famille'],$principe,$campagne['agencesConcernes'],$dateDebut,$dateFin,$objectif,$butCampagne,$portee,$noteImportance,$typeEdit,$campagne['gagetsCamp'],$campagne['user'],$id);
						
							if ($addCampagne === true) {
								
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
            $message = 'Une erreur est survenue, réessayer 11111';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourCampagneChefLigneEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['observationCamp'])){
			
            $id = $_POST['id'];
            $observationCamp = $_POST['observationCamp'];
			
            if(!empty($_POST['id']) && !empty($_POST['observationCamp'])){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"user"=>$result['idUser'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($campagne)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addCampagne = Campagne::miseJourChef($observationCamp,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'Campagne','Modification',$observationCamp);
						
							if ($addCampagne === true) {
								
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
            $message = 'Une erreur est survenue, réessayer 11111';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function obsCampagneAgence(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			if(isset($_POST['problemeRencontrer']) && isset($_POST['obsCampAgence'])){
				
				$problemeRencontrer = $_POST['problemeRencontrer'];
				$obsCampAgence = $_POST['obsCampAgence'];
				$idCampagne = $_POST['idCampagne'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($problemeRencontrer) && !empty($obsCampAgence) && !empty($idCampagne)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

						$user = $_SESSION['user'];
						
							$stmt = Campagne::searchById($idCampagne);
							$campagne = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$stmt = User::searchById($result['idUser']);
							$user = array();
							while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								$user = array("idUser"=>$result1['idUser'],
									"login"=>$result1['login'],
								);
							}
							
								$campagne = array("idCampagne"=>$result['idCampagne'],
											"dateEntree"=>$result['dateEntree'],
											"code_designation_famille"=>$result['code_designation_famille'],
											"principe"=>$result['principe'],
											"categorie"=>$result['categorie'],
											"portee"=>$result['portee'],
											"but"=>$result['but'],
											"dateDebut"=>$result['dateDebut'],
											"dateFin"=>$result['dateFin'],
											"objectif"=>$result['objectif'],
											"agencesConcernes"=>$result['agencesConcernes'],
											"noteImportante"=>$result['noteImportante'],
											"observation"=>$result['observation'],
											"statut"=>$result['statut'],
											"login"=>$user['login'],
											);
							}
				
					if(!empty($campagne)){
						
							$addCampagne = CampagnesReponses::save($problemeRencontrer,$obsCampAgence,$campagne["idCampagne"],$user['idUser'],$today);
								if ($addCampagne === true) {
									$message = "L'enregistrement a ete bien effectue";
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
							
							$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
							$result = array("statuts" => 2, "mes" => $message);
							
						}
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 1111 ';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }
	
	
	public function statutCampagne1(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"login"=>$user['login'],
								);
				}
				
				// var_dump($campagne['statut']);
				// var_dump($campagne['appreciation']);
				// die();
				$piece = "Aucun";
				
				if (!empty($campagne['impactPromo'])) {
                    $piece = "http://192.168.0.13:8088/IncidentsAG2/impactPromo/".$campagne['impactPromo'];
                } 
				
				$listeStatut = " ";
                if (strcmp($campagne['statut'], 'En cours  ') == 0) {
                    $listeStatut .= " <option value='En cours' selected> En cours </option>";
                } else {
                    $listeStatut .= " <option value='En cours'> En cours</option>";
                }
                if (strcmp($campagne['statut'], 'Termine   ') == 0) {
                    $listeStatut .= " <option value='Termine' selected> Termine </option>";
                } else {
                    $listeStatut .= " <option value='Termine'> Termine </option>";
                } 
				if (strcmp($campagne['statut'], 'Annule    ') == 0) {
                    $listeStatut .= " <option value='Annule' selected> Annule </option>";
                } else {
                    $listeStatut .= " <option value='Annule'> Annule </option>";
                }
				if ($campagne['statut'] === NULL) {
                    $listeStatut .= " <option value='' selected> Choisir le statut </option>";
                }
				
				$listeAppreciation = " ";

                if (strcmp($campagne['appreciation'], 'Mediocre       ') == 0) {
                    $listeAppreciation .= " <option value='Mediocre' selected> Mediocre </option>";
                } else {
                    $listeAppreciation .= " <option value='Mediocre'> Mediocre</option>";
                }
                if (strcmp($campagne['appreciation'], 'Passable       ') == 0) {
                    $listeAppreciation .= " <option value='Passable' selected> Passable </option>";
                } else {
                    $listeAppreciation .= " <option value='Passable'> Passable </option>";
                }
				if (strcmp($campagne['appreciation'], 'Bien           ') == 0) {
                    $listeAppreciation .= " <option value='Bien ' selected> Bien </option>";
                } else {
                    $listeAppreciation .= " <option value='Bien'> Bien </option>";
                }
				if (strcmp($campagne['appreciation'], 'Assez Bien     ') == 0) {
                    $listeAppreciation .= " <option value='Assez Bien' selected> Assez Bien </option>";
                } else {
                    $listeAppreciation .= " <option value='Assez Bien'> Assez Bien </option>";
                }
				if (strcmp($campagne['appreciation'], 'Tres Bien      ') == 0) {
                    $listeAppreciation .= " <option value='Tres Bien' selected> Tres Bien </option>";
                } else {
                    $listeAppreciation .= " <option value='Tres Bien'> Tres Bien </option>";
                }
				if (strcmp($campagne['appreciation'], 'Excellent      ') == 0) {
                    $listeAppreciation .= " <option value='Excellent' selected> Excellent </option>";
                } else {
                    $listeAppreciation .= " <option value='Excellent'> Excellent </option>";
                }
				if ($campagne['appreciation'] === NULL) {
                    $listeAppreciation .= " <option value='' selected> Choisir l\'appreciation </option>";
                }
				
				
            if(!empty($campagne)){
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourStatutEdit') .'" id="form-miseJourStatutEdit" enctype="multipart/form-data">
						
						<div class="row">
							
								<div class="col-md-12">
									<label for="form-field-8">Statut</label>
									<input type="hidden" id="idCampagne" name="idCampagne" value="'.$campagne['idCampagne'].'" />
									<select type="text" class="form-control" id="editStatut" name="editStatut" required>
										'.$listeStatut.'
									</select>
								</div>	
								<div class="col-md-12">
									<label for="form-field-8">Apprecition</label>
									
									<select type="text" class="form-control" id="editApprecition" name="editApprecition" required>
										'.$listeAppreciation.'
									</select>
								</div>
								<div class="col-md-12">
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="ObservationEdit" name="ObservationEdit" placeholder="Observation" required>'.$campagne['observation'].'</textarea>
								</div>
								<div class="col-md-12">
									<label for="form-field-8">Impact Promo</label>
									<a href="'.$piece.'" download="'.$campagne['impactPromo'].'" target="_blank"> Pieces jointes </a>
									<input type="file" class="form-control" id="impactPromo" name="impactPromo" placeholder="Selectionner le fichier" value="'.$campagne['impactPromo'].'"  />
								</div>
							<div class="row">
								<div class="col-md-4">

								</div>
								<div class="col-md-4 right" >
									<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
								</div>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourStatutEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var url = $(this).attr("action");
							var $form = $(this);
							var formdata = (window.FormData) ? new FormData($form[0]) : null;
							var data = (formdata !== null) ? formdata : $form.serialize();
						
								if (url != ""){
									
								$.ajax({
									type: "post",
									url:  url,
									data: data,
									contentType: false,
									processData: false,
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
	
	public function miseJourStatutEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			// var_dump($_POST);
			// die();
			
			if(isset($_POST['idCampagne']) && isset($_POST['editStatut']) && isset($_POST['editApprecition']) && isset($_POST['ObservationEdit']) && isset($_FILES['impactPromo'])){
				
            $id = $_POST['idCampagne'];
            $statut = $_POST['editStatut'];
            $apprecition = $_POST['editApprecition'];
            $ObservationEdit = $_POST['ObservationEdit'];
            $ImpactPromo = $_FILES['impactPromo'];
			
            if(!empty($_POST['idCampagne']) && !empty($_POST['editStatut']) && !empty($_POST['editApprecition'])&& !empty($_POST['ObservationEdit'])){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"principe"=>$result['principe'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"login"=>$user['login'],
								);
				}
				
					// var_dump($_FILES['impactPromo']['name']);
					// die();
					
				if(!empty($campagne)){
						
						if($campagne['impactPromo'] !== NULL){
							
							if(unlink("impactPromo/".$campagne["impactPromo"])){
								
								move_uploaded_file($_FILES['impactPromo']['tmp_name'], 'impactPromo/' . basename($_FILES['impactPromo']['name']));
								
									$addCampagne = Campagne::miseJourStatut($statut,$apprecition,$ObservationEdit,$_FILES['impactPromo']['name'],$id);

										if ($addCampagne === true) {
											
											$message = "La mise jour a bien ete enregistre ";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
							}else{
								
								$message = "Erreur lors de l'enregistrement !!!!";
								$result = array("statuts" => 1,"mes" => $message);
								
							}
							
						}else{
							
							move_uploaded_file($_FILES['impactPromo']['tmp_name'], 'impactPromo/' . basename($_FILES['impactPromo']['name']));
								
								$addCampagne = Campagne::miseJourStatut($statut,$apprecition,$ObservationEdit,$_FILES['impactPromo']['name'],$id);

									if ($addCampagne === true) {
										
										$message = "La mise jour a bien ete enregistre ";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
										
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
            $message = 'Une erreur est survenue, réessayer 222';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function miseJourPV(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"pvValidation"=>$result['pvValidation'],
								"login"=>$user['login'],
								);
				}
				
				// var_dump($campagne['statut']);
				// var_dump($campagne['appreciation']);
				// die();
				$piece = "Aucun";
				
				if (!empty($campagne['pvValidation'])) {
                    $piece = "http://192.168.0.13:8088/IncidentsAG2/DocsCampagne/".$campagne['pvValidation'];
                } 
				
				
            if(!empty($campagne)){
				
                $content = '
					
					<form action="'.App::url('ajax.campagne.miseJourPVEdit') .'" id="form-miseJourPVEdit" enctype="multipart/form-data">
						
						<div class="row">
								<div class="col-md-12">
									<label for="form-field-8">PV Validation</label>
									<input type="hidden" id="idCampagne" name="idCampagne" value="'.$campagne['idCampagne'].'" />
									<a href="'.$piece.'" download="'.$campagne['pvValidation'].'" target="_blank"> PV Validation </a>
									<input type="file" class="form-control" id="pvValidationEdit" name="pvValidationEdit" placeholder="Selectionner le fichier"/>
								</div>
							<div class="row">
								<div class="col-md-4">

								</div>
								<div class="col-md-4 right" >
									<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
								</div>
							</div>
						</div>
						
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourPVEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var url = $(this).attr("action");
							var $form = $(this);
							var formdata = (window.FormData) ? new FormData($form[0]) : null;
							var data = (formdata !== null) ? formdata : $form.serialize();
						
								if (url != ""){
									
								$.ajax({
									type: "post",
									url:  url,
									data: data,
									contentType: false,
									processData: false,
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
	
	
	public function miseJourPVEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			// var_dump($_POST);
			// die();
			
			if(isset($_POST['idCampagne']) && isset($_FILES['pvValidationEdit'])){
				
            $id = $_POST['idCampagne'];
            $pvValidationEdit = $_FILES['pvValidationEdit'];
			
            if(!empty($_POST['idCampagne'])){
				
				$stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
							);
						}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"principe"=>$result['principe'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"impactPromo"=>$result['impactPromo'],
								"pvValidation"=>$result['pvValidation'],
								"login"=>$user['login'],
								);
				}
				
					// var_dump($_FILES['impactPromo']['name']);
					// die();
					
				if(!empty($campagne)){
						
						if($campagne['pvValidation'] !== NULL){
							
							if(unlink("DocsCampagne/".$campagne["pvValidation"])){
								
								move_uploaded_file($_FILES['pvValidationEdit']['tmp_name'], 'DocsCampagne/' . basename($_FILES['pvValidationEdit']['name']));
								
									$addCampagne = Campagne::miseJourPVValidation($_FILES['pvValidationEdit']['name'],$id);

										if ($addCampagne === true) {
											
											$message = "La mise jour a bien ete enregistre ";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
							}else{
								
								$message = "Erreur lors de l'enregistrement !!!!";
								$result = array("statuts" => 1,"mes" => $message);
								
							}
							
						}else{
							
							move_uploaded_file($_FILES['pvValidationEdit']['tmp_name'], 'DocsCampagne/' . basename($_FILES['pvValidationEdit']['name']));
								
									$addCampagne = Campagne::miseJourPVValidation($_FILES['pvValidationEdit']['name'],$id);

									if ($addCampagne === true) {
										
										$message = "La mise jour a bien ete enregistre ";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
										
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
            $message = 'Une erreur est survenue, réessayer 222';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function allReponses(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Campagne::searchById($id);
				$campagne = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$campagne = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"code_designation_famille"=>$result['code_designation_famille'],
								"principe"=>$result['principe'],
								"categorie"=>$result['categorie'],
								"portee"=>$result['portee'],
								"but"=>$result['but'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"objectif"=>$result['objectif'],
								"agencesConcernes"=>$result['agencesConcernes'],
								"noteImportante"=>$result['noteImportante'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"appreciation"=>$result['appreciation'],
								"type"=>$result['type'],
								"gagetsCamp"=>$result['gagetsCamp'],
								"login"=>$user['login'],
								);
				}
				
					$listeArticles = " Aucun";
					
					$stmtReponsesCampagne = CampagnesReponses::allReponses($id);
					$reponsesCampagnes = array();
					$pers = array();
					while ($result = sqlsrv_fetch_array($stmtReponsesCampagne, SQLSRV_FETCH_ASSOC)) {
						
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
						
							$pers = array("idCampagne"=>$result['idCampagne'],
								"dateEntree"=>$result['dateEntree'],
								"ProblemeRencontrer"=>$result['ProblemeRencontrer'],
								"Observation"=>$result['Observation'],
								"idCampagne"=>$result['idCampagne'],
								"idUser"=>$result['idUser'],
								"agence"=>$agence['designation'],
								);
								
								
							$listeArticles = '
								
								<div class="profile-info-row">
									<div class="profile-info-name"> ' . $agence['designation'] .  ' </div>

									<div class="profile-info-value">
										<span class="editable" id="username">' . $result['ProblemeRencontrer'] .  '</span>
										
										<span class="editable" id="username">' . $result['Observation'] .  '</span>
									</div>
								</div>
							
							';
							
						}
					
					
					
						
            if(!empty($campagne)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						
						'.$listeArticles.'
						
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
	
	public function statutProps(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = ProposVeilles::searchById($id);
				$proposVeille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
				
					$proposVeille = array("idProposVeilles"=>$result['idProposVeilles'],
											"dateEntree"=>$result['dateEntree'],
											"codeArticle"=>$result['codeArticle'],
											"designation"=>$result['designation'],
											"famille"=>$result['famille'],
											"observation"=>$result['Observation'],
											"statut"=>$result['statut'],
										);
				}
				
				if(!empty($proposVeille)){
						$addProposVeille = ProposVeilles::miseJourStatut($statut,$id);

							if ($addProposVeille === true) {
								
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