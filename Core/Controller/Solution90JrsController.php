<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\RelanceClt;
use Core\Database\Campagne;
use Core\Database\Solution90Jrs;
use Core\Database\Invendu90Jrs;
use Core\Database\Logs;
use Core\Database\Representants;
use Core\Database\Clients;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\Accord;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Database\ArticlesPrix;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class Solution90JrsController extends AppController{

   public function index(){

		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];
		
			$stmtSolution90Jrs = Solution90Jrs::all();
			$solution90Jrs = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtSolution90Jrs, SQLSRV_FETCH_ASSOC)) {
					$statut = array();
					$statut = explode(' ',$result['statut']);
					
					if(strcmp('Active', $statut[0]) == 0 || $result['statut'] == null){
				
						$pers =  array("idSolution90Jrs"=>$result['idSolution90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"solution"=>$result['solution'],
							"statut"=>$statut[0],
						);
						
						$solution90Jrs[] = $pers;
				}
				
				
			}
			
			$stmtArt = Invendu90Jrs::searchArticleSol('AKBTQ');
			$arts = array();
			$pers1 = array();
			while ($result4 = sqlsrv_fetch_array($stmtArt, SQLSRV_FETCH_ASSOC)) {
				/*$pers1 =  array("CODE"=>$result4['CODE'],
					"CODE_SAGE"=>$result4['CODE_SAGE'],
					"DESIGNATION"=>$result4['DESIGNATION'],
					"FAMILLE"=>$result4['FAMILLE'],
					"DATE_CREA"=>$result4['DATE_CREA'],
					"PRIXGROS"=>$result4['PRIXGROS'],
					"PRIXDEMIGROS"=>$result4['PRIXDEMIGROS'],
				);*/
				
				$arts[] = $result4['CODE_SAGE']."_".$result4['FAMILLE']."_".$result4['DESIGNATION']."_".$result4['CODE_X3'];
			}	
			
			$stmtArticles = Invendu90Jrs::searchArticleSol('AKBTQ');
			$articles = array();
			$pers1 = array();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
				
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
			
			$this->render('solution90Jrs.index',compact('solution90Jrs','montantVentesAll','objectifAgences','montantVentes','articles','arts','represents','clients','clts','familles'));

    }
	
		public function archives(){
		
		    $stmtSolution90Jrs = Solution90Jrs::all();
			$solution90JrsArchives = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtSolution90Jrs, SQLSRV_FETCH_ASSOC)) {
					$statut = array();
					$statut = explode(' ',$result['statut']);
					
					if(strcmp('Desactive', $statut[0]) == 0){
				
						$pers =  array("idSolution90Jrs"=>$result['idSolution90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"solution"=>$result['solution'],
							"statut"=>$statut[0],
						);
						
						$solution90JrsArchives[] = $pers;
				}
				
				
			}
		
		$this->render('Solution90Jrs.archives',compact('solution90JrsArchives'));
		
	}
	
	public function ajouter(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				 
			if(isset($_POST['codeArtSolution90']) && isset($_POST['designationArtSolution90']) && isset($_POST['familleArtSolution90']) && isset($_POST['solution90']) ){
				
				$codeArtSolution90 = $_POST['codeArtSolution90'];
				$designationArtSolution90 = $_POST['designationArtSolution90'];
				$familleArtSolution90 = $_POST['familleArtSolution90'];
				$solution90 = $_POST['solution90'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtSolution90) && !empty($designationArtSolution90) && !empty($familleArtSolution90) && !empty($solution90)){
					
					if (strcmp($designationArtSolution90,'undefined') !== 0 && strcmp($familleArtSolution90,'undefined') !== 0 ){
					
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									$addAccord = Solution90Jrs::save($codeArtSolution90,$designationArtSolution90,$familleArtSolution90,$solution90,$today);
										if ($addAccord === true) {
											$message = "La solution a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}	
								
								}else{
									
									$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
									$result = array("statuts" => 2, "mes" => $message);
									
								}
								
						}else{
							
							$message = "Erreur lors de l'enregistrement, Merci de recharger la page et de reessayer";
							$result = array("statuts" => 1,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires 22';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires 11';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }
	
	public function statutSolution90Jrs(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
				$id = $_POST['id'];
				$statut = $_POST['statut'];
				
				if(!empty($_POST['id']) && !empty($_POST['statut'])){
					
					$stmt = Solution90Jrs::searchById($id);
					$Solution90Jr = array();
					
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
							$statut1 = array();
							$statut1 = explode(' ',$result['statut']);
							
						$Solution90Jr =  array("idSolution90Jrs"=>$result['idSolution90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"solution"=>$result['solution'],
							"statut"=>$statut1[0],
						);
				}
				
					if(!empty($Solution90Jr)){
						$addnewPrdt = Solution90Jrs::miseJourStatut((string)$statut,$id);

							if ($addnewPrdt === true) {
								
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


	public function detailsSolution90(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Solution90Jrs::searchById($id);
					$Solution90Jr = array();
					
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
							$statut1 = array();
							$statut1 = explode(' ',$result['statut']);
							
						$Solution90Jr =  array("idSolution90Jrs"=>$result['idSolution90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"solution"=>$result['solution'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$statut1[0],
						);
				}
				
				
            if(!empty($Solution90Jr)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($Solution90Jr['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $Solution90Jr['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $Solution90Jr['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $Solution90Jr['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $Solution90Jr['statut'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Solution </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $Solution90Jr['solution'] .  '</span>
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
	
	public function miseJourSolution90(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
			$id = $_POST['id'];
			
            $stmt = Solution90Jrs::searchById($id);
					$Solution90Jr = array();
					
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
							$statut1 = array();
							$statut1 = explode(' ',$result['statut']);
							
						$Solution90Jr =  array("idSolution90Jrs"=>$result['idSolution90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"solution"=>$result['solution'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$statut1[0],
						);
				}
				
				
            if(!empty($Solution90Jr)){
				
                $content = '
					
					<form action="'.App::url('ajax.Solution90Jrs.miseJourSolution90Edit') .'" id="form-miseJourSolution90Edit">
						<input type="hidden" id="idSolution90Jrs" value="'.$Solution90Jr['idSolution90Jrs'].'" />
						
						<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8"> Code Article </label>
									
									<input type="Text" class="form-control codeArticle90" id="codeArticle90" name="codeArticle90"  value="'.$Solution90Jr['codeArticle'].'"  readonly />
									
									<label for="form-field-8"> Designation </label>
									
									<input type="Text" class="form-control designation90" id="designation90" name="designation90"  value="'.$Solution90Jr['designation'].'"  readonly />
									
									<label for="form-field-8"> Prix valide </label>
									
									<input type="Text" class="form-control famille90" id="famille90" name="famille90"  value="'.$Solution90Jr['famille'].'"  readonly />
									
									<label for="form-field-8">Solution</label>

									<textarea class="form-control solution90" id="solution90Update" name="solution90"  placeholder="Description">'.$Solution90Jr['solution'].'</textarea>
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
					
						$( "#form-miseJourSolution90Edit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idSolution90Jrs").val();
							var url = $(this).attr("action");
							var codeArticle90 = $("#codeArticle90").val();
							var designation90 = $("#designation90").val();
							var famille90 = $("#famille90").val();
							var solution90 = $("#solution90Update").val();
								
								if (id != " " && url != " " && codeArticle90 != " "  && designation90 != " "  && famille90 != " " && solution90 != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeArticle90="+codeArticle90+"&designation90="+designation90+"&famille90="+famille90+"&solution90="+solution90,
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
	
 	public function miseJourSolution90Edit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['codeArticle90']) && isset($_POST['designation90']) && isset($_POST['famille90']) && isset($_POST['solution90'])){
			
            $id = $_POST['id'];
            $codeArticle90 = $_POST['codeArticle90'];
            $designation90 = $_POST['designation90'];
            $famille90 = $_POST['famille90'];
            $solution90 = $_POST['solution90'];
			
            if(!empty($_POST['id']) && !empty($_POST['codeArticle90']) && !empty($_POST['designation90']) && !empty($_POST['famille90']) && !empty($_POST['solution90'])){
				
					$stmt = Solution90Jrs::searchById($id);
					$Solution90Jr = array();
					
					while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
							$statut1 = array();
							$statut1 = explode(' ',$result['statut']);
							
						$Solution90Jr =  array("idSolution90Jrs"=>$result['idSolution90Jrs'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"solution"=>$result['solution'],
							"dateEntree"=>$result['dateEntree'],
							"statut"=>$statut1[0],
						);
				}
				
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($Solution90Jr)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addSolution90Jr = Solution90Jrs::save($codeArticle90,$designation90,$famille90,$solution90,date('Y-m-d',date_timestamp_get($Solution90Jr['dateEntree'])),$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'Solution90Jr','Modification',$solution90);
						
							if ($addSolution90Jr === true) {
								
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
	
	public function miseJourCcial(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
			$id = $_POST['id'];
			
            $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($accord)){
				
                $content = '
					
					<form action="'.App::url('ajax.accord.miseJourCcialEdit') .'" id="form-miseJourCcial">
						<input type="hidden" id="idAccord" value="'.$accord['idAccord'].'" />
						
						<div class="row">
								<div class="col-sm-12">
									
									<label for="form-field-8">Observation Commercial</label>

									<textarea class="form-control observationCcial" id="observationCcial" name="observationCcial"  placeholder="Description">'.$accord['observationCcial'].'</textarea>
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
					
						$( "#form-miseJourCcial" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAccord").val();
							var url = $(this).attr("action");
							var observationCcial = $("#observationCcial").val();
								
								if (id != " " && url != " " && observationCcial != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&observationCcial="+observationCcial,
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
	
 	public function miseJourCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['observationCcial'])){
			
            $id = $_POST['id'];
            $observationCcial = $_POST['observationCcial'];
			
            if(!empty($_POST['id']) && !empty($_POST['observationCcial'])){
				
                $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($accord)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
											
						$addAccord = Accord::miseJourCcial($observationCcial,$id);
						
						$addLogs = Logs::save($today,$user['idUser'],$id,'Accord','Modification',$observationCcial);
						
							if ($addAccord === true) {
								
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
	

	public function statutAccord(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($accord)){
					
						$addAccord = Accord::miseJourStatut($statut,$id);

							if ($addAccord === true) {
								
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
	
	public function miseJourAccordAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"login"=>$user['login'],
								);
				}
				
				
            if(!empty($accord)){
				
                $content = '
					
					<form action="'.App::url('ajax.accord.miseJourAccordAgenceEdit') .'" id="form-miseJourAccordAgenceEdit">
						<input type="hidden" id="idAccord" value="'.$accord['idAccord'].'" />
						
							<div class="row">
							<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<input type="Text" class="form-control" id="codeArtAccordEdit" name="codeArtAccord" value="'.$accord['codeArticle'].'"  placeholder="Entrer le code de l\'article" readonly />
											
							</div>
						
							<div class="col-sm-12">
								<label for="form-field-8">Designation Article</label>
							
								<input type="Text" class="form-control" id="designationAccordEdit" name="designationAccord" value="'.$accord['designation'].'"  placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Prix de gros Actuel</label>
							
								<input type="Text" class="form-control" id="prixGrosActuelEdit" name="prixGrosActuel" value="'.$accord['prixGrosActuel'].'"  placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Prix de demi Actuel</label>
							
								<input type="Text" class="form-control" id="prixDemiGrosActuelEdit" name="prixDemiGrosActuel" value="'.$accord['prixDemiGrosActuel'].'"  placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Pilote</label>
								
								<input type="Text" class="form-control" id="piloteAccordEdit" name="piloteAccord" value="'.$accord['pilote'].'"  placeholder="Entrer le nom du pilote"  />
								
								<label for="form-field-8">Client</label>
								
								<input type="Text" class="form-control" id="ClientAccordEdit" name="ClientAccord" value="'.$accord['client'].'"  placeholder="Entrer le nom du client"  />
								
								<label for="form-field-8"> Prix Souhaite </label>
								
								<input type="Text" class="form-control" id="prixSouhaiteEdit" name="prixSouhaite" value="'.$accord['prixSouhaite'].'"  placeholder="Entrer le prix souhaite par le client"  />
							</div>
							
							<div class="col-sm-12">
								
								<label for="form-field-8">Motivation du vendeur</label>
								
								<textarea class="form-control" id="motivationEdit" name="observation" placeholder="Description">'.$accord['motivationVendeur'].'</textarea>
								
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
					
					<script type="text/javascript">
					
						$( "#form-miseJourAccordAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAccord").val();
							var url = $(this).attr("action");
							var piloteAccordEdit = $("#piloteAccordEdit").val();
							var ClientAccordEdit = $("#ClientAccordEdit").val();
							var prixSouhaiteEdit = $("#prixSouhaiteEdit").val();
							var motivationEdit = $("#motivationEdit").val();
								
								if (id != "" && url != "" && piloteAccordEdit != ""  && ClientAccordEdit != ""  && prixSouhaiteEdit != ""  && motivationEdit != "" ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&piloteAccordEdit="+piloteAccordEdit+"&ClientAccordEdit="+ClientAccordEdit+"&prixSouhaiteEdit="+prixSouhaiteEdit+"&motivationEdit="+motivationEdit,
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
	
	public function miseJourAccordAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['piloteAccordEdit']) && isset($_POST['ClientAccordEdit']) && isset($_POST['prixSouhaiteEdit']) && isset($_POST['motivationEdit'])){
			
            $id = $_POST['id'];
            $piloteAccordEdit = $_POST['piloteAccordEdit'];
            $ClientAccordEdit = $_POST['ClientAccordEdit'];
            $prixSouhaiteEdit = $_POST['prixSouhaiteEdit'];
            $motivationEdit = $_POST['motivationEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['piloteAccordEdit']) && !empty($_POST['ClientAccordEdit']) && !empty($_POST['prixSouhaiteEdit']) && !empty($_POST['motivationEdit'])){
				
                $stmt = Accord::searchById($id);
				$accord = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$accord = array("idAccord"=>$result['idAccord'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"pilote"=>$result['pilote'],
							"client"=>$result['client'],
							"prixGrosActuel"=>$result['prixGrosActuel'],
							"prixDemiGrosActuel"=>$result['prixDemiGrosActuel'],
							"prixSouhaite"=>$result['prixSouhaite'],
							"motivationVendeur"=>$result['motivationVendeur'],
							"dateEntree"=>$result['dateEntree'],
							"dateAccord"=>$result['dateAccord'],
							"prixValide"=>$result['prixValide'],
							"valideur"=>$result['valideur'],
							"observation"=>$result['observation'],
							"observationCcial"=>$result['observationCcial'],
							"statut"=>$result['statut'],
							"idUser"=>$result['idUser'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($accord)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
											
						$addAccord = Accord::save($accord['codeArticle'],$accord['designation'],$piloteAccordEdit,$ClientAccordEdit,$accord['prixGrosActuel'],$accord['prixDemiGrosActuel'],$prixSouhaiteEdit,$motivationEdit,$today,$accord['idUser'],$id);
						
							if ($addAccord === true) {
								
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
	

	
}

?>