<?php

namespace Core\Controller;

use Core\Database\ArticlesDisponibles;
use Core\Database\AjustCde;
use Core\Database\User;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Database\RequeteVentes3Mois;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class AjustCdeController extends AppController{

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
		

		$stmtAjustCde = AjustCde::all();
		$ajustCdes = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtAjustCde, SQLSRV_FETCH_ASSOC)) {
			 
			 $privileges = 'Agence';
			  if(in_array($user['privilege'] ,explode(',',$privileges))) {
				  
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
						
					if($agenceUser['id'] == $agence['id']){
						
						 if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
								$pers = array(
									"id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"agence" => $agence['designation'],
									"login" => $user1['login'],
								);
								$ajustCdes[] = $pers;
								
						 }
					}
				  
			  }else{
				
				$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
					);
				}
				
				 // var_dump('Test01');
				 // var_dump($result['idAjustCde']);
				 // var_dump($user1);
				 // var_dump('Test02'); 
			
				$stmtAgence = Agence::searchById($user1['agence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
				 if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
				
					$pers = array(
								"id" => $result['idAjustCde'],
								"dateEntree" => $result['dateEntree'],
								"codeArticle" => $result['code'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"qtiteProd" => $result['qtiteProd'],
								"qtiteAjust" => $result['qtiteAjust'],
								"motifAjust" => $result['motifAjust'],
								"pilote" => $result['pilote'],
								"statut" => $result['statut'],
								"commentaireCcial" => $result['commentaireCcial'],
								"commentaireAchat" => $result['commentaireAchat'],
								"agence" => $agence['designation'],
								"login" => $user1['login'],
							);
							
						$ajustCdes[] = $pers;
				 }
				 
				
			}
		}
		
		// die();
			
        $this->render('ajustCde.index',compact('ajustCdes'));
	
		}
		
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleAjustCde'])){
			
				$articleAjustCde = $_POST['articleAjustCde'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleAjustCde)){
					
					if (strcmp($articleAjustCde,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleAjustCde);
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
							
							 // var_dump($articleExists);
							 // die();
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
										
										$stmtAgence = Agence::searchById($user['agence']);
										$agence = array();
										while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
											$agence = array(
												"id" => $result2['idAgence'],
												"designation" => $result2['designation'],
												"objectif" => $result2['objectif'],
												"nomMag" => $result2['nomMag'],
											);
										}
															
									if (!empty($articleExists)){
										
										$stmtRequeteVentes3Mois = RequeteVentes3Mois::SelectByAgenceCde($articleExists['CODE'],$agence['nomMag']);
		
										$QteArt = 0;
										while ($result3 = sqlsrv_fetch_array($stmtRequeteVentes3Mois, SQLSRV_FETCH_ASSOC)) {
											
											$QteArt = $QteArt + $result3['QTE'];
											
										}
										
										$stmtArticleDispo = ArticlesDisponibles::SelectByArticle($articleExists['CODE']);
		
										$QteArtDispo = '';
										while ($result4 = sqlsrv_fetch_array($stmtArticleDispo, SQLSRV_FETCH_ASSOC)) {
											
											$QteArtDispo = $QteArtDispo.'_'.$result4['QTE EN PRODUCTION'].'_'.$result4['STOCK_Total_DATE'];
											
										}
										
										if(empty($QteArtDispo)){
											
											$QteArtDispo = '_1_1';
										}
										
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "QteArtDispo" => $QteArtDispo, "QteArt" => $QteArt);
												
										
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

    public function ajouterajustCde()
    {
        header('content-type: application/json');
        $result = [];
		
			// var_dump((int)$_POST['ventes3Mois']);
			// die();
					
            if(isset($_POST['codeArtAjust']) && !empty($_POST['codeArtAjust']) && isset($_POST['designationArtAjust']) 
				&& !empty($_POST['designationArtAjust']) && isset($_POST['familleArtAjust']) && !empty($_POST['familleArtAjust']) 
			&& isset($_POST['piloteArtAjust']) && !empty($_POST['piloteArtAjust']) && isset($_POST['qtiteProdArtAjust']) 
			&& !empty($_POST['qtiteProdArtAjust']) && isset($_POST['qtiteArtAjust']) && !empty($_POST['qtiteArtAjust']) 
			&& isset($_POST['justificatifAjust']) && !empty($_POST['justificatifAjust']) && isset($_POST['ventes3Mois']) 
			&& is_numeric($_POST['ventes3Mois']) && isset($_POST['qtiteArtReajuster']) && !empty($_POST['qtiteArtReajuster'])) {

					$codeArtAjust = explode(" ",$_POST['codeArtAjust']);
					$designationArtAjust = $_POST['designationArtAjust'];
					$familleArtAjust = $_POST['familleArtAjust'];
					$piloteArtAjust = $_POST['piloteArtAjust'];
					$qtiteProdArtAjust = $_POST['qtiteProdArtAjust'];
					$qtiteArtAjust = $_POST['qtiteArtAjust'];
					$justificatifAjust = $_POST['justificatifAjust'];
					$ventes3Mois = $_POST['ventes3Mois'];
					$qtiteArtReajuster = $_POST['qtiteArtReajuster'];
					
					// var_dump($ventes3Mois);
					// die();
					
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
						
						if (strcmp($designationArtAjust,'undefined') !== 0){
					
						$stmt = AjustCde::searchArticle($codeArtAjust[0]);
						
							$ajusteCdeExists = array();
							$pers = array();
							
							while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
								
								$stmtUser = User::searchById($result['idUser']);
								$userTest = array();
								while ($resultUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)){
									$userTest = array("idUser"=>$resultUser['idUser'],
										"login"=>$resultUser['login'],
										"agence"=>$resultUser['agence'],
									);
								}
								
								$stmtAgence = Agence::searchById($userTest['agence']);
								$agence = array();
								while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
									$agence = array(
										"id" => $result2['idAgence'],
										"designation" => $result2['designation'],
									);
								}
							
								$pers = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"ventes3Mois" => $result['ventes3Mois'],
									"user" => $userTest['login'],
									"agence" => $agence['id'],
									);
									
									$ajusteCdeExists[] = $pers;
							}
							
								if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
									
									if (!empty($ajusteCdeExists)){
									
									$verif = false;
										for($i = 0; $i < sizeof($ajusteCdeExists);$i++){
											if($ajusteCdeExists[$i]['agence'] == $user['agence']){
												$verif = true;
											}
										}
									
									if($verif == false){
										
										$addAjustCde = AjustCde::save($today,$codeArtAjust[0],$designationArtAjust,$familleArtAjust,$ventes3Mois,$qtiteProdArtAjust,$qtiteArtAjust,$justificatifAjust,$piloteArtAjust,$qtiteArtReajuster,$user['idUser']);

											if ($addAjustCde === true) {
												$message = "la commande a bien ete enregistre";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}
										
									}else{
										
										$message = 'Cette article est deja en cours de traitement';
										$result = array("statuts" => 1, "mes" => $message);
										
									}
									
									
								}else{
								
									$addAjustCde = AjustCde::save($today,$codeArtAjust[0],$designationArtAjust,$familleArtAjust,$ventes3Mois,$qtiteProdArtAjust,$qtiteArtAjust,$justificatifAjust,$piloteArtAjust,$qtiteArtReajuster,$user['idUser']);

										if ($addAjustCde === true) {
											$message = "la commande a bien ete enregistre";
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
							
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 2,"mes" => $message);
							
						}
						

            }else{
                $message = "Veuillez renseigner les champs obligatoires 22222 ";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }
	
	public function detailAjustCde(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = AjustCde::searchById($id);
				$ajustCde = array();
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
					      $ajustCde = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"ventes3Mois" => $result['ventes3Mois'],
									"agence" => $agence['designation'],
								);
				}
				
            if(!empty($ajustCde)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($ajustCde['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $ajustCde['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $ajustCde['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Ventes 3 Mois </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['ventes3Mois'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Pilote </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['pilote'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite en production </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['qtiteProd'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Quantite propose</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['qtiteAjust'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Justificatifs</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['motifAjust'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['statut'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Commentaire CCIAL </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['commentaireCcial'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Commentaire Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $ajustCde['commentaireAchat'].  '</span>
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
	
	public function updateAjustCde(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = AjustCde::searchById($id);
				$ajustCde = array();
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
					      $ajustCde = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"agence" => $agence['designation'],
								);
				}
                

				
				if(!empty($ajustCde)){
					
						$content = '
					
					<form action="'. App::url("ajax.ajustCde.miseJourAjustCdeEdit").'" class="form-miseJourAjustCdeEdit2">
						<input type="hidden" id="idAjustCde" value="'.$ajustCde['id'].'" />
							<div class="row">
						<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<input type="Text" class="form-control" id="codeAjustEdit" name="codeAjust"  value="'.$ajustCde['codeArticle'].'" placeholder="Entrer code l\'article" readonly />
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationAjustEdit" name="designationAjust"  value="'.$ajustCde['designation'].'" placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleAjustEdit" name="familleAjust"  value="'.$ajustCde['famille'].'" placeholder="Entrer la famille de l\'article" readonly />
								
								<label for="form-field-8">Pilote</label>
								
								<input type="Text" class="form-control" id="piloteAjustEdit" name="piloteAjust"  value="'.$ajustCde['pilote'].'" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Quantite en production</label>
								
								<input type="Text" class="form-control" id="qtiteProdAjustEdit" name="qtiteProdAjust"  value="'.$ajustCde['qtiteProd'].'" placeholder="Entrer le prix" readonly/>
								
								<label for="form-field-8">Quantite propose</label>
								
								<input type="Text" class="form-control" id="qtitePropAjustEdit" name="qtitePropAjust"  value="'.$ajustCde['qtiteAjust'].'" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Justificatifs</label>
									
									<textarea class="form-control" id="motifAjustEdit" name="motifAjust" placeholder="Description"> '.$ajustCde['motifAjust'].'</textarea>
									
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
					
						$( ".form-miseJourAjustCdeEdit2" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAjustCde").val();
							var url = $(this).attr("action");
							var codeAjust = $("#codeAjustEdit").val();
							var designationAjust = $("#designationAjustEdit").val();
							var familleAjust = $("#familleAjustEdit").val();
							var piloteAjust = $("#piloteAjustEdit").val();
							var qtiteProdAjust = $("#qtiteProdAjustEdit").val();
							var qtitePropAjust = $("#qtitePropAjustEdit").val();
							var motifAjust = $("#motifAjustEdit").val();
							
								
							if (id != " " && url != " " && codeAjust != " " && designationAjust != " " && familleAjust != " " && piloteAjust != " " && qtiteProdAjust != " " && qtitePropAjust != " " && motifAjust != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeAjust="+codeAjust+"&designationAjust="+designationAjust+"&familleAjust="+familleAjust+"&piloteAjust="+piloteAjust+"&qtiteProdAjust="+qtiteProdAjust+"&qtitePropAjust="+qtitePropAjust+"&motifAjust="+motifAjust,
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
	
    public function miseJourAjustCdeEdit(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['codeAjust']) && !empty($_POST['codeAjust']) && isset($_POST['designationAjust']) && !empty($_POST['designationAjust']) && isset($_POST['familleAjust']) && !empty($_POST['familleAjust']) && isset($_POST['piloteAjust']) && !empty($_POST['piloteAjust']) && isset($_POST['qtiteProdAjust']) && !empty($_POST['qtiteProdAjust']) && isset($_POST['qtitePropAjust']) && !empty($_POST['qtitePropAjust']) && isset($_POST['motifAjust']) && !empty($_POST['motifAjust'])) {

            $codeAjust = ($_POST['codeAjust']);
            $designationAjust = ($_POST['designationAjust']);
            $familleAjust = $_POST['familleAjust'];
            $piloteAjust = $_POST['piloteAjust'];
            $qtiteProdAjust = $_POST['qtiteProdAjust'];
            $qtitePropAjust = $_POST['qtitePropAjust'];
            $motifAjust = $_POST['motifAjust'];
            $id = $_POST['id'];
			
			
			// var_dump($codeAjust);
			// var_dump($designationAjust);
			// var_dump($familleAjust);
			// var_dump($piloteAjust);
			// var_dump($qtiteProdAjust);
			// var_dump($qtitePropAjust);
			// var_dump($motifAjust);
			
            // $addUpdate = false;

            $stmt = AjustCde::searchById($id);
				$ajustCde = array();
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
					      $ajustCde = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"agence" => $agence['designation'],
								);
				}

            if(!empty($ajustCde)){
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				//var_dump($ajustCde);
						
			    $addUpdate = AjustCde::save(date('d-m-Y',date_timestamp_get($ajustCde['dateEntree'])),$codeAjust,$designationAjust,$familleAjust,$qtiteProdAjust,$qtitePropAjust,$motifAjust,$piloteAjust,$user['idUser'],$ajustCde['id']);
                //$addUpdate = TacheCheck::save($designation,$heure,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de la tache a ete bien enregistre";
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
	
	public function miseJourAJustAchat(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				 $stmt = AjustCde::searchById($id);
				$ajustCde = array();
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
					      $ajustCde = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"bonCmdImport" => $result['bonCmdImport'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"agence" => $agence['designation'],
								);
				}
				
				if(!empty($ajustCde)){
					
						$content = '
					
					<form action="'. App::url("ajax.ajustCde.miseJourAJustAchatEdit").'" id="form-miseJourAJustAchatEdit">
						<input type="hidden" id="idAjustCde" value="'.$ajustCde['id'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Bon Commande Import</label>
									
									<input class="form-control" id="bonCmdImport" name="bonCmdImport" type="text" value="'.$ajustCde['bonCmdImport'].'" placeholder="entrez le code le bon de commande a l\'import" />
									
								</div>
								
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation Achat</label>

									<textarea class="form-control obsAjustAchat" id="obsAjustAchat" name="obsAjustAchat"  placeholder="Description">'.$ajustCde['commentaireAchat'].'</textarea>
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
					
						$( "#form-miseJourAJustAchatEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idAjustCde").val();
							var url = $(this).attr("action");
							var obsAjustAchat = $("#obsAjustAchat").val();
							var bonCmdImport = $("#bonCmdImport").val();
								
								if (id != " " && url != " " && bonCmdImport != " " && obsAjustAchat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsAjustAchat="+obsAjustAchat+"&bonCmdImport="+bonCmdImport,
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
	
	public function miseJourAJustAchatEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsAjustAchat']) && isset($_POST['bonCmdImport'])){
				
            $id = $_POST['id'];
            $obsAjustAchat = $_POST['obsAjustAchat'];
            $bonCmdImport = $_POST['bonCmdImport'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsAjustAchat']) && !empty($_POST['bonCmdImport'])){
				
				$stmt = AjustCde::searchById($id);
				$ajustCde = array();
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
					      $ajustCde = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"agence" => $agence['designation'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($ajustCde)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addAjustCde = AjustCde::miseJourAchat($bonCmdImport,$obsAjustAchat,$id);
						
						if(!empty($bonCmdImport)){
							
							$addAjustCde = AjustCde::miseJourStatut('Termine',$id);
							
						}
						
							if ($addAjustCde === true) {
								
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
	
	public function statutAjustCde(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = AjustCde::searchById($id);
				$ajustCde = array();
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
					      $ajustCde = array("id" => $result['idAjustCde'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['code'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"qtiteProd" => $result['qtiteProd'],
									"qtiteAjust" => $result['qtiteAjust'],
									"motifAjust" => $result['motifAjust'],
									"pilote" => $result['pilote'],
									"statut" => $result['statut'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"agence" => $agence['designation'],
								);
				}
				
				if(!empty($ajustCde)){
						$addVeille = AjustCde::miseJourStatut($statut,$id);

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

    public function deleteAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtAgence = Agence::searchById($id);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result['idAgence'],
                    "titre" => $result['titre'],
                );
            }
            if(!empty($agence)){
                $addUpdate = Agence::delete($id);

                if ($addUpdate == TRUE) {
                    $message = "La suppression a ete bien effectue";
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
	
	public function articlesDispo(){	
	//condition afficher la page d'erreur
	
	// ruptures du magasin M100
        $stmtArticleDispo = ArticlesDisponibles::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtArticleDispo) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$articleDispos = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtArticleDispo, SQLSRV_FETCH_ASSOC)) {
					
						$pers =  array("CODE_ART"=>$result['CODE_ART'],
								"DESIGNATION"=>$result['DESIGNATION'],
								"FAMILLE"=>$result['FAMILLE'],
								"DATE DERNIER RECEPT"=>$result['DATE DERNIER RECEPT'],
								"DATE_RECEP"=>$result['DATE_RECEP'],
								"DERNIERE RECEPTION"=>$result['DERNIERE RECEPTION'],
								"STOCK MAG"=>$result['STOCK MAG'],
								"QTE EN PRODUCTION"=>$result['QTE EN PRODUCTION'],
								"STOCK_Total_DATE"=>$result['STOCK_Total_DATE'],
							);
						
						$articleDispos[] = $pers;
					
				}

				$this->render('AjustCde.articlesDispo',compact('articleDispos'));
						
			}

    }

}

?>