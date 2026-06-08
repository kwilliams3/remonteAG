<?php

namespace Core\Controller;

use Core\Database\Kpi;
use Core\Database\TacheCheckControleur;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class TacheCheckControleurController extends AppController{

    public function index(){

		$stmtTacheCheckControleur = TacheCheckControleur::all();
		$taches = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTacheCheckControleur, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idTacheCheckControleur'],
				"designation" => $result['desgnation'],
				"heure" => $result['heure'],
				"typeTache" => $result['typeTache'],
				"periodicite" => $result['periodicite'],
				"module" => $result['module'],
				"designationModule" => $result['designationModule'],
			);
			$taches[] = $pers;
		}

        $this->render('TacheCheckControleur.index',compact('taches'));
	
	}

    public function AddTacheCheckControleur()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designationTacheControleur']) && !empty($_POST['designationTacheControleur']) 
				&& isset($_POST['heureTacheControleur']) && !empty($_POST['heureTacheControleur']) 
				&& isset($_POST['typeTacheControleur']) && !empty($_POST['typeTacheControleur']) 
				&& isset($_POST['periodiciteTacheControleur']) && !empty($_POST['periodiciteTacheControleur'])) {

                $designationTacheControleur = $_POST['designationTacheControleur'];
                $heureTacheControleur = $_POST['heureTacheControleur'];
                $typeTacheControleur = $_POST['typeTacheControleur'];
                $periodiciteTacheControleur = $_POST['periodiciteTacheControleur'];
                $moduleTacheControleur = $_POST['moduleTacheControleur'];
                $designationModuleTacheControleur = $_POST['designationModuleTacheControleur'];
					
											  // save($designation,$heure,$periodicite,$typeTache,$id = null)
                    $addTacheCheck = TacheCheckControleur::save($designationTacheControleur,$heureTacheControleur,$periodiciteTacheControleur,$typeTacheControleur,$moduleTacheControleur,$designationModuleTacheControleur);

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

    public function updateTacheCheckControleur(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTacheCheck = TacheCheckControleur::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheckControleur'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                    "typeTache" => $result['typeTache'],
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
					
					$listeTypeTache  = ' ';
                    if (strcmp($tache['typeTache'],'Agence    ') == 0) {
                        $listeTypeTache .= " <option value='Agence' selected> Agence </option>";
                    } else {
                        $listeTypeTache .= " <option value='Agence'> Agence </option>";
                    }
					
                    if (strcmp($tache['typeTache'],'Magasin   ') == 0) {
                        $listeTypeTache .= " <option value='Magasin' selected> Magasin </option>";
                    } else {
                        $listeTypeTache .= " <option value='Magasin' > Magasin </option>";
                    }

                $content = '

                <form action="'.App::url('ajax.TacheCheckControleur.editTacheCheckControleur').'" method="POST" id="form-EditTacheCheckControleur">
                    <input type="hidden" class="idTacheCheckControleur" name="idTacheCheckControleur" value="'.$tache['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEditControleur form-control add-tooltip" id="designationEditControleur" value="'.$tache['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Heure</label>
                            <input type="text" class="heureEditControleur form-control add-tooltip" id="heureEditControleur" value="'.$tache['heure'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Type Tache</label>
							<select type="text" class="form-control typeTacheEditControleur" id="typeTacheEditControleur" name="typeTacheEditControleur">
								<option value="">Choisir le type de tache</option>
                                '.$listeTypeTache.'
							</select>
						</div>
                    </div>	
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Periodicite</label>
							<select type="text" class="form-control periodiciteEditControleur" id="periodiciteEditControleur" name="periodiciteEditControleur">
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

                        $( "#form-EditTacheCheckControleur" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idTacheCheckControleur = $(".idTacheCheckControleur").val();
                            var designationEditControleur = $(".designationEditControleur").val();
                            var heureEditControleur = $(".heureEditControleur").val();
                            var typeTacheEditControleur = $(".typeTacheEditControleur").val();
                            var periodiciteEditControleur = $(".periodiciteEditControleur").val();

                                if (url != " " && idTacheCheckControleur != " " && designationEditControleur != " " && heureEditControleur != " " 
								    && typeTacheEditControleur != " " && periodiciteEditControleur != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idTacheCheckControleur+"&designation="+designationEditControleur+"&heure="+heureEditControleur+
										"&typeTacheEdit="+typeTacheEditControleur+"&periodiciteEdit="+periodiciteEditControleur,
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

    public function editTacheCheckControleur(){
        header('content-type: application/json');
        $result = [];
		
		/*  "id="+idTacheCheckControleur+"&designation="+designationEditControleur+"&heure="+heureEditControleur+
										"&typeTacheEdit="+typeTacheEditControleur+"&periodiciteEdit="+periodiciteEditControleur,  */

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) 
			&& isset($_POST['heure']) && !empty($_POST['heure']) && isset($_POST['typeTacheEdit']) && !empty($_POST['typeTacheEdit'])
		    && isset($_POST['periodiciteEdit']) && !empty($_POST['periodiciteEdit'])) {

            $designation = ($_POST['designation']);
            $heure = ($_POST['heure']);
            $typeTacheEdit = ($_POST['typeTacheEdit']);
            $periodiciteEdit = ($_POST['periodiciteEdit']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTacheCheck = TacheCheckControleur::searchById($id);
            $tache = array();
            while ($result = sqlsrv_fetch_array($stmtTacheCheck, SQLSRV_FETCH_ASSOC)) {
                $tache = array(
                    "id" => $result['idTacheCheckControleur'],
                    "designation" => $result['desgnation'],
                    "heure" => $result['heure'],
                    "typeTache" => $result['typeTache'],
                );
            }

            if(!empty($tache)){
				
				      //                 save($designation,$heure,$periodicite,$typeTache,$id = null)
                $addUpdate = TacheCheckControleur::save($designation,$heure,$periodiciteEdit,$typeTacheEdit,$id);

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