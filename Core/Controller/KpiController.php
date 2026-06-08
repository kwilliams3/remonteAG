<?php

namespace Core\Controller;

use Core\Database\Kpi;
use Core\Database\User;
use Core\Database\CheckList;
use Core\Database\Agence;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class KpiController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtKpi = Kpi::all();
		$kpis = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
			
			$pers = array(
				"id" => $result['idKpi'],
				"designation" => $result['designation'],
				"processus" => $result['processus'],
				"unite" => $result['unite'],
				"seuil" => $result['seuil'],
			);
			$kpis[] = $pers;
						
			  }

        $this->render('Kpi.index',compact('kpis'));
	
		}

    public function addKpi()
    {
        header('content-type: application/json');
        $result = [];
		
             if(isset($_POST['Designation']) && !empty($_POST['Designation']) && isset($_POST['processus']) && !empty($_POST['processus']) && isset($_POST['unite']) && !empty($_POST['unite']) && isset($_POST['seuil']) && !empty($_POST['seuil'])) {

						$Designation = $_POST['Designation'];
						$processus = $_POST['processus'];
						$unite = $_POST['unite'];
						$seuil = $_POST['seuil'];
												
						$addKpi = Kpi::save($Designation,$processus,$unite,$seuil);

						if ($addKpi === true) {
							$message = "le kpi a bien ete enregistre";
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

    public function updateKpi(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtKpi = Kpi::searchById($id);
            $kpi = array();
            while ($result = sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
                $kpi = array(
                   "id" => $result['idKpi'],
					"designation" => $result['designation'],
					"processus" => $result['processus'],
					"unite" => $result['unite'],
					"seuil" => $result['seuil'],
					);
            }
			
			$listeUnite = " ";

                if (strcmp($kpi['unite'], 'Nombre') == 0) {
                    $listeUnite .= " <option value='Nombre' selected> Nombre </option>";
                } else {
                    $listeUnite .= " <option value='Nombre'> Nombre </option>";
                }
                if (strcmp($kpi['unite'], 'Pourcentage') == 0) {
                    $listeUnite .= " <option value='Pourcentage' selected> Pourcentage </option>";
                } else {
                    $listeUnite .= " <option value='Pourcentage'> Pourcentage </option>";
                }

			$listeProcessus = " ";

                if (strcmp($kpi['processus'], 'Ventes') == 0) {
                    $listeProcessus .= " <option value='Ventes' selected> Ventes </option>";
                } else {
                    $listeProcessus .= " <option value='Ventes'> Ventes </option>";
                }
                if (strcmp($kpi['processus'], 'Achat') == 0) {
                    $listeProcessus .= " <option value='Achat' selected> Achat </option>";
                } else {
                    $listeProcessus .= " <option value='Achat'> Achat </option>";
                }

            $add = false;

            if(!empty($kpi)){

                $content = '

                <form action="'.App::url('ajax.kpi.editKpi').'" method="POST" id="form-EditKpi">
                    <input type="hidden" class="idKpi" name="idKpi" value="'.$kpi['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationEdit form-control add-tooltip" id="designationEdit" value="'.$kpi['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
					
					<label for="form-field-8">Unite</label>
						<select type="text" class="form-control uniteEdit" id="uniteEdit" name="uniteEdit">
							'.$listeUnite.'
						</select>
					
					<label for="form-field-8">Processus</label>
						<select type="text" class="form-control processusEdit" id="processusEdit" name="processusEdit">
								'.$listeProcessus.'
						</select>
						
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Seuil</label>
                            <input type="text" class="seuilEdit form-control add-tooltip" id="seuilEdit" value="'.$kpi['seuil'].'" name="code" data-placeholder="Entrer le seuil" title="Entrer l\'objectif" style="width: 100%;" required>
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

                        $( "#form-EditKpi" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idKpi = $(".idKpi").val();
                            var designationEdit = $(".designationEdit").val();
                            var uniteEdit = $(".uniteEdit").val();
                            var processusEdit = $(".processusEdit").val();
                            var seuilEdit = $(".seuilEdit").val();
							

                                if (url != " " && idKpi != " " && designationEdit != " " && uniteEdit != " " && processusEdit != " " && seuilEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idKpi+"&designationEdit="+designationEdit+"&uniteEdit="+uniteEdit+"&processusEdit="+processusEdit+"&seuilEdit="+seuilEdit,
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

    public function editKpi(){
        header('content-type: application/json');
        $result = [];
		
        if(isset($_POST['designationEdit']) && !empty($_POST['designationEdit']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['uniteEdit']) && !empty($_POST['uniteEdit']) && isset($_POST['processusEdit']) && !empty($_POST['processusEdit']) && isset($_POST['seuilEdit']) && !empty($_POST['seuilEdit'])) {

            $designation = ($_POST['designationEdit']);
            $uniteEdit = ($_POST['uniteEdit']);
			$processusEdit = ($_POST['processusEdit']);
            $seuilEdit = ($_POST['seuilEdit']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtKpi = Kpi::searchById($id);
            $kpi = array();
            while ($result = sqlsrv_fetch_array($stmtKpi, SQLSRV_FETCH_ASSOC)) {
                $kpi = array(
                   "id" => $result['idKpi'],
					"designation" => $result['designation'],
					"processus" => $result['processus'],
					"unite" => $result['unite'],
					"seuil" => $result['seuil'],
					);
            }

            if(!empty($kpi)){
                $addUpdate = Kpi::save($designation,$processusEdit,$uniteEdit,$seuilEdit,$id);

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