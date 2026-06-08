<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\TypeRotation;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class TypeRotationController extends AppController{

    public function index(){

		$stmtTypeRotation = TypeRotation::all();
		$typesRotations = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTypeRotation, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idTypeRotation'],
				"designation" => $result['designation'],
			);
			$typesRotations[] = $pers;
		}
		
        $this->render('typeRotation.index',compact('typesRotations'));

    }

    public function addTypeRotation()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation'])) {

                $designation = $_POST['designation'];

                    $addTypeRotation = TypeRotation::save($designation);

                    if ($addTypeRotation === true) {
                        $message = "le type de rotation a bien ete enregistre";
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

    public function updateTypeRotation(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTypeRotation = TypeRotation::searchById($id);
            $typeRotation = array();
            while ($result = sqlsrv_fetch_array($stmtTypeRotation, SQLSRV_FETCH_ASSOC)) {
                $typeRotation = array(
                    "id" => $result['idTypeRotation'],
                    "designation" => $result['designation'],
                );
            }


            $add = false;

            if(!empty($typeRotation)){

                $content = '

                <form action="'.App::url('ajax.TypeRotation.editTypeRotation').'" method="POST" id="form-EditTypeRotation">
                    <input type="hidden" class="idTypeRotation" name="idTypeRotation" value="'.$typeRotation['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEdit form-control add-tooltip" id="designationEdit" value="'.$typeRotation['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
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

                        $( "#form-EditTypeRotation" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idTypeRotation = $(".idTypeRotation").val();
                            var designationEdit = $(".designationEdit").val();

                                if (url != " " && idTypeRotation != " " && designationEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idTypeRotation+"&designationEdit="+designationEdit,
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

    public function editTypeRotation(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designationEdit']) && !empty($_POST['designationEdit']) && isset($_POST['id']) && !empty($_POST['id'])) {

            $designationEdit = ($_POST['designationEdit']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTypeRotation = TypeRotation::searchById($id);
            $typeRotation = array();
            while ($result = sqlsrv_fetch_array($stmtTypeRotation, SQLSRV_FETCH_ASSOC)) {
                $typeRotation = array(
                    "id" => $result['idTypeRotation'],
                    "designation" => $result['designation'],
                );
            }

            if(!empty($typeRotation)){
                $addUpdate = TypeRotation::save($designationEdit,$id);

                if ($addUpdate == TRUE) {
                    $message = "le mise jour a ete bien enregistre";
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