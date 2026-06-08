<?php

namespace Core\Controller;

use Core\Database\SolutionAgence;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class SolutionAgenceController extends AppController{

    public function index(){

		// la condition pour la page d'erreur
		$stmtVentes = RequeteVentes::SelectAll();
		
		if(strcmp('Non Connection',(string)$stmtVentes) == 0){
		
			$montantVentes = 1;
			$montantVentesAll = 1;
			$objectifAgences = 1;
			
			$this->render('home.erreur',compact('montantVentes','montantVentesAll','objectifAgences'));
	
		}else{
			
			$stmtSolutionAgence = SolutionAgence::all();
			$solutionsAg = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtSolutionAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idSolutionAgence'],
					"typedifficulte" => $result['typeDifficulte'],
					"pilote" => $result['pilotes'],
					"service" => $result['service'],
					"contact" => $result['contact'],
					"description" => $result['description'],
				);
				$solutionsAg[] = $pers;
			}
			
		/* $montantVentes = 0;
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

        $this->render('solutionAgence.index',compact('solutionsAg'));
	
		}

    }

    public function addSolutionAgence()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['typedifficulte']) && !empty($_POST['typedifficulte']) && isset($_POST['pilote']) && !empty($_POST['pilote']) && isset($_POST['service']) && !empty($_POST['service']) && isset($_POST['contact']) && !empty($_POST['contact']) && isset($_POST['description']) && !empty($_POST['description'])) {

                $typedifficulte = $_POST['typedifficulte'];
                $pilote = $_POST['pilote'];
                $service = $_POST['service'];
                $contact = $_POST['contact'];
                $description = $_POST['description'];
				
                    $addSolutionAgence = SolutionAgence::save($typedifficulte,$pilote,$service,$contact,$description);

                    if ($addSolutionAgence === true) {
                        $message = "La solution agence a bien ete enregistre";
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

    public function updateSolutionAgence(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

			$stmtSolutionAgence = SolutionAgence::searchById($id);
			$solutionsAg = array();
			while ($result = sqlsrv_fetch_array($stmtSolutionAgence, SQLSRV_FETCH_ASSOC)) {
				$solutionsAg = array(
					"id" => $result['idSolutionAgence'],
					"typeDifficulte" => $result['typeDifficulte'],
					"pilote" => $result['pilotes'],
					"service" => $result['service'],
					"contact" => $result['contact'],
					"description" => $result['description'],
				);
			}


            $add = false;

            if(!empty($solutionsAg)){
				
				$listeTypeDifficulte = " ";

                if (strcmp($solutionsAg['typeDifficulte'], 'PRIX                                              ') == 0) {
                    $listeTypeDifficulte .= " <option value='PRIX' selected> PRIX </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='PRIX'> PRIX </option>";
                }
                if (strcmp($solutionsAg['typeDifficulte'], 'ACHALANDAGE                                       ') == 0) {
                    $listeTypeDifficulte .= " <option value='ACHALANDAGE' selected> ACHALANDAGE </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='ACHALANDAGE'> ACHALANDAGE </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'NON CONFORMITE                                    ') == 0) {
                    $listeTypeDifficulte .= " <option value='NON CONFORMITE' selected> NON CONFORMITE </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='NON CONFORMITE'> NON CONFORMITE </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'CONTROLE EXTERNE                                  ') == 0) {
                    $listeTypeDifficulte .= " <option value='CONTROLE EXTERNE' selected> CONTROLE EXTERNE </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='CONTROLE EXTERNE'> CONTROLE EXTERNE </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'FAIBLESSE STOCK                                   ') == 0) {
                    $listeTypeDifficulte .= " <option value='FAIBLESSE STOCK' selected> FAIBLESSE STOCK </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='FAIBLESSE STOCK'> FAIBLESSE STOCK </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'Difficlutes des travaux en agences                ') == 0) {
                    $listeTypeDifficulte .= " <option value='Difficlutes des travaux en agences' selected> Difficlutes des travaux en agences </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='Difficlutes des travaux en agences'> Difficlutes des travaux en agences </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'LOGISTIQUE                                        ') == 0) {
                    $listeTypeDifficulte .= " <option value='LOGISTIQUE' selected> LOGISTIQUE </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='LOGISTIQUE'> LOGISTIQUE </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'INFORMATIQUE                                      ') == 0) {
                    $listeTypeDifficulte .= " <option value='INFORMATIQUE' selected> INFORMATIQUE </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='INFORMATIQUE'> INFORMATIQUE </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'DIFFICULTES CLIENTS                               ') == 0) {
                    $listeTypeDifficulte .= " <option value='DIFFICULTES CLIENTS' selected> DIFFICULTES CLIENTS </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='DIFFICULTES CLIENTS'> DIFFICULTES CLIENTS </option>";
                }
				if (strcmp($solutionsAg['typeDifficulte'], 'RESSOURCES                                        ') == 0) {
                    $listeTypeDifficulte .= " <option value='RESSOURCES' selected> RESSOURCES </option>";
                } else {
                    $listeTypeDifficulte .= " <option value='RESSOURCES'> RESSOURCES </option>";
                }
				
				$listePilotes = " ";

                if (strcmp($solutionsAg['pilote'], 'FABIEN TAMTO        ') == 0) {
                    $listePilotes .= " <option value='FABIEN TAMTO' selected> FABIEN TAMTO </option>";
                } else {
                    $listePilotes .= " <option value='FABIEN TAMTO'> FABIEN TAMTO </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'PAUL DJEMBISSI      ') == 0) {
                    $listePilotes .= " <option value='PAUL DJEMBISSI' selected> PAUL DJEMBISSI </option>";
                } else {
                    $listePilotes .= " <option value='PAUL DJEMBISSI'> PAUL DJEMBISSI </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'KEMOE SERGE         ') == 0) {
                    $listePilotes .= " <option value='KEMOE SERGE' selected> KEMOE SERGE </option>";
                } else {
                    $listePilotes .= " <option value='KEMOE SERGE'> KEMOE SERGE </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'SECRETAIRE CHEF DE LIGNE') == 0) {
                    $listePilotes .= " <option value='SECRETAIRE CHEF DE LIGNE' selected> SECRETAIRE CHEFS DE LIGNE </option>";
                } else {
                    $listePilotes .= " <option value='SECRETAIRE CHEF DE LIGNE'> SECRETAIRE CHEFS DE LIGNE </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'WOUABE JEAN BERTRAND ') == 0) {
                    $listePilotes .= " <option value='WOUABE JEAN BERTRAND' selected> WOUABE JEAN BERTRAND </option>";
                } else {
                    $listePilotes .= " <option value='WOUABE JEAN BERTRAND'> WOUABE JEAN BERTRAND </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'DZUMAFO CONSTANT     ') == 0) {
                    $listePilotes .= " <option value='DZUMAFO CONSTANT' selected> DZUMAFO CONSTANT </option>";
                } else {
                    $listePilotes .= " <option value='DZUMAFO CONSTANT'> DZUMAFO CONSTANT </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'PATRICK NDEFFO       ') == 0) {
                    $listePilotes .= " <option value='PATRICK NDEFFO' selected> PATRICK NDEFFO </option>";
                } else {
                    $listePilotes .= " <option value='PATRICK NDEFFO'> PATRICK NDEFFO </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'ALAIN SIMO           ') == 0) {
                    $listePilotes .= " <option value='ALAIN SIMO' selected> ALAIN SIMO </option>";
                } else {
                    $listePilotes .= " <option value='ALAIN SIMO'> ALAIN SIMO </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'SUPERVISEUR/REGIONAL/RC') == 0) {
                    $listePilotes .= " <option value='SUPERVISEUR/REGIONAL/RC' selected> SUPERVISEUR/REGIONAL/RC </option>";
                } else {
                    $listePilotes .= " <option value='SUPERVISEUR/REGIONAL/RC'> SUPERVISEUR/REGIONAL/RC </option>";
                }
				if (strcmp($solutionsAg['pilote'], 'SIGNIE FELIX         ') == 0) {
                    $listePilotes .= " <option value='SIGNIE FELIX' selected> SIGNIE FELIX </option>";
                } else {
                    $listePilotes .= " <option value='SIGNIE FELIX'> SIGNIE FELIX </option>";
                }
				
				$listeService = " ";

                if (strcmp($solutionsAg['service'], 'ACHAT          ') == 0) {
                    $listeService .= " <option value='ACHAT' selected> ACHAT </option>";
                } else {
                    $listeService .= " <option value='ACHAT'> ACHAT </option>";
                }
                if (strcmp($solutionsAg['service'], 'MOYENS GENERAUX') == 0) {
                    $listeService .= " <option value='MOYENS GENERAUX' selected> MOYENS GENERAUX </option>";
                } else {
                    $listeService .= " <option value='MOYENS GENERAUX'> MOYENS GENERAUX </option>";
                }
                if (strcmp($solutionsAg['service'], 'COMMERCIAL     ') == 0) {
                    $listeService .= " <option value='COMMERCIAL' selected> COMMERCIAL </option>";
                } else {
                    $listeService .= " <option value='COMMERCIAL'> COMMERCIAL </option>";
                }
                if (strcmp($solutionsAg['service'], 'LOGISTIQUE     ') == 0) {
                    $listeService .= " <option value='LOGISTIQUE' selected> LOGISTIQUE </option>";
                } else {
                    $listeService .= " <option value='LOGISTIQUE'> LOGISTIQUE </option>";
                }
                if (strcmp($solutionsAg['service'], 'INFORMATIQUE   ') == 0) {
                    $listeService .= " <option value='INFORMATIQUE' selected> INFORMATIQUE </option>";
                } else {
                    $listeService .= " <option value='INFORMATIQUE'> INFORMATIQUE </option>";
                }
                if (strcmp($solutionsAg['service'], 'GESTION STOCK  ') == 0) {
                    $listeService .= " <option value='GESTION STOCK' selected> GESTION STOCK </option>";
                } else {
                    $listeService .= " <option value='GESTION STOCK'> GESTION STOCK </option>";
                }
				if (strcmp($solutionsAg['service'], 'RH             ') == 0) {
                    $listeService .= " <option value='RH' selected> RH </option>";
                } else {
                    $listeService .= " <option value='RH'> RH </option>";
                }
                

                $content = '

                <form action="'.App::url('ajax.solutionAgence.editSolutionAgence').'" method="POST" id="form-editSolutionAgence">
                    <input type="hidden" class="idSolutionAgence" name="idSolutionAgence" id="idSolutionAgence" value="'.$solutionsAg['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Type Difficlute</label>
								<select type="text" class="form-control" id="typeDifficulteEdit" name="typeDifficulteEdit">
									'.$listeTypeDifficulte.'
								</select>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Pilotes</label>
								<select type="text" class="form-control" id="piloteEdit" name="piloteEdit">
									'.$listePilotes.'
								</select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Service</label>
								<select type="text" class="form-control" id="serviceEdit" name="serviceEdit">
									'.$listeService.'
								</select>
                        </div>
                    </div>
					
					<div class="col-sm-12">
					
						<label for="form-field-8">Contact</label>
						
						<input type="Text" class="form-control" id="contactEdit" name="contactEdit"  value="'.$solutionsAg['contact'].'" placeholder="Entrer l\'objectif"  />
						
						<label for="form-field-8">Decrisption</label>
						
						<textarea class="form-control" id="descriptionEdit" name="descriptionEdit" placeholder="Description de la solution">'.$solutionsAg['description'].'</textarea>
						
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

                        $( "#form-editSolutionAgence" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idSolutionAgence = $("#idSolutionAgence").val();
                            var typeDifficulteEdit = $("#typeDifficulteEdit").val();
                            var piloteEdit = $("#piloteEdit").val();
                            var serviceEdit = $("#serviceEdit").val();
                            var contactEdit = $("#contactEdit").val();
                            var descriptionEdit = $("#descriptionEdit").val();
							

                                if (url != " " && idSolutionAgence != " " && typeDifficulteEdit != " " && piloteEdit != " " && serviceEdit != " " && contactEdit != " " && descriptionEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idSolutionAgence+"&typeDifficulteEdit="+typeDifficulteEdit+"&piloteEdit="+piloteEdit+"&serviceEdit="+serviceEdit+"&contactEdit="+contactEdit+"&descriptionEdit="+descriptionEdit,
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

    public function editSolutionAgence(){
        header('content-type: application/json');
        $result = [];
		
        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['typeDifficulteEdit']) && !empty($_POST['typeDifficulteEdit']) && isset($_POST['piloteEdit']) && !empty($_POST['piloteEdit']) && isset($_POST['serviceEdit']) && !empty($_POST['serviceEdit']) && isset($_POST['contactEdit']) && !empty($_POST['contactEdit']) && isset($_POST['descriptionEdit']) && !empty($_POST['descriptionEdit'])) {

            $typeDifficulteEdit = ($_POST['typeDifficulteEdit']);
            $piloteEdit = ($_POST['piloteEdit']);
            $serviceEdit = ($_POST['serviceEdit']);
            $contactEdit = $_POST['contactEdit'];
            $descriptionEdit = $_POST['descriptionEdit'];
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtSolutionAgence = SolutionAgence::searchById($id);
			$solutionsAg = array();
			while ($result = sqlsrv_fetch_array($stmtSolutionAgence, SQLSRV_FETCH_ASSOC)) {
				$solutionsAg = array(
					"id" => $result['idSolutionAgence'],
					"typeDifficulte" => $result['typeDifficulte'],
					"pilote" => $result['pilotes'],
					"service" => $result['service'],
					"contact" => $result['contact'],
					"description" => $result['description'],
				);
			}

            if(!empty($solutionsAg)){
					//$addSolutionAgence = SolutionAgence::save($typedifficulte,$pilote,$service,$contact,$description);
                $addUpdate = SolutionAgence::save($typeDifficulteEdit,$piloteEdit,$serviceEdit,$contactEdit,$descriptionEdit,$id);

                if ($addUpdate == TRUE) {
                    $message = "l'enregistrement de la solution a ete bien enregistre";
                    $result = array("statuts" => 0, "mes" => $message);
                } else {
                    $message = "Erreur lors de l'enregistrement";
                    $result = array("statuts" => 1, "mes" => $message);
                }
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard 11 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, r�essayez plus tard 11 !!";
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