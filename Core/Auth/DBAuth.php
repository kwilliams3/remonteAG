<?php
/**
 * Created by PhpStorm.
 * User: su
 * Date: 7/5/2015
 * Time: 10:21 AM
 */

namespace Core\Auth;

use Core\Model\Session;
use Core\Model\Table;
use Core\Model\App;
use Core\Database\Agence;

class DBAuth {

    private $session;

    /*
     * Constructeur avec les messages d'options � personnaliser

    public  function __construct($session){
        $this->session = $session;
    }

    /*
     * retourne la session en cours

    public function getSession(){
        return $this->session;
    }

    /**
     * fonction qui permet a un utilisateur de se connecter
     * @param $username
     * @param $password
     * @return boolean
     */
    public function login($login,$password){
		$stmt = Table::querySelect('SELECT * FROM [dbo].[Tb_User] WHERE [login] = ? AND [password] = ?',array($login,$password));
		
		$user = array();
		while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
			
			$stmtAgence = Agence::searchById($result['agence']);
            $agence = array();
            while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
                $agence = array(
                    "id" => $result1['idAgence'],
                    "designation" => $result1['designation'],
                    "objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
                );
            }
			
			$user = array("idUser"=>$result['idUser'],
				"login"=>$result['login'],
				"password"=>$result['password'],
				"agence"=>$result['agence'],
				"site"=>$agence['nomMag'],
				"privilege"=>$result['privilege'],
				"objectif"=>$agence['objectif'],
			);
		}
		
		if(!empty($user)){
			
			$session = new Session();
			$session->write('user',$user);
			
			$today = date("d-m-Y");
		    $todayBegin = date("1-m-Y");
			
			/*var_dump($todayBegin);
			var_dump($today);*/
			
			/*$stmtventes = Table::querySelect("SELECT * FROM [dbo].[VENTE_AGENCE] WHERE [SITE] = '".$user['site']."' AND [DATE_FACTURE] BETWEEN CONVERT(datetime, '".$todayBegin."', 103) AND CONVERT(datetime, '".$today."', 103)",null,true,'ERP');
			
			   if(strcmp('Non Connection',(string)$stmtventes) == 0){
				
					return "Serveur de requetes est indisponible pour le moment
								Merci de patienter
						";
				
				}else{
					
					// LES  VENTES
			
				$montantVentes = 1;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtventes, SQLSRV_FETCH_ASSOC)) {
					$montantVentes = $montantVentes + $result['MONTANT_TTC'];
				}
				
			// le montantVentes toutes ventes 
				$stmtVentesAll = Table::querySelect("SELECT * FROM [dbo].[VENTE_AGENCE] WHERE [DATE_FACTURE] BETWEEN CONVERT(datetime, '".$todayBegin."', 103) AND CONVERT(datetime, '".$today."', 103)",null,true,'ERP');
				$montantVentesAll = 1;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVentesAll, SQLSRV_FETCH_ASSOC)) {
					$montantVentesAll = $montantVentesAll + $result['MONTANT_TTC'];
				}
				
				// les objectifs ventes 
				$stmtVentesAll = Table::querySelect("SELECT * FROM [dbo].[Tb_Agence] WHERE [nomMag] IN ('AXBTQ','AKBTQ','BQMBO','BQDOU','BQBON','BQEME','SBEA','BQGDH','YABTQ','SSR','HMCOR','BQMOK','BQLON','BQMES','BQNGA','BQKRI','BQTAM','BQDJE','BQBAM','BQBER','NKOBQ','LDBES','LDMBO')",null);
				$objectifAgences = 1;
				$pers = array();
				while ($result = sqlsrv_fetch_array($stmtVentesAll, SQLSRV_FETCH_ASSOC)) {
					$objectifAgences = $objectifAgences + $result['objectif'];
				}
				
				$session->write('montantVentes',$montantVentes);
				$session->write('montantVentesAll',$montantVentesAll);
				$session->write('objectifAgences',$objectifAgences);
	
			return "connecte";
			
				}*/
				
				$session->write('montantVentes',0);
				$session->write('montantVentesAll',0);
				$session->write('objectifAgences',1);
				
			return "connecte";
			
		}else{
			return "Identifiant ou mot de passe incorrect";
		}
    }
	



    public function  signOut(){
        unset($_SESSION['user']);
        session_destroy();
        //$this->session->write('succes','Vous etes deconnecte avec succes');
        return true;
    }


}