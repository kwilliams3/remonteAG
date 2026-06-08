<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Articles;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\Logs;
use Core\Database\Promotion;
use Core\Database\ClientChantier;
use Core\Database\Prospection;
use Core\Database\Representants;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class PromotionController extends AppController{

   public function index(){
	   
		
		// Condition pour la page d'erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		
			if(strcmp('Non Connection',(string)$stmtVentes) == 0){
				
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
			
			}else{
				
			/*	$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				
				$stmtAgenceUser = Agence::searchById($user['agence']);
					$agenceUser = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
						$agenceUser = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}*/

				$stmtPromotions = Promotion::all();
				$promotions = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtPromotions, SQLSRV_FETCH_ASSOC)) {
					
						if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
							 
								$pers =  array("idPromotion"=>$result['idPromotion'],
									"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"famille"=>$result['famille'],
								"description"=>$result['description'],
								"numeroPromo"=>$result['numeroPromo'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"TarifActuel"=>$result['TarifActuel'],
								"TarifPromo"=>$result['TarifPromo'],
								"statut"=>$result['statut'],
								"dateEntree"=>$result['dateEntree'],
								);
								
								$promotions[] = $pers;
								
								}
							}
				
            
					}
				
				/* $montantVentes = 0;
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
					}  */
					
			

			$this->render('promotion.index',compact('promotions'));
				
			}

	
	public function archives(){
		
		$stmtPromotion = Promotion::all();
        $promotionArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtPromotion, SQLSRV_FETCH_ASSOC)) {
			
				if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0 ){
			
						$pers =  array("idPromotion"=>$result['idPromotion'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"famille"=>$result['famille'],
								"description"=>$result['description'],
								"numeroPromo"=>$result['numeroPromo'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"TarifActuel"=>$result['TarifActuel'],
								"TarifPromo"=>$result['TarifPromo'],
								"statut"=>$result['statut'],
								"dateEntree"=>$result['dateEntree'],
							);
							
							$promotionArchives[] = $pers;
			 
				}
			}
		
		$this->render('promotion.archives',compact('promotionArchives'));
		
	}
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleRup'])){
			
				$articleRup = $_POST['articleRup'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleRup)){
					
					if (strcmp($articleRup,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleRup);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
										"PRIXDEMIGROS"=>$result['PRIXDEMIGROS'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'].'_'.$result['PRIXDEMIGROS'];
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
	
	public function detailsPromotionChantier(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Promotion::searchById($id);
				$promotion = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
					$user = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
						);
					}
					$promotion =   array("idPromotion"=>$result['idPromotion'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"famille"=>$result['famille'],
								"description"=>$result['description'],
								"numeroPromo"=>$result['numeroPromo'],
								"dateDebut"=>$result['dateDebut'],
								"dateFin"=>$result['dateFin'],
								"tarifActuel"=>$result['TarifActuel'],
								"tarifPromo"=>$result['TarifPromo'],
								"statut"=>$result['statut'],
								"dateEntree"=>$result['dateEntree'],
								"login"=>$user['login'],
								);
				}
				
            if(!empty($promotion)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date d\'entrée </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($promotion['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Description </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $promotion['description'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Numero Promotion</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $promotion['numeroPromo'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Date de debut </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($promotion['dateDebut'])) .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Date de fin </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($promotion['dateFin'])) .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Tarif Actuel </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['tarifActuel'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Code Article </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['codeArticle'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Tarif Promotion </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['tarifPromo'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['statut'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Login </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotion['login'] .  '</span>
							</div>
						</div>
						
					</div>
                
                ';
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard  !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function miseJourClientChantierAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = ClientChantier::searchById($id);
				$promotionChantier = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$promotionChantier = array("idClientChantier"=>$result['idClientChantier'],
									"nomClient"=>$result['nomClient'],
									"numeroClient"=>$result['numeroClient'],
									"ville"=>$result['ville'],
									"quatier"=>$result['quatier'],
									"indications"=>$result['indications'],
									"longitude"=>$result['longitude'],
									"latitude"=>$result['latitude'],
									"statut"=>$result['statut'],
									"niveauChantier"=>$result['niveauChantier'],
									"potentiel"=>$result['potentiel'],
									"realisation"=>$result['realisation'],
									"representants"=>$result['representants'],
									"numeroRep"=>$result['numeroRep'],
									"observations"=>$result['observations'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				$listeNivChantier = " ";

                if (strcmp($promotionChantier['niveauChantier'], 'Fouille        ') == 0) {
                    $listeNivChantier .= " <option value='Fouille' selected> Fouille </option>";
                } else {
                    $listeNivChantier .= " <option value='Fouille'> Fouille </option>";
                }
                if (strcmp($promotionChantier['niveauChantier'], 'Fondation      ') == 0) {
                    $listeNivChantier .= " <option value='Fondation' selected> Fondation </option>";
                } else {
                    $listeNivChantier .= " <option value='Fondation'> Fondation </option>";
                }
				if (strcmp($promotionChantier['niveauChantier'], 'Gros oeuvres   ') == 0) {
                    $listeNivChantier .= " <option value='Gros oeuvres' selected> Gros oeuvres </option>";
                } else {
                    $listeNivChantier .= " <option value='Gros oeuvres'> Gros oeuvres </option>";
                }
				if (strcmp($promotionChantier['niveauChantier'], 'Finition       ') == 0) {
                    $listeNivChantier .= " <option value='Finition' selected> Finition </option>";
                } else {
                    $listeNivChantier .= " <option value='Finition'> Finition </option>";
                }
                
				
				if(!empty($promotionChantier)){
						
						$content = '
					
					<form action="'. App::url("ajax.promotionChantier.miseJourPromoAgenceEdit").'" id="form-miseJourPromoAgenceEdit">
						<input type="hidden" id="idClientChantier" value="'.$promotionChantier['idClientChantier'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Realisations</label>
												
									<input type="int" class="form-control" id="realisationEdit" name="realisationEdit" value="'.$promotionChantier['realisation'].'" placeholder="Entrer la realisation du chantier" />
									
									<label for="form-field-8">Niveau Chantier</label>
												
									<select type="text" class="form-control" id="niveauChantierEdit" name="niveauChantierEdit">
										<option  value="">Choisir le niveau du chantier</option>
										'.$listeNivChantier.'
									</select>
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
					
						$( "#form-miseJourPromoAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idClientChantier").val();
							var url = $(this).attr("action");
							var realisationEdit = $("#realisationEdit").val();
							var niveauChantierEdit = $("#niveauChantierEdit").val();
								
								if (id != " " && url != " " && realisationEdit != " " && niveauChantierEdit != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&realisationEdit="+realisationEdit+"&niveauChantierEdit="+niveauChantierEdit,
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
	
	public function miseJourClientChantierCcial(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
			
				$stmt = ClientChantier::searchById($id);
				$promotionChantier = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$promotionChantier = array("idClientChantier"=>$result['idClientChantier'],
									"nomClient"=>$result['nomClient'],
									"numeroClient"=>$result['numeroClient'],
									"ville"=>$result['ville'],
									"quatier"=>$result['quatier'],
									"indications"=>$result['indications'],
									"longitude"=>$result['longitude'],
									"latitude"=>$result['latitude'],
									"statut"=>$result['statut'],
									"niveauChantier"=>$result['niveauChantier'],
									"potentiel"=>$result['potentiel'],
									"realisation"=>$result['realisation'],
									"representants"=>$result['representants'],
									"numeroRep"=>$result['numeroRep'],
									"observations"=>$result['observations'],
									"observationsCcial"=>$result['observationsCcial'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				if(!empty($promotionChantier)){
						
						$content = '
					
					<form action="'. App::url("ajax.promotionChantier.miseJourClientChantierCcialEdit").'" id="form-miseJourClientChantierCcialEdit">
						<input type="hidden" id="idClientChantier" value="'.$promotionChantier['idClientChantier'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control" id="obsSuiviClientChantierCcial" name="obsSuiviClientChantierCcial"  placeholder="Description">'.$promotionChantier['observationsCcial'].'</textarea>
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
					
						$( "#form-miseJourClientChantierCcialEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idClientChantier").val();
							var url = $(this).attr("action");
							var obsSuiviClientChantierCcial = $("#obsSuiviClientChantierCcial").val();
								
								if (id != " " && url != " " && obsSuiviClientChantierCcial != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsSuiviClientChantierCcial="+obsSuiviClientChantierCcial,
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
	
	public function miseJourPromoAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
		
			if(isset($_POST['id']) && isset($_POST['realisationEdit']) && isset($_POST['niveauChantierEdit'])){
				
            $id = $_POST['id'];
            $realisationEdit = $_POST['realisationEdit'];
            $niveauChantierEdit = $_POST['niveauChantierEdit'];
			
            if(!empty($_POST['id']) && !empty($_POST['realisationEdit']) && !empty($_POST['niveauChantierEdit'])){
				
				$stmt = ClientChantier::searchById($id);
				$promotionChantier = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$promotionChantier = array("idClientChantier"=>$result['idClientChantier'],
									"nomClient"=>$result['nomClient'],
									"numeroClient"=>$result['numeroClient'],
									"ville"=>$result['ville'],
									"quatier"=>$result['quatier'],
									"indications"=>$result['indications'],
									"longitude"=>$result['longitude'],
									"latitude"=>$result['latitude'],
									"statut"=>$result['statut'],
									"niveauChantier"=>$result['niveauChantier'],
									"potentiel"=>$result['potentiel'],
									"realisation"=>$result['realisation'],
									"representants"=>$result['representants'],
									"numeroRep"=>$result['numeroRep'],
									"observations"=>$result['observations'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($promotionChantier)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPromotionChantier = ClientChantier::miseJourAgence($realisationEdit,$niveauChantierEdit,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'ClientsChantiers','Modification',$promotionChantier['realisation']);
						$addLogs = Logs::save($today,$user['idUser'],$id,'ClientsChantiers','Modification',$promotionChantier['niveauChantier']);
							if ($addPromotionChantier === true) {
								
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
				
                $message = 'Renseigner tous les champs obligatoires 1111 ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourClientChantierCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsSuiviClientChantierCcial'])){
				
            $id = $_POST['id'];
            $obsSuiviClientChantierCcial = $_POST['obsSuiviClientChantierCcial'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsSuiviClientChantierCcial'])){
				
				$stmt = ClientChantier::searchById($id);
				$promotionChantier = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$promotionChantier = array("idClientChantier"=>$result['idClientChantier'],
									"nomClient"=>$result['nomClient'],
									"numeroClient"=>$result['numeroClient'],
									"ville"=>$result['ville'],
									"quatier"=>$result['quatier'],
									"indications"=>$result['indications'],
									"longitude"=>$result['longitude'],
									"latitude"=>$result['latitude'],
									"statut"=>$result['statut'],
									"niveauChantier"=>$result['niveauChantier'],
									"potentiel"=>$result['potentiel'],
									"realisation"=>$result['realisation'],
									"representants"=>$result['representants'],
									"numeroRep"=>$result['numeroRep'],
									"observations"=>$result['observations'],
									"observations"=>$result['observations'],
									"observationsCcial"=>$result['observationsCcial'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($promotionChantier)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addPromotionChantier = ClientChantier::miseJourCcial($obsSuiviClientChantierCcial,$id);
						
						if(!empty($promotionChantier['observationsCcial'])){
							
							$addLogs = Logs::save($today,$user['idUser'],$id,'ClientsChantiers','Modification',$obsSuiviClientChantierCcial);
							
						}
						
							if ($addPromotionChantier === true) {
								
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
	
	public function ajouterPromo(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
		
			if(isset($_POST['codeArtPromo']) && isset($_POST['designationArtPromo']) && isset($_POST['familleArtPromo']) && isset($_POST['tarifActuel']) && isset($_POST['dateDebutPromo']) && isset($_POST['dateFinPromo']) && isset($_POST['tarifPromo']) && isset($_POST['observationPromo'])){
		
				$codeArtPromo = $_POST['codeArtPromo'];
				$designationArtPromo = $_POST['designationArtPromo'];
				$familleArtPromo = $_POST['familleArtPromo'];
				$tarifActuel = $_POST['tarifActuel'];
				$dateDebutPromo = $_POST['dateDebutPromo'];
				$dateFinPromo = $_POST['dateFinPromo'];
				$tarifPromo = $_POST['tarifPromo'];
				$observationPromo = $_POST['observationPromo'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les probleme pour le bloc Promotions chantiers
				
				if(!empty($_POST['codeArtPromo']) && !empty($_POST['designationArtPromo']) && !empty($_POST['familleArtPromo']) && !empty($_POST['tarifActuel']) && !empty($_POST['dateDebutPromo']) && !empty($_POST['dateFinPromo']) && !empty($_POST['tarifPromo']) && !empty($_POST['observationPromo'])){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
																	
						$addPromotion = Promotion::save($codeArtPromo,$designationArtPromo,$familleArtPromo,$today,$observationPromo,'Promo0001',$dateDebutPromo,$dateFinPromo,(int)$tarifActuel,$tarifPromo,$user['idUser']);
							if ($addPromotion === true) {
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
					$message = 'Une erreur est survenue, réessayer 1';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
       

        echo json_encode($result);
    }
	
	public function statutPromotionChantier(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				/*var_dump($statut);
				die();*/
				
				$stmt = ClientChantier::searchById($id);
				$promotionChantier = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$promotionChantier = array("idClientChantier"=>$result['idClientChantier'],
									"nomClient"=>$result['nomClient'],
									"numeroClient"=>$result['numeroClient'],
									"ville"=>$result['ville'],
									"quatier"=>$result['quatier'],
									"indications"=>$result['indications'],
									"longitude"=>$result['longitude'],
									"latitude"=>$result['latitude'],
									"statut"=>$result['statut'],
									"niveauChantier"=>$result['niveauChantier'],
									"potentiel"=>$result['potentiel'],
									"realisation"=>$result['realisation'],
									"representants"=>$result['representants'],
									"numeroRep"=>$result['numeroRep'],
									"observations"=>$result['observations'],
									"observations"=>$result['observations'],
									"observationsCcial"=>$result['observationsCcial'],
									"dateEntree"=>$result['dateEntree'],
									"login"=>$user['login'],
								);
				}
				
				
				if(!empty($promotionChantier)){
						$addPromotionChantier = ClientChantier::miseJourStatut($statut,$id);

							if ($addPromotionChantier === true) {
								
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