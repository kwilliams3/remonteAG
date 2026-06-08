<?php

namespace Core\Controller;

use Core\Database\Chauffeurs;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class ChauffeursController extends AppController{

    public function index(){
		
			$stmtChauffeurs = Chauffeurs::all();
			$chauffeurs = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtChauffeurs, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idChauffeurs'],
					"nomChauffeurs" => $result['nomChauffeurs'],
					"region" => $result['region'],
				);
				$chauffeurs[] = $pers;
			}
			

        $this->render('chauffeurs.index',compact('chauffeurs'));
	
    }

    public function AddChauffeur()
    {
        header('content-type: application/json');
        $result = [];
		
            if(isset($_POST['nomChauffeurs']) && !empty($_POST['nomChauffeurs']) && isset($_POST['regionChauf']) && !empty($_POST['regionChauf'])) {

                $nomChauffeurs = $_POST['nomChauffeurs'];
                $region = $_POST['regionChauf'];

                    $addChauffeurs = Chauffeurs::save($nomChauffeurs,$region);

                    if ($addChauffeurs === true) {
                        $message = "Le chauffeurs a bien ete enregistre";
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

    public function updateChauffeurs(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtChauffeurs = Chauffeurs::searchById($id);
            $chauffeur = array();
            while ($result = sqlsrv_fetch_array($stmtChauffeurs, SQLSRV_FETCH_ASSOC)) {
                $chauffeur = array(
                    "id" => $result['idChauffeurs'],
					"nomChauffeurs" => $result['nomChauffeurs'],
					"region" => $result['region'],
                );
            }
			$listeRegion = ' ';
			$regionOld = explode(" ", $chauffeur['region']);
			if (strcmp($regionOld[0],'Littoral') == 0) {
				$listeRegion .= " <option value='Littoral' selected> Littoral </option>";
			} else {
				$listeRegion .= " <option value='Littoral'> Littoral </option>";
			}
			
			if (strcmp($regionOld[0],'Centre') == 0) {
				$listeRegion .= " <option value='Centre' selected> Centre </option>";
			} else {
				$listeRegion .= " <option value='Centre'> Centre </option>";
			}


            if(!empty($chauffeur)){

                $content = '

                <form action="'.App::url('ajax.chauffeurs.editChauffeurs').'" method="POST" id="form-EditChaufeurs">
                    <input type="hidden" class="idChauffeurs" name="idChauffeurs" value="'.$chauffeur['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Nom Chauffeur</label>
                            <input type="text" class="nomChauffeursEdit form-control add-tooltip" id="nomChauffeursEdit" value="'.$chauffeur['nomChauffeurs'].'" name="code" data-placeholder="Entrer le nom du chauffeur" title="Entrer le nom du chauffeur" style="width: 100%;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Region</label>
							<label class="block clearfix">
								<span class="block input-icon input-icon-right">
									<select type="text" class="form-control regionEdit" id="regionEdit" name="regionEdit">
										'.$listeRegion.'
									</select>
								</span>
							</label>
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

                        $( "#form-EditChaufeurs" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idChauffeurs = $(".idChauffeurs").val();
                            var nomChauffeursEdit = $(".nomChauffeursEdit").val();
                            var regionEdit = $(".regionEdit").val();

                                if (url != " " && idChauffeurs != " " && nomChauffeursEdit != " " && regionEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idChauffeurs+"&nomChauffeursEdit="+nomChauffeursEdit+"&regionEdit="+regionEdit,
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

    public function editChauffeurs(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['nomChauffeursEdit']) && !empty($_POST['nomChauffeursEdit']) && isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['regionEdit']) && !empty($_POST['regionEdit'])) {

            $nomChauffeursEdit = ($_POST['nomChauffeursEdit']);
            $regionEdit = ($_POST['regionEdit']);
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtChauffeurs = Chauffeurs::searchById($id);
            $chauffeur = array();
            while ($result = sqlsrv_fetch_array($stmtChauffeurs, SQLSRV_FETCH_ASSOC)) {
                $chauffeur = array(
                    "id" => $result['idChauffeurs'],
					"nomChauffeurs" => $result['nomChauffeurs'],
					"region" => $result['region'],
                );
            }

            if(!empty($chauffeur)){
				//public static function save($nomChauffeurs,$region,$id = null)
                $addUpdate = Chauffeurs::save($nomChauffeursEdit,$regionEdit,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement du chauffeur a ete bien enregistre";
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