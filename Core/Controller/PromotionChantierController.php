<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rupture;
use Core\Database\StatsVentes;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\Logs;
use Core\Database\PromotionChantier;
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

class PromotionChantierController extends AppController{

   public function index(){
	   
		
		// Condition pour la page d'erreur
		
		/*  $stmtVentes = RequeteVentes::SelectAll();
		
		
			if(strcmp('Non Connection',(string)$stmtVentes) == 0){
				
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
			
			}else{  */
				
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

				$stmtPromotionChantier = ClientChantier::all();
				$promotionChantiers = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtPromotionChantier, SQLSRV_FETCH_ASSOC)) {
					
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
					
					 if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
						$pers =  array("idClientChantier"=>$result['idClientChantier'],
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
									"agence"=>$agence['designation'],
									"login"=>$user1['login'],
								);
				
							
							$promotionChantiers[] = $pers;
							
							}
						}
					
					}else{
						
						if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
							 
								$pers =  array("idClientChantier"=>$result['idClientChantier'],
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
									"agence"=>$agence['designation'],
									"login"=>$user1['login'],
								);
								
								$promotionChantiers[] = $pers;
								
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
					
				/* $stmtRepresentants = Representants::all();
				$representants = array();
				while ($result3= sqlsrv_fetch_array($stmtRepresentants, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"idRepresentants" => $result3['idRepresentants'],
						"nomRepresentant" => $result3['nomRepresentant'],
						"numero" => $result3['numero'],
						"agence" => $result3['agence'],
					);
					$representants[] = $pers;
				}   */
				
				$stmtReprVentes = StatsVentes::allRepresentants();
		
				$representants = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtReprVentes, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"VENDEUR"=>$result['VENDEUR'],
						);
					
					$representants[] = $pers;		
					
				}

			$this->render('promotionChantier.index',compact('promotionChantiers','representants'));
				
			// }

    }
	
	public function archives(){
		
		$stmtPromotionChantier = PromotionChantier::all();
        $promotionChantiersArchives = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtPromotionChantier, SQLSRV_FETCH_ASSOC)) {
			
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
				
							$pers =  array("idPromotionChantier"=>$result['idPromotionChantier'],
									"rubrique"=>$result['rubrique'],
									"constats"=>$result['constats'],
									"recommandations"=>$result['recommandations'],
									"dateEntree"=>$result['dateEntree'],
									"observation"=>$result['observation'],
									"categorie"=>$result['categorie'],
									"statut"=>$result['statut'],
									"login"=>$agence['designation'],
								);
							
							$promotionChantiersArchives[] = $pers;
				 
					}
			}
		
		$this->render('promotionChantier.archives',compact('promotionChantiersArchives'));
		
	}
	
	public function detailsPromotionChantier(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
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
				
            if(!empty($promotionChantier)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($promotionChantier['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nom client </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $promotionChantier['nomClient'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Numero Client</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $promotionChantier['numeroClient'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Ville </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $promotionChantier['ville'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Quatier </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $promotionChantier['quatier'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Indications </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['indications'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Longitude </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['longitude'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Latitude </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['latitude'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Niveau Chantier </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['niveauChantier'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Potentiel </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['potentiel'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Realisations </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['realisation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Representant </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['representants'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Numero Representant </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['numeroRep'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['observations'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $promotionChantier['statut'] .  '</span>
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
		
			if(isset($_POST['nomClient']) && isset($_POST['telClient']) && isset($_POST['villeClient']) && isset($_POST['quatierClient']) && isset($_POST['indClient']) && isset($_POST['lonClient']) && isset($_POST['latClient']) && isset($_POST['nivChantier']) && isset($_POST['potentielClient']) && isset($_POST['realisationClient']) && isset($_POST['telRep']) && isset($_POST['repChantier']) && isset($_POST['ObsClient'])){
		
				$nomClient = $_POST['nomClient'];
				$telClient = $_POST['telClient'];
				$villeClient = $_POST['villeClient'];
				$quatierClient = $_POST['quatierClient'];
				$indClient = $_POST['indClient'];
				$lonClient = $_POST['lonClient'];
				$latClient = $_POST['latClient'];
				$nivChantier = $_POST['nivChantier'];
				$potentielClient = $_POST['potentielClient'];
				$realisationClient = $_POST['realisationClient'];
				$telRep = $_POST['telRep'];
				$ObsClient = $_POST['ObsClient'];
				$repChantier = $_POST['repChantier'];
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les probleme pour le bloc Promotions chantiers
				
				if(!empty($nomClient) && !empty($telClient) && !empty($villeClient) && !empty($quatierClient) && !empty($indClient) && !empty($lonClient) && !empty($latClient) && !empty($nivChantier) && !empty($potentielClient) && !empty($realisationClient) && !empty($telRep) && !empty($ObsClient) && !empty($repChantier)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
						
						$user = $_SESSION['user'];
									
						$addPromotionChantiers1 = ClientChantier::save($nomClient,$telClient,$villeClient,$quatierClient,$indClient,$lonClient,$latClient,$nivChantier,$potentielClient,$realisationClient,$repChantier,$telRep,$ObsClient,$today,$user['idUser']);
							if ($addPromotionChantiers1 === true) {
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