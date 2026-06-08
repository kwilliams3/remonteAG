<?php

namespace Core\Controller;

use Core\Database\ReponsesVeilles2080;
use Core\Database\Agence;
use Core\Database\User;
use Core\Database\RequeteVentes;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;

class ReponsesVeilles2080Controller extends AppController{

    public function index(){
		
		$stmtReponsesVeilles2080 = ReponsesVeilles2080::all();
		$reponsesVeilles2080 = array();
		$pers = array();
		while ($result = sqlsrv_fetch_array($stmtReponsesVeilles2080, SQLSRV_FETCH_ASSOC)) {
			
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
						"nomMag" => $result2['nomMag'],
					);
				}
			
			$pers = array(
				"id" => $result['idReponsesVeilles2080'],
				"dateEntree" => $result['dateEntree'],
				"codeArticle" => $result['codeArticle'],
				"designation" => $result['designation'],
				"famille" => $result['famille'],
				"familleDetail" => $result['familleDetail'],
				"categorie" => $result['categorie'],
				"nomConcurrent" => $result['nomConcurrent'],
				"prixConcurrent" => $result['prixConcurrent'],
				"prixSRPC" => $result['prixSRPC'],
				"observationAG" => $result['observationAG'],
				"idUser" => $result['idUser'],
				"login"=>$agence['designation'],
			);
			$reponsesVeilles2080[] = $pers;
		}

		$this->render('reponsesVeilles2080.index',compact('reponsesVeilles2080'));

    }
	
	public function ajouterVeille2080(){
		
        header('content-type: application/json');
        $result = [];
		
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				
				// var_dump($_POST);
				// die();
		
			if(isset($_POST['codeArtVeil1']) && isset($_POST['designationArtVeil1']) && isset($_POST['familleArtVeil1']) && isset($_POST['prixVeil1']) && isset($_POST['CategorieVeil1']) && isset($_POST['nomConcurrent'])  && isset($_POST['prixConCurrentVeil21'])){
				
				$codeArtVeil1 = $_POST['codeArtVeil1'];
				$designationArtVeil1 = $_POST['designationArtVeil1'];
				$familleArtVeil1 = $_POST['familleArtVeil1'];
				$prixVeil1 = $_POST['prixVeil1'];
				$CategorieVeil1 = $_POST['CategorieVeil1'];
				$nomConcurrent = $_POST['nomConcurrent'];
				$prixConCurrentVeil21 = (int)$_POST['prixConCurrentVeil21'];
				$observationAg = $_POST['observationAg'];
				
				
				$date = date('d-m-Y');
				$today = date("Y-m-d h:m:s");
				
				if(!empty($codeArtVeil1) && !empty($designationArtVeil1) && !empty($familleArtVeil1) && !empty($prixVeil1) && !empty($CategorieVeil1) && !empty($nomConcurrent) && !empty($prixConCurrentVeil21)){
					
					if (strcmp($designationArtVeil1,'undefined') !== 0){
						
						if (!empty($_SESSION['user']) && isset($_SESSION['user'])){
							
							$user = $_SESSION['user'];
																// save($dateEntree,$codeArticle,$designation,$famille,$familleDetail,$categorie,$nomConcurrent,$prixConcurrent,$prixSRPC,$observationAG,$idUser,$id = null)
							$addVeille1 = ReponsesVeilles2080::save($today,$codeArtVeil1,$designationArtVeil1,$familleArtVeil1,$familleArtVeil1,$CategorieVeil1,$nomConcurrent,$prixConCurrentVeil21,$prixVeil1,$observationAg,$user['idUser']);
								
								if ($addVeille1 === true) {
									$message = "L'incident a bien été enregistré";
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
	
	public function detailVeille(){
        header('content-type: application/json');
        $result = [];

        if(isset($_POST['id']) && !empty($_POST['id'])) {
			
            $id = $_POST['id'];

            $stmt = ReponsesVeilles2080::searchById($id);
				$veille = array();
				while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
					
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
							"nomMag" => $result2['nomMag'],
						);
					}
					
					$veille = array(
								"id" => $result['idReponsesVeilles2080'],
								"dateEntree" => $result['dateEntree'],
								"codeArticle" => $result['codeArticle'],
								"designation" => $result['designation'],
								"famille" => $result['famille'],
								"familleDetail" => $result['familleDetail'],
								"categorie" => $result['categorie'],
								"nomConcurrent" => $result['nomConcurrent'],
								"prixConcurrent" => $result['prixConcurrent'],
								"prixSRPC" => $result['prixSRPC'],
								"observationAG" => $result['observationAG'],
								"idUser" => $result['idUser'],
								"login"=>$agence['designation'],
								);
				}
				
            if(!empty($veille)){
				
                $content = '
					
					<div class="profile-user-info profile-user-info-striped">
						<div class="profile-info-row">
							<div class="profile-info-name"> Date  </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . date('d-m-Y',date_timestamp_get($veille['dateEntree'])) .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['login'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Code Article</div>

							<div class="profile-info-value">
								<span class="editable" id="username">' . $veille['codeArticle'] .  '</span>
							</div>
						</div>

						<div class="profile-info-row">
							<div class="profile-info-name"> Designation </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['designation'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name">Categorie </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['categorie'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix SRPC </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixSRPC'] .  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Nom Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['nomConcurrent'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Prix Concurrent</div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['prixConcurrent'].  '</span>
							</div>
						</div>
						
						<div class="profile-info-row">
							<div class="profile-info-name"> Observation Agence </div>

							<div class="profile-info-value">
								<span class="editable" id="city">' . $veille['observationAG'].  '</span>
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
		

}

?>