<?php

namespace Core\Controller;

use Core\Database\Top100Ventes;
use Core\Database\ArticlesDispoReseau;
use Core\Database\ArticlesDispoAgence;
use Core\Database\User;
use Core\Database\PrdtsFocus;
use Core\Database\Rupture;
use Core\Database\RupturesMagReq;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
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

class PrdtsFocusController extends AppController{

   public function index(){
				
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];
		
        $stmtPrdtsFocus = PrdtsFocus::all();
        $prdtsFocus = array();
		
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtPrdtsFocus, SQLSRV_FETCH_ASSOC)) {
			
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
				     
					$pers =  array("idPrdtsFocus"=>$result['idPrdtsFocus'],
						"codeX3"=>$result['codeX3'],
						"designation"=>$result['designation'],
						"famille"=>$result['famille'],
						"dateEntree"=>$result['dateEntree'],
						"observations"=>$result['observations'],
						"agence"=>$agence['designation'],
						"statut"=>$result['designation'],
						"login"=>$user1['login'],
					);
					
					$prdtsFocus[] = $pers;
					
		}

        $this->render('prdtsFocus.index',compact('prdtsFocus'));
		
    }
	
	public function archives(){
		
		$stmtRupturesArchives = Rupture::all();
        $rupturesArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRupturesArchives, SQLSRV_FETCH_ASSOC)) {
			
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
				
							$pers =  array("idRupture"=>$result['idRupture'],
										"codeArticle"=>$result['codeArticle'],
										"designation"=>$result['designation'],
										"dateEntree"=>$result['dateEntree'],
										"famille"=>$result['famille'],
										"observationGesnat"=>$result['observationGesnat'],
										"observationChef"=>$result['observationChef'],
										"observation"=>$result['observation'],
										"statut"=>$result['statut'],
										"agence"=>$agence['designation'],
										"login"=>$agence['login'],
								); 
							
							$rupturesArchives[] = $pers;
				 
					}
			}
		
		$this->render('ruptures.archives',compact('rupturesArchives'));
		
	}
	
	public function detailPrdtsFocus(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];
			
                $stmt = PrdtsFocus::searchById($id);
				$prdtFocus = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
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
						 
						$prdtFocus =  array("idPrdtsFocus"=>$result['idPrdtsFocus'],
							"codeX3"=>$result['codeX3'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"statut"=>$result['designation'],
							"login"=>$user1['login'],
						);
						
					
					}
				
				
            if(!empty($prdtFocus)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($prdtFocus['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> User </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prdtFocus['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prdtFocus['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $prdtFocus['codeX3'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtFocus['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtFocus['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observations </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $prdtFocus['observations'] .  '</span>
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
	
	public function miseJourPrdtsFocus(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

				$stmt = PrdtsFocus::searchById($id);
				$prdtFocus = array();
				
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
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
						 
						$prdtFocus =  array("idPrdtsFocus"=>$result['idPrdtsFocus'],
							"codeX3"=>$result['codeX3'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"statut"=>$result['designation'],
							"login"=>$user1['login'],
						);
						
					
					}
				
				
            if(!empty($prdtFocus)){
				
                $content = '
					
					<form action="'.App::url('ajax.prdtsFocus.miseJourPrdtsFocusEdit') .'" id="form-miseJourPrdtsFocusEdit">
						<input type="hidden" id="idPrdtsFocus" value="'.$prdtFocus['idPrdtsFocus'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsPrdtsFocusEdit" id="obsPrdtsFocusEdit" name="obsPrdtsFocusEdit"  placeholder="Description">'.$prdtFocus['observations'].'</textarea>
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
					
						$( "#form-miseJourPrdtsFocusEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPrdtsFocus").val();
							var url = $(this).attr("action");
							var obsPrdtsFocusEdit = $("#obsPrdtsFocusEdit").val();
								
								if (id != " " && url != " " && obsPrdtsFocusEdit != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsPrdtsFocusEdit="+obsPrdtsFocusEdit,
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
	
	public function miseJourPrdtsFocusEdit(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['obsPrdtsFocusEdit']) && !empty($_POST['obsPrdtsFocusEdit']) && isset($_POST['id']) && !empty($_POST['id'])) {

            $obsPrdtsFocusEdit = ($_POST['obsPrdtsFocusEdit']);
            $id = $_POST['id'];

            $addUpdate = false;
			
			$stmt = PrdtsFocus::searchById($id);
			$prdtFocus = array();

            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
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
						 
						$prdtFocus =  array("idPrdtsFocus"=>$result['idPrdtsFocus'],
							"codeX3"=>$result['codeX3'],
							"designation"=>$result['designation'],
							"famille"=>$result['famille'],
							"dateEntree"=>$result['dateEntree'],
							"observations"=>$result['observations'],
							"agence"=>$agence['designation'],
							"statut"=>$result['designation'],
							"login"=>$user1['login'],
							"idUser"=>$result['idUser'],
						);
						
					
					}

            if(!empty($prdtFocus)){
				
									//	($codeArticle,$designation,$famille,$observation,$dateEntree,$idUser,$id = null)
				
                $addUpdate = PrdtsFocus::save($prdtFocus['codeX3'],$prdtFocus['designation'],$prdtFocus['famille'],$obsPrdtsFocusEdit,date('d-m-Y',date_timestamp_get($prdtFocus['dateEntree'])),$prdtFocus['idUser'],$prdtFocus['idPrdtsFocus']);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de l'agence a ete bien enregistre";
                    $result = array("statuts" => 0, "mes" => $message);
                } else {
                    $message = "Erreur lors de l'enregistrement";
                    $result = array("statuts" => 1, "mes" => $message);
                }
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, r�essayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function ajouterPrdtsFocus(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				// var_dump('Test de fonctionnement');
				
				/*    'codeArtPrdtsFocus='+codeArtPrdtsFocus+'&designationArtPrdtsFocus='+designationArtPrdtsFocus
				   +'&familleArtPrdtsFocus='+familleArtPrdtsFocus+'&observationPrdtsFocus='+observationPrdtsFocus, */
				
			if(isset($_POST['codeArtPrdtsFocus']) && isset($_POST['designationArtPrdtsFocus']) 
				&& isset($_POST['familleArtPrdtsFocus']) && isset($_POST['observationPrdtsFocus'])){
					
				// var_dump('Test de fonctionnement 01 ');
				
				$codeArtPrdtsFocus = explode(" ",$_POST['codeArtPrdtsFocus']);
				$designationArtPrdtsFocus = $_POST['designationArtPrdtsFocus'];
				$familleArtPrdtsFocus = $_POST['familleArtPrdtsFocus'];
				$observationPrdtsFocus = $_POST['observationPrdtsFocus'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// var_dump('Test de fonctionnement');
				
				// enregistre les ruptures des articles 
				if(!empty($codeArtPrdtsFocus) && !empty($designationArtPrdtsFocus) && !empty($familleArtPrdtsFocus) && !empty($observationPrdtsFocus)){
					
					if (strcmp($designationArtPrdtsFocus,'undefined') !== 0){
					
						$stmt = PrdtsFocus::searchArticle($codeArtPrdtsFocus[0]);
							$prdtsFocusExists = array();
							$pers = array();
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							
								$pers =  array("idPrdtsFocus"=>$result['idPrdtsFocus'],
										"codeX3"=>$result['codeX3'],
										"designation"=>$result['designation'],
										"famille"=>$result['famille'],
										"dateEntree"=>$result['dateEntree'],
										"observations"=>$result['observations'],
										"statut"=>$result['statut'],
										"idUser"=>$result['idUser'],
									);
									
									$prdtsFocusExists[] = $pers;
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								if (!empty($prdtsFocusExists)){
								
								$verif = false;
									for($i = 0; $i < sizeof($prdtsFocusExists);$i++){
										if($prdtsFocusExists[$i]['idUser'] == $user['idUser']){
											$verif = true;
										}
									}
									
								if($verif == false){
															//	($codeArticle,$designation,$famille,$observation,$dateEntree,$idUser,$id = null)
										$addPrdtFocus = PrdtsFocus::save($codeArtPrdtsFocus[0],$designationArtPrdtsFocus,$familleArtPrdtsFocus,$observationPrdtsFocus,$today,$user['idUser']);
											if ($addPrdtFocus === true) {
												$message = "L'article a bien été enregistré";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}	
									
									}else{
										
										$message = 'Cette article a deja ete saisie ';
										$result = array("statuts" => 1, "mes" => $message);
										
									}
									
							} else {
									
										//	($codeArticle,$designation,$famille,$observation,$dateEntree,$idUser,$id = null)
										$addPrdtFocus = PrdtsFocus::save($codeArtPrdtsFocus[0],$designationArtPrdtsFocus,$familleArtPrdtsFocus,$observationPrdtsFocus,$today,$user['idUser']);
									
									if ($addPrdtFocus === true) {
										$message = 'L\'article a bien été enregistré';;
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articlePrdtsFocus'])){
			
				$articlePrdtsFocus = $_POST['articlePrdtsFocus'];
				
				// enregistre les ruptures des articles 
				if(!empty($articlePrdtsFocus)){
					
					if (strcmp($articlePrdtsFocus,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articlePrdtsFocus);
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
	
	public function statutRupture(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"login"=>$user['login'],
								);
				}
				
				if(!empty($rupture)){
						$addRupture = Rupture::miseJourStatut($statut,$id);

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
	
	public function miseJourRupture(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureAchat') .'" id="form-miseJourRuptureAchat">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Bon de commande</label>
									
									<input type="Text" class="form-control bonCdeAchat" id="bonCdeAchat" name="bonCde" value="'.$rupture['bonCde'].'" placeholder="Entrer le numero bon de commande" />
									
									<label for="form-field-8">Date arrivee Provisoire</label>
									
									<input type="date" class="form-control dateProvisoireAchat" id="dateProvisoireAchat" value="'.$dateProv.'" name="dateProvisoire" placeholder="Entrer la date" />
									
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureAchat" id="obsRuptureAchat" name="obsRupture"  placeholder="Description">'.$rupture['observation'].'</textarea>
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
					
						$( "#form-miseJourRuptureAchat" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var bonCdeAchat = $("#bonCdeAchat").val();
							var dateProvisoireAchat = $("#dateProvisoireAchat").val();
							var obsRuptureAchat = $("#obsRuptureAchat").val();
								
								if (id != " " && url != " " && obsRuptureAchat != " " && bonCdeAchat != " " && dateProvisoireAchat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&bonCdeAchat="+bonCdeAchat+"&dateProvisoireAchat="+dateProvisoireAchat+"&obsRuptureAchat="+obsRuptureAchat,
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
	
	public function miseJourRuptureStock(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureGesnat') .'" id="form-miseJourRuptureGesnat">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureGesnat" id="obsRuptureGesnat" name="obsRupture"  placeholder="Description">'.$rupture['observationGesnat'].'</textarea>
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
					
						$( "#form-miseJourRuptureGesnat" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var obsRuptureGesnat = $("#obsRuptureGesnat").val();
								
								if (id != " " && url != " " && obsRuptureGesnat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRuptureGesnat="+obsRuptureGesnat,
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
	
	public function miseJourRuptureChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Rupture::searchById($id);
				$rupture = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$rupture = array("idRupture"=>$result['idRupture'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"dateEntree"=>$result['dateEntree'],
							"observation"=>$result['observation'],
							"bonCde"=>$result['bonCde'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"observationGesnat"=>$result['observationGesnat'],
							"observationChef"=>$result['observationChef'],
							"dateProvisoire"=>$result['dateProvisoire'],
							"login"=>$user['login'],
								);
				}
				
				$dateProv = "";
				
				if(!empty($rupture['dateProvisoire'])){
					$dateProv = date('Y-m-d',date_timestamp_get($rupture['dateProvisoire']));
				}
				
				
            if(!empty($rupture)){
				
                $content = '
					
					<form action="'.App::url('ajax.ruptures.miseJourRuptureChefLigneEdit') .'" id="form-miseJourRuptureChefLigne">
						<input type="hidden" id="idRupture" value="'.$rupture['idRupture'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsRuptureChefLigne" id="obsRuptureChefLigne" name="obsRupture"  placeholder="Description">'.$rupture['observationChef'].'</textarea>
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
					
						$( "#form-miseJourRuptureChefLigne" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idRupture").val();
							var url = $(this).attr("action");
							var obsRuptureChefLigne = $("#obsRuptureChefLigne").val();
							
								if (id != " " && url != " " && obsRuptureChefLigne != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsRuptureChefLigne="+obsRuptureChefLigne,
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
	
 public function RupturesM100(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesM100 = RupturesMagReq::RupturesMagM100();
		
		if(strcmp('Non Connection',(string)$stmtRupturesM100) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesM100, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['Magasin'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesM100',compact('rupturesMags'));
						
			}

    }
	
	public function RupturesM120(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesM120 = RupturesMagReq::RupturesMagM120();
		
		if(strcmp('Non Connection',(string)$stmtRupturesM120) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesM120, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['MAGASIN CENTRAL'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesM120',compact('rupturesMags'));
						
			}

    }
	
	public function RupturesM20(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesM20 = RupturesMagReq::RupturesMagM20();
		
		if(strcmp('Non Connection',(string)$stmtRupturesM20) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesM20, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['Magasin'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesM20',compact('rupturesMags'));
						
			}

    }
	
	public function RupturesPK5(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtRupturesPK5 = RupturesMagReq::RupturesMagPk5();
		
		if(strcmp('Non Connection',(string)$stmtRupturesPK5) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$rupturesMags = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtRupturesPK5, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Magasin"=>$result['Magasin'],
								"QUANTITE VENDUE MENSUELLE"=>$result['QUANTITE VENDUE MENSUELLE'],
								"dateDernierRecept"=>$result['DATE DERNIER RECEPT'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$rupturesMags[] = $pers;
					
				}

				$this->render('ruptures.rupturesPK5',compact('rupturesMags'));
						
			}

    }
	
	// Top 100 ventes
	
	public function tops100Ventes(){
		
        $stmtTop100Ventes = Top100Ventes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtTop100Ventes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$tops100 = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTop100Ventes, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("ANNEE"=>$result['ANNEE'],
								"MOIS"=>$result['MOIS'],
								"REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
								"QTE_VENDU_MOIS_DERNIER"=>$result['QTE_VENDU_MOIS_DERNIER'],
								"STOCK_DATE"=>$result['STOCK_DATE'],
								"DERNIER_RECEPTION"=>$result['DERNIER_RECEPTION'],
								"DATE DERNIER RECEPTION"=>$result['DATE DERNIER RECEPTION'],
								"QTE_PRODUCTION"=>$result['QTE_PRODUCTION'],
							);
						
						$tops100[] = $pers;
					
				}

				$this->render('ruptures.tops100Ventes',compact('tops100'));
						
			}

    }
	
	
	// Articles disponible Reseau
	
	public function ArticlesDispoReseau(){
		
		if(isset($_POST['varFamille']) && !empty($_POST['varFamille'])){
				
				$varFamille = $_POST['varFamille'];
				$contentArticlesDispo = '';
				
				
				$session = new Session();
				$session->write('varFamille',$varFamille);
				
				$stmtFamilleArticles = ArticlesDispoReseau::SelectFamille();
		
				$familles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtFamilleArticles, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"FAMILLE"=>$result['FAMILLE'],
						);
					
					$familles[] = $pers;		
					
				}
				
				
				$stmtArticlesDispoReseau = ArticlesDispoReseau::SelectAll($varFamille);
		
				if(strcmp('Non Connection',(string)$stmtArticlesDispoReseau) == 0){
					
						$montantVentes = 1;
						$montantVentesAll = 1;
						$objectifAgences = 1;
						
						$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
				
					}else{
						
						$ArticlesDispoReseau = array();
						$pers = array();
						while ($result = sqlsrv_fetch_array($stmtArticlesDispoReseau, SQLSRV_FETCH_ASSOC)) {
						
								$pers =  array("type"=>$result['type'],
										"origine"=>$result['origine'],
										"ref"=>$result['ref'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"FAMILLE"=>$result['FAMILLE'],
										"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
										"STOCK_DATE"=>$result['STOCK_DATE'],
										"objectif_stock_mensuel_reseau"=>$result['objectif_stock_mensuel_reseau'],
										"objectif_stock"=>$result['objectif_stock'],
										"Taux disponibilite"=>$result['Taux disponibilite'],
										"qte_production"=>$result['qte_production'],
										"Dernier_reception_MAG_CENT"=>$result['Dernier_reception_MAG_CENT'],
										"Date_derner_recep_MAG_C"=>$result['Date_derner_recep_MAG_C'],
										"QTE_a_commander"=>$result['QTE_a_commander'],
									);
								
								$ArticlesDispoReseau[] = $pers;
							
						}

						$this->render('ruptures.ArticlesDispoReseau',compact('ArticlesDispoReseau','familles'));
								
					}
						
						
			}else{
				
				$stmtFamilleArticles = ArticlesDispoReseau::SelectFamille();
		
				$familles = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtFamilleArticles, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"FAMILLE"=>$result['FAMILLE'],
						);
					
					$familles[] = $pers;		
					
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('ruptures.ArticlesDispoReseau',compact('ArticlesDispoReseau','familles'));
				
			}

     }
	
	// Articles disponible agences
	
	public function ArticlesDispoAgence(){
		
		if(isset($_POST['varAgence']) && !empty($_POST['varAgence'])){
				
			$varAgence = $_POST['varAgence'];
			$contentArticlesDispo = '';
			
			
			$session = new Session();
			$session->write('varAgence',$varAgence);
			
			$stmtAgence = ArticlesDispoAgence::SelectAgence();
	
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
			
				$pers =  array(
						"INTITULE"=>$result['INTITULE'],
					);
				
				$agences[] = $pers;		
				
			}
		
        $stmtArticlesDispoAgence = ArticlesDispoAgence::SelectAll($varAgence);
		
		if(strcmp('Non Connection',(string)$stmtArticlesDispoAgence) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$ArticlesDispoAgence = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtArticlesDispoAgence, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("type"=>$result['type'],
								"origine"=>$result['origine'],
								"REFERENCE"=>$result['REFERENCE'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"REGION"=>$result['REGION'],
								"Famille_Fiche_PDG"=>$result['Famille_Fiche_PDG'],
								"INTITULE"=>$result['INTITULE'],
								"Objectif_Mensuel"=>$result['Objectif_Mensuel'],
								"objectif_stock"=>$result['objectif_stock'],
								"Taux disponibilite"=>$result['Taux disponibilite'],
								"STOCK_date"=>$result['STOCK_date'],
								"Qte_a_commander"=>$result['Qte_a_commander'],
							);
						
						$ArticlesDispoAgence[] = $pers;
					
				}

				$this->render('ruptures.ArticlesDispoAgence',compact('ArticlesDispoAgence','agences'));
						
			}

    }else{
				
				$stmtAgence = ArticlesDispoAgence::SelectAgence();
	
				$agences = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"INTITULE"=>$result['INTITULE'],
						);
					
					$agences[] = $pers;		
					
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('ruptures.ArticlesDispoAgence',compact('ArticlesDispoAgence','agences'));
				
			}
	}
	
}

?>