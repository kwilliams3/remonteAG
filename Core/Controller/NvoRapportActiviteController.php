<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\User;
use Core\Database\NvoTachesActivites;
use Core\Database\NvoRapportActivitesAG;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class NvoRapportActiviteController extends AppController{

    public function index(){
		
		// Plage de date par defaut de la requete
		
		$today = date("Y-m-d");
		
		$year = substr($today, 0, -6);   
		$month = substr($today, -5, -3);   
		$day = substr($today, -2);   
	 
		// récupère la date du jour
		$date_string = mktime(0,0,0,$month,$day,$year);
	 
		// Supprime les jours
		$timestamp = $date_string - (30 * 86400);
		$nouvelle_date = date("Y-m-d", $timestamp); 
		
		
		// recuperation des elements de la personne connecter
		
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
		
		// Recupere la liste des taches d'activité
		
		$stmtTachesActivites = NvoTachesActivites::SelectAll();
		$tachesActivites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
			
			if($result['statut'] == 0){
				
				$pers = array(
				"id" => $result['idNvoTachesActivites'],
				"designation" => $result['designation'],
				"standard" => $result['standard'],
				);
				
				$tachesActivites[] = $pers;
				
			}
			
		}

	// Recupere la liste des rapport des taches d'activité des agences
		$stmtRapportActivite = NvoRapportActivitesAg::selectPeriod($nouvelle_date,$today);
		
		$rapportActivites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtRapportActivite, SQLSRV_FETCH_ASSOC)) {
			
			// les elements
			
			$stmtTachesActivite = NvoTachesActivites::searchById($result['idTache']);
            $tacheActivite = array();
            while ($result0 = sqlsrv_fetch_array($stmtTachesActivite, SQLSRV_FETCH_ASSOC)) {
                $tacheActivite = array(
                    "id" => $result0['idNvoTachesActivites'],
					"designation" => $result0['designation'],
					"standard" => $result0['standard'],
					"statut" => $result0['statut'],
                );
            }
			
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
			
			$privileges = 'Agence';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
				
				if($agenceUser['id'] == $agence['id']){
					
						$pers = array(
							"id" => $result['idNvoRapportActivitesAG'],
							"dateEntree" => $result['dateEntree'],
							"famille" => $result['famille'],
							"commentaires" => $result['commentaires'],
							"nombre" => $result['nombre'],
							"agence" => $agence['designation'],
							"user" => $user1['login'],
							"tacheActivite" => $tacheActivite['designation'],
							"statutTache" => $tacheActivite['statut'],
						);
						
						$rapportActivites[] = $pers;
				
					}
				
				
			}else{
				
					$pers = array(
					"id" => $result['idNvoRapportActivitesAG'],
					"dateEntree" => $result['dateEntree'],
					"famille" => $result['famille'],
					"commentaires" => $result['commentaires'],
					"nombre" => $result['nombre'],
					"agence" => $agence['designation'],
					"user" => $user1['login'],
					"tacheActivite" => $tacheActivite['designation'],
					"statutTache" => $tacheActivite['statut'],
				);
			
				$rapportActivites[] = $pers;
				
				
			}
			
			
		}
		
	
	$this->render('NvoRapportActivite.index',compact('rapportActivites','tachesActivites'));

  }

	public function addActiviteAgNvo()
	{
		header('content-type: application/json');
		$result = [];
		
			if(isset($_POST['familleRapport']) && isset($_POST['familleRapport'])){
				
				$familleRapport = $_POST['familleRapport'];
				
				$stmtTachesActivites = NvoTachesActivites::all();
				$tachesActivites = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
					
					if($result['statut'] == 0){
						
						$pers = array(
						"id" => $result['idNvoTachesActivites'],
						"designation" => $result['designation'],
						"standard" => $result['standard'],
						);
						
						$tachesActivites[] = $pers;
						
					}
					
				}
			
			$auth = App::getDBAuth();
			$session = Session::getInstance();

			$user = $_SESSION['user'];
	
		
			$stmtAgenceUser = Agence::searchById($user['agence']);
			$agenceUser = array();
			while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
				$agenceUser = array(
					"id" => $result3['idAgence'],
					"designation" => $result3['designation'],
					"objectif" => $result3['objectif'],
					"nomMag" => $result3['nomMag'],
				);
			}
				// Date de référence (n'importe quel jour de la semaine)
				$date = date("Y-m-d");

				// Trouve le lundi précédent ou le jour même si c'est un lundi
				$premierJour = date('Y-m-d', strtotime('last monday', strtotime($date)));

				$dernierJour = date('Y-m-d', strtotime('next sunday', strtotime($date)));
			
			$date = date('d-m-Y');
			$today = date("Y-m-d h:m:s");
			
			for ($i = 0; $i < sizeof($tachesActivites); $i++) {
				
				if(isset($_POST[$tachesActivites[$i]['id'].'Com'])){
					
															// searchByAgence($idAgence,$debutDebut,$debutFin,$idTache,$famille)
					$stmtRapportActivite = NvoRapportActivitesAg::searchByAgence($agenceUser['id'],$premierJour,$dernierJour,$tachesActivites[$i]['id'],$familleRapport);
					$rapportActivite = array();
					while ($result = sqlsrv_fetch_array($stmtRapportActivite, SQLSRV_FETCH_ASSOC)) {
						
						$rapportActivite = array(
							"id" => $result['idNvoRapportActivitesAG'],
							"dateEntree" => $result['dateEntree'],
							"commentaires" => $result['commentaires'],
							"agence" => $result['idAgence'],
							"user" => $result['idUser'],
							"tacheActivite" => $result['idTache'],
							"nombre" => $result['nombre'],
						);
								
					}		
					
					if(!empty($rapportActivite)){
						
						// Calcul du taux attiente global
						
						$stmtTachesActivites = NvoTachesActivites::all();
						$tachesActivites = array();
						$pers = array();
						while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
							
							if($result['statut'] == 1){
								
								$designation = explode('_',$result['designation']);
								
								if(strcmp($designation[0], 'Taux global a date') == 0){
									
									$mag = explode(' ',$agenceUser['nomMag']);
									$stmtVentes = RequeteVentes::SelectAgence($mag[0]);
									$montantVentes = 0;
									$pers = array();
									while ($result1 = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
										$montantVentes = $montantVentes + $result1['MONTANT_TTC'];
									}
									
									$taux = round((100*$montantVentes)/$agenceUser['objectif'], 2);
									
									$stmtRapportActivite1 = NvoRapportActivitesAg::searchByAgenceOutFamille($agenceUser['id'],$premierJour,$dernierJour,$result['idNvoTachesActivites']);
									$rapportActivite1 = array();
									while ($resultF = sqlsrv_fetch_array($stmtRapportActivite1, SQLSRV_FETCH_ASSOC)) {
										
										$rapportActivite1 = array(
											"id" => $resultF['idNvoRapportActivitesAG'],
											"dateEntree" => $resultF['dateEntree'],
											"commentaires" => $resultF['commentaires'],
											"agence" => $resultF['idAgence'],
											"user" => $resultF['idUser'],
											"tacheActivite" => $resultF['idTache'],
											"nombre" => $resultF['nombre'],
										);
									}
									
									if(!empty($rapportActivite1)){
										
														//	save($dateEntree,$famille,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
											$addRapport = NvoRapportActivitesAg::save($today,'Aucune',''.$taux.'',$user['idUser'],$agenceUser['id'],$result['idNvoTachesActivites'],0,$rapportActivite1['id']);

										
									}else{
										
										$addRapport = NvoRapportActivitesAg::save($today,'Aucune',''.$taux.'',$user['idUser'],$agenceUser['id'],$result['idNvoTachesActivites'],0);

									}
									
								}
								
							}
							
						} 
						
						
						
						$commentaires = $_POST[$tachesActivites[$i]['id'].'Com'];
					
										//	save($dateEntree,$famille,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
						$addRapport = NvoRapportActivitesAg::save($today,$familleRapport,$commentaires,$user['idUser'],$agenceUser['id'],$tachesActivites[$i]['id'],0,$rapportActivite['id']);

						if ($addRapport === true) {
							$message = "le rapport a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
						
					}else{
						
						
						// Calcul du taux attiente global
						
						$stmtTachesActivites = NvoTachesActivites::all();
						// $tachesActivites = array();
						$pers = array();
						while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
							
							if($result['statut'] == 1){
								
								$designation = explode('_',$result['designation']);
								
								if(strcmp($designation[0], 'Taux global a date') == 0){
									
									$mag = explode(' ',$agenceUser['nomMag']);
									$stmtVentes = RequeteVentes::SelectAgence($mag[0]);
									$montantVentes = 0;
									$pers = array();
									while ($result1 = sqlsrv_fetch_array($stmtVentes, SQLSRV_FETCH_ASSOC)) {
										$montantVentes = $montantVentes + $result1['MONTANT_TTC'];
									}
									
									$taux = round((100*$montantVentes)/$agenceUser['objectif'], 2);
									
									$stmtRapportActivite1 = NvoRapportActivitesAg::searchByAgenceOutFamille($agenceUser['id'],$premierJour,$dernierJour,$result['idNvoTachesActivites']);
									$rapportActivite1 = array();
									while ($resultF = sqlsrv_fetch_array($stmtRapportActivite1, SQLSRV_FETCH_ASSOC)) {
										
										$rapportActivite1 = array(
											"id" => $resultF['idNvoRapportActivitesAG'],
											"dateEntree" => $resultF['dateEntree'],
											"commentaires" => $resultF['commentaires'],
											"agence" => $resultF['idAgence'],
											"user" => $resultF['idUser'],
											"tacheActivite" => $resultF['idTache'],
											"nombre" => $resultF['nombre'],
										);
									}
									
									if(!empty($rapportActivite1)){
										
														//	save($dateEntree,$famille,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
											$addRapport = NvoRapportActivitesAg::save($today,'Aucune',''.$taux.'',$user['idUser'],$agenceUser['id'],$result['idNvoTachesActivites'],0,$rapportActivite1['id']);

										
									}else{
										
										$addRapport = NvoRapportActivitesAg::save($today,'Aucune',''.$taux.'',$user['idUser'],$agenceUser['id'],$result['idNvoTachesActivites'],0);

									}
									
								}
								
							}
							
						} 
						
						/// var_dump('Test 02');
						$commentaires = $_POST[$tachesActivites[$i]['id'].'Com'];
					
										//	save($dateEntree,$commentaires,$idUser,$idAgence,$idTache,$id = null)
						$addRapport = NvoRapportActivitesAg::save($today,$familleRapport,$commentaires,$user['idUser'],$agenceUser['id'],$tachesActivites[$i]['id'],0);

						if ($addRapport === true) {
							$message = "le rapport a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
					}
					
					
				 }
				
			}
			
			}else{
				
				$message = "Erreur lors de l'enregistrement";
				$result = array("statuts" => 1,"mes" => $message);
				
			}

		echo json_encode($result); 
	}
	
	// Edit le rapport des agences par famille
	
	public function updateRapportFamille(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];
			
            $stmtNvoRapportActivites = NvoRapportActivitesAg::searchById($id);
            $rapportActivite = array();
            while ($result = sqlsrv_fetch_array($stmtNvoRapportActivites, SQLSRV_FETCH_ASSOC)) {
				
				$stmtTachesActivite = NvoTachesActivites::searchById($result['idTache']);
				$tacheActivite = array();
				while ($result0 = sqlsrv_fetch_array($stmtTachesActivite, SQLSRV_FETCH_ASSOC)) {
					$tacheActivite = array(
						"id" => $result0['idNvoTachesActivites'],
						"designation" => $result0['designation'],
						"standard" => $result0['standard'],
					);
				}
				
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
				
                $rapportActivite = array(
					"id" => $result['idNvoRapportActivitesAG'],
					"dateEntree" => $result['dateEntree'],
					"famille" => $result['famille'],
					"commentaires" => $result['commentaires'],
					"nombre" => $result['nombre'],
					"agence" => $agence['designation'],
					"user" => $user1['login'],
					"tacheActivite" => $tacheActivite['designation'], 
					);
            }


            $add = false;

            if(!empty($rapportActivite)){

                $content = '

                <form action="'.App::url('ajax.NvoRapportActivite.editNvoRapportActivite').'" method="POST" id="form-editNvoRapportActivite">
                    <input type="hidden" class="idNvoRapportActivite" name="idNvoRapportActivite" value="'.$rapportActivite['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Famille</label>
                            <input type="text" class="editFamille form-control add-tooltip" id="editFamille" value="'.$rapportActivite['famille'].'" name="editFamille" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" disabled>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">'.$rapportActivite['tacheActivite'].'</label>
                            <textarea class="form-control editTacheActivite" id="editTacheActivite" name="editTacheActivite" placeholder="Note Importante">'.$rapportActivite['commentaires'].'</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-offset-9 col-md-3" style="padding-top: 25px;">
                            <button type="submit" class="register btn btn-primary ">Enregistrer</button>
                        </div>
                    </div>
                    <div class="clearfix hidden loader">
                        <center>
                            <h2 class="header smaller lighter grey">
                                <i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
                            </h2>
                        </center>
                    </div>
                </form>

                    <script type="text/javascript">

                        $( "#form-editNvoRapportActivite" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var id = $(".idNvoRapportActivite").val();
                            var editTacheActivite = $(".editTacheActivite").val();

                                if (url != " " && id != " " && editTacheActivite != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+id+"&editTacheActivite="+editTacheActivite,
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
                                    alert("Veuillez rensiegner tous les champs obligatoires");
                                }

                        });


                    </script>

                ';
                $result = array("statuts" => 0, "content" => $content);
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
	
	public function editNvoRapportActivite(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['editTacheActivite']) && !empty($_POST['editTacheActivite'])) {

            $editTacheActivite = ($_POST['editTacheActivite']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtNvoRapportActivites = NvoRapportActivitesAg::searchById($id);
            $rapportActivite = array();
            while ($result = sqlsrv_fetch_array($stmtNvoRapportActivites, SQLSRV_FETCH_ASSOC)) {
				
				$stmtTachesActivite = NvoTachesActivites::searchById($result['idTache']);
				$tacheActivite = array();
				while ($result0 = sqlsrv_fetch_array($stmtTachesActivite, SQLSRV_FETCH_ASSOC)) {
					$tacheActivite = array(
						"id" => $result0['idNvoTachesActivites'],
						"designation" => $result0['designation'],
						"standard" => $result0['standard'],
					);
				}
				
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
				
                $rapportActivite = array(
					"id" => $result['idNvoRapportActivitesAG'],
					"dateEntree" => $result['dateEntree'],
					"famille" => $result['famille'],
					"commentaires" => $result['commentaires'],
					"nombre" => $result['nombre'],
					"agence" => $result['idAgence'],
					"user" => $result['idUser'],
					"idTache" => $result['idTache'],
					);
            }

            if(!empty($rapportActivite)){
							// save($dateEntree,$famille,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
						
				 $addUpdate = NvoRapportActivitesAg::save(date('Y-m-d',date_timestamp_get($rapportActivite['dateEntree'])),$rapportActivite['famille'],$editTacheActivite,$rapportActivite['user'],$rapportActivite['agence'],$rapportActivite['idTache'],0,$rapportActivite['id']);
                //$addUpdate = TachesActivites::save($designation,$standard,$id);

                if ($addUpdate == TRUE) {
                    $message = "La mise a jour de la tache a été bien enregistré";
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