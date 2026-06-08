<?php

namespace Core\Controller;

use Core\Database\Client;
use Core\Database\Agence;
use Core\Database\Articles;
use Core\Database\RequeteVentes;
use Core\Database\User;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class UserController extends AppController{

    public function index(){

			$stmtUsers = User::all();
			$users = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
				
					$stmtAgence = Agence::searchById($result['agence']);
					$agence = array();
					while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result1['idAgence'],
							"designation" => $result1['designation'],
						);
					}
					
					$pers =  array("idUser"=>$result['idUser'],
					"login"=>$result['login'],
					"password"=>$result['password'],
					"agence"=>$agence['designation'],
					"privilege"=>$result['privilege'],
					"famille"=>$result['famille'],
				
					);
					
				$users[] = $pers;
			}
			
			$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
				);
				$agences[] = $pers;
			}
		
			$stmtArticles2 = Articles::searchFamille();
			$familles = array();
			$pers2 = array();
			
			while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array(
								"TYPE"=>$result5['FAMILLE'],
								"FAMILLE"=>$result5['FAMILLE']);
								
				$familles[] = $pers2 ;				
			}


        $this->render('users.index',compact('users','agences','familles'));
		
			
    } 
	
	public function affichage(){
		
			$stmtUsers = User::all();
			$users = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtUsers, SQLSRV_FETCH_ASSOC)) {
				
					$stmtAgence = Agence::searchById($result['agence']);
					$agence = array();
					while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
						$agence = array(
							"id" => $result1['idAgence'],
							"designation" => $result1['designation'],
						);
					}
				
					$pers =  array("idUser"=>$result['idUser'],
					"login"=>$result['login'],
					"password"=>$result['password'],
					"agence"=>$agence['designation'],
					"privilege"=>$result['privilege'],
					"famille"=>$result['famille'],
				
					);
					
				$users[] = $pers;
			}
			
			$stmtAgence = Agence::all();
			$agences = array();
			$pers = array();
			while ($result = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
				$pers = array(
					"id" => $result['idAgence'],
					"designation" => $result['designation'],
				);
				$agences[] = $pers;
			}
		
			$stmtArticles2 = Articles::searchFamille();
			$familles = array();
			$pers2 = array();
			
			while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
				$pers2 =  array(
								"TYPE"=>$result5['FAMILLE'],
								"FAMILLE"=>$result5['FAMILLE']);
								
				$familles[] = $pers2 ;				
			}


        $this->render('users.affichage',compact('users','agences','familles'));
		
		
    }
	
	
	public  function addUtilisateur(){
		header('content-type: application/json');
        $return = [];
		
        if(isset($_POST['privilege']) && isset($_POST['famille'])  && isset($_POST['login']) && isset($_POST['password']) && isset($_POST['confirmPassword']) && isset($_POST['agence'])){
				
            $login = $_POST['login'];
			$agence = $_POST['agence'];
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirmPassword'];
            $famille = $_POST['famille'];
            $privilege = $_POST['privilege'];
			
            if(!empty($_POST['privilege']) && !empty($_POST['famille'])&& !empty($_POST['agence']) && !empty($_POST['login']) && !empty($_POST['password']) && !empty($_POST['confirmPassword'])){
				
				if(strcmp($password,$confirmPassword) == 0){
					
					$stmtUser = user::searchBylogin($_POST['login']);
						$user = array();
						while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
							$user =  array("idUser"=>$result['idUser'],
								"login"=>$result['login'],
								"password"=>$result['password'],
								"agence"=>$result['agence'],
								"famille"=>$result['famille'],
								);	
						}
						
					if(empty($user)){
						
						$addUser = User::save($login,$password,$agence,$privilege,$famille);

						if ($addUser === true) {
							$message = "L'utilisateur a bien ete enregistre";
							$return = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$return = array("statuts" => 1,"mes" => $message);
						}
						
					}else{
						$message = 'Ce login est deja utilisé ';
						$return = array("statuts" => 1, "mes" => $message);
					}
					
				}else{
					$message = 'Les mot de passe ne sont pas identiques';
					$return = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
                $message = 'Renseigner tous les champs obligatoires PHP';
                $return = array("statuts" => 1, "mes" => $message);
            }
        }else{
            $message = 'Une erreur est survenue, réessayer';
            $return = array("statuts" => 1, "mes" => $message);
        }
        echo json_encode($return);
		
	}

	public function updateUser(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];
			
            $stmtUser = User::searchById($id);
				$user = array();
				while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
					$user =  array("idUser"=>$result['idUser'],
						"login"=>$result['login'],
						"privilege"=>$result['privilege'],
						"password"=>$result['password'],
						"agence"=>$result['agence'],
						"famille"=>$result['famille'],
						);	
				}

            $add = false;

            if(!empty($user)){
				
				$listePrivilege  = ' ';
					$privilege = explode(" ", $user['privilege']);
                    if (strcmp($privilege[0],'Agence') == 0) {
                        $listePrivilege .= " <option value='Agence' selected> Agence </option>";
                    } else {
                        $listePrivilege .= " <option value='Agence'> Agence </option>";
                    }
					
                    if (strcmp($privilege[0],'Commercial') == 0) {
                        $listePrivilege .= " <option value='Commercial' selected> Commercial </option>";
                    } else {
                        $listePrivilege .= " <option value='Commercial' > Commercial </option>";
                    }
					
					if (strcmp($privilege[0],'Achat') == 0) {
                        $listePrivilege .= " <option value='Achat' selected> Achat </option>";
                    } else {
                        $listePrivilege .= " <option value='Achat' > Achat </option>";
                    }
					
					if (strcmp($privilege[0],'GestionStock') == 0) {
                        $listePrivilege .= " <option value='GestionStock' selected> Gestion Stock </option>";
                    } else {
                        $listePrivilege .= " <option value='GestionStock' > Gestion Stock  </option>";
                    }
					
					if (strcmp($privilege[0],'Administrateur') == 0) {
                        $listePrivilege .= " <option value='Administrateur' selected> Administrateur </option>";
                    } else {
                        $listePrivilege .= " <option value='Administrateur' > Administrateur  </option>";
                    }
					
					if (strcmp($privilege[0],'Superviseur') == 0) {
                        $listePrivilege .= " <option value='Superviseur' selected> Superviseur </option>";
                    } else {
                        $listePrivilege .= " <option value='Superviseur' > Superviseur  </option>";
                    }
					
					if (strcmp($privilege[0],'AutresSce') == 0) {
                        $listePrivilege .= " <option value='AutresSce' selected> Autres Service </option>";
                    } else {
                        $listePrivilege .= " <option value='AutresSce' > Autres Service  </option>";
                    }
					
					if (strcmp($privilege[0],'Controle Gestion') == 0) {
                        $listePrivilege .= " <option value='Controle Gestion' selected> Controle Gestion </option>";
                    } else {
                        $listePrivilege .= " <option value='Controle Gestion' > Controle Gestion  </option>";
                    }
					
					if (strcmp($privilege[0],'Controleur') == 0) {
                        $listePrivilege .= " <option value='Controleur' selected> Controleur </option>";
                    } else {
                        $listePrivilege .= " <option value='Controleur' > Controleur  </option>";
                    }
					
					if (strcmp($privilege[0],'Controleur2') == 0) {
                        $listePrivilege .= " <option value='Controleur2' selected> Controleur2 </option>";
                    } else {
                        $listePrivilege .= " <option value='Controleur2' > Controleur2  </option>";
                    }
					
					if (strcmp($privilege[0],'Ld Alimentaire') == 0) {
                        $listePrivilege .= " <option value='Ld Alimentaire' selected> Ld Alimentaire </option>";
                    } else {
                        $listePrivilege .= " <option value='Ld Alimentaire' > Ld Alimentaire  </option>";
                    }
					
					if (strcmp($privilege[0],'Magasin') == 0) {
                        $listePrivilege .= " <option value='Magasin' selected> Magasin </option>";
                    } else {
                        $listePrivilege .= " <option value='Magasin' > Magasin  </option>";
                    }
					
					if (strcmp($privilege[0],'Prospecteur') == 0) {
                        $listePrivilege .= " <option value='Prospecteur' selected> Prospecteur </option>";
                    } else {
                        $listePrivilege .= " <option value='Prospecteur' > Prospecteur  </option>";
                    }
					
					if (strcmp($privilege[0],'Logistique') == 0) {
                        $listePrivilege .= " <option value='Logistique' selected> Logistique </option>";
                    } else {
                        $listePrivilege .= " <option value='Logistique' > Logistique  </option>";
                    }
					
					if (strcmp($privilege[0],'Commerciaux') == 0) {
                        $listePrivilege .= " <option value='Commerciaux' selected> Commerciaux </option>";
                    } else {
                        $listePrivilege .= " <option value='Commerciaux' > Commerciaux  </option>";
                    }
					if (strcmp($privilege[0],'ChefLigne') == 0) {
                        $listePrivilege .= " <option value='ChefLigne' selected> Chef Ligne </option>";
                    } else {
                        $listePrivilege .= " <option value='ChefLigne' > Chef Ligne  </option>";
                    }
					if (strcmp($privilege[0],'Exploitation') == 0) {
                        $listePrivilege .= " <option value='Exploitation' selected> Exploitation </option>";
                    } else {
                        $listePrivilege .= " <option value='Exploitation' > Exploitation  </option>";
                    }
					if (strcmp($privilege[0],'Assistant Achat') == 0) {
                        $listePrivilege .= " <option value='Assistant Achat' selected> Assistant Achat </option>";
                    } else {
                        $listePrivilege .= " <option value='Assistant Achat' > Assistant Achat  </option>";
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
							if (strcmp($user['agence'], $agence['id']) == 0) {
								$listeAgence .= ' <option value="' . $agence['id'] . '" selected> ' . $agence['designation'] . ' </option>';
							} else {
								$listeAgence .= ' <option value="' . $agence['id'] . '"> ' . $agence['designation'] . ' </option>';
							}
						}
					}
					
					$listeFamilles = ' ';
					$stmtArticles2 = Articles::searchFamille();
					$familles = array();
					$pers2 = array();
					
					while ($result5 = sqlsrv_fetch_array($stmtArticles2, SQLSRV_FETCH_ASSOC)) {
						$pers2 =  array(
										"TYPE"=>$result5['FAMILLE'],
										"FAMILLE"=>$result5['FAMILLE']);
										
						$familles[] = $pers2 ;				
					}
					
					if (strcmp('Toutes les familles', $user['famille']) == 0) {
					
						$listeFamilles .= ' <option value="Toutes les familles" selected> Toutes les familles </option>';
					} else {
						 
						 $listeFamilles .= ' <option value="Toutes les familles"> Toutes les familles </option>';
					}
					
					if (!empty($familles)) {
						foreach ($familles as $famille) {
							if (strcmp($user['famille'], $famille['FAMILLE']) == 0) {
								$listeFamilles .= ' <option value="' . $famille['FAMILLE'] . '" selected> ' . $famille['FAMILLE'] . ' </option>';
							} else {
								$listeFamilles .= ' <option value="' . $famille['FAMILLE'] . '"> ' . $famille['FAMILLE'] . ' </option>';
							}
						}
					}
					
                $content = '

                <form action="'.App::url('ajax.user.editUser').'" method="POST" id="form-EditUser">
                    <input type="hidden" class="id" id="id" name="id" value="'.$user['idUser'].'">
                    <label class="block clearfix">
							<span class="block input-icon input-icon-right">
							<input type="text" class="form-control" id="loginEdit"  name="user" value="'.$user['login'].'" placeholder="Login" />
							<i class="ace-icon fa fa-user"></i>
						</span>
					</label>

					<label class="block clearfix">
							<span class="block input-icon input-icon-right">
							<select type="text" class="form-control" id="privilegeEdit" name="privilege">
								<option value="">Choisir le privilege</option>
                                '.$listePrivilege.'
							</select>
							<i class="ace-icon fa fa-user"></i>
						</span>
					</label>
					
					<label class="block clearfix">
							<span class="block input-icon input-icon-right">
							<select type="text" class="form-control" id="familleEdit" name="familleEdit">
								<option value="">Choisir la famille</option>
                                '.$listeFamilles.'
							</select>
							<i class="ace-icon fa fa-user"></i>
						</span>
					</label>
					
					<label class="block clearfix">
							<span class="block input-icon input-icon-right">
							<select type="text" class="form-control" id="agenceEdit" name="agence">
								<option value="">Choisir l\'agence</option>
                                '.$listeAgence.'
							</select>
							<i class="ace-icon fa fa-user"></i>
						</span>
					</label>
					
					<div class="space-24"></div>

					<div class="clearfix connectRegisterEdit">
							<button type="submit" class="width-50 pull-right btn btn-sm btn-success">
							<i class="ace-icon fa fa-arrow-right icon-on-right"></i>
							Mise a jour
						</button>
					</div>
					
					<div class="clearfix hidden loaderRegisterEdit">
						<center>
							<h2 class="header smaller lighter grey">
								<i class="ace-icon fa fa-spinner fa-spin green bigger-125"></i>
							</h2>
						</center>
					</div>
                </form>
				<script type="text/javascript">

                        $( "#form-EditUser" ).on("submit", function(e) {
                            e.preventDefault();

                            var id = $("#id").val();
                            var privilege = $("#privilegeEdit").val();
							var login = $("#loginEdit").val();
							var agence = $("#agenceEdit").val();
							var famille = $("#familleEdit").val();
							var url = $(this).attr("action");

                                if (url != "" && id != "" && privilege !="" && login !="" && familleEdit !=""  && agence !="" ) {
                                    $.ajax({
                                        type: "post",
                                        url: url,
                                        data: "id="+id+"&privilege="+privilege+"&login="+login+"&agence="+agence+"&famille="+famille,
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
                                    alert("Veuillez rensiegner tous les champs obligatoires javascript");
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

    public function editUser(){
        
		header('content-type: application/json');
        $result = [];
			
			if(isset($_POST['id']) && isset($_POST['privilege']) && isset($_POST['login']) && isset($_POST['agence']) && isset($_POST['famille']) ){
				
            $id = $_POST['id'];
            $privilege = $_POST['privilege'];
            $login = $_POST['login'];
			$agence = $_POST['agence'];
			$famille = $_POST['famille'];
			
            if(!empty($_POST['id']) && !empty($_POST['privilege']) && !empty($_POST['login']) && !empty($_POST['agence'])&& !empty($_POST['famille']) ){
				
				$stmtUser = User::searchById($id);
					$user = array();
					while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
						$user =  array("idUser"=>$result['idUser'],
							"password"=>$result['password'],
							"privilege"=>$result['privilege'],
							"login"=>$result['login'],
							"agence"=>$result['agence'],
							"famille"=>$result['famille'],
							);	
					}
					
					
						if(!empty($user)){
							
							$stmtUser1 = User::searchBylogin($login);
								$user1 = array();
								while ($result = sqlsrv_fetch_array($stmtUser1, SQLSRV_FETCH_ASSOC)) {
									$user1 =  array("idUser"=>$result['idUser'],
												"password"=>$result['password'],
												"privilege"=>$result['privilege'],
												"login"=>$result['login'],
												"agence"=>$result['agence'],
												"famille"=>$result['famille'],
												);	
								}
								
								if(!empty($user1)){
									if($user1['idUser'] == $user['idUser']){
										
										 $addUser = User::save($login,$user['password'],$agence,$privilege,$famille,$id);
											if ($addUser === true) {
												$message = "L'utilisateur a bien étè enregistré";
												$result = array("statuts" => 0, "mes" => $message);
											} else {
												$message = "Erreur lors de l'enregistrement";
												$result = array("statuts" => 1,"mes" => $message);
											}
									}else{
											$message = 'Ce login est déjà utilisé ';
											$result = array("statuts" => 1, "mes" => $message);
									 }
									 
								}else{
									$addUser = User::save($login,$user['password'],$agence,$privilege,$id);
										if ($addUser === true) {
											$message = "L'utilisateur a bien étè enregistré";
											$result = array("statuts" => 0, "mes" => $message);
										} else {
											$message = "Erreur lors de l'enregistrement";
											$result = array("statuts" => 1,"mes" => $message);
										}
							 }
							
						}else{
							
							$message = 'Erreur lors de l\'enregistrement ';
							$result = array("statuts" => 1, "mes" => $message);
						 }
							 
				}else{
					$message = 'Une erreur est survenue, réessayer';
					$result = array("statuts" => 1, "mes" => $message);
				}
				
            }else{
				
                $message = 'Renseigner tous les champs obligatoires PHP';
                $result = array("statuts" => 1, "mes" => $message);
            }

        echo json_encode($result);

    }

	public function deleteUser(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {

            $id = $_POST['id'];

			$stmtUser = User::searchById($id);
				$user = array();
				while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
					$user =  array("idUser"=>$result['idUser'],
									"password"=>$result['password'],
									"privilege"=>$result['privilege'],
									"login"=>$result['login'],
									"agence"=>$result['agence'],
									);	
	}
            
            if(!empty($user)){
                $addUpdate = User::delete($id);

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
	
	public function resetUtilisateur(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id']) && isset($_POST['password']) && !empty($_POST['password']) && isset($_POST['confirmPassword']) && !empty($_POST['confirmPassword'])) {

            $id = $_POST['id'];
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirmPassword'];

			$stmtUser = User::searchById($id);
				$user = array();
					while ($result = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
						$user =  array("idUser"=>$result['idUser'],
							"password"=>$result['password'],
							"privilege"=>$result['privilege'],
							"login"=>$result['login'],
							"agence"=>$result['agence'],
							);	
					}
            
            if(!empty($user)){
				
				if(strcmp($password,$confirmPassword) == 0){
					
					$addUpdate = User::resetPassword($password,$id);

					if ($addUpdate == TRUE) {
						$message = "La reinitialisation a ete bien effectue";
						$result = array("statuts" => 0, "mes" => $message);
					} else {
						$message = "Erreur lors de l'enregistrement";
						$result = array("statuts" => 1, "mes" => $message);
					}
					
				}else{
					$message = 'Les mot de passe ne sont pas identiques';
					$return = array("statuts" => 1, "mes" => $message);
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
	
	public function resetPassUtilisateur(){
		
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['oldPassword']) && !empty($_POST['oldPassword']) && isset($_POST['newPassword']) && !empty($_POST['newPassword']) 
			&& isset($_POST['confirmPassword']) && !empty($_POST['confirmPassword'])) {

            $oldPassword = $_POST['oldPassword'];
            $newPassword = $_POST['newPassword'];
            $confirmPassword = $_POST['confirmPassword'];
				
				$user = array();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
				
            if(!empty($user)){
				
				$ancien = $user['password'];
				$ancienSaisi = (sha1($oldPassword));
				
				
				if(strcmp($ancien,$ancienSaisi) == 0){
					
					if(strcmp($newPassword,$confirmPassword) == 0){
						
						$addUpdate = Utilisateur::resetPassword(sha1($newPassword),$user['idUser']);

						if ($addUpdate == TRUE) {
							$message = "La reinitialisation a ete bien effectue";
							$result = array("statuts" => 0, "mes" => $message);
						} else {
							$message = "Erreur lors de l'enregistrement";
							$result = array("statuts" => 1, "mes" => $message);
						}
						
					}else{
						$message = "Les mot de passe ne sont pas identiques";
						$result = array("statuts" => 1, "mes" => $message);
					}
				}else{
						$message = "Ancien mot de passe est incorrect";
						$result = array("statuts" => 1, "mes" => $message);
					}
            }else {
                $message = "Une erreur est survenue, reessayez plus tard !!";
                $result = array("statuts" => 1, "mes" => $message);
            }

        }else {
            $message = "Une erreur est survenue, reessayez plus tard !!";
            $result = array("statuts" => 1, "mes" => $message);
        }

        echo json_encode($result);

    }
	
	public function miseJourArticle(){
				
				$stmtArticles = Articles::allArticles();
				
				while ($result = sqlsrv_fetch_array($stmtArticles, SQLSRV_FETCH_ASSOC)) {
					
					$addUser = Articles::save($result['FAMILLE'],$result['DATE_CREA'],$result['DESIGNATION'],(string)$result['CODE'],$result['CODE_SAGE'],(int)$result['PRIX_GROS'],(int)$result['PRIX_DEMIGROS']);	
					var_dump($result['CODE']);
					// if($result['PRIX_GROS'] == NULL){
						
						// $addUser = Articles::save($result['FAMILLE'],$result['DATE_CREA'],$result['DESIGNATION'],$result['CODE'],$result['CODE_SAGE'],0.00000,$result['PRIX_DEMIGROS']);	
						
					// }elseif($result['PRIX_DEMIGROS'] == NULL){
						
						// $addUser = Articles::save($result['FAMILLE'],$result['DATE_CREA'],$result['DESIGNATION'],$result['CODE'],$result['CODE_SAGE'],$result['PRIX_GROS'],0.00000);	
						
					// }elseif($result['PRIX_GROS'] == NULL && $result['PRIX_DEMIGROS'] == NULL){
						
						// $addUser = Articles::save($result['FAMILLE'],$result['DATE_CREA'],$result['DESIGNATION'],$result['CODE'],$result['CODE_SAGE'],0.0000,0.0000);	
						
					// }
				}
				
				$this->render('home.etatsStats',compact('resultEtats','representants'));
			}

}

?>