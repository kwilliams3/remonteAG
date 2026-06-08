<?php

namespace Core\Controller;

use Core\Database\NonConformite;
use Core\Database\User;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class NonConformiteController extends AppController{

    public function index(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtNonConformite = NonConformite::all();
		$nonConformites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtNonConformite, SQLSRV_FETCH_ASSOC)) {
			 
			 $privileges = 'Agence';
			  if(in_array($user['privilege'] ,explode(',',$privileges))) {
				  
				  if($result['idUser'] == $user['idUser']){
					  
					  if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
						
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
							
							$pers = array(
								"id" => $result['idNonConformite'],
								"dateEntree" => $result['dateEntree'],
								"codeArticle" => $result['codeArticle'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"declarant" => $result['declarant'],
								"origine" => $result['origine'],
								"constateur" => $result['constateur'],
								"description" => $result['description'],
								"actionMener" => $result['actionMener'],
								"suggestion" => $result['suggestion'],
								"statut" => $result['statut'],
								"commentaireCcial" => $result['commentaireCcial'],
								"commentaireAchat" => $result['commentaireAchat'],
								"agence" => $agence['designation'],
								"login" => $user1['login'],
							);
							
							$nonConformites[] = $pers;
						
						}
					}
				  
			  }else{
				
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
				
				if(strcmp('En Cours  ', $result['statut']) == 0 || $result['statut'] == NULL ){
					
					$pers = array(
						"id" => $result['idNonConformite'],
						"dateEntree" => $result['dateEntree'],
						"codeArticle" => $result['codeArticle'],
						"designation" => $result['designation'],
						"famille" => $result['famille'],
						"declarant" => $result['declarant'],
						"origine" => $result['origine'],
						"constateur" => $result['constateur'],
						"description" => $result['description'],
						"actionMener" => $result['actionMener'],
						"suggestion" => $result['suggestion'],
						"statut" => $result['statut'],
						"commentaireCcial" => $result['commentaireCcial'],
						"commentaireAchat" => $result['commentaireAchat'],
						"agence" => $agence['designation'],
						"login" => $user1['login'],
					);
					
					$nonConformites[] = $pers;
				}
			}
		}
		
        $this->render('nonConformite.index',compact('nonConformites','taches'));
	
		}
		
		public function archives(){
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();

		$user = $_SESSION['user'];

		$stmtNonConformite = NonConformite::all();
		$nonConformites = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtNonConformite, SQLSRV_FETCH_ASSOC)) {
			 
			 $privileges = 'Agence';
			  if(in_array($user['privilege'] ,explode(',',$privileges))) {
				  
				  if($result['idUser'] == $user['idUser']){
					  
					  if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule    ', $result['statut']) == 0 || strcmp('Archive   ', $result['statut']) == 0){
						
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
							
							$pers = array(
								"id" => $result['idNonConformite'],
								"dateEntree" => $result['dateEntree'],
								"codeArticle" => $result['codeArticle'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"declarant" => $result['declarant'],
								"origine" => $result['origine'],
								"constateur" => $result['constateur'],
								"description" => $result['description'],
								"actionMener" => $result['actionMener'],
								"suggestion" => $result['suggestion'],
								"statut" => $result['statut'],
								"commentaireCcial" => $result['commentaireCcial'],
								"commentaireAchat" => $result['commentaireAchat'],
								"agence" => $agence['designation'],
								"login" => $user1['login'],
							);
							
							$nonConformites[] = $pers;
						
						}
					}
				  
			  }else{
				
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
				
				if(strcmp('Termine   ', $result['statut']) == 0 || strcmp('Annule    ', $result['statut']) == 0 || strcmp('Archive   ', $result['statut']) == 0){
					
					$pers = array(
						"id" => $result['idNonConformite'],
						"dateEntree" => $result['dateEntree'],
						"codeArticle" => $result['codeArticle'],
						"designation" => $result['designation'],
						"famille" => $result['famille'],
						"declarant" => $result['declarant'],
						"origine" => $result['origine'],
						"constateur" => $result['constateur'],
						"description" => $result['description'],
						"actionMener" => $result['actionMener'],
						"suggestion" => $result['suggestion'],
						"statut" => $result['statut'],
						"commentaireCcial" => $result['commentaireCcial'],
						"commentaireAchat" => $result['commentaireAchat'],
						"agence" => $agence['designation'],
						"login" => $user1['login'],
					);
					
					$nonConformites[] = $pers;
				}
			}
		}
		
        $this->render('nonConformite.archives',compact('nonConformites','taches'));
	
	}

   public function AjouterNonConformite()
    {
        header('content-type: application/json');
        $result = [];

            if(isset($_POST['codeArtAjust']) && !empty($_POST['codeArtAjust']) && isset($_POST['designationArtAjust']) && !empty($_POST['designationArtAjust']) && isset($_POST['familleArtAjust']) && !empty($_POST['familleArtAjust']) && isset($_POST['declarantNonConf']) && !empty($_POST['declarantNonConf']) && isset($_POST['origineNonConf']) && !empty($_POST['origineNonConf']) && isset($_POST['constateurNonConf']) && !empty($_POST['constateurNonConf']) && isset($_POST['descriptionNonConf']) && !empty($_POST['descriptionNonConf']) && isset($_POST['actionMenerNonConf']) && !empty($_POST['actionMenerNonConf']) && isset($_POST['suggestionNonConf']) && !empty($_POST['suggestionNonConf'])) {

					$codeArtAjust = $_POST['codeArtAjust'];
					$designationArtAjust = $_POST['designationArtAjust'];
					$familleArtAjust = $_POST['familleArtAjust'];
					$declarantNonConf = $_POST['declarantNonConf'];
					$origineNonConf = $_POST['origineNonConf'];
					$constateurNonConf = $_POST['constateurNonConf'];
					$descriptionNonConf = $_POST['descriptionNonConf'];
					$actionMenerNonConf = $_POST['actionMenerNonConf'];
					$suggestionNonConf = $_POST['suggestionNonConf'];
					
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
						
						$auth = App::getDBAuth();
						$session = Session::getInstance();

						$user = $_SESSION['user'];
						
													 
						$addAjustCde = NonConformite::save($today,$codeArtAjust,$designationArtAjust,$familleArtAjust,$declarantNonConf,$origineNonConf,$constateurNonConf,$descriptionNonConf,$actionMenerNonConf,$suggestionNonConf,$user['idUser']);

						if ($addAjustCde === true) {
							$message = "la commande a bien ete enregistre";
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
	
	public function detailNonConformite(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = NonConformite::searchById($id);
				$nonConformite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
					      $nonConformite = array("id" => $result['idNonConformite'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['codeArticle'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"declarant" => $result['declarant'],
									"origine" => $result['origine'],
									"constateur" => $result['constateur'],
									"description" => $result['description'],
									"actionMener" => $result['actionMener'],
									"suggestion" => $result['suggestion'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"statut" => $result['statut'],
									"agence" => $agence['designation'],
								);
				}
				
            if(!empty($nonConformite)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($nonConformite['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $nonConformite['agence'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $nonConformite['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Famille </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['famille'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Declarant </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['declarant'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Origine </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['origine'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Constatateur </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['constateur'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Description</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['description'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Actions Menes </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['actionMener'].  '</span>
							</div>
						</div>
						<div class="profile-info-row">
							<div class="profile-info-name"> Suggestion</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['suggestion'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['statut'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Commentaire CCIAL </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['commentaireCcial'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Commentaire Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $nonConformite['commentaireAchat'].  '</span>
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
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articleNonConformite'])){
			
				$articleNonConformite = $_POST['articleNonConformite'];
				
				// enregistre les ruptures des articles 
				if(!empty($articleNonConformite)){
					
					if (strcmp($articleNonConformite,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articleNonConformite);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE'];
							}
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

								$user = $_SESSION['user'];
								
									if (!empty($articleExists)){
										/*var_dump($article);
										var_dump($articleExists);
										die();*/
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article);
												
										
									}else{
										
										$message = 'L\'article n\'est pas disponible';
										$result = array("statuts" => 1, "mes" => $message);
										
									}
									
						}else{
							
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 2,"mes" => $message);
						}
								
					
					}else{
						$message = 'Veuillez renseigner les champs obligatoires';
						$result = array("statuts" => 1, "mes" => $message);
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

    public function updateNonConformite(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = NonConformite::searchById($id);
				$nonConformite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
					      $nonConformite = array("id" => $result['idNonConformite'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['codeArticle'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"declarant" => $result['declarant'],
									"origine" => $result['origine'],
									"constateur" => $result['constateur'],
									"description" => $result['description'],
									"actionMener" => $result['actionMener'],
									"suggestion" => $result['suggestion'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"statut" => $result['statut'],
									"agence" => $agence['designation'],
								);
				}
                

				
				if(!empty($nonConformite)){
					
						$content = '
					
					<form action="'. App::url("ajax.nonConformite.miseJourNonConfirmeEdit").'" class="form-miseJourNonConfirmeEdit">
						<input type="hidden" id="idNonConfirmeEdit" value="'.$nonConformite['id'].'" />
							<div class="row">
						<div class="col-sm-12">
								<label for="form-field-8">Code Article</label>
								
								<input type="Text" class="form-control" id="codeNonConfirmeEdit" name="codeNonConfirmeEdit"  value="'.$nonConformite['codeArticle'].'" placeholder="Entrer code l\'article" readonly />
								
								<label for="form-field-8">Designation Article</label>
								
								<input type="Text" class="form-control" id="designationNonConfirmeEdit" name="designationNonConfirmeEdit"  value="'.$nonConformite['designation'].'" placeholder="Entrer la designation de l\'article" readonly />
								
								<label for="form-field-8">Famille</label>
								
								<input type="Text" class="form-control" id="familleNonConfirmeEdit" name="familleNonConfirmeEdit"  value="'.$nonConformite['famille'].'" placeholder="Entrer la famille de l\'article" readonly />
								
								<label for="form-field-8">Declarant</label>
								
								<input type="Text" class="form-control" id="declarantNonConfEdit" name="declarantNonConfEdit"  value="'.$nonConformite['declarant'].'" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Origine</label>
								
								<input type="Text" class="form-control" id="origineNonConfEdit" name="origineNonConfEdit"  value="'.$nonConformite['origine'].'" placeholder="Entrer le prix" />
								
								<label for="form-field-8">Constatateur</label>
								
								<input type="Text" class="form-control" id="constateurNonConfEdit" name="constateurNonConfEdit"  value="'.$nonConformite['constateur'].'" placeholder="Entrer le prix" />
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Description</label>
									
									<textarea class="form-control" id="descriptionNonConfEdit" name="descriptionNonConfEdit" placeholder="Description"> '.$nonConformite['description'].'</textarea>
									
								</div>
								
								<div class="col-sm-12">
						
									<label for="form-field-8">Actions Menes</label>
									
									<textarea class="form-control" id="actionMenerNonConfEdit" name="actionMenerNonConfEdit" placeholder="Description"> '.$nonConformite['actionMener'].'</textarea>
									
								</div>
								
								<div class="col-sm-12">
						
									<label for="form-field-8">suggestion</label>
									
									<textarea class="form-control" id="suggestionNonConfEdit" name="suggestionNonConfEdit" placeholder="Description"> '.$nonConformite['suggestion'].'</textarea>
									
								</div>
						</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
					</form>
					
					<script type="text/javascript">
					
						$( ".form-miseJourNonConfirmeEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idNonConfirmeEdit").val();
							var url = $(this).attr("action");
							var codeNonConfirmeEdit = $("#codeNonConfirmeEdit").val();
							var designationNonConfirmeEdit = $("#designationNonConfirmeEdit").val();
							var familleNonConfirmeEdit = $("#familleNonConfirmeEdit").val();
							var declarantNonConfEdit = $("#declarantNonConfEdit").val();
							var origineNonConfEdit = $("#origineNonConfEdit").val();
							var constateurNonConfEdit = $("#constateurNonConfEdit").val();
							var descriptionNonConfEdit = $("#descriptionNonConfEdit").val();
							var actionMenerNonConfEdit = $("#actionMenerNonConfEdit").val();
							var suggestionNonConfEdit = $("#suggestionNonConfEdit").val();
							
								
							if (id != " " && url != " " && codeNonConfirmeEdit != " " && designationNonConfirmeEdit != " " && familleNonConfirmeEdit != " " && declarantNonConfEdit != " " && origineNonConfEdit != " " && constateurNonConfEdit != " " && descriptionNonConfEdit != " "  && actionMenerNonConfEdit != " "  && suggestionNonConfEdit != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codeNonConfirmeEdit="+codeNonConfirmeEdit+"&designationNonConfirmeEdit="+designationNonConfirmeEdit+"&familleNonConfirmeEdit="+familleNonConfirmeEdit+"&declarantNonConfEdit="+declarantNonConfEdit+"&origineNonConfEdit="+origineNonConfEdit+"&constateurNonConfEdit="+constateurNonConfEdit+"&descriptionNonConfEdit="+descriptionNonConfEdit+"&actionMenerNonConfEdit="+actionMenerNonConfEdit+"&suggestionNonConfEdit="+suggestionNonConfEdit,
									datatype: "json",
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
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							}else{
								alert("Veuillez remplir tous les champs");
							}
							
						});
					</script>
                ';
				
				$result = array("statuts" => 0, "content" => $content);	
						
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }

public function miseJourNonConfirmeEdit(){
        header('content-type: application/json');
        $result = [];
		

        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['codeNonConfirmeEdit']) && !empty($_POST['codeNonConfirmeEdit']) && isset($_POST['designationNonConfirmeEdit']) && !empty($_POST['designationNonConfirmeEdit']) && isset($_POST['familleNonConfirmeEdit']) && !empty($_POST['familleNonConfirmeEdit']) && isset($_POST['declarantNonConfEdit']) && !empty($_POST['declarantNonConfEdit']) && isset($_POST['origineNonConfEdit']) && !empty($_POST['origineNonConfEdit']) && isset($_POST['constateurNonConfEdit']) && !empty($_POST['constateurNonConfEdit']) && isset($_POST['descriptionNonConfEdit']) && !empty($_POST['descriptionNonConfEdit']) && isset($_POST['actionMenerNonConfEdit']) && !empty($_POST['actionMenerNonConfEdit']) && isset($_POST['suggestionNonConfEdit']) && !empty($_POST['suggestionNonConfEdit'])) {

            $codeNonConfirmeEdit = ($_POST['codeNonConfirmeEdit']);
            $designationNonConfirmeEdit = ($_POST['designationNonConfirmeEdit']);
            $familleNonConfirmeEdit = $_POST['familleNonConfirmeEdit'];
            $declarantNonConfEdit = $_POST['declarantNonConfEdit'];
            $origineNonConfEdit = $_POST['origineNonConfEdit'];
            $constateurNonConfEdit = $_POST['constateurNonConfEdit'];
            $descriptionNonConfEdit = $_POST['descriptionNonConfEdit'];
            $actionMenerNonConfEdit = $_POST['actionMenerNonConfEdit'];
            $suggestionNonConfEdit = $_POST['suggestionNonConfEdit'];
            $id = $_POST['id'];
			
            $stmt = NonConformite::searchById($id);
				$nonConformite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
					      $nonConformite = array("id" => $result['idNonConformite'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['codeArticle'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"declarant" => $result['declarant'],
									"origine" => $result['origine'],
									"constateur" => $result['constateur'],
									"description" => $result['description'],
									"actionMener" => $result['actionMener'],
									"suggestion" => $result['suggestion'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"statut" => $result['statut'],
									"agence" => $agence['designation'],
								);
				}
				
            if(!empty($nonConformite)){
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();

				$user = $_SESSION['user'];
				
				//var_dump($ajustCde);
				$addAjustCde = NonConformite::save(date('d-m-Y',date_timestamp_get($nonConformite['dateEntree'])),$codeNonConfirmeEdit,$designationNonConfirmeEdit,$familleNonConfirmeEdit,$declarantNonConfEdit,$origineNonConfEdit,$constateurNonConfEdit,$descriptionNonConfEdit,$actionMenerNonConfEdit,$suggestionNonConfEdit,$user['idUser'],$nonConformite['id']);
                //$addUpdate = TacheCheck::save($designation,$heure,$id);

                if ($addAjustCde == TRUE) {
                    $message = "l'enregistrement de la tache a ete bien enregistre";
                    $result = array("statuts" => 0, "mes" => $message);
                } else {
                    $message = "Erreur lors de l'enregistrement";
                    $result = array("statuts" => 1, "mes" => $message);
                }
            }else {
                $message = "Une erreur est survenue, r�essayez plus tard !! 11";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, r�essayez plus tard !! 11";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	
	public function miseJourNonConformiteAchat(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && !empty($_POST['id'])){
				
            $id = $_POST['id'];
				
				$stmt = NonConformite::searchById($id);
				$nonConformite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
					      $nonConformite = array("id" => $result['idNonConformite'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['codeArticle'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"declarant" => $result['declarant'],
									"origine" => $result['origine'],
									"constateur" => $result['constateur'],
									"description" => $result['description'],
									"actionMener" => $result['actionMener'],
									"suggestion" => $result['suggestion'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"statut" => $result['statut'],
									"agence" => $agence['designation'],
								);
				}
				
				if(!empty($nonConformite)){
					
						$content = '
					
					<form action="'. App::url("ajax.NonConformite.miseJourNonConformiteAchatEdit").'" id="form-miseJourNonConformiteAchatEdit">
						<input type="hidden" id="idNonConformite" value="'.$nonConformite['id'].'" />
							<div class="row">
								<div class="col-sm-12">
								
									<label for="form-field-8">Observation Achat</label>

									<textarea class="form-control obsConformiteAchat" id="obsConformiteAchat" name="obsConformiteAchat"  placeholder="Description">'.$nonConformite['commentaireAchat'].'</textarea>
								</div>
							</div>
							
						<div class="row mar-top" style=" margin-top: 20px ">
							<div class="col-md-4">

							</div>
							<div class="col-md-4">

							</div>
							<div class="col-md-4 right" >
								<button type="submit"  id="btnDeleteUser" class="btn btn-primary btn-block btn-labeled ">Valider</button>
							</div>
						</div>
					</form>
					
					<script type="text/javascript">
					
						$( "#form-miseJourNonConformiteAchatEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idNonConformite").val();
							var url = $(this).attr("action");
							var obsConformiteAchat = $("#obsConformiteAchat").val();
								
								if (id != " " && url != " " && obsConformiteAchat != " "){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&obsConformiteAchat="+obsConformiteAchat,
									datatype: "json",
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
									error: function(jqXHR, textStatus, errorThrown){
										alert("erreur : "+errorThrown);
									}
								});
							}else{
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
                ';
				
				$result = array("statuts" => 0, "content" => $content);	
						
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourNonConformiteAchatEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['obsConformiteAchat'])){
				
            $id = $_POST['id'];
            $obsConformiteAchat = $_POST['obsConformiteAchat'];
			
            if(!empty($_POST['id']) && !empty($_POST['obsConformiteAchat'])){
				
				$stmt = NonConformite::searchById($id);
				$nonConformite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
					      $nonConformite = array("id" => $result['idNonConformite'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['codeArticle'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"declarant" => $result['declarant'],
									"origine" => $result['origine'],
									"constateur" => $result['constateur'],
									"description" => $result['description'],
									"actionMener" => $result['actionMener'],
									"suggestion" => $result['suggestion'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"statut" => $result['statut'],
									"agence" => $agence['designation'],
								);
				}
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				if(!empty($nonConformite)){
					
					if (!empty($_SESSION['user']) && isset($_SESSION['user'])){ 
							
						$user = $_SESSION['user'];
						
						$date = date('d-m-Y');
						$today = date("Y-m-d h:m:s");
					
						$addAjustCde = NonConformite::miseJourAchat($obsConformiteAchat,$id);
						
							if ($addAjustCde === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
						}else{
					
					$message = "Erreur lors de l'enregistrement";
					$result = array("statuts" => 2,"mes" => $message);
				}
				
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function statutNonConformite(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = NonConformite::searchById($id);
				$nonConformite = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
						$stmt = User::searchById($result['idUser']);
						$user = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
						
						$stmtAgence = Agence::searchById($user['agence']);
						$agence = array();
						while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
							$agence = array(
								"id" => $result2['idAgence'],
								"designation" => $result2['designation'],
							);
						}
					      $nonConformite = array("id" => $result['idNonConformite'],
									"dateEntree" => $result['dateEntree'],
									"codeArticle" => $result['codeArticle'],
									"designation" => $result['designation'],
									"famille" => $result['famille'],
									"declarant" => $result['declarant'],
									"origine" => $result['origine'],
									"constateur" => $result['constateur'],
									"description" => $result['description'],
									"actionMener" => $result['actionMener'],
									"suggestion" => $result['suggestion'],
									"commentaireCcial" => $result['commentaireCcial'],
									"commentaireAchat" => $result['commentaireAchat'],
									"statut" => $result['statut'],
									"agence" => $agence['designation'],
								);
				}
				
				if(!empty($nonConformite)){
						$addVeille = NonConformite::miseJourStatut($statut,$id);

							if ($addVeille === true) {
								
								$message = "La mise jour a bien ete enregistre ";
								$result = array("statuts" => 0, "mes" => $message);
							} else {
								
								$message = "Erreur lors de l'enregistrement";
								$result = array("statuts" => 1,"mes" => $message);
							}
						
				}else{
					$message = ' Cette element n\'existe pas ';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires ';
                $result = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);
    }

	
}


?>