<?php

namespace Core\Controller;

use Core\Database\TypeArticle;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class TypeArticleController extends AppController{

    public function index(){
	
		$stmtTypeArticle = TypeArticle::all();
		$typeArticles = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtTypeArticle, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idTypeArticle'],
				"designation" => $result['designation'],
				"idUser" => $result['idUser'],
				"dateEntree" => $result['dateEntree'],
			);
			$typeArticles[] = $pers;
		}
		
        $this->render('typeArticle.index',compact('typeArticles'));
	
    }

    public function addTypeArticle()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['designation']) && !empty($_POST['designation'])) {

                $designation = $_POST['designation'];
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				$user = $_SESSION['user'];
				
									//  save($dateEntree,$designation,$idUser,$id = null)
                    $addTypeArticle = TypeArticle::save($today,$designation,$user['idUser']);

                    if ($addTypeArticle === true) {
                        $message = "Le type d'article a bien été enregistre";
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

    public function updateTypeArticle(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

            $stmtTypeArticle = TypeArticle::searchById($id);
            $TypeArticle = array();
            while ($result = sqlsrv_fetch_array($stmtTypeArticle, SQLSRV_FETCH_ASSOC)) {
                $TypeArticle = array(
                   "id" => $result['idTypeArticle'],
					"designation" => $result['designation'],
					"idUser" => $result['idUser'],
					"dateEntree" => $result['dateEntree'],
                );
            }


            $addTypeArticle = false;

            if(!empty($TypeArticle)){

                $content = '

                <form action="'.App::url('ajax.typeArticle.editTypeArticle').'" method="POST" id="form-EditTypeArticle">
                    <input type="hidden" class="idType" name="idType" value="'.$TypeArticle['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationTypeEdit form-control add-tooltip" id="designationTypeEdit" value="'.$TypeArticle['designation'].'" name="code" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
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

                        $( "#form-EditTypeArticle" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idType = $(".idType").val();
                            var designation = $(".designationTypeEdit").val();

                                if (url != " " && idType != " " && designation != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idType+"&designation="+designation,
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

    public function editTypeArticle(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['designation']) && !empty($_POST['designation']) && isset($_POST['id']) && !empty($_POST['id'])) {

            $designation = ($_POST['designation']);
            $id = $_POST['id'];

            $addUpdate = false;
			
			$date = date('d-m-Y');
			$today = date("Y-m-d h:m:s");

            $stmtTypeArticle = TypeArticle::searchById($id);
            $TypeArticle = array();
            while ($result = sqlsrv_fetch_array($stmtTypeArticle, SQLSRV_FETCH_ASSOC)) {
                $TypeArticle = array(
                   "id" => $result['idTypeArticle'],
					"designation" => $result['designation'],
					"idUser" => $result['idUser'],
					"dateEntree" => $result['dateEntree'],
                );
            }

            if(!empty($TypeArticle)){
							//       		save($today,$designation,$user['idUser']);
                $addUpdate = TypeArticle::save($today,$designation,$TypeArticle['idUser'],$TypeArticle['id']);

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