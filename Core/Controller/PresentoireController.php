<?php

namespace Core\Controller;

use Core\Database\Presentoire;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class PresentoireController extends AppController{

    public function index(){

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
	
	$this->render('presentoire.index',compact('presentoires'));
	
   }

    public function addPresentoire()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designationPres']) && !empty($_POST['designationPres']) && isset($_FILES['imagePres']) && !empty($_FILES['imagePres'])) {

                $designation = $_POST['designationPres'];

					move_uploaded_file($_FILES['imagePres']['tmp_name'], 'Presentoires/' . basename($_FILES['imagePres']['name']));
                    
					$add = Presentoire::save($designation,$_FILES['imagePres']['name']);

                    if ($add === true) {
                        $message = "le presentoire a bien ete enregistre";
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

    public function updateAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtAgence = Agence::searchById($id);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result['idAgence'],
                    "designation" => $result['designation'],
                    "objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
                );
            }


            $add = false;

            if(!empty($agence)){

                $content = '

                <form action="'.App::url('ajax.agence.editAgence').'" method="POST" id="form-EditAgence">
                    <input type="hidden" class="idAgence1" name="idAgence" value="'.$agence['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designation1 form-control add-tooltip" id="designation1" value="'.$agence['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="objectif1 form-control add-tooltip" id="objectif1" value="'.$agence['objectif'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="site1 form-control add-tooltip" id="site1" value="'.$agence['nomMag'].'" name="code" data-placeholder="Entrer la designation" title="Entrer l\'objectif" style="width: 100%;" required>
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

                        $( "#form-EditAgence" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idAgence = $(".idAgence1").val();
                            var designation = $(".designation1").val();
                            var objectif = $(".objectif1").val();
                            var site = $(".site1").val();

                                if (url != " " && idAgence != " " && designation != " " && objectif != " " && site != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idAgence+"&designation="+designation+"&objectif="+objectif+"&site="+site,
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

    public function editAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['objectif']) && !empty($_POST['objectif']) && isset($_POST['site']) && !empty($_POST['site'])) {

            $designation = ($_POST['designation']);
            $objectif = ($_POST['objectif']);
            $site = ($_POST['site']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtAgence = Agence::searchById($id);
            $agence = array();
            while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result['idAgence'],
                    "designation" => $result['designation'],
                    "objectif" => $result['objectif'],
                    "nomMag" => $result['nomMag'],
                );
            }

            if(!empty($agence)){
                $addUpdate = Agence::save($designation,$objectif,$site,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de l'agence a ete bien enregistre";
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