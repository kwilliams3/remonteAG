<?php

namespace Core\Controller;

use Core\Database\IndicateursChefLigne;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class IndicateursChefLigneController extends AppController{

    public function index(){
			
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
	
	$this->render('TacheChefLigne.indicateursMajeurs',compact('indicateurs'));
	
}

    public function addIndicateurs()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation'])) {

                $designation = $_POST['designation'];

                    $addIndicateurs = IndicateursChefLigne::save($designation);

                    if ($addIndicateurs === true) {
                        $message = "l'indicateur a bien ete enregistre";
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

    public function updateIndicateurs(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtIndicateurs = IndicateursChefLigne::searchById($id);
			$indicateur = array();
			while ($result = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
				$indicateur = array(
					"id" => $result['idIndicateursChefLigne'],
					"designation" => $result['designation'],
				);
			}


            $add = false;

            if(!empty($indicateur)){

                $content = '

                <form action="'.App::url('ajax.indicateursChefLigne.editIndicateur').'" method="POST" id="form-editIndicateur">
                    <input type="hidden" class="idIndicateur" name="idIndicateur" value="'.$indicateur['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationIn form-control add-tooltip" id="designationIn" value="'.$indicateur['designation'].'" name="designationIn" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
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

                        $( "#form-editIndicateur" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idIndicateur = $(".idIndicateur").val();
                            var designationIn = $(".designationIn").val();

                                if (url != " " && idIndicateur != " " && designationIn != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idIndicateur+"&designation="+designationIn,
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

    public function editIndicateur(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id'])) {

            $designation = ($_POST['designation']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtIndicateurs = IndicateursChefLigne::searchById($id);
			$indicateur = array();
			while ($result = sqlsrv_fetch_array($stmtIndicateurs, SQLSRV_FETCH_ASSOC)) {
				$indicateur = array(
					"id" => $result['idIndicateursChefLigne'],
					"designation" => $result['designation'],
				);
			}

            if(!empty($indicateur)){
                $addUpdate = IndicateursChefLigne::save($designation,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de l'indicateur a ete bien enregistre";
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