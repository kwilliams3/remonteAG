<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\Calendrier;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class CalendrierController extends AppController{

    public function index(){
		
		$stmtCalendrier = Calendrier::all();
		$calendriers = array();
		$pers = array();
		
		while ($result = sqlsrv_fetch_array($stmtCalendrier, SQLSRV_FETCH_ASSOC)) {
			
				$recurrence  = 'Aucun';
				
				$recurrence01 = explode(" ", $result['recurence']);
				
				if (strcmp($recurrence01[0],'1') == 0) {
					
					$recurrence = "Annuel";
				} 
				
				if (strcmp($recurrence01[0],'2') == 0) {
					
					$recurrence = "Bi-Annuel";
				} 
				
				if (strcmp($recurrence01[0],'3') == 0) {
					
					$recurrence = "Tri-Annuel";
				} 
				
				if (strcmp($recurrence01[0],'Mensuel') == 0) {
					
					$recurrence = "Mensuel";
				} 
			
			$pers = array(
				"id" => $result['idCalendrier'],
				"tachesStrategiques" => $result['tachesStrategiques'],
				"periodicite" => $result['periodicite'],
				"outils" => $result['outils'],
				"pilotes" => $result['pilotes'],
				"recurence" => $recurrence,
			);
			$calendriers[] = $pers;
		}

	$this->render('calendrier.index',compact('calendriers'));
	
}

    public function addCalendrier()
    {
        header('content-type: application/json');
        $result = [];

			$auth = App::getDBAuth();
			$session = Session::getInstance();
			
			$user = $_SESSION['user'];
			
			// 'tachesStrat='+tachesStrat+'&recurrence='+recurrence+'&periodicite='+periodicite+'&outils='+outils+'&pilotes='+pilotes,

            if(isset($_POST['tachesStrat']) && !empty($_POST['tachesStrat']) && isset($_POST['periodicite']) && !empty($_POST['periodicite']) 
				&& isset($_POST['outils']) && !empty($_POST['outils']) && isset($_POST['pilotes']) && !empty($_POST['pilotes']) 
				&& isset($_POST['recurrence']) && !empty($_POST['recurrence'])) {

                $tachesStrat = $_POST['tachesStrat'];
                $periodicite = $_POST['periodicite'];
                $outils = $_POST['outils'];
                $pilotes = $_POST['pilotes'];
                $recurrence = $_POST['recurrence'];
				
											//   save($tachesStrategiques,$periodicite,$outils,$pilotes,$idUser,$id = null)
				$addCalendrier = Calendrier::save($tachesStrat,$periodicite,$outils,$pilotes,$recurrence,$user['idUser']);

                    if ($addCalendrier === true) {
                        $message = "l'evenement a bien ete enregistre";
                        $result = array("statuts" => 0, "mes" => $message);
                    } else {
                        $message = "Erreur lors de l'enregistrement";
                        $result = array("statuts" => 1,"mes" => $message);
                    }

            }else{
                $message = "Veuillez renseigner les champs obligatoires";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }


    public function updateCalendrier(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtCalendrier = Calendrier::searchById($id);
            $calendrier = array();
			
            while ($result = sqlsrv_fetch_array($stmtCalendrier, SQLSRV_FETCH_ASSOC)) {
				
                $calendrier = array(
                    "id" => $result['idCalendrier'],
					"tachesStrategiques" => $result['tachesStrategiques'],
					"periodicite" => $result['periodicite'],
					"outils" => $result['outils'],
					"pilotes" => $result['pilotes'],
					"recurence" => $result['recurence'],
                );
            }


            $add = false;

            if(!empty($calendrier)){
				
				// recuperer la liste de outils
				
				$listeOutils  = ' ';
					$outil = explode(" ", $calendrier['outils']);
					
                    if (strcmp($outil[0],'Note') == 0) {
                        $listeOutils .= " <option value='Note' selected> Note </option>";
                    } else {
                        $listeOutils .= " <option value='Note'> Note </option>";
                    }
					
                    if (strcmp($outil[0],'Teams_(Equipe_Générale)') == 0) {
                        $listeOutils .= " <option value='Teams_(Equipe_Générale)' selected> Teams (Equipe Générale) </option>";
                    } else {
                        $listeOutils .= " <option value='Teams_(Equipe_Générale)'> Teams (Equipe Générale) </option>";
                    }
					
                    if (strcmp($outil[0],'Outlook_et_dossier_Physique') == 0) {
                        $listeOutils .= " <option value='Outlook_et_dossier_Physique' selected> Outlook + dossier Physique </option>";
                    } else {
                        $listeOutils .= " <option value='Outlook_et_dossier_Physique'> Outlook + dossier Physique </option>";
                    }
					
                    if (strcmp($outil[0],'GLPI_en_respectant_les_priorités') == 0) {
                        $listeOutils .= " <option value='GLPI_en_respectant_les_priorités' selected> GLPI en respectant lespriorités </option>";
                    } else {
                        $listeOutils .= " <option value='GLPI_en_respectant_les_priorités'> GLPI en respectant lespriorités </option>";
                    }
					
					// recuperer la liste des pilotes
					
					$listePilotes  = ' ';
					$pilote = explode(" ", $calendrier['pilotes']);
					
                    if (strcmp($pilote[0],'Responsable_financier') == 0) {
                        $listePilotes .= " <option value='Responsable_financier' selected> Responsable financier </option>";
                    } else {
                        $listePilotes .= " <option value='Responsable_financier'> Responsable financier </option>";
                    }
					
					 if (strcmp($pilote[0],'RACI') == 0) {
                        $listePilotes .= " <option value='RACI' selected> RACI </option>";
                    } else {
                        $listePilotes .= " <option value='RACI'> RACI </option>";
                    }
					
					 if (strcmp($pilote[0],'Chefs_service') == 0) {
                        $listePilotes .= " <option value='Chefs_service' selected> Chefs service </option>";
                    } else {
                        $listePilotes .= " <option value='Chefs_service'> Chefs service </option>";
                    }
					
					 if (strcmp($pilote[0],'SG/DG') == 0) {
                        $listePilotes .= " <option value='SG/DG' selected> SG/DG </option>";
                    } else {
                        $listePilotes .= " <option value='SG/DG'> SG/DG </option>";
                    }
					
					// recuperer la Periodicite 
					
					 // Définir les mois en français
						$mois = array(
							1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
							5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
							9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
						);
						
						$trisMois = array(
							10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
						);
						
						$annee = date("Y");
					
					$listePeriodicite  = ' ';
					$periodicite = explode(" ", $calendrier['periodicite']);
					
					for ($i = 1; $i <= 12; $i++) {
						$mois_label = $mois[$i];
						
						if (strcmp($periodicite[0],$mois_label.'-2026') == 0) {
							$listePeriodicite .= " <option value='".$mois_label.'-2026'."' selected> ".$mois_label.'-2026'." </option>";
						} else {
							$listePeriodicite .= " <option value='".$mois_label.'-2026'."'> ".$mois_label.'-2026'." </option>";
						}
						
					}
					
					for ($i = 10; $i <= 12; $i++) {
						$mois_label = $trisMois[$i];
						
						if (strcmp($periodicite[0],$mois_label.'-'.$annee) == 0) {
							$listePeriodicite .= " <option value='".$mois_label.'-'.$annee."' selected> ".$mois_label.'-'.$annee." </option>";
						} else {
							$listePeriodicite .= " <option value='".$mois_label.'-'.$annee."'> ".$mois_label.'-'.$annee." </option>";
						}
						
					}
					
				// pour les reccurence

				$listeRecurrence  = '';
				
				$recurrence01 = explode(" ", $calendrier['recurence']);
				
				if (strcmp($recurrence01[0],'1') == 0) {
					$listeRecurrence .= " <option value='1' selected> Annuel </option>";
				} else {
					$listeRecurrence .= " <option value='1'> Annuel </option>";
				}
				
				if (strcmp($recurrence01[0],'2') == 0) {
					$listeRecurrence .= " <option value='2' selected> Bi-Annuel </option>";
				} else {
					$listeRecurrence .= " <option value='2'> Bi-Annuel </option>";
				}
								
				if (strcmp($recurrence01[0],'3') == 0) {
					$listeRecurrence .= " <option value='3' selected> Tri-Annuel </option>";
				} else {
					$listeRecurrence .= " <option value='3'> Tri-Annuel </option>";
				}
								
				if (strcmp($recurrence01[0],'Mensuel') == 0) {
					$listeRecurrence .= " <option value='Mensuel' selected> Mensuel </option>";
				} else {
					$listeRecurrence .= " <option value='Mensuel'> Mensuel </option>";
				}
				
			
                $content = '

                <form action="'.App::url('ajax.Calendrier.editCalendrier').'" method="POST" id="form-EditCalendrier">
                    <input type="hidden" class="idCalendrierEdit" name="idCalendrierEdit" value="'.$calendrier['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Taches Strategiques</label>
                            <input type="text" class="tachesStrategiquesEdit form-control add-tooltip" id="tachesStrategiquesEdit" value="'.$calendrier['tachesStrategiques'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Recurrence</label>
                            <select type="text" class="form-control recurrenceEdit" id="recurrenceEdit" name="recurrenceEdit">
								<option value="">Choisir la reccurrence</option>
                                '.$listeRecurrence.'
							</select>
						</div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Outils</label>
                            <select type="text" class="form-control outilsEdit" id="outilsEdit" name="outilsEdit">
								<option value="">Choisir l\'outil</option>
                                '.$listeOutils.'
							</select>
						</div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Pilotes</label>
                            <select type="text" class="form-control pilotesEdit" id="pilotesEdit" name="pilotesEdit">
								<option value="">Choisir le pilote/option>
                                '.$listePilotes.'
							</select>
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

                        $( "#form-EditCalendrier" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idCalendrierEdit = $(".idCalendrierEdit").val();
                            var tachesStrategiquesEdit = $(".tachesStrategiquesEdit").val();
                            var recurrenceEdit = $(".recurrenceEdit").val();
                            var outilsEdit = $(".outilsEdit").val();
                            var pilotesEdit = $(".pilotesEdit").val();

                                if (url != " " && idCalendrierEdit != " " && tachesStrategiquesEdit != " " && recurrenceEdit != " " && outilsEdit != " " && pilotesEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idCalendrierEdit+"&tachesStrategiquesEdit="+tachesStrategiquesEdit+"&recurrenceEdit="+recurrenceEdit+"&outilsEdit="+outilsEdit+"&pilotesEdit="+pilotesEdit,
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

    public function editCalendrier(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['tachesStrategiquesEdit']) && !empty($_POST['tachesStrategiquesEdit']) && isset($_POST['id']) && !empty($_POST['id']) 
			&& isset($_POST['recurrenceEdit']) && !empty($_POST['recurrenceEdit']) && isset($_POST['outilsEdit']) && !empty($_POST['outilsEdit'])
			&& isset($_POST['pilotesEdit']) && !empty($_POST['pilotesEdit'])) {

            $tachesStrategiquesEdit = ($_POST['tachesStrategiquesEdit']);
            $recurrenceEdit = ($_POST['recurrenceEdit']);
            $outilsEdit = ($_POST['outilsEdit']);
            $pilotesEdit = ($_POST['pilotesEdit']);
            $id = $_POST['id'];
			
            $addCalendrier = false;

             $stmtCalendrier = Calendrier::searchById($id);
				$calendrier = array();
				
				while ($result = sqlsrv_fetch_array($stmtCalendrier, SQLSRV_FETCH_ASSOC)) {
					
					$calendrier = array(
						"id" => $result['idCalendrier'],
						"tachesStrategiques" => $result['tachesStrategiques'],
						"periodicite" => $result['periodicite'],
						"outils" => $result['outils'],
						"pilotes" => $result['pilotes'],
						"idUser" => $result['idUser'],
						"recurence" => $result['recurence'],
					);
				}

            if(!empty($calendrier)){
				
										//   save($tachesStrategiques,$periodicite,$outils,$pilotes,$recurence,$idUser,$id = null)
				$addCalendrier = Calendrier::save($tachesStrategiquesEdit,$calendrier['periodicite'],$outilsEdit,$pilotesEdit,$recurrenceEdit,$calendrier['idUser'],$calendrier['id']);
				

                if ($addCalendrier == TRUE) {
                    $message = "l'evenement a été mise a jour";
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