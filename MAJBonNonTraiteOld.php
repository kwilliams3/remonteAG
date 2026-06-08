

<?php
/**
 * Created by PhpStorm.
 * User: Computer
 * Date: 20/02/2018
 * Time: 12:05
 */
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
     
require_once "PHPMailer/src/PHPmailer.php";
require_once "PHPMailer/src/SMTP.php";
require_once "PHPMailer/src/Exception.php";

require_once "Classes/PHPExcel.php";
require_once "Classes/Excel2007.php";

// Connexion serveur incidentsAG

$serverName = "192.168.0.13";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dir@SIEX!1989");

/*$serverName = "DLA-SIE1319\MSSQL2";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dirSRPC3555");*/
$conn1 = sqlsrv_connect($serverName, $connection1);

// Connexion serveur Basex3
$serverNameX3 = "192.168.0.128\SAGEX3REQ";
$connectionX3 = array("Database"=>"basex3","UID"=>"sa", "PWD"=>"Password01*");

/*$serverName = "DLA-SIE1319\MSSQL2";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dirSRPC3555");*/
$connX3 = sqlsrv_connect($serverNameX3, $connectionX3);

$sqlBonNonLivre = "SELECT *
			  FROM [dbo].[Tb_BonNonTraite] where [statut] is null 
			"; 
			
