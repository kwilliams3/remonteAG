<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\ActionsChecklistChefLigne;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class ActionsChecklistChefLigneController extends AppController{

    public function index(){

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
			
        $this->render('TacheChefLigne.actionsChecklist',compact('actionsChecklists'));
	
    }

    public function addActionsChecklistChefLigne()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation'])) {

                $designation = $_POST['designation'];

                    $addActions = ActionsChecklistChefLigne::save($designation);

                    if ($addActions === true) {
                        $message = "l'action a bien ete enregistre";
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

    public function updateActionsChecklistChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtAction = ActionsChecklistChefLigne::searchById($id);
            $action = array();
            while ($result = sqlsrv_fetch_array($stmtAction, SQLSRV_FETCH_ASSOC)) {
                $action = array(
                    "id" => $result['idActionsChecklistChefLigne'],
                    "designation" => $result['designation'],
                );
            }


            $add = false;

            if(!empty($action)){

                $content = '

                <form action="'.App::url('ajax.actionsChecklistChefLigne.editActionsChecklistChefLigne').'" method="POST" id="form-EditActionsChecklistChefLigne">
                    <input type="hidden" class="idActions" name="idActions" value="'.$action['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationAction form-control add-tooltip" id="designationAction" value="'.$action['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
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

                        $( "#form-EditActionsChecklistChefLigne" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idActions = $(".idActions").val();
                            var designationAction = $(".designationAction").val();

                                if (url != " " && idActions != " " && designationAction != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idActions+"&designation="+designationAction,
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

    public function editActionsChecklistChefLigne(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id'])) {

            $designation = ($_POST['designation']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtAction = ActionsChecklistChefLigne::searchById($id);
            $action = array();
            while ($result = sqlsrv_fetch_array($stmtAction, SQLSRV_FETCH_ASSOC)) {
                $action = array(
                    "id" => $result['idActionsChecklistChefLigne'],
                    "designation" => $result['designation'],
                );
            }

            if(!empty($action)){
                $addUpdate = ActionsChecklistChefLigne::save($designation,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de l'action a ete bien enregistre";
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