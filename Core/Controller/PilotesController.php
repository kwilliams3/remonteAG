<?php

namespace Core\Controller;

use Core\Database\Pilotes;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class PilotesController extends AppController{

    public function index(){

		// la conditio n pour la page d'erreur
		
		$stmtVentes = RequeteVentes::SelectAll();
		
		
			if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
			
				$stmtPilotes = Pilotes::all();
				$pilotes = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtPilotes, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idPilotes'],
						"designation" => $result['designation'],
					);
					$pilotes[] = $pers;
				}
			
		/*	$montantVentes = 0;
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

        $this->render('pilotes.index',compact('pilotes'));
			
			
			}
    }

    public function addPilotes()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation'])) {

                $designation = $_POST['designation'];
				
                    $addPilote = Pilotes::save($designation);

                    if ($addPilote === true) {
                        $message = "l'agence a bien ete enregistre";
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

    public function updatePilotes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtPilotes = Pilotes::searchById($id);
            $pilote = array();
            while ($result = sqlsrv_fetch_array($stmtPilotes, SQLSRV_FETCH_ASSOC)) {
                $pilote = array(
                    "id" => $result['idPilotes'],
                    "designation" => $result['designation'],
                );
            }


            $add = false;

            if(!empty($pilote)){

                $content = '

                <form action="'.App::url('ajax.pilotes.editPilotes').'" method="POST" id="form-EditPilotes">
                    <input type="hidden" class="idPilotes1" name="idPilotes1" value="'.$pilote['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designation1 form-control add-tooltip" id="designation1" value="'.$pilote['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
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

                        $( "#form-EditPilotes" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idPilotes = $(".idPilotes1").val();
                            var designation = $(".designation1").val();

                                if (url != " " && idPilotes != " " && designation != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idPilotes+"&designation="+designation,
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

    public function editPilotes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id'])) {

            $designation = ($_POST['designation']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtPilote = Pilotes::searchById($id);
            $pilote = array();
            while ($result = sqlsrv_fetch_array($stmtPilote, SQLSRV_FETCH_ASSOC)) {
                $pilote = array(
                    "id" => $result['idPilotes'],
                    "designation" => $result['designation'],
                );
            }

            if(!empty($pilote)){
                $addUpdate = Pilotes::save($designation,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement a ete bien enregistre";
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

    public function deletePilotes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtPilote = Pilotes::searchById($id);
            $pilote = array();
            while ($result = sqlsrv_fetch_array($stmtPilote, SQLSRV_FETCH_ASSOC)) {
                $pilote = array(
                    "id" => $result['idPilotes'],
                    "designation" => $result['designation'],
                );
            }
            if(!empty($pilote)){
                $addUpdate = Pilotes::delete($id);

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