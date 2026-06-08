<?php

namespace Core\Controller;

use Core\Database\Kpi;
use Core\Database\TacheCheckGest;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class TacheCheckGestController extends AppController{

    public function index(){

		$stmtTacheCheckGest = TacheCheckGest::all();
		$taches = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTacheCheckGest, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idTacheCheckGest'],
				"designation" => $result['desgnation'],
				"heure" => $result['heure'],
				"periodicite" => $result['periodicite'],
			);
			$taches[] = $pers;
		}
		
        $this->render('tacheCheckGest.index',compact('taches'));
	
	}

    public function addTacheCheckGest()
    {
        header('content-type: application/json');
        $result = [];


				// designationTacheGest !='' &&  heureTacheGest !='' && periodiciteTacheGest !='' &&  url !=''
				
            if(isset($_POST['designationTacheGest']) && !empty($_POST['designationTacheGest']) 
				&& isset($_POST['heureTacheGest']) && !empty($_POST['heureTacheGest']) 
				&& isset($_POST['periodiciteTacheGest']) && !empty($_POST['periodiciteTacheGest'])
				&& isset($_POST['moduleTacheGest']) && !empty($_POST['moduleTacheGest'])
				&& isset($_POST['designationModuleTacheGest']) && !empty($_POST['designationModuleTacheGest'])) {

                $designationTacheGest = $_POST['designationTacheGest'];
                $heureTacheGest = $_POST['heureTacheGest'];
                $periodiciteTacheGest = $_POST['periodiciteTacheGest'];
                $moduleTacheGest = $_POST['moduleTacheGest'];
                $designationModuleTacheGest = $_POST['designationModuleTacheGest'];
						
								//                   save($designation,$heure,$periodicite,$module,$designationModule,$id = null)
                    $addTacheCheck = TacheCheckGest::save($designationTacheGest,$heureTacheGest,$periodiciteTacheGest,$moduleTacheGest,$designationModuleTacheGest);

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

    public function updateTacheCheckGest(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTacheCheck = TacheCheckGest::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheckGest'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                    "periodicite" => $result['periodicite'],
                );
            }

            $add = false;

            if(!empty($tache)){
				
			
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

                <form action="'.App::url('ajax.TacheCheckGest.editTacheCheckGest').'" method="POST" id="form-editTacheCheckGest">
                    <input type="hidden" class="idTacheCheckGest" name="idTacheCheckGest" value="'.$tache['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEditGest form-control add-tooltip" id="designationEditGest" value="'.$tache['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Heure</label>
                            <input type="text" class="heureEditGest form-control add-tooltip" id="heureEditGest" value="'.$tache['heure'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>	
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Periodicite</label>
							<select type="text" class="form-control periodiciteEditGest" id="periodiciteEditGest" name="periodiciteEdit">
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

                        $( "#form-editTacheCheckGest" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idTacheCheckGest = $(".idTacheCheckGest").val();
                            var designationEditGest = $(".designationEditGest").val();
                            var heureEditGest = $(".heureEditGest").val();
                            var periodiciteEditGest = $(".periodiciteEditGest").val();

                                if (url != " " && idTacheCheckGest != " " && designationEditGest != " " && heureEditGest != " " && periodiciteEditGest != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idTacheCheckGest+"&designation="+designationEditGest+"&heure="+heureEditGest+"&periodiciteEdit="+periodiciteEditGest,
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

    public function editTacheCheckGest(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) 
			&& isset($_POST['heure']) && !empty($_POST['heure']) && isset($_POST['periodiciteEdit']) && !empty($_POST['periodiciteEdit'])) {

            $designation = ($_POST['designation']);
            $heure = ($_POST['heure']);
            $periodiciteEdit = ($_POST['periodiciteEdit']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTacheCheck = TacheCheckGest::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheckGest'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                );
            }

            if(!empty($tache)){
				
								//       save($designation,$heure,$periodicite,$id = null)
                $addUpdate = TacheCheckGest::save($designation,$heure,$periodiciteEdit,$id);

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