$stmtBonNonLivre = sqlsrv_query($conn1, $sqlBonNonLivre);

 while ($result01 = sqlsrv_fetch_array($stmtBonNonLivre, SQLSRV_FETCH_ASSOC)) {
		
			$bonCde = explode(" ",$result01['numBon']);
		
			$caractere = "*";
			
			if (strpos($bonCde[0], $caractere) !== false) {
				
				// $position = strpos($chaine, $caractere_cible);
				
				$position = strpos($bonCde[0], $caractere);
				
				// 2. Extraire la partie après le caractère
				// $position + 1 pour commencer après la position du * $reste_de_chaine = substr($chaine, $position + 1);
				
				$reste_de_chaine = substr($bonCde[0],$position + 1);
				
				// var_dump($reste_de_chaine);

				// 3. Compter les caractères restants
				$nombre_caracteres = strlen($reste_de_chaine);
				
				$nouveauBon = '';
				
				if($nombre_caracteres == 2){
					
					$nouveauBon = str_replace("*", "000", $bonCde[0]);
					
				}elseif($nombre_caracteres == 3){
					
					$nouveauBon = str_replace("*", "00", $bonCde[0]);
					
				}elseif($nombre_caracteres == 1){
					
					$nouveauBon = str_replace("*", "0000", $bonCde[0]);
				}
				
				$sqlBonNonLivreX3 = "SELECT * FROM [dbo].[BT_BL_non_transforme1] where [BC] = '".$nouveauBon."'"; 
			
				$stmtBonNonLivreX3 = sqlsrv_query($connX3, $sqlBonNonLivreX3);
				
				$BTS = array();
			
				$pers = array();
				
				while ($result = sqlsrv_fetch_array($stmtBonNonLivreX3, SQLSRV_FETCH_ASSOC)) {
					
					if(!empty($result['BT'])){
						
						$pers =  array(
							"BT"=>$result['BT'],
							"date_transfert"=>$result['date_transfert'],
						);
					
						$BTS[] = $pers;
						
					} else{
						
						var_dump($nouveauBon);
						echo "</br> </br> ";
						
						$today = date("Y-m-d");
						
		
						$date1 = strtotime($today);
						$date2 = strtotime(date('Y-m-d',date_timestamp_get($result01['dateEmission'])));
						
						$nbJoursTimestamp = $date1 - $date2;
						
						$nbJours = $nbJoursTimestamp/86400;
						
						//echo "Le nombre de jours :".$nbJours."2222 </br> </br> ";
						
						$string = "solder";
						
						$result = strcmp($result['Statut commande'], $string);
						
						echo "comparaison :".$result." </br> </br> ";
						
						if($nbJours > 30 && $result == 0){
							
							echo "comparaison :".$result." </br> </br> ";
							
							$today = date("Y-m-d");
					
							$sqlUpdate02 = "UPDATE [dbo].[Tb_BonNonTraite2] SET [statut] = 'Termine' WHERE [idBonNonTraite] = ".$result01['idBonNonTraite'];
						
							$stmtBonNonLivreUpdate = sqlsrv_query($conn1, $sqlUpdate02);
							
							// echo $stmtBonNonLivreUpdate." 1111 </br> </br> ";
							// echo $result01['idBonNonLivre2']."2222 </br> </br> ";
							// echo $BTS[$nombreElt-1]['BT']."33333 </br> </br> "; 
							
						}
					} 
				}
				
				if(!empty($BTS)){
					
					var_dump($nouveauBon);
					echo "</br> </br> ";
					
					// var_dump($BTS);
					
					$nombreElt = count($BTS);
					
					/* var_dump($nombreElt);
					var_dump($BTS[$nombreElt-1]);
					echo "</br> </br> "; */
					
					$today = date("Y-m-d");
					$dateLivraison = date('d-m-Y',date_timestamp_get($BTS[$nombreElt-1]['date_transfert']));
					$bt = $BTS[$nombreElt-1]['BT'];
					
					// SET [statut] = 'Termine' WHERE [idBonNonTraite] = ".$result01['idBonNonTraite'];
					
					$sqlUpdate01 = "UPDATE [dbo].[Tb_BonNonTraite2] SET [statut] = 'Termine', [observationDir] = '".$bt."' WHERE [idBonNonTraite] = ".$result01['idBonNonTraite'];
					
					/* var_dump($sqlUpdate01);
					die(); */
					
					$stmtBonNonLivreUpdate = sqlsrv_query($conn1, $sqlUpdate01);
					
					// echo $stmtBonNonLivreUpdate." 1111 </br> </br> ";
					// echo $result01['idBonNonLivre2']."2222 </br> </br> ";
					// echo $BTS[$nombreElt-1]['BT']."33333 </br> </br> ";
				}
				
				
			} else {
				
				var_dump($result01['numBon']);
				echo "</br> </br> ";
				
				$bonCde = explode(" ",$result01['numBon']);
				
				$sqlBonNonLivreX3 = "SELECT * FROM [dbo].[BT_BL_non_transforme1] where [BC] = '".$bonCde[0]."'"; 
			
				$stmtBonNonLivreX3 = sqlsrv_query($connX3, $sqlBonNonLivreX3);
				
				$BTS = array();
			
				$pers = array();
				
				while ($result = sqlsrv_fetch_array($stmtBonNonLivreX3, SQLSRV_FETCH_ASSOC)) {
					
					if(!empty($result['BT'])){
						
						$pers =  array(
							"BT"=>$result['BT'],
							"date_transfert"=>$result['date_transfert'],
						);
					
						$BTS[] = $pers;		
						
					}ELSE{
						
						$today = date("Y-m-d");
		
						$date1 = strtotime($today);
						$date2 = strtotime(date('Y-m-d',date_timestamp_get($result01['dateEmission'])));
						
						$nbJoursTimestamp = $date1 - $date2;
						
						$nbJours = $nbJoursTimestamp/86400;
						
						// echo "Le nombre de jours :".$nbJours."2222 </br> </br> ";
						
						// soldée $result['date_transfert'] 
						
						$string = "solder";
						
						$result = strcmp($result['Statut commande'], $string);
						
						if($nbJours > 30 && $result == 0){
						
							echo "comparaison :".$result." </br> </br> ";
						
							$today = date("Y-m-d");
						
							$sqlUpdate02 = "UPDATE [dbo].[Tb_BonNonTraite2] SET [statut] = 'Annule' WHERE [idBonNonTraite] = ".$result01['idBonNonTraite'];
						
							$stmtBonNonLivreUpdate = sqlsrv_query($conn1, $sqlUpdate02);
							
							// echo $stmtBonNonLivreUpdate." 1111 </br> </br> ";
							// echo $result01['idBonNonLivre2']."2222 </br> </br> ";
							//echo $BTS[$nombreElt-1]['BT']."33333 </br> </br> ";
							
						}
						
					} 
					
				}
				
				if(!empty($BTS)){
					
					var_dump($result01['numBon']);
				    echo "</br> </br> ";
					
					$nombreElt = count($BTS);
					
					/*var_dump($nombreElt);
					var_dump($BTS[$nombreElt-1]);
					echo "</br> </br> ";*/
					
					$today = date("Y-m-d");
					$dateLivraison = date('d-m-Y',date_timestamp_get($BTS[$nombreElt-1]['date_transfert']));
					$bt = $BTS[$nombreElt-1]['BT'];
					
					$sqlUpdate02 = "UPDATE [dbo].[Tb_BonNonTraite2] SET [statut] = 'Termine' ,[observationDir] = '".$bt."' WHERE [idBonNonTraite] = ".$result01['idBonNonTraite'];
					
						//var_dump($sqlUpdate02);
						// die();
					
					$stmtBonNonLivreUpdate = sqlsrv_query($conn1, $sqlUpdate02);
					
					// echo $stmtBonNonLivreUpdate." 1111 </br> </br> ";
					// echo $result['idBonNonLivre2']."2222 </br> </br> ";
					// echo $BTS[$nombreElt-1]['BT']."33333 </br> </br> ";
					
				}
				
				
			}
			
		}  
		

