<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\Veille;
use Core\Database\User;
use Core\Database\NewClient;
use Core\Database\RapportAg;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class RapportAGController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];
		
		$stmtAgenceUser = Agence::searchById($user['agence']);
		$agenceUser = array();
		while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
			$agenceUser = array(
				"id" => $result3['idAgence'],
				"designation" => $result3['designation'],
			);
		}
	
		// algo pour recuperer les veilles de l'utilisateur connecter
		
			$stmtVeille = Veille::veilleMoisActuel();
			$nbreVeille = 0;
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtVeille, SQLSRV_FETCH_ASSOC)) {
			
				$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($user1['agence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
					if($agenceUser['id'] == $agence['id']){
						
						$nbreVeille = $nbreVeille + 1;
				
					}
			}
			
			// algo pour recuperer les veilles de l'utilisateur connecter
		
			$stmtNewClient = NewClient::newClientMoisActuel();
			$nbreNewClients = 0;
			
			while ($result = sqlsrv_fetch_array($stmtNewClient, SQLSRV_FETCH_ASSOC)) {
			
				$stmt = User::searchById($result['idUser']);
				$user1 = array();
				while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					$user1 = array("idUser"=>$result1['idUser'],
						"login"=>$result1['login'],
						"agence"=>$result1['agence'],
					);
				}
				
				$stmtAgence = Agence::searchById($user1['agence']);
				$agence = array();
				while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
					$agence = array(
						"id" => $result2['idAgence'],
						"designation" => $result2['designation'],
					);
				}
				
					if($agenceUser['id'] == $agence['id']){
						
						$nbreNewClients = $nbreNewClients + 1;
				
					}
			}
			
		$stmtRapportAg = RapportAg::all();
        $rapportsAg = array();
        $pers = array();
        while ($result = sqlsrv_fetch_array($stmtRapportAg, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['agence']);
			$agence = array();
			while ($result3= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$agence = array(
					"id" => $result3['idAgence'],
					"designation" => $result3['designation'],
				);
			}
			
			$privileges = 'Agence';
			if(in_array($user['privilege'] ,explode(',',$privileges))) {
			
				if($user['agence'] == $result['agence']){
					
					$pers =  array("idRapportAG"=>$result['idRapportAG'],
						"dateEntree"=>$result['dateEntree'],
						"objectifsVeilles"=>$result['objectifsVeilles'],
						"realisationsVeilles"=>$result['realisationsVeilles'],
						"observationsVeilles"=>$result['observationsVeilles'],
						"propositionsVeilles"=>$result['propositionsVeilles'],
						"objectifsNewClient"=>$result['objectifsNewClient'],
						"realisationsNewClient"=>$result['realisationsNewClient'],
						"observationsNewClient"=>$result['observationsNewClient'],
						"propositionsNewClient"=>$result['propositionsNewClient'],
						"outilsTravail"=>$result['outilsTravail'],
						"tempsLivraisonClient"=>$result['tempsLivraisonClient'],
						"idUser"=>$result['idUser'],
						"agence"=>$agence['designation'],
					);
					
					$rapportsAg[] = $pers;
					
					}
					
			 }else{
				
					$pers =  array("idRapportAG"=>$result['idRapportAG'],
						"dateEntree"=>$result['dateEntree'],
						"objectifsVeilles"=>$result['objectifsVeilles'],
						"realisationsVeilles"=>$result['realisationsVeilles'],
						"observationsVeilles"=>$result['observationsVeilles'],
						"propositionsVeilles"=>$result['propositionsVeilles'],
						"objectifsNewClient"=>$result['objectifsNewClient'],
						"realisationsNewClient"=>$result['realisationsNewClient'],
						"observationsNewClient"=>$result['observationsNewClient'],
						"propositionsNewClient"=>$result['propositionsNewClient'],
						"outilsTravail"=>$result['outilsTravail'],
						"tempsLivraisonClient"=>$result['tempsLivraisonClient'],
						"idUser"=>$result['idUser'],
						"agence"=>$agence['designation'],
					);
				
				$rapportsAg[] = $pers;
				 
			 }
		 
		 }
		
        
		$this->render('rapportAg.index',compact('rapportsAg','nbreVeille','nbreNewClients'));
	
		
    }

    public function AddNewRapportAG()
    {
        header('content-type: application/json');
        $result = [];
		
            if(isset($_POST['ObjectifsVeillesRap']) && !empty($_POST['ObjectifsVeillesRap'])  
				&& isset($_POST['observationsVeillesRap']) && !empty($_POST['observationsVeillesRap']) && isset($_POST['proposVeillesRap']) && !empty($_POST['proposVeillesRap'])
			    && isset($_POST['objectifsNewCltsRap']) && !empty($_POST['objectifsNewCltsRap']) 
				&& isset($_POST['observationsNewCltsRap']) && !empty($_POST['observationsNewCltsRap']) && isset($_POST['propositionsNewCltsRap']) && !empty($_POST['propositionsNewCltsRap'])
				&& isset($_POST['outilsManquantsRap']) && !empty($_POST['outilsManquantsRap']) && isset($_POST['tempsLivraisonCltRap']) && !empty($_POST['tempsLivraisonCltRap'])) {

                $ObjectifsVeillesRap = (int)$_POST['ObjectifsVeillesRap'];
                $realisationsVeillesRap = (int)$_POST['realisationsVeillesRap'];
                $observationsVeillesRap = $_POST['observationsVeillesRap'];
                $proposVeillesRap = $_POST['proposVeillesRap'];
                $objectifsNewCltsRap = (int)$_POST['objectifsNewCltsRap'];
                $realisationsNewCltsRap = (int)$_POST['realisationsNewCltsRap'];
                $observationsNewCltsRap = $_POST['observationsNewCltsRap'];
                $propositionsNewCltsRap = $_POST['propositionsNewCltsRap'];
                $outilsManquantsRap = $_POST['outilsManquantsRap'];
                $tempsLivraisonCltRap = $_POST['tempsLivraisonCltRap'];
					
					/* public static function save($dateEntree,$objectifsVeilles,$realisationsVeilles,$observationsVeilles,$propositionsVeilles,$objectifsNewClient
            ,$realisationsNewClient,$observationsNewClient,$propositionsNewClient,$outilsTravail,$tempsLivraisonClient,$idUser,$agence,$id = null) */ 
					
					// recuperer la date du jour
					$date = date('d-m-Y');
					$today = date("Y-m-d h:m:s");
					
					$auth = App::getDBAuth();
					$session = Session::getInstance();

					$user = $_SESSION['user'];
					
					$stmtAgenceUser = Agence::searchById($user['agence']);
					$agenceUser = array();
					while ($result3= sqlsrv_fetch_array($stmtAgenceUser, SQLSRV_FETCH_ASSOC)) {
						$agenceUser = array(
							"id" => $result3['idAgence'],
							"designation" => $result3['designation'],
						);
					}
					
					
					// recuperer les elements si cela existe deja 
					
					$stmtRapportAg = RapportAg::rapportActuel($user['agence']);
					$rapportsAg = array();
					
					while ($result = sqlsrv_fetch_array($stmtRapportAg, SQLSRV_FETCH_ASSOC)) {
						
						$rapportsAg =  array("idRapportAG"=>$result['idRapportAG'],
							"dateEntree"=>$result['dateEntree'],
							"objectifsVeilles"=>$result['objectifsVeilles'],
							"realisationsVeilles"=>$result['realisationsVeilles'],
							"observationsVeilles"=>$result['observationsVeilles'],
							"propositionsVeilles"=>$result['propositionsVeilles'],
							"objectifsNewClient"=>$result['objectifsNewClient'],
							"realisationsNewClient"=>$result['realisationsNewClient'],
							"observationsNewClient"=>$result['observationsNewClient'],
							"propositionsNewClient"=>$result['propositionsNewClient'],
							"outilsTravail"=>$result['outilsTravail'],
							"tempsLivraisonClient"=>$result['tempsLivraisonClient'],
							"idUser"=>$result['idUser'],
							"agence"=>$result['agence'],
						);
						
					}
						
					if(!empty($rapportsAg)){
						
						   $addNewRapportAG = RapportAg::save($today,$ObjectifsVeillesRap,$realisationsVeillesRap,$observationsVeillesRap,$proposVeillesRap,
								$objectifsNewCltsRap,$realisationsNewCltsRap,$observationsNewCltsRap,$propositionsNewCltsRap,$outilsManquantsRap,$tempsLivraisonCltRap,
								$user['idUser'],$agenceUser['id'],$rapportsAg['idRapportAG']);

							if ($addNewRapportAG === true) {
								$message = "le rapport a bien ete enregistre";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}

					}else{
						
						$addNewRapportAG = RapportAg::save($today,$ObjectifsVeillesRap,$realisationsVeillesRap,$observationsVeillesRap,$proposVeillesRap,
							$objectifsNewCltsRap,$realisationsNewCltsRap,$observationsNewCltsRap,$propositionsNewCltsRap,$outilsManquantsRap,$tempsLivraisonCltRap,
							$user['idUser'],$agenceUser['id']);

						if ($addNewRapportAG === true) {
							$message = "le rapport a bien ete enregistre";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
						
					}
					
            }else{
                $message = "Veuillez renseigner les champs obligatoires 0001111";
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