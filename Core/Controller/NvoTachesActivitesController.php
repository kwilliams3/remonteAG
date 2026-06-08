<?php

namespace Core\Controller;

use Core\Database\NvoTachesActivites;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class NvoTachesActivitesController extends AppController{

    public function index(){
		
		$stmtTachesActivites = NvoTachesActivites::all();
		$tachesActivites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTachesActivites, SQLSRV_FETCH_ASSOC)) {
			
            if($result['statut'] == 0){
                
                $pers = array(
				"id" => $result['idNvoTachesActivites'],
				"designation" => $result['designation'],
				"standard" => $result['standard'],
                );
                
                $tachesActivites[] = $pers;
                
            }
            
		}
		

	$this->render('NvoTachesActivites.index',compact('tachesActivites'));

}

    public function addTacheActivite()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['standard']) && !empty($_POST['standard'])) {

                $designation = $_POST['designation'];
                $standard = $_POST['standard'];

                    $addTache = NvoTachesActivites::save($designation,$standard);

                    if ($addTache === true) {
                        $message = "La tache a bien été enregistré";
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

    public function updateTacheActivite(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];
			
            $stmtTachesActivite = NvoTachesActivites::searchById($id);
            $tachesActivite = array();
            while ($result = sqlsrv_fetch_array($stmtTachesActivite, SQLSRV_FETCH_ASSOC)) {
                $tachesActivite = array(
                    "id" => $result['idNvoTachesActivites'],
					"designation" => $result['designation'],
					"standard" => $result['standard'],
                );
            }


            $add = false;

            if(!empty($tachesActivite)){

                $content = '

                <form action="'.App::url('ajax.tachesActivites.editTacheActivite').'" method="POST" id="form-EditTacheActivite">
                    <input type="hidden" class="idTache" name="idTache" value="'.$tachesActivite['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEditTache form-control add-tooltip" id="designationEditTache" value="'.$tachesActivite['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Standard</label>
                            <input type="text" class="standardEditTache form-control add-tooltip" id="standardEditTache" value="'.$tachesActivite['standard'].'" name="code" data-placeholder="Entrer la designation" title="Entrer le standard" style="width: 100%;" required>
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

                        $( "#form-EditTacheActivite" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var id = $(".idTache").val();
                            var designation = $(".designationEditTache").val();
                            var standard = $(".standardEditTache").val();

                                if (url != " " && id != " " && designation != " " && standard != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+id+"&designation="+designation+"&standard="+standard,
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

    public function editTacheActivite(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['standard']) && !empty($_POST['standard'])) {

            $designation = ($_POST['designation']);
            $standard = ($_POST['standard']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtTachesActivite = TachesActivites::searchById($id);
            $tachesActivite = array();
            while ($result = sqlsrv_fetch_array($stmtTachesActivite, SQLSRV_FETCH_ASSOC)) {
                $tachesActivite = array(
                    "id" => $result['idNvoTachesActivites'],
					"designation" => $result['designation'],
					"standard" => $result['standard'],
                );
            }

            if(!empty($tachesActivite)){
                $addUpdate = TachesActivites::save($designation,$standard,$id);

                if ($addUpdate == TRUE) {
                    $message = "La mise a jour de la tache a été bien enregistré";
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