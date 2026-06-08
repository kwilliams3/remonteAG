<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\RelanceClt;
use Core\Database\Campagne;
use Core\Database\Logs;
use Core\Database\Representants1;
use Core\Database\Clients;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\Accord;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\CompteRendu;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Database\Articles;
use Core\Database\ArticlesPrix;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class CompteRenduController extends AppController{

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
		
		$stmtCompteRendu = CompteRendu::all();
		$compteRendus = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtCompteRendu, SQLSRV_FETCH_ASSOC)) {
			
			$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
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
			
			$privileges = 'Agence,Ld Alimentaire';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				// if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
			
					if($agenceUser['id'] == $agence['id']){
					
						$pers =  array("idCompteRendu"=>$result['idCompteRendu'],
							"dateEntree"=>$result['dateEntree'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"bonDeCommande"=>$result['bonDeCommande'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
						);
						
						$compteRendus[] = $pers;
					}
				// }
				
			 }else{
				 
				// if(strcmp('En Cours       ', $result['statut']) == 0 || $result['statut'] == NULL ){
				 
					$pers =  array("idCompteRendu"=>$result['idCompteRendu'],
							"dateEntree"=>$result['dateEntree'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"bonDeCommande"=>$result['bonDeCommande'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"login"=>$user1['login'],
						);
						
						$compteRendus[] = $pers;
					 
				// }
			 }
			
		}
			
		$this->render('compteRendu.index',compact('compteRendus'));
		
    }
	
	public function ajouterCompteRendu(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				 
			if(isset($_POST['codeArtCptRendu']) && isset($_POST['designationCptRendu']) && isset($_POST['familleCptRendu']) 
				&& isset($_POST['bonCdeCptRendu']) && isset($_POST['observationsCptRendu'])){
						
				$codeArtCptRendu = $_POST['codeArtCptRendu'];
				$designationCptRendu = $_POST['designationCptRendu'];
				$familleCptRendu = $_POST['familleCptRendu'];
				$bonCdeCptRendu = $_POST['bonCdeCptRendu'];
				$observationsCptRendu = $_POST['observationsCptRendu'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtCptRendu) && !empty($designationCptRendu) && !empty($familleCptRendu) && !empty($bonCdeCptRendu) 
					&& !empty($observationsCptRendu)){
					
					if (strcmp($codeArtCptRendu,'undefined') !== 0 && strcmp($designationCptRendu,'undefined') !== 0 && strcmp($familleCptRendu,'undefined') !== 0){
					
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
									
															//     save($dateEntree,$codeArticle,$designation,$famille,$bonDeCommande,$observations,$idUser,$idAgence,$id = null)
									$addCompteRendu = CompteRendu::save($today,$codeArtCptRendu,$designationCptRendu,$familleCptRendu,$bonCdeCptRendu,$observationsCptRendu,$user['idUser'],$user['agence']);
										if ($addCompteRendu === true) {
											$message = "L'enregistrement a bien ete effectué";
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
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
					$message = 'Veuillez renseigner les champs obligatoires ';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
        echo json_encode($result);
    }


	public function detailsCompteRendu(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

				$stmtCompteRendu = CompteRendu::searchById($id);
				$compteRendu = array();
				while ($result = sqlsrv_fetch_array($stmtCompteRendu, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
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
				
					$compteRendu =  array("idCompteRendu"=>$result['idCompteRendu'],
							"dateEntree"=>$result['dateEntree'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"bonDeCommande"=>$result['bonDeCommande'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"login"=>$user['login'],
						);
				}
				
				
            if(!empty($compteRendu)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($compteRendu['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $compteRendu['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $compteRendu['designation'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $compteRendu['famille'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Bon de Commande </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $compteRendu['bonDeCommande'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Observations </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $compteRendu['observations'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> User </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $compteRendu['login'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Site</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $compteRendu['agence'] .  '</span>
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
	
	public function miseJourCompteRendu(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
			$id = $_POST['id'];
			
                $stmtCompteRendu = CompteRendu::searchById($id);
				$compteRendu = array();
				while ($result = sqlsrv_fetch_array($stmtCompteRendu, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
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
				
					$compteRendu =  array("idCompteRendu"=>$result['idCompteRendu'],
							"dateEntree"=>$result['dateEntree'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"bonDeCommande"=>$result['bonDeCommande'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"login"=>$user['login'],
						);
				}
				
				
            if(!empty($compteRendu)){
				
                $content = '
					
					<form action="'.App::url('ajax.compteRendu.miseJourAgenceCompteRenduEdit') .'" id="form-miseJourCompteRenduAgence">
						<input type="hidden" id="idCompteRendu" value="'.$compteRendu['idCompteRendu'].'" />
						
						<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8"> Bon de commande </label>
									
									<input type="Text" class="form-control bonCdeCptRenduEdit" id="bonCdeCptRenduEdit" name="bonCdeCptRenduEdit"  value="'.$compteRendu['bonDeCommande'].'"  placeholder="Entrer le bon de commande " />
									
									<label for="form-field-8">Observations</label>

									<textarea class="form-control observationCptRenduEdit" id="observationCptRenduEdit" name="observationCptRenduEdit"  placeholder="Description">'.$compteRendu['observations'].'</textarea>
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
					
						$( "#form-miseJourCompteRenduAgence" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idCompteRendu").val();
							var url = $(this).attr("action");
							var bonCdeCptRenduEdit = $("#bonCdeCptRenduEdit").val();
							var observationCptRenduEdit = $("#observationCptRenduEdit").val();
								
								if (id != " " && url != " "  && bonCdeCptRenduEdit != " "  && observationCptRenduEdit != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&bonCdeCptRenduEdit="+bonCdeCptRenduEdit+"&observationCptRenduEdit="+observationCptRenduEdit,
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
	
 	public function miseJourAgenceCompteRenduEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['bonCdeCptRenduEdit']) && isset($_POST['observationCptRenduEdit'])){
			
            $id = $_POST['id'];
            $bonCdeCptRenduEdit = $_POST['bonCdeCptRenduEdit'];
            $observationCptRenduEdit = $_POST['observationCptRenduEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['bonCdeCptRenduEdit']) && !empty($_POST['observationCptRenduEdit'])){
				
                $stmtCompteRendu = CompteRendu::searchById($id);
				$compteRendu = array();
				while ($result = sqlsrv_fetch_array($stmtCompteRendu, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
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
				
					$compteRendu =  array("idCompteRendu"=>$result['idCompteRendu'],
							"dateEntree"=>$result['dateEntree'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"bonDeCommande"=>$result['bonDeCommande'],
							"observations"=>$result['observations'],
							"agence"=>$result['idAgence'],
							"login"=>$result['idUser'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($compteRendu)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
											//     save($dateEntree,$codeArticle,$designation,$famille,$bonDeCommande,$observations,$idUser,$idAgence,$id = null)
						$addCompteRendu = CompteRendu::save(date('Y-m-d',date_timestamp_get($compteRendu['dateEntree'])),$compteRendu['codeArticle'],$compteRendu['designation'],$compteRendu['famille'],$bonCdeCptRenduEdit,$observationCptRenduEdit,$compteRendu['login'],$compteRendu['agence'],$id);
						
							if ($addCompteRendu === true) {
								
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleCptRendu'])){
			
				$articleCptRendu = $_POST['articleCptRendu'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleCptRendu)){
					
					if (strcmp($articleCptRendu,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleCptRendu);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'];
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
										/*var_dump($article);
										var_dump($articleExists);
										die();*/
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article);
												
										
									}else{
										
										$message = 'L\'article n\'est pas disponible';
										$result = array("statuts" => 1, "mes" => $message);
										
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
	
	
}

?>