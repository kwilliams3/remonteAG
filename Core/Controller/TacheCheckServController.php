<?php

namespace Core\Controller;

use Core\Database\Kpi;
use Core\Database\TacheCheckServ;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class TacheCheckServController extends AppController{

    public function index(){

		$stmtTacheCheck = TacheCheckServ::all();
		$taches = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idTacheCheckServ'],
				"designation" => $result['desgnation'],
				"heure" => $result['heure'],
			);
			$taches[] = $pers;
		}
		
		// $stmtKpi = Kpi::all();
		// $kpis = array();
		// $pers = array();
		// while ($result = sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
			
			// $pers = array(
				// "id" => $result['idKpi'],
				// "designation" => $result['designation'],
				// "processus" => $result['processus'],
				// "unite" => $result['unite'],
				// "seuil" => $result['seuil'],
			// );
			// $kpis[] = $pers;
						
			  // }

        $this->render('TacheCheckServ.index',compact('taches'));
	
		}

    public function addTacheCheck()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designationTache']) && !empty($_POST['designationTache']) && isset($_POST['heureTache']) && !empty($_POST['heureTache']) && isset($_POST['periodiciteTache']) && !empty($_POST['periodiciteTache'])) {

                $designationTache = $_POST['designationTache'];
                $heureTache = $_POST['heureTache'];
                $periodiciteTache = $_POST['periodiciteTache'];

                    $addTacheCheck = TacheCheckServ::save($designationTache,$heureTache,$periodiciteTache);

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

    public function updateTacheCheck(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTacheCheck = TacheCheckServ::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheckServ'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                    "periodicite" => $result['periodicite'],
                );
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

                <form action="'.App::url('ajax.TacheCheckServ.editTacheCheckServ').'" method="POST" id="form-EditTacheCheckServ">
                    <input type="hidden" class="idTacheCheckServ" name="idTacheCheckServ" value="'.$tache['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEditServ form-control add-tooltip" id="designationEditServ" value="'.$tache['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Heure</label>
                            <input type="text" class="heureEditServ form-control add-tooltip" id="heureEditServ" value="'.$tache['heure'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>	
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Periodicite</label>
							<select type="text" class="form-control periodiciteEditServ" id="periodiciteEditServ" name="periodiciteEdit">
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

                        $( "#form-EditTacheCheckServ" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idTacheCheck = $(".idTacheCheckServ").val();
                            var designationEdit = $(".designationEditServ").val();
                            var heureEdit = $(".heureEditServ").val();
                            var periodiciteEdit = $(".periodiciteEditServ").val();

                                if (url != " " && idTacheCheck != " " && designationEdit != " " && heureEdit != " " && periodiciteEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idTacheCheck+"&designation="+designationEdit+"&heure="+heureEdit+"&periodiciteEdit="+periodiciteEdit,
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

        // }else {
            // $message = "Une erreur est survenue, r�essayez plus tard !!";
            // $result = array("statuts" => 1, "mes" => $message);
        // }

        echo json_encode($result);

    }

    public function editTacheCheckServ(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['heure']) && !empty($_POST['heure']) && isset($_POST['periodiciteEdit']) && !empty($_POST['periodiciteEdit'])) {

            $designation = ($_POST['designation']);
            $heure = ($_POST['heure']);
            $periodiciteEdit = ($_POST['periodiciteEdit']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTacheCheck = TacheCheckServ::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheckServ'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                );
            }

            if(!empty($tache)){
                $addUpdate = TacheCheckServ::save($designation,$heure,$periodiciteEdit,$id);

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