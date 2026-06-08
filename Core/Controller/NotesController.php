<?php

namespace Core\Controller;

use Core\Database\Agence;
use Core\Database\Notes;
use Core\Database\Strategie;
use Core\Database\ActionsStrategie;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class NotesController extends AppController{
	
	// recuperer les elements des notes de service enregistrer
	
    public function index(){
		
		$stmtNotes = Notes::all();
		$notes = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtNotes, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
				"id" => $result['idNotes'],
				"designation" => $result['designation'],
				"idUser" => $result['idUser'],
				"piecesJointes" => $result['piecesJointes'],
				"dateEntree" => $result['dateEntree'],
			);
			$notes[] = $pers;
		}

		$this->render('notes.index',compact('notes'));
	
	}

// recuperer les elements des strategies enregistre
	
    public function indexStrategie(){
		
		$stmtStrategie = Strategie::all();
		$strategies = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtStrategie, SQLSRV_FETCH_ASSOC)) {
			$pers = array(
			
				"id" => $result['idStrategie'],
				"dateEntree" => $result['dateEntree'],
				"designation" => $result['designation'],
				"butViseeStrategie" => $result['butViseeStrategie'],
				"objectifs" => $result['objectifs'],
				"descriptionStrategie" => $result['descriptionStrategie'],
				"planBudgetaire" => $result['planBudgetaire'],
				"evalution" => $result['evalution'],
				"communicationPlan" => $result['communicationPlan'],
				"communiquerPlan" => $result['communiquerPlan'],
			);
			
			$strategies[] = $pers;
		}

		$this->render('notes.strategie',compact('strategies'));
	}


   public function AddNotes(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['designationNotes']) && isset($_FILES['notesServicePiece'])){
			
				$designationNotes = $_POST['designationNotes'];
				$notesServicePiece = $_FILES['notesServicePiece'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($designationNotes) && !empty($notesServicePiece)){
					
					$extension = pathinfo($_FILES['notesServicePiece']['name'], PATHINFO_EXTENSION);
					
						if($extension == 'pdf'){
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
								 move_uploaded_file($_FILES['notesServicePiece']['tmp_name'], 'NotesServices/' . basename($_FILES['notesServicePiece']['name']));
								 
														// save($dateEntree,$designation,$piecesJointes,$idUser,$id = null)
								$addNotes = Notes::save($today,$designationNotes,$_FILES['notesServicePiece']['name'],$user['idUser']);
									if ($addNotes === true) {
										$message = "L'article a bien été enregistré";
										$result = array("statuts" => 0, "mes" => $message);
									} else {
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}	
									
							}else{
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
							
						}else{
							
							$message = "Veuillez entrer un fichier pdf";
							$result = array("statuts" => 1,"mes" => $message);
							
						}
					
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }

    public function updateNotes(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

			$stmtNote = Notes::searchById($id);
			$note = array();
			while ($result = sqlsrv_fetch_array($stmtNote, SQLSRV_FETCH_ASSOC)) {
				$note = array(
					"id" => $result['idNotes'],
					"designation" => $result['designation'],
					"idUser" => $result['idUser'],
					"piecesJointes" => $result['piecesJointes'],
					"dateEntree" => $result['dateEntree'],
				);
			}


            $add = false;

            if(!empty($note)){

                $content = '

                <form action="'.App::url('ajax.notes.editNotes').'" method="POST" id="form-EditNotesServices" enctype="multipart/form-data">
                    <input type="hidden" class="idNotes" name="idNotes" id="idNotes" value="'.$note['id'].'">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label">Designation</label>
                            <input type="text" class="designationNoteEdit form-control add-tooltip" id="designationNoteEdit" value="'.$note['designation'].'" name="designationNoteEdit" data-placeholder="Entrer la designation" title="Entrer la designation" style="width: 100%;" required>
                        </div>
                    </div>
					
					<div class="col-sm-12">
                        <label for="form-field-8"> Entrer la note de service </label>
                        
                        <input type="file" class="form-control" id="notesServicePieceEdit" name="notesServicePieceEdit" placeholder="Entrer la note de service" required />
                    </div>
					
                    <div class="row connectAgNoteServiceEdit">
                        <div class="col-md-offset-6 col-md-4">
                            <div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
                                <button class="btn btn-primary">Enregistrer</button>
                            </div>
                        </div>
                    </div>
					<div class="clearfix hidden loaderRegisterAgNoteServiceEdit">
						<center>
							<h2 class="header smaller lighter grey">
								<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
							</h2>
						</center>
					</div>
                </form>

                    <script type="text/javascript">

                        $( "#form-EditNotesServices" ).on("submit", function(e) {
                            e.preventDefault();
							
							var url = $(this).attr("action");
							var $form = $(this);
							var formdata = (window.FormData) ? new FormData($form[0]) : null;
							var data = (formdata !== null) ? formdata : $form.serialize();
					
						
							if (url != "" && designationNoteEdit != "" && notesServicePieceEdit != "" && idNotes != "") {
								
								$.ajax({
									type: "post",
									url:  url,
									data: data,
									contentType: false,
									processData: false,
									datatype: "json",
									
									beforeSend: function () {
											$(".loaderRegisterAgNoteServiceEdit").removeClass("hidden");
											$(".connectAgNoteServiceEdit").addClass("hidden");
											
										},
										
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
											alert(json.mes);
											window.location.reload();
										}else{
											alert(json.mes);
										}
									},
									
									complete: function () {
											$(".connectAgNoteServiceEdit").removeClass("hidden");
											$(".loaderRegisterAgNoteServiceEdit").addClass("hidden");
											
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

   public function editNotes(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				// designationNoteEdit != "" && notesServicePieceEdit != "" && idNotes != ""
						
			if(isset($_POST['designationNoteEdit']) && isset($_FILES['notesServicePieceEdit']) && isset($_POST['idNotes'])){
			
				$designationNoteEdit = $_POST['designationNoteEdit'];
				$notesServicePieceEdit = $_FILES['notesServicePieceEdit'];
				$idNotes = $_POST['idNotes'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($designationNoteEdit) && !empty($notesServicePieceEdit) && !empty($idNotes)){
					
					$extension = pathinfo($_FILES['notesServicePieceEdit']['name'], PATHINFO_EXTENSION);
					
						if($extension == 'pdf'){
							
							$stmtNote = Notes::searchById($idNotes);
							$note = array();
							while ($result = sqlsrv_fetch_array($stmtNote, SQLSRV_FETCH_ASSOC)) {
								$note = array(
									"id" => $result['idNotes'],
									"designation" => $result['designation'],
									"idUser" => $result['idUser'],
									"piecesJointes" => $result['piecesJointes'],
									"dateEntree" => $result['dateEntree'],
								);
							}
							
							if(!empty($note)){
								
								if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
									
									if(unlink("NotesServices/".$note["piecesJointes"])){
										
										  move_uploaded_file($_FILES['notesServicePieceEdit']['tmp_name'], 'NotesServices/' . basename($_FILES['notesServicePieceEdit']['name']));
										//move_uploaded_file($_FILES['notesServicePieceEdit']['tmp_name'], 'NotesServices/' . basename($_FILES['notesServicePieceEdit']['name']));
												 
															// save($dateEntree,$designation,$piecesJointes,$idUser,$id = null)
										$addNotes = Notes::save($today,$designationNoteEdit,$_FILES['notesServicePieceEdit']['name'],$note['idUser'],$note['id']);
											if ($addNotes === true) {
												$message = "L'article a bien été enregistré";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}
										
									}else{
										
										$message = "Erreur lors de l'enregistrement";
										$result = array("statuts" => 1,"mes" => $message);
									}
								
									  
								}else{
									
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
								
							}else{
								
								
							}
							
						}else{
							
							$message = "Veuillez entrer un fichier pdf";
							$result = array("statuts" => 1,"mes" => $message);
							
						}
					
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	// add strategie
	
	public function addStrategie(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
						
			if(isset($_POST['designationStrategie']) && isset($_POST['designationObjectifs']) && isset($_POST['designationButVisee']) 
			&& isset($_POST['decriptionStrategie']) && isset($_POST['planBudgetaire']) && isset($_POST['evaluationStrat']) 
		    && isset($_POST['planCommunication']) && isset($_POST['communiquerPlan'])){
		
				$designationStrategie = $_POST['designationStrategie'];
				$designationObjectifs = $_POST['designationObjectifs'];
				$designationButVisee = $_POST['designationButVisee'];
				$decriptionStrategie = $_POST['decriptionStrategie'];
				$planBudgetaire = $_POST['planBudgetaire'];
				$evaluationStrat = $_POST['evaluationStrat'];
				$planCommunication = $_POST['planCommunication'];
				$communiquerPlan = $_POST['communiquerPlan'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				// enregistre les ruptures des articles 
				if(!empty($designationStrategie) && !empty($designationObjectifs) && !empty($designationButVisee) 
					&& !empty($decriptionStrategie) && !empty($planBudgetaire) && !empty($evaluationStrat) 
				    && !empty($planCommunication) && !empty($communiquerPlan)){
							
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

							$user = $_SESSION['user'];
													// save($dateEntree,$designation,$butViseeStrategie,$objectifs,$descriptionStrategie,$planBudgetaire,$evalution,$communicationPlan,$communiquerPlan,$id = null)
							$addStrategies = Strategie::save($today,$designationStrategie,$designationButVisee,$designationObjectifs,$decriptionStrategie,$planBudgetaire,$evaluationStrat,$planCommunication,$communiquerPlan);
								if ($addStrategies === true) {
									$message = "La strategie a bien été enregistré";
									$result = array("statuts" => 0, "mes" => $message);
								} else {
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}	
								
						}else{
							
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1,"mes" => $message);
						}
						
					
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function updateStrategie(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

			$stmtStrategie = Strategie::searchById($id);
			$strategie = array();
			while ($result = sqlsrv_fetch_array($stmtStrategie, SQLSRV_FETCH_ASSOC)) {
				
				$strategie = array(
					"id" => $result['idStrategie'],
					"dateEntree" => $result['dateEntree'],
					"designation" => $result['designation'],
					"butViseeStrategie" => $result['butViseeStrategie'],
					"objectifs" => $result['objectifs'],
					"descriptionStrategie" => $result['descriptionStrategie'],
					"planBudgetaire" => $result['planBudgetaire'],
					"evalution" => $result['evalution'],
					"communicationPlan" => $result['communicationPlan'],
					"communiquerPlan" => $result['communiquerPlan'],
				);
				
			}


            $add = false;

            if(!empty($strategie)){

                $content = '

                <form action="'.App::url('ajax.notes.editStrategie').'" method="POST" id="form-EditStrategie" >
                    <input type="hidden" class="idStrategie" name="idStrategie" id="idStrategie" value="'.$strategie['id'].'">
                    
						<div class="row">
							<div class="col-md-12">
								<label class="control-label">Designation</label>
								<input type="text" class="designationStrategieEdit form-control add-tooltip" id="designationStrategieEdit" name="designationStrategieEdit" value="'.$strategie['designation'].'" data-placeholder="Entrer la designation de la note" title="Entrer la designation de la note" style="width: 100%;" required>
							</div>
						</div>
						
						<div class="row">
							<div class="col-md-12">
								<label class="control-label">Objectifs</label>
								<input type="text" class="designationObjectifsEdit form-control add-tooltip" id="designationObjectifsEdit" name="designationObjectifsEdit" value="'.$strategie['objectifs'].'" data-placeholder="Entrer la designation de la note" title="Entrer la designation de la note" style="width: 100%;" required>
							</div>
						</div>
						
						<div class="row">
							<div class="col-md-12">
								<label class="control-label">But Visee</label>
								<input type="text" class="designationButViseeEdit form-control add-tooltip" id="designationButViseeEdit" name="designationButViseeEdit" value="'.$strategie['butViseeStrategie'].'" data-placeholder="Entrer la designation de la note" title="Entrer la designation de la note" style="width: 100%;" required>
							</div>
						</div>
						
						<div class="text-capitalize row " >
							<div class="col-md-12">
								<label for="form-field-8">Description de la strategie</label>

								<textarea class="form-control decriptionStrategieEdit" id="decriptionStrategieEdit" name="decriptionStrategieEdit"  placeholder="Decription Strategie">'.$strategie['descriptionStrategie'].'</textarea>
							</div>
						</div>
						
						<div class="text-capitalize row " >
							<div class="col-md-12">
								<label for="form-field-8">Plan Budgetaire</label>

								<textarea class="form-control planBudgetaireEdit" id="planBudgetaireEdit" name="planBudgetaireEdit"  placeholder="Plan Budgetaire">'.$strategie['planBudgetaire'].'</textarea>
							</div>
						</div>
						
						<div class="text-capitalize row " >
							<div class="col-md-12">
								<label for="form-field-8">Evaluation</label>

								<textarea class="form-control evaluationStratEdit" id="evaluationStratEdit" name="evaluationStratEdit"  placeholder="Description">'.$strategie['evalution'].'</textarea>
							</div>
						</div>
						
						<div class="text-capitalize row " >
							<div class="col-md-12">
								<label for="form-field-8">Plan de communication</label>

								<textarea class="form-control planCommunicationEdit" id="planCommunicationEdit" name="planCommunicationEdit"  placeholder="Description">'.$strategie['communicationPlan'].'</textarea>
							</div>
						</div>
						
						<div class="text-capitalize row " >
							<div class="col-md-12">
								<label for="form-field-8">Communiquer le plan</label>

								<textarea class="form-control communiquerPlanEdit" id="communiquerPlanEdit" name="communiquerPlanEdit"  placeholder="communiquer Plan">'.$strategie['communiquerPlan'].'</textarea>
							</div>
						</div>
						
						
						<div class="row connectAgStrategieEdit">
							<div class="col-md-offset-6 col-md-4">
								<div class="col-md-offset-10 col-md-2" style="padding-top: 25px;">
									<button class="btn btn-primary">Enregistrer</button>
								</div>
							</div>
						</div>
						<div class="clearfix hidden loaderRegisterAgStrategieEdit">
							<center>
								<h2 class="header smaller lighter grey">
									<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
								</h2>
							</center>
						</div>
					
                </form>

                    <script type="text/javascript">

                        $( "#form-EditStrategie" ).on("submit", function(e) {
                            e.preventDefault();
							
							var id = $("#idStrategie").val();
							var designationStrategie = $("#designationStrategieEdit").val();
							var designationObjectifs = $("#designationObjectifsEdit").val();
							var designationButVisee = $("#designationButViseeEdit").val();
							var decriptionStrategie = $("#decriptionStrategieEdit").val();
							var planBudgetaire = $("#planBudgetaireEdit").val();
							var evaluationStrat = $("#evaluationStratEdit").val();
							var planCommunication = $("#planCommunicationEdit").val();
							var communiquerPlan = $("#communiquerPlanEdit").val();
							var url = $(this).attr("action");
					
						
							if (designationStrategie !="" && designationObjectifs !="" &&  designationButVisee !="" && decriptionStrategie !="" 
								&&  planBudgetaire !="" && evaluationStrat !="" &&  planCommunication !="" && communiquerPlan !="" &&  url !="") {
										
										$.ajax({
											type: "post",
											url: url,
											data: "designationStrategie="+designationStrategie+"&designationObjectifs="+designationObjectifs+"&designationButVisee="+designationButVisee+
											"&decriptionStrategie="+decriptionStrategie+"&planBudgetaire="+planBudgetaire+"&evaluationStrat="+evaluationStrat+
											"&planCommunication="+planCommunication+"&communiquerPlan="+communiquerPlan+"&id="+id,
											datatype: "json",
									
									beforeSend: function () {
											$(".loaderRegisterAgStrategieEdit").removeClass("hidden");
											$(".connectAgStrategieEdit").addClass("hidden");
											
										},
										
									success: function (json) {
										if (json.statuts == 0){
											alert(json.mes);
											window.location.reload();
										}else if(json.statuts == 2){
											alert(json.mes);
											window.location.reload();
										}else{
											alert(json.mes);
										}
									},
									
									complete: function () {
											$(".connectAgStrategieEdit").removeClass("hidden");
											$(".loaderRegisterAgStrategieEdit").addClass("hidden");
											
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

	public function editStrategie(){
		
        header('content-type: application/json');
        $result = [];
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(isset($_POST['designationStrategie']) && isset($_POST['designationObjectifs']) && isset($_POST['designationButVisee']) 
					&& isset($_POST['decriptionStrategie']) && isset($_POST['planBudgetaire']) && isset($_POST['evaluationStrat']) 
					&& isset($_POST['planCommunication']) && isset($_POST['communiquerPlan'])){
			
					 $id = $_POST['id'];
					
					
					$designationStrategie = $_POST['designationStrategie'];
					$designationObjectifs = $_POST['designationObjectifs'];
					$designationButVisee = $_POST['designationButVisee'];
					$decriptionStrategie = $_POST['decriptionStrategie'];
					$planBudgetaire = $_POST['planBudgetaire'];
					$evaluationStrat = $_POST['evaluationStrat'];
					$planCommunication = $_POST['planCommunication'];
					$communiquerPlan = $_POST['communiquerPlan'];
					
					
					$date = date('d-m-Y');
					$today = date("Y-m-d h:m:s");
					
					// enregistre les ruptures des articles 
					if(!empty($designationStrategie) && !empty($designationObjectifs) && !empty($designationButVisee) 
						&& !empty($decriptionStrategie) && !empty($planBudgetaire) && !empty($evaluationStrat) 
						&& !empty($planCommunication) && !empty($communiquerPlan)){
							
							
							$stmtStrategie = Strategie::searchById($id);
							$strategie = array();
							while ($result = sqlsrv_fetch_array($stmtStrategie, SQLSRV_FETCH_ASSOC)) {
								
								$strategie = array(
									"id" => $result['idStrategie'],
									"dateEntree" => $result['dateEntree'],
									"designation" => $result['designation'],
									"butViseeStrategie" => $result['butViseeStrategie'],
									"objectifs" => $result['objectifs'],
									"descriptionStrategie" => $result['descriptionStrategie'],
									"planBudgetaire" => $result['planBudgetaire'],
									"evalution" => $result['evalution'],
									"communicationPlan" => $result['communicationPlan'],
									"communiquerPlan" => $result['communiquerPlan'],
								);
								
							}
							
							if(!empty($strategie)){
								
								if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
									
										// save($dateEntree,$designation,$butViseeStrategie,$objectifs,$descriptionStrategie,$planBudgetaire,$evalution,$communicationPlan,$communiquerPlan,$id = null)
											$addStrategies = Strategie::save(date('Y-m-d',date_timestamp_get($strategie['dateEntree'])),$designationStrategie,$designationButVisee,$designationObjectifs,$decriptionStrategie,$planBudgetaire,$evaluationStrat,$planCommunication,$communiquerPlan,$strategie['id']);
									
										if ($addStrategies === true) {
											$message = "La mise a jour de la strategie a bien été enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
									  
								}else{
									
									$message = "Erreur lors de l'enregistrement";
									$result = array("statuts" => 1,"mes" => $message);
								}
								
							}else{
								
								
							}
					
				}else{
					$message = 'Veuillez renseigner les champs obligatoires';
					$result = array("statuts" => 1, "mes" => $message);
				}
       
			}else{
				$message = 'Une erreur est survenue, réessayer';
				$result = array("statuts" => 1, "mes" => $message);
			}
			
        echo json_encode($result);
    }
	
	public function detailsStrategie(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];
			
			$stmtStrategie = Strategie::searchById($id);
			$strategie = array();
			while ($result = sqlsrv_fetch_array($stmtStrategie, SQLSRV_FETCH_ASSOC)) {
				
				// liste des actions de la Strategie
				
				$listeActions = '';
				$stmtActionStrategie = ActionsStrategie::searchByStrategie($result['idStrategie']);
				
				while ($result1 = sqlsrv_fetch_array($stmtActionStrategie, SQLSRV_FETCH_ASSOC)) {
					
					$listeActions .= "<tr>
										<td>".$result1['designation']."</td>

										<td>".$result1['pilote']."</td>

										<td>".$result1['delai']."</td>
										
										<td>".date('d-m-Y',date_timestamp_get($result1['dateDebut']))."</td>
										
										<td>".date('d-m-Y',date_timestamp_get($result1['dateFin']))."</td>
									</tr>";
					
				}
				
				
				$strategie = array(
					"id" => $result['idStrategie'],
					"dateEntree" => $result['dateEntree'],
					"designation" => $result['designation'],
					"butViseeStrategie" => $result['butViseeStrategie'],
					"objectifs" => $result['objectifs'],
					"descriptionStrategie" => $result['descriptionStrategie'],
					"planBudgetaire" => $result['planBudgetaire'],
					"evalution" => $result['evalution'],
					"communicationPlan" => $result['communicationPlan'],
					"communiquerPlan" => $result['communiquerPlan'],
				);
				
			}
            
				
            if(!empty($strategie)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date Entree </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($strategie['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $strategie['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Objectifs </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $strategie['objectifs'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> But de la strategie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $strategie['butViseeStrategie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Description de la strategie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $strategie['descriptionStrategie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Plan Budgetaire </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $strategie['planBudgetaire'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Evalution de la strategie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $strategie['evalution'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Communication Plan Strategie</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $strategie['communicationPlan'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Communiquer Plan </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $strategie['communiquerPlan'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Actions </div>

							<div class="profile-info-value">
								<table class="table table-striped table-bordered table-hover">
									<thead class="thin-border-bottom">
										<tr>
											<th>Designation </th>
											<th> Pilote </th>
											<th> Delai </th>
											<th> Date de debut </th>
											<th> Date de fin </th>
										</tr>
									</thead>
									<tbody>
										'.$listeActions.'
									</tbody>
								</table>
							</div>
						</div>
					</div>
                
                ';
				
                $result = array("statuts" => 0, "content" => $content);
            }else {
                $message = "Une erreur est survenue, reessayez plus tard 111 !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard 0000 !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);
    }
	
	public function addActionsStrategie()
    {
        header('content-type: application/json');
        $result = [];
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
		$date = date('d-m-Y');
		$today = date("Y-m-d");

            if(isset($_POST['listeActionsStrategie']) && !empty($_POST['listeActionsStrategie']) 
				&& isset($_POST['idStrategie']) && !empty($_POST['idStrategie']) ) {

					$listeActionsStrategie = $_POST['listeActionsStrategie'];
					$idStrategie = $_POST['idStrategie'];
				
					$actions = explode(",",$listeActionsStrategie);
					
					for ($i = 1; $i < sizeof($actions); $i++) {
						
						$detailAction = explode("_",$actions[$i]);
						
						// Enregistrer les articles du pack
						
											//        save($designation,$pilote,$delai,$dateDebut,$dateFin,$idStrategie,$id = null)
						 $addActions = ActionsStrategie::save($detailAction[0],$detailAction[1],$detailAction[2],$detailAction[3],$detailAction[4],$idStrategie);

							if ($addActions === true) {
								$message = "Les actions ont ete bien ete enregistres";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
						
					}

            }else{
                $message = "Veuillez renseigner les champs obligatoires";
                $result = array("statuts" => 1, "mes" => $message);
            }


        echo json_encode($result);
    }

}

?>