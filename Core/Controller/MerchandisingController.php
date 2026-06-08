<?php

namespace Core\Controller;

use Core\Database\AjustCde;
use Core\Database\Presentoire;
use Core\Database\Merchandising;
use Core\Database\User;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Database\RequeteVentes3Mois;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class MerchandisingController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtMerchandising = Merchandising::all();
		$merchandisings = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtMerchandising, SQLSRV_FETCH_ASSOC)) {
			 
			 $privileges = 'Agence';
			  if(in_array($user['privilege'] ,explode(',',$privileges))) {
				  
				  if($result['idUser'] == $user['idUser']){
					  
					   if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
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
							
							$stmtAgence1 = Agence::searchById($result['agence']);
							$agencePres = array();
							while ($result3= sqlsrv_fetch_array($stmtAgence1, SQLSRV_FETCH_ASSOC)) {
								$agencePres = array(
									"id" => $result3['idAgence'],
									"designation" => $result3['designation'],
								);
							}
							
							$pers = array(
								"id" => $result['idMerchandising'],
								"familleArt" => $result['familleArt'],
								"dateEntree" => $result['dateEntree'],
								"motifMerchandising" => $result['motifMerchandising'],
								"observationsAg" => $result['observationsAg'],
								"statut" => $result['statut'],
								"agence" => $agence['designation'],
								"agencePres" => $agencePres['designation'],
								"login" => $user1['login'],
							);
							
							$merchandisings[] = $pers;
						
						}
					}
				  
			  }else{
				
				if(strcmp('En cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
					$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
					
					// var_dump($user1);
				
					$stmtAgence = Agence::searchById($user1['agence']);
					$agence = array();
					while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result2['idAgence'],
							"designation" => $result2['designation'],
						);
					}
					
					$stmtAgence1 = Agence::searchById($result['agence']);
						$agencePres = array();
						while ($result3= sqlsrv_fetch_array($stmtAgence1, SQLSRV_FETCH_ASSOC)) {
							$agencePres = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
					
						$pers = array(
								"id" => $result['idMerchandising'],
								"familleArt" => $result['familleArt'],
								"dateEntree" => $result['dateEntree'],
								"motifMerchandising" => $result['motifMerchandising'],
								"observationsAg" => $result['observationsAg'],
								"statut" => $result['statut'],
								"agence" => $agence['designation'],
								"agencePres" => $agencePres['designation'],
								"login" => $user1['login'],
							);
					
					$merchandisings[] = $pers;
				}
			}
		}
		
		// la liste des familles d'articles
		$stmtArticles2 = Articles::searchFamille();
			$familles = array();
			$pers2 = array();
			
			while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array(
								"TYPE"=>$result5['FAMILLE'],
								"FAMILLE"=>$result5['FAMILLE']);
								
				$familles[] = $pers2 ;				
			}
		
		//die();
		
		// la liste des agences 
		$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
		}
		
		$stmtPresentoire = Presentoire::all();
		$presentoires = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtPresentoire, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idPresentoire'],
				"designation" => $result['designation'],
				"image" => $result['image'],
			);
			$presentoires[] = $pers;
		}
			
        $this->render('merchandising.index',compact('merchandisings','familles','agences','presentoires'));
	
		}
		
	// Charte de Merchandising
	public function charteMerchandising()
    {
		$dossier_cible = "///E://192.168.0.199/AG-DATA/NOTE-AG/10-Charte d'achalandage merchandising/00-RESSOURCES"; // E:\AG-DATA\NOTE-AG\10-Charte d'achalandage merchandising\00-RESSOURCES Remplacez par l'adresse du dossier réseau

			$commande = "explorer " . escapeshellarg($dossier_cible); // Commande pour Windows
			// Pour Linux/macOS, utilisez la commande appropriée, par exemple :
			// $commande = "xdg-open " . escapeshellarg($dossier_cible); 
			// ou
			// $commande = "open " . escapeshellarg($dossier_cible);

			exec($commande, $sortie, $statut);

			if ($statut === 0) {
			  echo "Dossier ouvert avec succès.";
			} else {
			  echo "Erreur lors de l'ouverture du dossier : " . implode("\n", $sortie);
			}
	}
	
    public function addDemandeMerchandising()
    {
        header('content-type: application/json');
        $result = [];
		
			// var_dump((int)$_POST['ventes3Mois']);
			// die();
		// 'familleArt='+familleArt+'&motifDemande='+motifDemande+'&observationsAgMer='+observationsAgMer,		
					
            if(isset($_POST['familleArt']) && !empty($_POST['familleArt']) && isset($_POST['motifDemande']) && !empty($_POST['motifDemande']) 
				&& isset($_POST['observationsAgMer']) && !empty($_POST['observationsAgMer']) 
				&& isset($_POST['agenceMerchandising']) && !empty($_POST['agenceMerchandising'])
				&& isset($_POST['designationPresentoire']) && !empty($_POST['designationPresentoire'])) {

					$familleArt = $_POST['familleArt'];
					$motifDemande = $_POST['motifDemande'];
					$observationsAgMer = $_POST['observationsAgMer'];
					$designationPresentoire = $_POST['designationPresentoire'];
					$agenceMerchandising = $_POST['agenceMerchandising'];
					
					// var_dump($ventes3Mois);
					// die();
					
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
										//			save($dateEntree,$familleArt,$motifMerchandising,$observationsAg,$designation,$agence,$statut,$idUser,$id = null)
						$addDemandeMerchandising = Merchandising::save($today,$familleArt,$motifDemande,$observationsAgMer,$designationPresentoire,$agenceMerchandising,'En cours',$user['idUser']);

						if ($addDemandeMerchandising === true) {
							$message = "la demande de presentoire a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
					

            }else{
                $message = "Veuillez renseigner les champs obligatoires 22222 ";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }
	
	public function detailMerchandising(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

           $id = $_POST['id'];
				
				$stmt = Merchandising::searchById($id);
				$merchandising = array();
				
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
						
						$stmtAgence1 = Agence::searchById($result['agence']);
						$agencePres = array();
						while ($result3= sqlsrv_fetch_array($stmtAgence1, SQLSRV_FETCH_ASSOC)) {
							$agencePres = array(
								"id" => $result3['idAgence'],
								"designation" => $result3['designation'],
							);
						}
							
						  $merchandising = array("id" => $result['idMerchandising'],
										"familleArt" => $result['familleArt'],
										"dateEntree" => $result['dateEntree'],
										"motifMerchandising" => $result['motifMerchandising'],
										"observationsAg" => $result['observationsAg'],
										"observationsSceCon" => $result['observationsSceCon'],
										"statut" => $result['statut'],
										"agence" => $agencePres['designation'],
										"user" => $user['login'],
								);
					}
				
            if(!empty($merchandising)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($merchandising['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $merchandising['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Famille d\'article </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $merchandising['familleArt'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Motif Merchandising </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $merchandising['motifMerchandising'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $merchandising['observationsAg'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation ccial </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $merchandising['observationsSceCon'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $merchandising['statut'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> User </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $merchandising['user'].  '</span>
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
	
	public function updateDemandeMerchandising(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = Merchandising::searchById($id);
				$merchandising = array();
				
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
					      $merchandising = array("id" => $result['idMerchandising'],
										"familleArt" => $result['familleArt'],
										"dateEntree" => $result['dateEntree'],
										"motifMerchandising" => $result['motifMerchandising'],
										"observationsAg" => $result['observationsAg'],
										"statut" => $result['statut'],
										"agence" => $agence['designation'],
								);
				}
				
				// pour recuperer la Famille
				
				$listeFamilleArt = " ";
					
					$stmtArticles2 = Articles::searchFamille();
					$familles = array();
					$pers2 = array();
					
					while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
						$pers2 =  array(
										"TYPE"=>$result5['FAMILLE'],
										"FAMILLE"=>$result5['FAMILLE']);
										
						$familles[] = $pers2 ;				
					}
						
					if (!empty($familles)) {
							foreach ($familles as $famille) {
								
								$longueur = strlen($famille['FAMILLE']);
								$premier_caracteres = substr($merchandising['familleArt'], 0, $longueur);
								
								if (strcmp($premier_caracteres, $famille['FAMILLE']) == 0) {
									$listeFamilleArt .= ' <option value="' . $famille['FAMILLE'] . '" selected> ' . $famille['FAMILLE'] . ' </option>';
								} else {
									$listeFamilleArt .= ' <option value="' . $famille['FAMILLE'] . '"> ' . $famille['FAMILLE'] . ' </option>';
								}
							}
						}
					
				// pour recuperer le motif 
				
				$listeMotif = " ";

                if (strcmp($merchandising['motifMerchandising'], 'Pas de presentoire') == 0) {
                    $listeMotif .= " <option value='Pas de presentoire' selected> Pas de presentoire </option>";
                } else {
                    $listeMotif .= " <option value='Pas de presentoire'> Pas de presentoire</option>";
                }
                if (strcmp($merchandising['motifMerchandising'], 'Presentoire deffectueux') == 0) {
                    $listeMotif .= " <option value='Presentoire deffectueux' selected> Presentoire deffectueux </option>";
                } else {
                    $listeMotif .= " <option value='Presentoire deffectueux'> Presentoire deffectueux </option>";
                }
                

				
				if(!empty($merchandising)){
					
						$content = '
					
					<form action="'. App::url("ajax.merchandising.miseJourMerchandisingEdit").'" class="form-miseJourMerchandisingEdit">
						<input type="hidden" id="idMerchandising" value="'.$merchandising['id'].'" />
							<div class="row">
						<div class="col-sm-12">
								
								<label for="form-field-8">Famille Article</label>
										<select type="text" class="form-control" id="familleArtEdit" name="familleArtEdit">
										'.$listeFamilleArt.'
										</select>
										
									<label for="form-field-8">Motif Demande</label>
										<select type="text" class="form-control" id="motifDemandeEdit" name="motifDemandeEdit">
										'.$listeMotif.'
										</select>	
										
								<div class="col-sm-12">
						
									<label for="form-field-8">Justificatifs</label>
									
									<textarea class="form-control" id="ObservationDemandeEdit" name="ObservationDemandeEdit" placeholder="Description"> '.$merchandising['observationsAg'].'</textarea>
									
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
					
						$( ".form-miseJourMerchandisingEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idMerchandising").val();
							var url = $(this).attr("action");
							var familleArt = $("#familleArtEdit").val();
							var motifDemande = $("#motifDemandeEdit").val();
							var ObservationDemande = $("#ObservationDemandeEdit").val();
							
								
							if (id != " " && url != " " && familleArt != " " && motifDemande != " " && ObservationDemande != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&familleArt="+familleArt+"&motifDemande="+motifDemande+"&ObservationDemande="+ObservationDemande,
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
	
    public function miseJourMerchandisingEdit(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['familleArt']) && !empty($_POST['familleArt']) 
			&& isset($_POST['motifDemande']) && !empty($_POST['motifDemande']) && isset($_POST['ObservationDemande']) 
			&& !empty($_POST['ObservationDemande'])){

            $familleArt = ($_POST['familleArt']);
            $motifDemande = ($_POST['motifDemande']);
            $ObservationDemande = $_POST['ObservationDemande'];
            $id = $_POST['id'];
			
            $stmt = Merchandising::searchById($id);
				$merchandising = array();
				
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
					      $merchandising = array("id" => $result['idMerchandising'],
										"familleArt" => $result['familleArt'],
										"dateEntree" => $result['dateEntree'],
										"motifMerchandising" => $result['motifMerchandising'],
										"observationsAg" => $result['observationsAg'],
										"statut" => $result['statut'],
										"agence" => $agence['designation'],
								);
				}

            if(!empty($merchandising)){
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				//var_dump($ajustCde);
						// save($dateEntree,$familleArt,$motifMerchandising,$observationsAg,$statut,$idUser,$id = null)
			    $addUpdate = Merchandising::save(date('Y-m-d',date_timestamp_get($merchandising['dateEntree'])),$familleArt,$motifDemande,$ObservationDemande,'En cours',$user['idUser'],$merchandising['id']);
                //$addUpdate = TacheCheck::save($designation,$heure,$id);

                if ($addUpdate == TRUE) {
                    $message = "la mise de la demande a ete bien enregistre";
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
	
	public function UpdateCommentaireCcial(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				    $stmt = Merchandising::searchById($id);
					$merchandising = array();
				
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
								  $merchandising = array("id" => $result['idMerchandising'],
												"familleArt" => $result['familleArt'],
												"dateEntree" => $result['dateEntree'],
												"motifMerchandising" => $result['motifMerchandising'],
												"observationsAg" => $result['observationsAg'],
												"observationsSceCon" => $result['observationsSceCon'],
												"statut" => $result['statut'],
												"agence" => $agence['designation'],
										);
							}
				
				if(!empty($merchandising)){
					
						$content = '
					
					<form action="'. App::url("ajax.merchandising.updateCommentaireCcialEdit").'" id="form-updateCommentaireCcialEdit">
						<input type="hidden" id="idMerchandising" value="'.$merchandising['id'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation CCIAL</label>

									<textarea class="form-control obsCcialMerchandising" id="obsCcialMerchandising" name="obsCcialMerchandising"  placeholder="Commentaire CCIAL">'.$merchandising['observationsSceCon'].'</textarea>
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
					
						$( "#form-updateCommentaireCcialEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idMerchandising").val();
							var url = $(this).attr("action");
							var obsCcialMerchandising = $("#obsCcialMerchandising").val();
								
								if (id != " " && url != " " && obsCcialMerchandising != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsCcialMerchandising="+obsCcialMerchandising,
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
	
	public function updateCommentaireCcialEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsCcialMerchandising'])){
				
            $id = $_POST['id'];
            $obsCcialMerchandising = $_POST['obsCcialMerchandising'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsCcialMerchandising'])){
				
					$stmt = Merchandising::searchById($id);
					$merchandising = array();
				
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
							  $merchandising = array("id" => $result['idMerchandising'],
											"familleArt" => $result['familleArt'],
											"dateEntree" => $result['dateEntree'],
											"motifMerchandising" => $result['motifMerchandising'],
											"observationsAg" => $result['observationsAg'],
											"observationsSceCon" => $result['observationsSceCon'],
											"statut" => $result['statut'],
											"agence" => $agence['designation'],
									);
						}
							
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($merchandising)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addCcial = Merchandising::miseJourCcial($obsCcialMerchandising,$id);
						
							if ($addCcial === true) {
								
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
	
	public function statutMerchandising(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Merchandising::searchById($id);
				$merchandising = array();
				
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
					      $merchandising = array("id" => $result['idMerchandising'],
										"familleArt" => $result['familleArt'],
										"dateEntree" => $result['dateEntree'],
										"motifMerchandising" => $result['motifMerchandising'],
										"observationsAg" => $result['observationsAg'],
										"statut" => $result['statut'],
										"agence" => $agence['designation'],
								);
				}
				
				if(!empty($merchandising)){
					
						$addVeille = Merchandising::miseJourStatut($statut,$id);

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

}

?>