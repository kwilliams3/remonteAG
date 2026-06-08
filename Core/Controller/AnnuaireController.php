<?php

namespace Core\Controller;

use Core\Database\Annuaire;
use Core\Database\Agence;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class AnnuaireController extends AppController{

    public function index(){
			
		$stmtAnnuaire = Annuaire::all();
		$annuaires = array();
		$pers = array();
		
		while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['site']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"id" => $result['idAnnuaire'],
				"telephone" => $result['telephone'],
				"nomChef" => $result['nomChef'],
				"site" => $agence['designation'],
				"poste" => $result['poste'],
				"categorie" => $result['categorie'],
				"type" => $result['type'],
				"matricule" => $result['matricule'],
			);
			$annuaires[] = $pers;
		}
		
		$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
			}

        $this->render('annuaire.index',compact('annuaires','agences'));
	
		}
		
    public function AnnuaireAgence(){
			
		$stmtAnnuaire = Annuaire::SearchByCat('Agence');
		$annuaires = array();
		$pers = array();
		
		while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['site']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"id" => $result['idAnnuaire'],
				"telephone" => $result['telephone'],
				"nomChef" => $result['nomChef'],
				"site" => $agence['designation'],
				"poste" => $result['poste'],
				"categorie" => $result['categorie'],
				"type" => $result['type'],
				"matricule" => $result['matricule'],
			);
			$annuaires[] = $pers;
		}
		
		$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
			}

        $this->render('annuaire.agences',compact('annuaires','agences'));
	
		}
		
		public function AnnuaireService(){
			
		$stmtAnnuaire = Annuaire::SearchByCat('Service');
		$annuaires = array();
		$pers = array();
		
		while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['site']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"id" => $result['idAnnuaire'],
				"telephone" => $result['telephone'],
				"nomChef" => $result['nomChef'],
				"site" => $agence['designation'],
				"poste" => $result['poste'],
				"categorie" => $result['categorie'],
				"type" => $result['type'],
				"matricule" => $result['matricule'],
			);
			$annuaires[] = $pers;
		}
		
		$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
			}

        $this->render('annuaire.services',compact('annuaires','agences'));
	
		}
		
		public function AnnuaireMagasin(){
			
		$stmtAnnuaire = Annuaire::SearchByCat('Magasin');
		$annuaires = array();
		$pers = array();
		
		while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['site']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"id" => $result['idAnnuaire'],
				"telephone" => $result['telephone'],
				"nomChef" => $result['nomChef'],
				"site" => $agence['designation'],
				"poste" => $result['poste'],
				"categorie" => $result['categorie'],
				"type" => $result['type'],
				"matricule" => $result['matricule'],
			);
			$annuaires[] = $pers;
		}
		
		$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
			}

        $this->render('annuaire.magasin',compact('annuaires','agences'));
	
		}
		
		public function AnnuaireLD(){
			
		$stmtAnnuaire = Annuaire::SearchByCat('LD');
		$annuaires = array();
		$pers = array();
		
		while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
			
			$stmtAgence = Agence::searchById($result['site']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$pers = array(
				"id" => $result['idAnnuaire'],
				"telephone" => $result['telephone'],
				"nomChef" => $result['nomChef'],
				"site" => $agence['designation'],
				"poste" => $result['poste'],
				"categorie" => $result['categorie'],
				"type" => $result['type'],
				"matricule" => $result['matricule'],
			);
			$annuaires[] = $pers;
		}
		
		$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
					"objectif" => $result['objectif'],
					"nomMag" => $result['nomMag'],
				);
				$agences[] = $pers;
			}

        $this->render('annuaire.LD',compact('annuaires','agences'));
	
		}
		
    public function addAnnuaire()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['telephone']) && !empty($_POST['telephone']) && isset($_POST['nomChef']) && !empty($_POST['nomChef']) && isset($_POST['site']) && !empty($_POST['site']) && isset($_POST['poste']) && !empty($_POST['poste']) && isset($_POST['categorie']) && !empty($_POST['categorie']) && isset($_POST['type']) && !empty($_POST['type']) && isset($_POST['matricule']) && !empty($_POST['matricule'])) {

                $telephone = $_POST['telephone'];
                $nomChef = $_POST['nomChef'];
                $site = $_POST['site'];
                $poste = $_POST['poste'];
                $categorie = $_POST['categorie'];
                $type = $_POST['type'];
                $matricule = $_POST['matricule'];
				
				
                    $addAnnuaire = Annuaire::save($telephone,$nomChef,$site,$poste,$categorie,$type,$matricule);

                    if ($addAnnuaire === true) {
                        $message = "Le numero a bien ete enregistre";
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

    public function updateAnnuaire(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

			$stmtAnnuaire = Annuaire::searchById($id);
			$annuaire = array();
			while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
				$annuaire = array(
					"id" => $result['idAnnuaire'],
					"telephone" => $result['telephone'],
					"nomChef" => $result['nomChef'],
					"site" => $result['site'],
					"poste" => $result['poste'],
					"categorie" => $result['categorie'],
					"type" => $result['type'],
					"matricule" => $result['matricule'],
					);
			}


            $add = false;

            if(!empty($annuaire)){
				
				$type = " ";

                if (strcmp($annuaire['type'], 'Portable                                              ') == 0) {
                    $type .= " <option value='Portable' selected> Portable </option>";
                } else {
                    $type .= " <option value='Portable'> Portable </option>";
                }
                if (strcmp($annuaire['type'], 'Fixe                                       ') == 0) {
                    $type .= " <option value='Fixe' selected> Fixe </option>";
                } else {
                    $type .= " <option value='Fixe'> Fixe </option>";
                }
				
				$listeCategorie = " ";

                if (strcmp($annuaire['categorie'], 'Agence        ') == 0) {
                    $listeCategorie .= " <option value='Agence' selected> Agence </option>";
                } else {
                    $listeCategorie .= " <option value='Agence'>Agence </option>";
                }
				if (strcmp($annuaire['categorie'], 'Service      ') == 0) {
                    $listeCategorie .= " <option value='Service' selected> Service </option>";
                } else {
                    $listeCategorie .= " <option value='Service'> Service </option>";
                }
				if (strcmp($annuaire['categorie'], 'LD         ') == 0) {
                    $listeCategorie .= " <option value='LD' selected> LD </option>";
                } else {
                    $listeCategorie .= " <option value='LD'> LD </option>";
                }
				if (strcmp($annuaire['categorie'], 'Magasin') == 0) {
                    $listeCategorie .= " <option value='Magasin' selected> Magasin </option>";
                } else {
                    $listeCategorie .= " <option value='Magasin'> Magasin </option>";
                }
				
				$listeAgence = ' ';
				$stmt = Agence::all();
				$agences = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
					$pers = array("id" => $result['idAgence'],
						"designation" => $result['designation']
					);
					$agences[] = $pers;
				}

				if (!empty($agences)) {
					foreach ($agences as $agence) {
						if (strcmp($annuaire['site'], $agence['id']) == 0) {
							$listeAgence .= ' <option value="' . $agence['id'] . '" selected> ' . $agence['designation'] . ' </option>';
						} else {
							$listeAgence .= ' <option value="' . $agence['id'] . '"> ' . $agence['designation'] . ' </option>';
						}
					}
				}
				
                

                $content = '

                <form action="'.App::url('ajax.annuaire.editAnnuaire').'" method="POST" id="form-editAnnuaire">
                    <input type="hidden" class="idSolutionAgence" name="idAnnuaire" id="idAnnuaire" value="'.$annuaire['id'].'">
                    
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Nom employe</label>
                            <input type="text" class="form-control add-tooltip" id="nomChefEdit" name="nomChef" data-placeholder="Entrer le nom de l\'employe" title="Entrer le nom de l\'employe" style="width: 100%;" value="'.$annuaire['nomChef'].'" required>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Telephone</label>
                            <input type="number_format" class="form-control add-tooltip" id="telephoneEdit" name="telephone" data-placeholder="Entrer le telephone" title="Entrer le telephone" style="width: 100%;" value="'.$annuaire['telephone'].'" required>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Matricule</label>
                            <input type="text" class="form-control add-tooltip" id="matriculeEdit" name="matriculeEdit" data-placeholder="Entrer le matricule" title="Entrer le matricule" style="width: 100%;" value="'.$annuaire['matricule'].'" required>
                        </div>
                    </div>
					
                    <div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Type</label>
								<select type="text" class="form-control" id="typeEdit" name="type" required>
									'.$type.'
								</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Categorie</label>
								
								<select type="text" class="form-control" id="categorieEdit" name="categorie" required>
									'.$listeCategorie.'
								</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label for="form-field-8">Site</label>
								
								<select type="text" class="form-control" id="siteEdit" name="siteEdit" required>
									'.$listeAgence.'
								</select>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Poste</label>
                            <input type="text" class="form-control add-tooltip" id="posteEdit" name="posteEdit" data-placeholder="Entrer le poste" title="Entrer le poste" style="width: 100%;" value="'.$annuaire['poste'].'" required>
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

                        $( "#form-editAnnuaire" ).on("submit", function(e) {
                            e.preventDefault();

                            var url = $(this).attr("action");
                            var idAnnuaire = $("#idAnnuaire").val();
                            var nomChefEdit = $("#nomChefEdit").val();
                            var telephoneEdit = $("#telephoneEdit").val();
                            var matriculeEdit = $("#matriculeEdit").val();
                            var typeEdit = $("#typeEdit").val();
                            var categorieEdit = $("#categorieEdit").val();
                            var siteEdit = $("#siteEdit").val();
                            var posteEdit = $("#posteEdit").val();
							

                                if (url != " " && idAnnuaire != " " && nomChefEdit != " " && telephoneEdit != " " && matriculeEdit != " " && typeEdit != " " && categorieEdit != " " && siteEdit != " " && posteEdit != " ") {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+idAnnuaire+"&nomChefEdit="+nomChefEdit+"&telephoneEdit="+telephoneEdit+"&matriculeEdit="+matriculeEdit+"&typeEdit="+typeEdit+"&categorieEdit="+categorieEdit+"&siteEdit="+siteEdit+"&posteEdit="+posteEdit,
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

    public function editAnnuaire(){
        header('content-type: application/json');
        $result = [];
		
        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['nomChefEdit']) && !empty($_POST['nomChefEdit']) && isset($_POST['telephoneEdit']) && !empty($_POST['telephoneEdit']) && isset($_POST['matriculeEdit']) && !empty($_POST['matriculeEdit']) && isset($_POST['typeEdit']) && !empty($_POST['typeEdit']) && isset($_POST['categorieEdit']) && !empty($_POST['categorieEdit']) && isset($_POST['siteEdit']) && !empty($_POST['siteEdit']) && isset($_POST['posteEdit']) && !empty($_POST['posteEdit'])) {

            $nomChefEdit = ($_POST['nomChefEdit']);
            $telephoneEdit = ($_POST['telephoneEdit']);
            $matriculeEdit = ($_POST['matriculeEdit']);
            $typeEdit = $_POST['typeEdit'];
            $categorieEdit = $_POST['categorieEdit'];
            $siteEdit = $_POST['siteEdit'];
            $posteEdit = $_POST['posteEdit'];
            $id = $_POST['id'];

            $addUpdate = false;

            $stmtAnnuaire = Annuaire::searchById($id);
			$annuaire = array();
			while ($result = sqlsrv_fetch_array($stmtAnnuaire, SQLSRV_FETCH_ASSOC)) {
				$annuaire = array(
					"id" => $result['idAnnuaire'],
					"telephone" => $result['telephone'],
					"nomChef" => $result['nomChef'],
					"site" => $result['site'],
					"poste" => $result['poste'],
					"categorie" => $result['categorie'],
					"type" => $result['type'],
					"matricule" => $result['matricule'],
					);
			}

            if(!empty($annuaire)){
					//$addSolutionAgence = SolutionAgence::save($typedifficulte,$pilote,$service,$contact,$description);
					
                $addUpdate = Annuaire::save($telephoneEdit,$nomChefEdit,$siteEdit,$posteEdit,$categorieEdit,$typeEdit,$matriculeEdit,$id);

                if ($addUpdate == TRUE) {
                    $message = "La mise a jour a ete bien enregistre";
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