<?php

namespace Core\Controller;

use Core\Database\Kpi;
use Core\Database\TacheChefLigne;
use Core\Database\IndicateursChefLigne;
use Core\Database\ActionsChecklistChefLigne;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class TacheChefLigneController extends AppController{

    public function index(){

		$stmtTacheChefLigne = TacheChefLigne::all();
		$taches = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTacheChefLigne, SQLSRV_FETCH_ASSOC)) {
			
			$stmtIndicateurs = IndicateursChefLigne::searchById($result['indicateursMajeurs']);
			$indicateur = array();
			while ($result1 = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
				$indicateur = array(
					"id" => $result1['idIndicateursChefLigne'],
					"designation" => $result1['designation'],
				);
			}
			
			$stmtAction = ActionsChecklistChefLigne::searchById($result['actionsChecklist']);
            $action = array();
            while ($result2 = sqlsrv_fetch_array($stmtAction, SQLSRV_FETCH_ASSOC)) {
                $action = array(
                    "id" => $result2['idActionsChecklistChefLigne'],
                    "designation" => $result2['designation'],
                );
            }
			
			
			$pers = array(
				"id" => $result['idTacheChefLigne'],
				"designation" => $result['designation'],
				"indicateursMajeurs" => $indicateur['designation'],
				"actionsChecklist" => $action['designation'],
				"heure" => $result['heure'],
				"periodicite" => $result['periodicite'],
			);
			$taches[] = $pers;
		}
		
		// Liste des indicateurs
		
		$stmtIndicateurs = IndicateursChefLigne::all();
		$indicateurs = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idIndicateursChefLigne'],
				"designation" => $result['designation'],
			);
			$indicateurs[] = $pers;
		}
		
		
		// Liste des actions pour la checklist
		
		$stmtActions = ActionsChecklistChefLigne::all();
			$actionsChecklists = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtActions, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idActionsChecklistChefLigne'],
					"designation" => $result['designation'],
				);
				$actionsChecklists[] = $pers;
			}

        $this->render('tacheChefLigne.index',compact('taches','indicateurs','actionsChecklists'));
	
	}

    public function addTacheChefLigne()
    {
        header('content-type: application/json');
        $result = [];
		
		/*       'designationTache='+designationTache+'&heureTache='+heureTache+
						'&periodiciteTache='+periodiciteTache+'&indicateurTache='+indicateurTache+'&actionTacheLigne='+actionTacheLigne,     */

            if(isset($_POST['designationTache']) && !empty($_POST['designationTache']) && isset($_POST['heureTache']) && !empty($_POST['heureTache']) 
			&& isset($_POST['indicateurTache']) && !empty($_POST['indicateurTache']) && isset($_POST['periodiciteTache']) && !empty($_POST['periodiciteTache'])
			&& isset($_POST['actionTacheLigne']) && !empty($_POST['actionTacheLigne'])) {

                $designationTache = $_POST['designationTache'];
                $heureTache = $_POST['heureTache'];
                $indicateurTache = $_POST['indicateurTache'];
                $periodiciteTache = $_POST['periodiciteTache'];
                $actionTacheLigne = $_POST['actionTacheLigne'];

											   //    save($designation,$indicateursMajeurs,$actionsChecklist,$heure,$periodicite,$id = null)
                    $addTacheCheck = TacheChefLigne::save($designationTache,$indicateurTache,$actionTacheLigne,$heureTache,$periodiciteTache);

                    if ($addTacheCheck === true) {
                        $message = "la tache a bien ete enregistre";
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

    public function updateTacheChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTacheChefLigne = TacheChefLigne::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheChefLigne, SQLSRV_FETCH_ASSOC)) {
                $tache =  array(
					"id" => $result['idTacheChefLigne'],
					"designation" => $result['designation'],
					"indicateursMajeurs" => $result['indicateursMajeurs'],
					"actionsChecklist" => $result['actionsChecklist'],
					"heure" => $result['heure'],
					"periodicite" => $result['periodicite'],
				);
            }
			
			$listeIndicateurs = ' ';
				$stmtIndicateurs = IndicateursChefLigne::all();
				$indicateurs = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idIndicateursChefLigne'],
						"designation" => $result['designation'],
					);
					$indicateurs[] = $pers;
				}

			$listeActions = ' ';
				$stmtActions = ActionsChecklistChefLigne::all();
				$actionsChecklists = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtActions, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idActionsChecklistChefLigne'],
						"designation" => $result['designation'],
					);
					$actionsChecklists[] = $pers;
				}


            $add = false;

            if(!empty($tache)){
				
				if (!empty($indicateurs)) {
					foreach ($indicateurs as $indicateur) {
						if (strcmp($tache['indicateursMajeurs'], $indicateur['id']) == 0) {
							$listeIndicateurs .= ' <option value="' . $indicateur['id'] . '" selected> ' . $indicateur['designation'] . ' </option>';
						} else {
							$listeIndicateurs .= ' <option value="' . $indicateur['id'] . '"> ' . $indicateur['designation'] . ' </option>';
						}
					}
				}
				
				if (!empty($actionsChecklists)) {
					foreach ($actionsChecklists as $actionsChecklist) {
						if (strcmp($tache['actionsChecklist'], $actionsChecklist['id']) == 0) {
							$listeActions .= ' <option value="' . $actionsChecklist['id'] . '" selected> ' . $actionsChecklist['designation'] . ' </option>';
						} else {
							$listeActions .= ' <option value="' . $actionsChecklist['id'] . '"> ' . $actionsChecklist['designation'] . ' </option>';
						}
					}
				}
			
			
			    $listePeriodicite  = ' ';
                    if (strcmp($tache['periodicite'],'Journalier     ') == 0) {
                        $listePeriodicite .= " <option value='Journalier' selected> Journalier </option>";
                    } else {
                        $listePeriodicite .= " <option value='Journalier'> Journalier </option>";
                    }
					
                    if (strcmp($tache['periodicite'],'Hebdomadaire   ') == 0) {
                        $listePeriodicite .= " <option value='Hebdomadaire' selected> Hebdomadaire </option>";
                    } else {
                        $listePeriodicite .= " <option value='Hebdomadaire' > Hebdomadaire </option>";
                    }
					
					if (strcmp($tache['periodicite'],'Mensuel        ') == 0) {
                        $listePeriodicite .= " <option value='Mensuel' selected> Mensuel </option>";
                    } else {
                        $listePeriodicite .= " <option value='Mensuel' > Mensuel </option>";
                    }

                $content = '

                <form action="'.App::url('ajax.TacheChefLigne.editTacheChefLigne').'" method="POST" id="form-editTacheChefLigne">
                    <input type="hidden" class="idTacheChefLigneEdit" name="idTacheChefLigneEdit" value="'.$tache['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationChefLigneEdit form-control add-tooltip" id="designationChefLigneEdit" value="'.$tache['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Heure</label>
                            <input type="text" class="heureChefLigneEdit form-control add-tooltip" id="heureChefLigneEdit" value="'.$tache['heure'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Indicateurs Majeurs</label>
							<select type="text" class="form-control indicateursMajeursChefLigneEdit" id="indicateursMajeursChefLigneEdit" name="indicateursMajeursChefLigneEdit">
								<option value="">Choisir l\'indicateur Majeurs</option>
                                '.$listeIndicateurs.'
							</select>
						</div>
                    </div>	
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Actions CheckList</label>
							<select type="text" class="form-control actionsChecklistChefLigneEdit" id="actionsChecklistChefLigneEdit" name="actionsChecklistChefLigneEdit">
								<option value="">Choisir l\'action checkList</option>
                                '.$listeActions.'
							</select>
						</div>
                    </div>	
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Periodicite</label>
							<select type="text" class="form-control periodiciteChefLigneEdit" id="periodiciteChefLigneEdit" name="periodiciteEdit">
								<option value="">Choisir la periodicite</option>
                                '.$listePeriodicite.'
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

                        $( "#form-editTacheChefLigne" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idTacheChefLigneEdit = $(".idTacheChefLigneEdit").val();
                            var designationChefLigneEdit = $(".designationChefLigneEdit").val();
                            var heureChefLigneEdit = $(".heureChefLigneEdit").val();
                            var indicateursMajeursChefLigneEdit = $(".indicateursMajeursChefLigneEdit").val();
                            var actionsChecklistChefLigneEdit = $(".actionsChecklistChefLigneEdit").val();
                            var periodiciteChefLigneEdit = $(".periodiciteChefLigneEdit").val();

                                if (url != " " && idTacheChefLigneEdit != " " && designationChefLigneEdit != " " && heureChefLigneEdit != " " 
								   && indicateursMajeursChefLigneEdit != " " && actionsChecklistChefLigneEdit != " " && periodiciteChefLigneEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idTacheChefLigneEdit+"&designation="+designationChefLigneEdit+"&heure="+heureChefLigneEdit+
										 "&indicateursMajeurs="+indicateursMajeursChefLigneEdit+"&actionsChecklist="+actionsChecklistChefLigneEdit+
										 "&periodicite="+periodiciteChefLigneEdit,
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

    public function editTacheChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) 
			&& isset($_POST['heure']) && !empty($_POST['heure']) && isset($_POST['indicateursMajeurs']) && !empty($_POST['indicateursMajeurs'])
		    && isset($_POST['actionsChecklist']) && !empty($_POST['actionsChecklist']) && isset($_POST['periodicite']) && !empty($_POST['periodicite'])) {

            $designation = ($_POST['designation']);
            $heure = ($_POST['heure']);
            $indicateursMajeurs = ($_POST['indicateursMajeurs']);
            $actionsChecklist = ($_POST['actionsChecklist']);
            $periodicite = ($_POST['periodicite']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTacheChefLigne = TacheChefLigne::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheChefLigne, SQLSRV_FETCH_ASSOC)) {
                $tache =  array(
					"id" => $result['idTacheChefLigne'],
					"designation" => $result['designation'],
					"indicateursMajeurs" => $result['indicateursMajeurs'],
					"actionsChecklist" => $result['actionsChecklist'],
					"heure" => $result['heure'],
					"periodicite" => $result['periodicite'],
				);
            }

            if(!empty($tache)){
										//    save($designation,$indicateursMajeurs,$actionsChecklist,$heure,$periodicite,$id = null)
                $addUpdate = TacheChefLigne::save($designation,$indicateursMajeurs,$actionsChecklist,$heure,$periodicite,$id);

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