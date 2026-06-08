<?php

namespace Core\Controller;

use Core\Database\Packs;
use Core\Database\User;
use Core\Database\ArticlesPacks;
use Core\Database\Articles;
use Core\Database\Agence;
use Core\Database\RequeteVentes3Mois;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class PacksController extends AppController{

    public function index(){
		
			$stmtPacks = Packs::all();
			$packs = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtPacks, SQLSRV_FETCH_ASSOC)) {
				
				$listeArticles = '';
				$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
				
				while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
					
					$listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
					
				}
				
				/*   $dateEntree,$designation,$idUser,$statut   */
				
				$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
				if(strcmp('En cours  ', $result['statut']) == 0 ){
							$pers = array(
								"id" => $result['idPacks'],
								"dateEntree" => $result['dateEntree'],
								"designation" => $result['designation'],
								"listeArticles" => $listeArticles,
								"statut" => $result['statut'],
								"dateValidation" => $result['dateValidation'],
								"validationAchat" => $result['validationAchat'],
								"observationCcial" => $result['observationCcial'],
								"observationAchat" => $result['observationAchat'],
								"user" => $user1['login'],
							);
				
						$packs[] = $pers;
					}
			}
			
			$stmtArticles1 = Articles::searchArticle();
			$articles = array();
			$pers1 = array();
			
			while ($result4 = sqlsrv_fetch_array($stmtArticles1, SQLSRV_FETCH_ASSOC)) {
				$pers1 =  array("CODE"=>$result4['CODE'],
								"CODE_SAGE"=>$result4['CODE_SAGE'],
								"DESIGNATION"=>$result4['DESIGNATION']);
								
				$articles[] = $pers1 ;				
			}
		
        $this->render('packs.index',compact('packs','articles'));
		
	}
	
	
	public function archives(){
		
			$stmtPacks = Packs::all();
			$packs = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtPacks, SQLSRV_FETCH_ASSOC)) {
				
				$listeArticles = '';
				$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
				
				while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
					
					$listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
					
				}
				
				/*   $dateEntree,$designation,$idUser,$statut   */
				
				$stmt = User::searchById($result['idUser']);
					$user1 = array();
					while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
						$user1 = array("idUser"=>$result1['idUser'],
							"login"=>$result1['login'],
							"agence"=>$result1['agence'],
						);
					}
				if(strcmp('Termine   ', $result['statut']) == 0 ){
							$pers = array(
								"id" => $result['idPacks'],
								"dateEntree" => $result['dateEntree'],
								"designation" => $result['designation'],
								"listeArticles" => $listeArticles,
								"statut" => $result['statut'],
								"dateValidation" => $result['dateValidation'],
								"validationAchat" => $result['validationAchat'],
								"observationCcial" => $result['observationCcial'],
								"observationAchat" => $result['observationAchat'],
								"user" => $user1['login'],
							);
				
						$packs[] = $pers;
					}
			}
			
        $this->render('packs.archives',compact('packs'));
		
	}
	
	
	
	public function searchArticle(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
			  if(isset($_POST['articlePacks'])){
			
				$articlePacks = $_POST['articlePacks'];
				
				// enregistre les ruptures des articles 
				if(!empty($articlePacks)){
					
					if (strcmp($articlePacks,'undefined') !== 0){
					
						$stmtArticles = Articles::searchSingleArticle($articlePacks);
							$articleExists = array();
							$article = "";
							
							while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)){
								
								// var_dump($result);
								// die();
								
								$articleExists = array("FAMILLE"=>$result['FAMILLE'],
										"DESIGNATION"=>$result['DESIGNATION'],
										"CODE"=>$result['CODE'],
										"CODE_SAGE"=>$result['CODE_SAGE'],
										"PRIXGROS"=>$result['PRIXGROS'],
									);
									
									$article = $result['FAMILLE']."_".$result['DESIGNATION']."_".$result['CODE']."_".$result['CODE_SAGE']."_".$result['PRIXGROS'];
							}
							
							 // var_dump($articleExists);
							 // die();
							
							if (!empty($_SESSION['user']) && isset($_SESSION['user'])){

									$user = $_SESSION['user'];
										
										$stmtAgence = Agence::searchById($user['agence']);
										$agence = array();
										while ($result2= sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
											$agence = array(
												"id" => $result2['idAgence'],
												"designation" => $result2['designation'],
												"objectif" => $result2['objectif'],
												"nomMag" => $result2['nomMag'],
											);
										}
															
									if (!empty($articleExists)){
										
										$stmtRequeteVentes3Mois = RequeteVentes3Mois::SelectByAgenceCde($articleExists['CODE'],$agence['nomMag']);
		
										$QteArt = 0;
										while ($result3 = sqlsrv_fetch_array($stmtRequeteVentes3Mois, SQLSRV_FETCH_ASSOC)) {
											
											$QteArt = $QteArt + $result3['QTE'];
											
										}
										
										$message = "Article trouvé";
										$result = array("statuts" => 0, "mes" => $message, "article" => $article, "QteArt" => $QteArt);
												
										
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


    public function addPacks()
    {
        header('content-type: application/json');
        $result = [];
		
		$auth = App::getDBAuth();
		$session = Session::getInstance();
		
		$user = $_SESSION['user'];
		
		$date = date('d-m-Y');
		$today = date("Y-m-d");

            if(isset($_POST['designationPacks']) && !empty($_POST['designationPacks']) 
				&& isset($_POST['observationsCcial']) && !empty($_POST['observationsCcial']) 
				&& isset($_POST['listeArticlesPacks']) && !empty($_POST['listeArticlesPacks'])) {

                $designationPacks = $_POST['designationPacks'];
                $observationsCcial = $_POST['observationsCcial'];
                $listeArticlesPacks = $_POST['listeArticlesPacks'];
				
					// enregistre le pack 
									// save($dateEntree,$designation,$idUser,$statut,$id = null)
                   $addPacks = Packs::save($today,$designationPacks,$observationsCcial,$user['idUser'],'En cours');
					
					$articles = explode(",",$listeArticlesPacks);
					
					$idLast = array();
						 
					$stmtLastPacks = Packs::lastInsert();
					while ($result1 = sqlsrv_fetch_array($stmtLastPacks, SQLSRV_FETCH_ASSOC)) {
						$idLast = array("last" => $result1['last']);
					}
					
					for ($i = 1; $i < sizeof($articles); $i++) {
						
						$detailArticle = explode("_",$articles[$i]);
						
						// Enregistrer les articles du pack
						
											//  save($codeX3Article,$codeSageArticle,$designation,$famille,$qtite,$idPack,$id = null)
						 $addArticlesPacks = ArticlesPacks::save($detailArticle[1],$detailArticle[0],$detailArticle[3],$detailArticle[2],$detailArticle[4],$idLast['last']);

							if ($addArticlesPacks === true) {
								$message = "le pack a bien ete enregistre";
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

   
   public function detailPacks(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

                $stmt = Packs::searchById($id);
				$packs = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$listeArticles = '';
					$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
					
					while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
						
						$listeArticles .= "<tr>
										<td>".$result1['codeX3Article']."</td>

										<td>".$result1['codeSageArticle']."</td>

										<td>".$result1['designation']."</td>
										
										<td>".$result1['famille']."</td>
										
										<td>".$result1['qtite']."</td>
									</tr>";
						
						// $listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
						
					}
					
					/*   $dateEntree,$designation,$idUser,$statut   */
					
					$stmt = User::searchById($result['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
					
					$packs = array("id" => $result['idPacks'],
									"dateEntree" => $result['dateEntree'],
									"designation" => $result['designation'],
									"listeArticles" => $listeArticles,
									"statut" => $result['statut'],
									"codePacksX3" => $result['codePacksX3'],
									"codePacksSage" => $result['codePacksSage'],
									"qtite" => $result['qtite'],
									"prix" => $result['prix'],
									"dateValidation" => $result['dateValidation'],
									"validationAchat" => $result['validationAchat'],
									"observationCcial" => $result['observationCcial'],
									"observationAchat" => $result['observationAchat'],
									"user" => $user1['login'],
								);
				}
				$dateValidation = '';
				
				if($packs['dateValidation'] !== NULL ){
					
					$dateValidation = date('d-m-Y',date_timestamp_get($packs['dateValidation']));
					
				}else{
					
					$dateValidation = '';
					
				}
				
				
            if(!empty($packs)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($packs['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $packs['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Observations Commercial</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $packs['observationCcial'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Liste articles Packs </div>

							<div class="profile-info-value">
								<table class="table table-striped table-bordered table-hover">
									<thead class="thin-border-bottom">
										<tr>
											<th>Code SageX3 </th>
											<th> Code Sage 100 </th>
											<th> Desigantion </th>
											<th> Famille </th>
											<th> Qtite </th>
										</tr>
									</thead>
									<tbody>
										'.$listeArticles.'
									</tbody>
								</table>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Codex3Pack </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $packs['codePacksX3'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> code Sage 100 </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $packs['codePacksSage'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Qtite </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $packs['qtite'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $packs['prix'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Date de validation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $dateValidation.  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Achat </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $packs['validationAchat'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Statut </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $packs['statut'].  '</span>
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

    public function validationPacks(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['validation'])){
				
            $id = $_POST['id'];
            $validation = $_POST['validation'];
			
			$date = date('d-m-Y');
			$today = date("Y-m-d");
			
            if(!empty($_POST['id']) && !empty($_POST['validation'])){
				
				$stmt = Packs::searchById($id);
				$packs = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$listeArticles = '';
					$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
					
					while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
						
						$listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
						
					}
					
					/*   $dateEntree,$designation,$idUser,$statut   */
					
					$stmt = User::searchById($result['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
					
					$packs = array("id" => $result['idPacks'],
									"dateEntree" => $result['dateEntree'],
									"designation" => $result['designation'],
									"listeArticles" => $listeArticles,
									"statut" => $result['statut'],
									"codePacksX3" => $result['codePacksX3'],
									"codePacksSage" => $result['codePacksSage'],
									"qtite" => $result['qtite'],
									"prix" => $result['prix'],
									"dateValidation" => $result['dateValidation'],
									"validationAchat" => $result['validationAchat'],
									"observationCcial" => $result['observationCcial'],
									"observationAchat" => $result['observationAchat'],
									"user" => $user1['login'],
								);
				}
				
				if(!empty($packs)){
									// miseJourValidation($date,$validation,$id)
					$addPacks = Packs::miseJourValidation($today,$validation,$id);

						if ($addPacks === true) {
							
							$message = "La validation a bien ete enregistre ";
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

	public function miseJourPackAchat(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
             $id = $_POST['id'];
			 
			    $stmt = Packs::searchById($id);
				$packs = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$listeArticles = '';
					$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
					
					while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
						
						$listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
						
					}
					
					/*   $dateEntree,$designation,$idUser,$statut   */
					
					$stmt = User::searchById($result['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
					
					$packs = array("id" => $result['idPacks'],
									"dateEntree" => $result['dateEntree'],
									"designation" => $result['designation'],
									"listeArticles" => $listeArticles,
									"statut" => $result['statut'],
									"codePacksX3" => $result['codePacksX3'],
									"codePacksSage" => $result['codePacksSage'],
									"qtite" => $result['qtite'],
									"prix" => $result['prix'],
									"dateValidation" => $result['dateValidation'],
									"validationAchat" => $result['validationAchat'],
									"observationCcial" => $result['observationCcial'],
									"observationAchat" => $result['observationAchat'],
									"user" => $user1['login'],
								);
				}

				
            if(!empty($packs)){
				
                $content = '
					
					<form action="'.App::url('ajax.packs.miseJourPackAchatEdit') .'" id="form-miseJourPackAchatEdit">
						<input type="hidden" id="idPack" value="'.$packs['id'].'" />
						
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">CodePacksX3</label>
										
									<input type="Text" class="form-control" id="codePacksX3Edit" name="codePacksX3Edit"  value="'.$packs['codePacksX3'].'" placeholder="Entrer l\'objectif"  />
								</div>
							</div>
							
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">CodePacksSage</label>
										
									<input type="Text" class="form-control" id="CodePacksSageEdit" name="CodePacksSageEdit"  value="'.$packs['codePacksSage'].'" placeholder="Entrer l\'objectif"  />
								</div>
							</div>
							
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Qtite</label>
										
									<input type="Text" class="form-control" id="qtitePacksEdit" name="qtitePacksEdit"  value="'.$packs['qtite'].'" placeholder="Entrer l\'objectif"  />
								</div>
							</div>
							
							<div class="row">
								<div class="col-sm-12">
									<label for="form-field-8">Prix</label>
										
									<input type="Text" class="form-control" id="prixPacksEdit" name="prixPacksEdit"  value="'.$packs['prix'].'" placeholder="Entrer l\'objectif"  />
								</div>
							</div>
							
							<div class="row">
								<div class="col-sm-12">
									
									<label for="form-field-8"> Observations </label>
									
									<textarea type="Text" class="form-control observationPackEdit" id="observationPackEdit" name="observationPackEdit" placeholder="Entrer les observation">'.$packs['observationAchat'].'</textarea>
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
					
						$( "#form-miseJourPackAchatEdit" ).on("submit", function(e) {
							e.preventDefault();
							
							var id = $("#idPack").val();
							var url = $(this).attr("action");
							var codePacksX3Edit = $("#codePacksX3Edit").val();
							var CodePacksSageEdit = $("#CodePacksSageEdit").val();
							var qtitePacksEdit = $("#qtitePacksEdit").val();
							var prixPacksEdit = $("#prixPacksEdit").val();
							var observationPackEdit = $("#observationPackEdit").val();
								
								if (id != " " && url != " " && codePacksX3Edit != " " && CodePacksSageEdit != " " && qtitePacksEdit != " " 
								     && prixPacksEdit != " " && observationPackEdit != " " ){
									
								$.ajax({
									type: "post",
									url: url,
									data: "id="+id+"&codePacksX3Edit="+codePacksX3Edit+"&CodePacksSageEdit="+CodePacksSageEdit+
									      "&qtitePacksEdit="+qtitePacksEdit+"&prixPacksEdit="+prixPacksEdit+"&observationPackEdit="+observationPackEdit,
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
								alert("Veuillez remplir tous les champs");
							}
										
						});
					</script>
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
	
	public function miseJourPackAchatEdit(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['codePacksX3Edit']) && isset($_POST['CodePacksSageEdit']) && isset($_POST['qtitePacksEdit']) 
				&& isset($_POST['prixPacksEdit']) && isset($_POST['observationPackEdit'])){
				
            $id = $_POST['id'];
            $codePacksX3Edit = $_POST['codePacksX3Edit'];
            $CodePacksSageEdit = $_POST['CodePacksSageEdit'];
            $qtitePacksEdit = $_POST['qtitePacksEdit'];
            $prixPacksEdit = $_POST['prixPacksEdit'];
            $observationPackEdit = $_POST['observationPackEdit'];
			
			$date = date('d-m-Y');
			$today = date("Y-m-d");
			
            if(!empty($_POST['id']) && !empty($_POST['codePacksX3Edit']) && !empty($_POST['CodePacksSageEdit']) && !empty($_POST['qtitePacksEdit']) && !empty($_POST['prixPacksEdit']) && !empty($_POST['observationPackEdit'])){
			
				$stmt = Packs::searchById($id);
				$packs = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$listeArticles = '';
					$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
					
					while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
						
						$listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
						
					}
					
					/*   $dateEntree,$designation,$idUser,$statut   */
					
					$stmt = User::searchById($result['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
					
					$packs = array("id" => $result['idPacks'],
									"dateEntree" => $result['dateEntree'],
									"designation" => $result['designation'],
									"listeArticles" => $listeArticles,
									"statut" => $result['statut'],
									"codePacksX3" => $result['codePacksX3'],
									"codePacksSage" => $result['codePacksSage'],
									"qtite" => $result['qtite'],
									"prix" => $result['prix'],
									"dateValidation" => $result['dateValidation'],
									"validationAchat" => $result['validationAchat'],
									"observationCcial" => $result['observationCcial'],
									"observationAchat" => $result['observationAchat'],
									"user" => $user1['login'],
								);
				}
				
				if(!empty($packs)){
									// miseJourPacksAchat($codeX3,$codeSage,$qtite,$prix,$observations,$id)
					$addPacks = Packs::miseJourPacksAchat($codePacksX3Edit,$CodePacksSageEdit,$qtitePacksEdit,$prixPacksEdit,$observationPackEdit,$id);

						if ($addPacks === true) {
							
							$message = "La mise a jour a bien ete enregistre ";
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
	
	public function statutPacks(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['statut'])){
				
            $id = $_POST['id'];
            $statut = $_POST['statut'];
			
            if(!empty($_POST['id']) && !empty($_POST['statut'])){
				
				$stmt = Packs::searchById($id);
				$packs = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
					$listeArticles = '';
					$stmtArticlesPacks = ArticlesPacks::searchByPack($result['idPacks']);
					
					while ($result1 = sqlsrv_fetch_array($stmtArticlesPacks, SQLSRV_FETCH_ASSOC)) {
						
						$listeArticles .= $result1['codeX3Article'].'_'.$result1['codeSageArticle'].'_'.$result1['designation'].'_'.$result1['famille'].'_'.$result1['qtite'].',';
						
					}
					
					/*   $dateEntree,$designation,$idUser,$statut   */
					
					$stmt = User::searchById($result['idUser']);
						$user1 = array();
						while ($result1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
							$user1 = array("idUser"=>$result1['idUser'],
								"login"=>$result1['login'],
								"agence"=>$result1['agence'],
							);
						}
					
					$packs = array("id" => $result['idPacks'],
									"dateEntree" => $result['dateEntree'],
									"designation" => $result['designation'],
									"listeArticles" => $listeArticles,
									"statut" => $result['statut'],
									"codePacksX3" => $result['codePacksX3'],
									"codePacksSage" => $result['codePacksSage'],
									"qtite" => $result['qtite'],
									"prix" => $result['prix'],
									"dateValidation" => $result['dateValidation'],
									"validationAchat" => $result['validationAchat'],
									"observationCcial" => $result['observationCcial'],
									"observationAchat" => $result['observationAchat'],
									"user" => $user1['login'],
								);
				}
				
				if(!empty($packs)){
						$addPacks = Packs::miseJourStatut($statut,$id);

							if ($addPacks === true) {
								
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