<?php

namespace Core\Controller;

use Core\Database\NonPresents;
use Core\Model\App;
use Core\Model\AppController;
use Core\Model\Model;
use Core\Model\Session;
use Core\Model\Sms;

class NonPresentsController extends AppController{

    public function index(){
		
			if(isset($_POST['Sites']) && !empty($_POST['Sites'])){
				
				// var_dump('Test de fonctionnement');
				
				$Sites = $_POST['Sites'];
				
				$session = new Session();
				$session->write('Sites',$Sites);
				
				$stmtSites = NonPresents::AllSites();
		
				$allSites = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtSites, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"site"=>$result['CODE'],
						);
					
					$allSites[] = $pers;		
					
				}
				
				$stmtNonPresents = NonPresents::SelectAll($Sites);
				$NonPresents = array();
				$pers = array();
				
				while ($result4 = sqlsrv_fetch_array($stmtNonPresents, SQLSRV_FETCH_ASSOC)) {
						
						$pers =  array("CODE_X3"=>$result4['CODE_X3'],
							"DESIGNATION"=>$result4['DESIGNATION'],
							"FAMILLE"=>$result4['FAMILLE'],
							"AGENCE"=>$result4['AGENCE'],
							"STOCK_MAGASIN"=>$result4['STOCK_MAGASIN'],
							"MAGASIN"=>$result4['MAGASIN'],
							"PRIX"=>$result4['PRIX'],
							"MONTANT"=>$result4['MONTANT'],
						);
						
						$NonPresents[] = $pers;
					}
					
				// var_dump($NonPresents);
				// die();	
				
			$this->render('NonPresents.index',compact('NonPresents','allSites'));	
			
			// $this->render('home.etatsStats',compact('resultEtats','representants'));	
				
			}else{
				
				$stmtSites = NonPresents::AllSites();
		
				$allSites = array();
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtSites, SQLSRV_FETCH_ASSOC)) {
				
					$pers =  array(
							"site"=>$result['CODE'],
						);
					
					$allSites[] = $pers;		
					
				}
				
				$NonPresents = array();
				
				$auth = App::getDBAuth();
				$session = Session::getInstance();
				$user = $_SESSION['user'];
						
			$this->render('NonPresents.index',compact('NonPresents','allSites'));		
			
			}
			
	}
}

?>