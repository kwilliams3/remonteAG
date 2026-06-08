<?php
/**
 * Created by PhpStorm.
 * User: Poizon
 * Date: 20/11/2015
 * Time: 13:22
 */

 // var_dump('Test de fonctionnement 0');
 // echo ' <br />';
 
 // connexion a la base de donnees IncidentsAG 
$serverName = "192.168.0.13";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dir@SIEX!1989");

$conn1 = sqlsrv_connect($serverName, $connection1);

// Connexion a la base de donnees 128
// $serverName2 = "192.168.0.128\SAGEX3REQ";
// $connection2 = array("Database"=>"basex3","UID"=>"sa", "PWD"=>"Password01*");

// $conn2 = sqlsrv_connect($serverName2, $connection2);

// Enregistrement des commandes non livres ou livre partiellement

// $sqlX3 = "SELECT [commande]
				  // ,[date_commande]
				  // ,[livraison]
				  // ,[site_expedition]
				  // ,[date_livraison]
				  // ,[facture]
				  // ,[SITE_VENTE]
				  // ,[CREDAT_0]
			  // FROM [dbo].[BC_NON_TRANSFORMER_BL]
			// "; 
	// $stmtX3 = sqlsrv_query($conn2, $sqlX3);
	
// while ($resultX3 = sqlsrv_fetch_array($stmtX3, SQLSRV_FETCH_ASSOC)) {
	
	// Verification du bon de commande existe deja dans la base 
	
	// $sqlExiste = "SELECT * FROM [dbo].[Tb_BonNonLivre] where [numeroBon] = '".$resultX3['commande']."' "; 
			  
	  // $stmtExiste = sqlsrv_query($conn1, $sqlExiste);
		
		// var_dump($sqlExiste);
		// echo ' <br />';
		// var_dump($stmtExiste);
		// echo ' <br />';
		
		// $today = date("Y-m-d h:m:s");
		
		// if(!$stmtExiste){
			
			// var_dump('Test de fonctionnement ');
			
			// $sqlInsertBC = "INSERT INTO [dbo].[Tb_BonNonLivre]
						   // ([dateEntree],[dateEmission],[numeroBon],[agenceDestinatrice],[idUser],[statut],[Compteur],[siteVente])
					 // VALUES
                           // ('".$today."','".date('Y-m-d',date_timestamp_get($resultX3['date_commande']))."','".$resultX3['commande']."',2,1,'En cours',0,'".$resultX3['SITE_VENTE']."')";
		
			// $stmtInsertBC = sqlsrv_query($conn1, $sqlInsertBC);
			
			// var_dump($stmtInsertBC);
			// echo ' Test';
			// echo ' <br />';
			 
		// }
		
   // }
   
// die();

// code pour l'alert en rouge d'un bon ce commande qui a fait plus de 48h sans BL 

$sqlBonNonLivrer = "SELECT [idBonNonLivre]
				  ,[dateEntree]
				  ,[dateEmission]
				  ,[numeroBon]
				  ,[agenceDestinatrice]
				  ,[idUser]
				  ,[dateLivraison]
				  ,[dateSaisie]
				  ,[chaffeur]
				  ,[observationLivraison]
				  ,[statut]
				  ,[observation]
				  ,[Compteur]
			  FROM [dbo].[Tb_BonNonLivre]
			"; 
			
$stmtBonNonLivrer = sqlsrv_query($conn1, $sqlBonNonLivrer);

// var_dump('Test de fonctionnement 1');
// echo ' <br />';

var_dump($stmtBonNonLivrer);

	while ($result = sqlsrv_fetch_array($stmtBonNonLivrer, SQLSRV_FETCH_ASSOC)) {
		
		if($result['Compteur'] == 0){
			
			// var_dump('Test de fonctionnement 2');
			// echo ' <br />';
			
			$today = date("Y-m-d");
			
			$date1 = strtotime($today);
			$date2 = strtotime(date('Y-m-d',date_timestamp_get($result['dateEmission'])));
			
			$nbJoursTimestamp = $date1 - $date2;
			
			$nbJours = $nbJoursTimestamp/86400;
			
			// var_dump('Test de fonctionnement 3');
			// echo ' <br />';
			
			if($nbJours > 3){
				
				// var_dump('Test de fonctionnement 4');
				// echo ' <br />';
				// var_dump($result['idBonNonLivre']);
				// echo ' <br />';
				// var_dump($nbJours);
				// echo ' <br />';
				
				
				$sql = "UPDATE [dbo].[Tb_BonNonLivre] SET [Compteur] = 1 WHERE [idBonNonLivre] =".$result['idBonNonLivre'];
				
				$stmtLocal = sqlsrv_query($conn1, $sql);
				
				//$addCompteur = BonNonLivre::miseJour(1,$result['idBonNonLivre']);
				
				// echo ' <br />';
				
			}
			
		}
		
	}
	
	$sqlRarePrdt = "SELECT [idRarePrdt]
				  ,[dateEntree]
				  ,[designation]
				  ,[famille]
				  ,[nomEmetteur]
				  ,[idUser]
				  ,[observation]
				  ,[statut]
				  ,[observationAchat]
				  ,[dateTermine]
				  ,[codeArticle]
				  ,[observationCcial]
				  ,[dateFinCondtmnt]
				  ,[compteur]
			  FROM [dbo].[Tb_RarePrdt]
			"; 
			
    $stmtRarePrdt = sqlsrv_query($conn1, $sqlRarePrdt);
	
	while ($resultRarePrdt = sqlsrv_fetch_array($stmtRarePrdt, SQLSRV_FETCH_ASSOC)) {
		
		if($resultRarePrdt['compteur'] == 0){
			
			if($resultRarePrdt['dateFinCondtmnt'] !== NULL){
			
				$today = date("Y-m-d");
				
				$date2 = strtotime(date('Y-m-d',date_timestamp_get($resultRarePrdt['dateFinCondtmnt'])));
				
				if(($date2 < $today) == FALSE){
					
					var_dump('Test de fonctionnement rarePrdt');
					
					echo ' <br />';
					
					$sqlRarePrdtUpdate = "UPDATE [dbo].[Tb_RarePrdt] SET [compteur] = 1 WHERE [idRarePrdt] =".$resultRarePrdt['idRarePrdt'];
					
					$stmtLocal = sqlsrv_query($conn1, $sqlRarePrdtUpdate);
					
				}
			}
		
		}	
		
	}
	
 ?>
