<?php

namespace Core\Controller;

use Core\Database\Concurrent;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class ConcurrentController extends AppController{

    public function index(){

		// la condition de la page d'erreur
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
			
				$montantVentes = 1;
				$montantVentesAll = 1;
				$objectifAgences = 1;
				
				$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
		
			}else{
				
				$stmtConcurrent = Concurrent::all();
				$concurrents = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
					$pers = array(
						"id" => $result['idConcurrent'],
						"designation" => $result['designation'],
						"famille" => $result['famille'],
					);
					$concurrents[] = $pers;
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
				
        $this->render('concurrent.index',compact('concurrents'));
		
			}
    }
	
	public function addConcurrent()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation'])) {

                $designation = $_POST['designation']; 
				// $famille = $_POST['famille'];

                    $addConcurrent = Concurrent::save($designation);

                    if ($addConcurrent === true) {
                        $message = "Le concurrent a bien ete enregistre";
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
	
	public function updateConcurrent(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtConcurrent = Concurrent::searchById($id);
            $concurrent = array();
            while ($result = sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
                $concurrent = array(
                    "id" => $result['idConcurrent'],
                    "designation" => $result['designation'],
                    "famille" => $result['famille'],
                );
            }


            $add = false;

            if(!empty($concurrent)){

                $content = '

                <form action="'.App::url('ajax.concurrent.editConcurrent').'" method="POST" id="form-EditConcurrent">
                    <input type="hidden" class="idConcurrent" name="idConcurrent" value="'.$concurrent['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEdit form-control add-tooltip" id="designationEdit" value="'.$concurrent['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
					<div class="row">
						<div class="col-sm-12">
							
							<label for="form-field-8">Famille</label>

							<textarea class="form-control familleConcurrentEdit" id="familleConcurrentEdit" name="familleConcurrentEdit"  placeholder="Famille Concurrent">'.$concurrent['famille'].'</textarea>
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

                        $( "#form-EditConcurrent" ).on("submit", function(e) {
                            e.preventDefault();
							
                            var url = $(this).attr("action");
                            var idConcurrent = $(".idConcurrent").val();
                            var designation = $(".designationEdit").val();
                            var famille = $(".familleConcurrentEdit").val();

                                if (url != " " && idConcurrent != " " && designation != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idConcurrent+"&designation="+designation+"&famille="+famille,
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
	
	public function editConcurrent(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) ) {

            $designation = ($_POST['designation']);
            $famille = ($_POST['famille']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtConcurrent = Concurrent::searchById($id);
            $concurrent = array();
            while ($result = sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
                $concurrent = array(
                    "id" => $result['idConcurrent'],
                    "designation" => $result['designation'],
                    "famille" => $result['famille'],
                );
            }


            if(!empty($concurrent)){
                $addUpdate = Concurrent::save($designation,$famille,$id);

                if ($addUpdate == TRUE) {
                    $message = "la mise a jour a ete bien enregistre";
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
	
	public function concurrentFamille(){

		$stmtConcurrent = Concurrent::searchByFamille();
		$concurrents = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtConcurrent, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idConcurrent'],
				"designation" => $result['designation'],
				"famille" => $result['famille'],
			);
			$concurrents[] = $pers;
		}
				
				
        $this->render('concurrent.concurrentFamille',compact('concurrents'));
    }
}

?>