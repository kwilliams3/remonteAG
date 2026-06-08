<?php

namespace Core\Controller;

use Core\Database\User;
use Core\Database\Rotation;
use Core\Database\Rupture;
use Core\Database\Concurrent;
use Core\Database\Logs;
use Core\Database\Commercialisation;
use Core\Database\PrdtsDiff;
use Core\Database\PromotionChantier;
use Core\Database\Prospection;
use Core\Database\RetourFournisseur;
use Core\Database\Veille;
use Core\Database\VeillesFamilles;
use Core\Database\RequeteVentes;
use Core\Database\AutreIncident;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class VeilleController extends AppController{

   public function index(){
	   
		/// condition pour la page d'erreur
		
		// $stmtVentes = RequeteVentes::SelectAll();
		// if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
			// $montantVentes = 1;
			// $montantVentesAll = 1;
			// $objectifAgences = 1;
			
			// $this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
		// }else{
			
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
								"type"=>$result['typeVeille'],
								"login"=>$agence['designation'],
								"user"=>$user1['login'],
							);
							
							$veilles[] = $pers;
						
					}
				
			}
				
			}else{ 
				
				
					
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
								"type"=>$result['typeVeille'],
								"login"=>$agence['designation'],
								"user"=>$user1['login'],
							);
							
							$veilles[] = $pers;
						
						
					}
				
			}
				
            
        }
			
			$stmtConcurrents = Concurrent::all();
			$concurrents = array();
			$pers2 = array();
			while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array("id"=>$result4['idConcurrent'],
								"designation"=>$result4['designation'], );
				
				$concurrents[] = $pers2;
			}
			
			
			$stmtLotArticle = Rotation::lotArt();
			$lotArts = array();
			$pers = array();
			while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"lotArt" => $result5['lotArt'],
				);
				
				$lotArts[] = $pers;
			}
			

        $this->render('veille.index',compact('veilles','concurrents','lotArts'));

    }
	
	public function VeillesFamille(){
		
		
		if(isset($_POST['dateDebutVeille']) && !empty($_POST['dateDebutVeille']) && isset($_POST['dateFinVeille']) && !empty($_POST['dateFinVeille'])){
			
			$dateDebut = $_POST['dateDebutVeille'];
			$dateFin = $_POST['dateFinVeille'];
			
			$session = new Session();
			$session->write('dateDebut',$dateDebut);
			$session->write('dateFin',$dateFin);
			
			$veillesFamilles = array();
			$pers = array();
			
			// $stmtVeillesFamilles = VeillesFamilles::searchByDate($dateDebut,$dateFin);
			
			// while ($resultVeillesFamilles = sqlsrv_fetch_array($stmtVeillesFamilles, SQLSRV_FETCH_ASSOC)) {
				
				$stmtFamilles = VeillesFamilles::searchAllFamille();
				
				while ($resultFamilles = sqlsrv_fetch_array($stmtFamilles, SQLSRV_FETCH_ASSOC)) {
					
					$stmtAgences = VeillesFamilles::searchAllAgences();
					
					while ($resultAgences = sqlsrv_fetch_array($stmtAgences, SQLSRV_FETCH_ASSOC)) {
						
						$stmtVeilleRes = VeillesFamilles::searchByAgence($dateDebut,$dateFin,$resultAgences['Agence'],$resultFamilles['famille']);
							
							$compteur = 0;
							while ($resultVeilleRes = sqlsrv_fetch_array($stmtVeilleRes, SQLSRV_FETCH_ASSOC)) {
								
								$compteur = $compteur + 1;
								
							}
							
							$pers =  array("famille"=>$resultFamilles['famille'],
											 "agence"=>$resultAgences['Agence'],
											 "NB_veille"=>$compteur,
											);
						
							$veillesFamilles[] = $pers;
							
					}
					
				}
				
			// }
			
			$this->render('veille.veilleFamille',compact('veillesFamilles'));
			
		}else{
			
			$today = date("Y-m-d");
		
			$year = substr($today, 0, -6);   
			$month = substr($today, -5, -3);   
			$day = substr($today, -2);   
		 
			// récupère la date du jour
			$date_string = mktime(0,0,0,$month,$day,$year);
		 
			// Supprime les jours
			$timestamp = $date_string - (14 * 86400);
			$nouvelle_date = date("Y-m-d", $timestamp); 
			
			$veillesFamilles = array();
			$pers = array();
			
			// $stmtVeillesFamilles = VeillesFamilles::searchByDate($nouvelle_date,$today);
			
			// while ($resultVeillesFamilles = sqlsrv_fetch_array($stmtVeillesFamilles, SQLSRV_FETCH_ASSOC)) {
				
				$stmtFamilles = VeillesFamilles::searchAllFamille();
				
				while ($resultFamilles = sqlsrv_fetch_array($stmtFamilles, SQLSRV_FETCH_ASSOC)) {
					
					$stmtAgences = VeillesFamilles::searchAllAgences();
					
					while ($resultAgences = sqlsrv_fetch_array($stmtAgences, SQLSRV_FETCH_ASSOC)) {
						
						$stmtVeilleRes = VeillesFamilles::searchByAgence($nouvelle_date,$today,$resultAgences['Agence'],$resultFamilles['famille']);
							
							$compteur = 0;
							while ($resultVeilleRes = sqlsrv_fetch_array($stmtVeilleRes, SQLSRV_FETCH_ASSOC)) {
								
								$compteur = $compteur + 1;
								
							}
							
							$pers =  array("famille"=>$resultFamilles['famille'],
											 "agence"=>$resultAgences['Agence'],
											 "NB_veille"=>$compteur,
											);
						
							$veillesFamilles[] = $pers;
							
					}
					
				}
				
			// }
			
			$this->render('veille.veilleFamille',compact('veillesFamilles'));
			
		}
		
		
	}
	
	 public function archives(){
		 
		// Code pour recupere les familles d'articles
		// $stmtFamille = Articles::searchFamille();
        // $veillesFamilles = array();
        // $pers = array(); 
		
        // while ($resultFam = sqlsrv_fetch_array($stmtFamille, SQLSRV_FETCH_ASSOC)) {
			
			// Code pour recupere les users
			// $stmtUsers = User::searchByPrivilege();
			
			// while ($resultUser = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
			
				// $stmtVeilles = Veille::numberVeilleByAg($resultFam['FAMILLE'],$resultUser['idUser']);
				  
				  // while ($resultVeilles = sqlsrv_fetch_array($stmtVeilles, SQLSRV_FETCH_ASSOC)) {
				  
						  // $pers =  array("famille"=>$resultFam['FAMILLE'],
										 // "user"=>$resultUser['idUser'],
										 // "designationUser"=>$resultUser['login'],
										 // "nbre"=>$resultVeilles[''],
									// );
							
							// $veillesFamilles[] = $pers;
					// }
			// }
			
		// }
		
		// var_dump($veillesFamilles);
		// die();
		 
		$stmtVeille = Veille::all();
        $veillesArchives = array();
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
				
				if($result['idProposVeille'] == NULL){

					 if(strcmp('Termine        ', $result['statut']) == 0 || strcmp('Annule         ', $result['statut']) == 0  || strcmp('Archive        ', $result['statut']) == 0 ){
						 
							$pers =  array("idVeille"=>$result['idVeille'],
								"codeArticle"=>$result['codeArticle'],
								"designation"=>$result['designation'],
								"prixSRPC"=>$result['prixSRPC'],
								"nomConcurrent"=>$result['nomConcurrent'],
								"prixConcurrent"=>$result['prixConcurrent'],
								"categorie"=>$result['categorie'],
								"famille"=>$result['famille'],
								"dateEntree"=>$result['dateEntree'],
								"observation"=>$result['observation'],
								"statut"=>$result['statut'],
								"login"=>$agence['designation'],
							);
							
							$veillesArchives[] = $pers;
					
						}
					}
				}
		 
		 $this->render('veille.archives',compact('veillesArchives'));
	 }
	
	public function detailVeille(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
					$veille = array("idVeille"=>$result['idVeille'],
									"codeArticle"=>$result['codeArticle'],
									"designation"=>$result['designation'],
									"prixSRPC"=>$result['prixSRPC'],
									"nomConcurrent"=>$result['nomConcurrent'],
									"Concurrent"=>$result['idConcurrent'],
									"prixConcurrent"=>$result['prixConcurrent'],
									"categorie"=>$result['categorie'],
									"dateEntree"=>$result['dateEntree'], 
									"statut"=>$result['statut'], 
									"observation"=>$result['observation'], 
									"observationAg"=>$result['observationAg'], 
									"login"=>$user['login'],
								);
				}
				
				$concurrent = array();
									
				if($veille['Concurrent'] != NULL){
					$stmtConcurrent = Concurrent::searchById($veille['Concurrent']);
					while ($result2= sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
						$concurrent = array(
							"id" => $result2['idConcurrent'],
							"designation" => $result2['designation'],
						);
					}
				}else{
					$concurrent = array(
						"id" => '0',
						"designation" => $veille['nomConcurrent'],
					);
				}
				
				/*var_dump($concurrent);
				die();*/
				
            if(!empty($veille)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($veille['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix SRPC </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixSRPC'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nom Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $concurrent['designation'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixConcurrent'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['statut'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observation'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observationAg'].  '</span>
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
	
	public function miseJourVeille(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				if(!empty($veille)){
					
						$content = '
					
					<form action="'. App::url("ajax.veille.miseJourVeilleEdit").'" id="form-miseJourVeille">
						<input type="hidden" id="idVeille" value="'.$veille['idVeille'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation</label>

									<textarea class="form-control obsVeille" id="obsVeille" name="obsVeille"  placeholder="Description">'.$veille['observation'].'</textarea>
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
					
						$( "#form-miseJourVeille" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idVeille").val();
							var url = $(this).attr("action");
							var obsVeille = $("#obsVeille").val();
								
								if (id != " " && url != " " && obsVeille != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsVeille="+obsVeille,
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
	
	public function miseJourVeilleAgence(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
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
							"observationAg"=>$result['observationAg'], 
							"login"=>$user['login'],
						);
				}
				
				$listeCategorie = " ";

                if (strcmp($veille['categorie'], 'B2C') == 0) {
                    $listeCategorie .= " <option value='B2C' selected> B2C </option>";
                } else {
                    $listeCategorie .= " <option value='B2C'> B2C </option>";
                }
                if (strcmp($veille['categorie'], 'B2R') == 0) {
                    $listeCategorie .= " <option value='B2R' selected> B2R </option>";
                } else {
                    $listeCategorie .= " <option value='B2R'> B2R </option>";
                }
				
				$listeNiveau = " ";
				$stmtConcurrents = Concurrent::all();
					$concurrents = array();
					$pers2 = array();
					while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
						$pers2 =  array("id"=>$result4['idConcurrent'],
										"designation"=>$result4['designation'], );
						
						$concurrents[] = $pers2;
					}
					
				if (!empty($concurrents)) {
						foreach ($concurrents as $concurrent) {
							if (strcmp($veille['Concurrent'], $concurrent['id']) == 0) {
								$listeNiveau .= ' <option value="' . $concurrent['id'] . '" selected> ' . $concurrent['designation'] . ' </option>';
							} else {
								$listeNiveau .= ' <option value="' . $concurrent['id'] . '"> ' . $concurrent['designation'] . ' </option>';
							}
						}
					}
                

				
				if(!empty($veille)){
					
						$content = '
					
					<form action="'. App::url("ajax.veille.miseJourVeilleAgenceEdit").'" id="form-miseJourVeilleAgenceEdit">
						<input type="hidden" id="idVeille" value="'.$veille['idVeille'].'" />
							<div class="row">
						<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<input type="Text" class="form-control" id="codeArt" name="codeArt"  value="'.$veille['codeArticle'].'" placeholder="Entrer code l\'article readonly />
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationArt" name="designationArt"  value="'.$veille['designation'].'" placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleArt" name="familleArt"  value="'.$veille['famille'].'" placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Categorie Client</label>
								
								<select type="text" class="form-control" id="Categorie" name="CategorieVeil1">
									'.$listeCategorie.'
								</select>
								
								<label for="form-field-8">Prix SOREPCO</label>
								
								<input type="Text" class="form-control" id="prix" name="prixVeil1"  value="'.$veille['prixSRPC'].'" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Nom Concurrent</label>
								
								<select class="niveau form-control add-tooltip" id="nomConcurrent" name="nomConcurrent" data-placeholder="Selectionnez le concurrent " title="Selectionner la concurrent style="width: 100%;" required>
                                        <option value="">Selectionner le concurrent</option>' .
								$listeNiveau
								. '</select>
								
								<label for="form-field-8">Prix Concurrent </label>
								
								<input type="Text" class="form-control" id="prixConCurrent" name="prixConCurrent"  value="'.$veille['prixConcurrent'].'" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Observation</label>
									
									<textarea class="form-control" id="observationAg" name="observationAg" placeholder="Description"> '.$veille['observationAg'].'</textarea>
									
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
					
						$( "#form-miseJourVeilleAgenceEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idVeille").val();
							var url = $(this).attr("action");
							var codeArt = $("#codeArt").val();
							var designationArt = $("#designationArt").val();
							var familleArt = $("#familleArt").val();
							var Categorie = $("#Categorie").val();
							var prix = $("#prix").val();
							var nomConcurrent = $("#nomConcurrent").val();
							var prixConCurrent = $("#prixConCurrent").val();
							var observationAg = $("#observationAg").val();
								
								if (id != " " && url != " " && codeArt != " " && Categorie != " " && designationArt != " " && prix != " " && nomConcurrent != " " && prixConCurrent != " " && observationAg != " " && familleArt != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeArt="+codeArt+"&Categorie="+Categorie+"&designationArt="+designationArt+"&prix="+prix+"&nomConcurrent="+nomConcurrent+"&prixConCurrent="+prixConCurrent+"&observationAg="+observationAg+"&familleArt="+familleArt,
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
	
	public function miseJourVeilleAgenceEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['codeArt']) && isset($_POST['designationArt']) && isset($_POST['Categorie']) && isset($_POST['prix']) && isset($_POST['nomConcurrent']) && isset($_POST['familleArt']) && isset($_POST['prixConCurrent']) && isset($_POST['observationAg'])){
				
            $id = $_POST['id'];
            $codeArt = $_POST['codeArt'];
            $designationArt = $_POST['designationArt'];
            $Categorie = $_POST['Categorie'];
            $familleArt = $_POST['familleArt'];
            $prix = $_POST['prix'];
            $nomConcurrent = $_POST['nomConcurrent'];
            $prixConCurrent = $_POST['prixConCurrent'];
            $observationAg = $_POST['observationAg']; 
			// $numeroLot = $_POST['numeroLot'];
				
            if(!empty($_POST['id']) && !empty($_POST['codeArt']) && !empty($_POST['designationArt']) && !empty($_POST['Categorie']) && !empty($_POST['prix']) && !empty($_POST['familleArt']) && !empty($_POST['nomConcurrent']) && !empty($_POST['prixConCurrent']) && !empty($_POST['observationAg'])){
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$addVeille = Veille::save($codeArt,$designationArt,$familleArt,$prix,$nomConcurrent,$prixConCurrent,$Categorie,date('Y-m-d',date_timestamp_get($veille['dateEntree'])),$user['idUser'],$observationAg,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Veille','Modification',$observationAg);
						
							if ($addVeille === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement 222";
								$result = array("statuts" => 1,"mes" => $message);
							}
						}else{
					
					$message = "Erreur lors de l'enregistrement 1111";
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
	
	public function miseJourVeilleEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsVeille'])){
				
            $id = $_POST['id'];
            $obsVeille = $_POST['obsVeille'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsVeille'])){
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($veille)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addVeille = Veille::miseJour($obsVeille,$id);
						$addLogs = Logs::save($today,$user['idUser'],$id,'Rupture','Modification',$obsVeille);

							if ($addVeille === true) {
								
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
	
	public function ajouterVeille(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				// var_dump($_POST);
				// die();
		
			if(isset($_POST['codeArtVeil1']) && isset($_POST['designationArtVeil1']) && isset($_POST['familleArtVeil1']) && isset($_POST['prixVeil1']) 
				&& isset($_POST['CategorieVeil1']) && (isset($_POST['nomConcurrent']) || isset($_POST['nomConcurrentFamille']))   && isset($_POST['prixConCurrentVeil21'])){
				
				$codeArtVeil1 = explode("_",$_POST['codeArtVeil1']);
				$designationArtVeil1 = $_POST['designationArtVeil1'];
				$familleArtVeil1 = $_POST['familleArtVeil1'];
				$prixVeil1 = $_POST['prixVeil1'];
				$CategorieVeil1 = $_POST['CategorieVeil1'];
				$nomConcurrent = $_POST['nomConcurrent'];
				$nomConcurrentFamille = $_POST['nomConcurrentFamille'];
				$prixConCurrentVeil21 = (int)$_POST['prixConCurrentVeil21'];
				$observationAg = $_POST['observationAg'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($codeArtVeil1) && !empty($designationArtVeil1) && !empty($familleArtVeil1) && !empty($prixVeil1) && !empty($CategorieVeil1) 
					&& (!empty($nomConcurrent) || !empty($nomConcurrentFamille)) && !empty($prixConCurrentVeil21)){
					
					if (strcmp($designationArtVeil1,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
							
							if(!empty($nomConcurrent)){
								
								$addVeille1 = Veille::save($codeArtVeil1[0],$designationArtVeil1,$familleArtVeil1,$prixVeil1,$nomConcurrent,$prixConCurrentVeil21,$CategorieVeil1,$today,$user['idUser'],$observationAg,'Proposition');
								
								if ($addVeille1 === true) {
									$message = "L'incident a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
								
							}elseif(!empty($nomConcurrentFamille)){
								
								$addVeille1 = Veille::save($codeArtVeil1[0],$designationArtVeil1,$familleArtVeil1,$prixVeil1,$nomConcurrentFamille,$prixConCurrentVeil21,$CategorieVeil1,$today,$user['idUser'],$observationAg,'Proposition');
								
								if ($addVeille1 === true) {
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
	
	public function statutVeille(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Veille::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$stmt = User::searchById($result['idUser']);
				$user = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
					);
				}
				
					$veille = array("idVeille"=>$result['idVeille'],
							"codeArticle"=>$result['codeArticle'],
							"designation"=>$result['designation'],
							"prixSRPC"=>$result['prixSRPC'],
							"nomConcurrent"=>$result['nomConcurrent'],
							"prixConcurrent"=>$result['prixConcurrent'],
							"categorie"=>$result['categorie'],
							"dateEntree"=>$result['dateEntree'], 
							"observation"=>$result['observation'], 
							"login"=>$user['login'],
						);
				}
				
				if(!empty($veille)){
						$addVeille = Veille::miseJourStatut($statut,$id);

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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleVeille'])){
			
				$articleVeille = $_POST['articleVeille'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleVeille)){
					
					if (strcmp($articleVeille,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleVeille);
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
							
							$stmtConcurrents = Concurrent::all();
							$concurrents = '';
							
							while ($result4 = sqlsrv_fetch_array($stmtConcurrents, SQLSRV_FETCH_ASSOC)) {
								
								$concurrents .= $result4['idConcurrent'].'_'.$result4['designation'].',';
							}
							
							// liste des concurents avec la famille correspondants
							
							$stmtConcurrentFamille = Concurrent::searchByFamille();
							$concurrentsFamille = '';
							$pers = array();
							while ($result5 = sqlsrv_fetch_array($stmtConcurrentFamille, SQLSRV_FETCH_ASSOC)) {
								
								 /* $pers = array(
									"id" => $result['idConcurrent'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
								); */
								
								// $concurrentsFamille[] = $pers;
								
								$concurrentsFamille .= $result5['idConcurrent'].'_'.$result5['designation'].'_'.$result5['famille'].'!';
							} 
							
							
							$stmtLotArticle = Rotation::lotArt();
							$lotArts = '';
							
							while ($result5 = sqlsrv_fetch_array($stmtLotArticle, SQLSRV_FETCH_ASSOC)) {
								$detail = explode(' ',$result5['lotArt']);
								$lotArts .= $detail[0].',';
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
										
										$message = "Article trouvé";
										
										/*var_dump($article);
										var_dump($message);
										die();*/
										
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "concurrents" => $concurrents, "lotArts" => $lotArts, "concurrentsFamille" => $concurrentsFamille);
												
										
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
	
	
	public function  NbresVeilleFamilleRegion(){
	   	
	// liste des Familles de produits
		$stmtFamilles = Articles::searchFamille();
		$familles = array();
		$pers3 = array();
		
		while ($result5 = sqlsrv_fetch_array($stmtFamilles, SQLSRV_FETCH_ASSOC)) {
			$pers3 =  array(
							"TYPE"=>$result5['FAMILLE'],
							"FAMILLE"=>$result5['FAMILLE']);
							
			$familles[] = $pers3 ;				
		}
		
	// liste des utilisateurs
		$stmtUsers = User::all();
		$users = array();
		$pers2 = array();
		while ($result = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
			
				$stmtAgence = Agence::searchById($result['agence']);
				$agence = array();
				while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result1['idAgence'],
						"designation" => $result1['designation'],
					);
				}
				
				$pers2 =  array("idUser"=>$result['idUser'],
				"login"=>$result['login'],
				"password"=>$result['password'],
				"agence"=>$agence['designation'],
				"privilege"=>$result['privilege'],
				"famille"=>$result['famille'],
			
				);
				
			$users[] = $pers2;
		}
		
		// liste des agences 
		$stmtAgence = Agence::all();
		$agences = array();
		$pers4 = array();
		while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
			
			$detailDesignation = explode(' ',$result['designation']);
			
			$pers4 = array("id" => $result['idAgence'],
				"designation" => $detailDesignation[0],
				"objectif" => $result['objectif'],
				"nomMag" => $result['nomMag'],
			);
			
			$agences[] = $pers4;
		}
		
		// les variables
		$nbresVeilles = array();
		$pers1 = array();
		
		for($i = 0; $i < sizeof($familles);$i++){
			
			$compteurFamLittoral = 0;
			$compteurFamCentre = 0;
			$compteurFamNord = 0;
			
			// for($i = 0; $i < sizeof($agences);$i++){

				$stmtVeille = Veille::numberVeilleFam($familles[$i]['FAMILLE']);
				
				//var_dump($familles[$i]['FAMILLE']);
				
				while ($result = sqlsrv_fetch_array($stmtVeille, SQLSRV_FETCH_ASSOC)) {
					
					if(!is_null($result)){
						
						$Centre = 'PDV MOKOLO,HM MOKOLO,CORON,NLONGAK,MESSASSI';
						$Nord = 'NGAOUNDERE,BERTOUA';
						$littoral = 'YASSA,GRAND HANGAR,SODIKO,NDOGPASSI,BEACH,EMERAUDE,MBOPPI,KRIBI';
						
						$stmtUser = User::searchById($result['idUser']);
						$user = array();
						while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
							$user =  array("idUser"=>$result['idUser'],
								"login"=>$result['login'],
								"privilege"=>$result['privilege'],
								"password"=>$result['password'],
								"agence"=>$result['agence'],
								"famille"=>$result['famille'],
								);	
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							
							$detailDesignation = explode(' ',$result['designation']);
							
							$agence = array(
								"id" => $result['idAgence'],
								"designation" => $detailDesignation[0],
								"objectif" => $result['objectif'],
								"nomMag" => $result['nomMag'],
							);
						}
						
						// pour la region du centre
						if(in_array($agence['designation'] ,explode(',',$Centre))) {
						
							$compteurFamCentre = $compteurFamCentre + 1;
					
						}
						//  pour la region du nord
						elseif(in_array($agence['designation'] ,explode(',',$Nord))){
							
							$compteurFamNord = $compteurFamNord + 1;
							
						}
						//  pour la region du littoral
						elseif(in_array($agence['designation'] ,explode(',',$littoral))){
							
							$compteurFamLittoral = $compteurFamLittoral + 1;
							
						}
						
					}
            
				// }
				
			}
			
			/*  var_dump($compteurFamCentre);
			var_dump($compteurFamNord);
			var_dump($compteurFamLittoral);
			var_dump('Fin');   */
			
			$pers1 = array(
				"famille" => $familles[$i]['FAMILLE'],
				"nbresCentre" => $compteurFamCentre,
				"nbresNord" => $compteurFamNord,
				"nbresLittoral" => $compteurFamLittoral,
			);
			
			$nbresVeilles[] = $pers1;
			
		}
		
		// var_dump($nbresVeilles);
		// die();
		
        $this->render('veille.nbresVeillesFamilleRegion',compact('nbresVeilles'));

    }

public function etatsStatsVeille(){
	   
		if(isset($_POST['dateDebutVeilleFam']) && !empty($_POST['dateDebutVeilleFam']) && isset($_POST['dateFinVeilleFam']) && !empty($_POST['dateFinVeilleFam']) 
			&& isset($_POST['veilleFam']) && !empty($_POST['veilleFam'])){
				
				// header('content-type: application/json');
				// $result = [];
				
				$dateDebut = $_POST['dateDebutVeilleFam'];
				$dateFin = $_POST['dateFinVeilleFam'];
				$veilleFam = $_POST['veilleFam'];
				$contentEtats = '';
				
				// var_dump($dateDebut);
				// var_dump($dateFin);
				// var_dump($represent);
				// die();
				
				$session = new Session();
				$session->write('dateDebut',$dateDebut);
				$session->write('dateFin',$dateFin);
				$session->write('veilleFam',$veilleFam);
				
				// $stmtReprVentes = StatsVentes::allRepresentants();
		
				// liste des Familles de produits
				$stmtFamilles = Articles::searchFamille();
				$familles = array();
				$pers3 = array();
				
				while ($result5 = sqlsrv_fetch_array($stmtFamilles, SQLSRV_FETCH_ASSOC)) {
					$pers3 =  array(
									"TYPE"=>$result5['FAMILLE'],
									"FAMILLE"=>$result5['FAMILLE']);
									
					$familles[] = $pers3 ;				
				}
				
				// liste des agences 
				$stmtAgence = Agence::all();
				$agences = array();
				$pers4 = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					
					$detailDesignation = explode(' ',$result['designation']);
					
					$pers4 = array("id" => $result['idAgence'],
						"designation" => $detailDesignation[0],
						"objectif" => $result['objectif'],
						"nomMag" => $result['nomMag'],
					);
					
					$agences[] = $pers4;
				}
				
				$nbresVeilles = array();
				$pers1 = array();
				
				$compteurFamLittoral = 0;
				$compteurFamCentre = 0;
				$compteurFamNord = 0;
			
			for($i = 0; $i < sizeof($agences);$i++){

				$stmtVeille = Veille::numberVeille($agences[$i]['id']);
				
				while ($result = sqlsrv_fetch_array($stmtVeille, SQLSRV_FETCH_ASSOC)) {
			
					$Centre = 'PDV MOKOLO,HM MOKOLO,CORON,NLONGAK,MESSASSI';
					$Nord = 'NGAOUNDERE,BERTOUA';
					$littoral = 'YASSA,GRAND HANGAR,SODIKO,NDOGPASSI,BEACH,EMERAUDE,MBOPPI,KRIBI';
					
					// pour la region du centre
					if(in_array($agences[$i]['designation'] ,explode(',',$Centre))) {
					
						$compteurFamCentre = $compteurFamCentre + 1;
				
					}
					//  pour la region du nord
					elseif(in_array($agences[$i]['designation'] ,explode(',',$Nord))){
						
						$compteurFamNord = $compteurFamNord + 1;
						
					}
					//  pour la region du littoral
					elseif(in_array($agences[$i]['designation'] ,explode(',',$littoral))){
						
						$compteurFamLittoral = $compteurFamLittoral + 1;
						
					}
            
				}
			}
			
			$pers1 = array(
				"famille" => $veilleFam,
				"nbresCentre" => $compteurFamCentre,
				"nbresNord" => $compteurFamNord,
				"nbresLittoral" => $compteurFamLittoral,
			);
			
			$nbresVeilles[] = $pers1;
				
				$this->render('home.etatsStats',compact('nbresVeilles','familles'));
				
			}else{
				
				$nbresVeilles = array();
				$pers1 = array();
				
				// liste des Familles de produits
				$stmtFamilles = Articles::searchFamille();
				$familles = array();
				$pers3 = array();
				
				while ($result5 = sqlsrv_fetch_array($stmtFamilles, SQLSRV_FETCH_ASSOC)) {
					$pers3 =  array(
									"TYPE"=>$result5['FAMILLE'],
									"FAMILLE"=>$result5['FAMILLE']);
									
					$familles[] = $pers3 ;				
				}
				
				// liste des agences 
				$stmtAgence = Agence::all();
				$agences = array();
				$pers4 = array();
				while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					
					$detailDesignation = explode(' ',$result['designation']);
					
					$pers4 = array("id" => $result['idAgence'],
						"designation" => $detailDesignation[0],
						"objectif" => $result['objectif'],
						"nomMag" => $result['nomMag'],
					);
					
					$agences[] = $pers4;
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
				$this->render('home.etatsStats',compact('nbresVeilles'));
			}

	}

}

?>