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

// code pour l'alert en rouge de ligne en rouge apres 3 mois de mise en stock 

/*  SELECT [idStockZero]
      ,[dateEntree]
      ,[codeArticle]
      ,[designation]
      ,[famille]
      ,[observations]
      ,[idUser]
      ,[idPrdtRotationLent]
      ,[statut]
      ,[validation]
  FROM [dbo].[Tb_StockZero]  */
  
  

$sqlStockZero = "SELECT [idStockZero]
					  ,[dateEntree]
					  ,[codeArticle]
					  ,[designation]
					  ,[famille]
					  ,[observations]
					  ,[idUser]
					  ,[idPrdtRotationLent]
					  ,[statut]
					  ,[validation]
			  FROM [dbo].[Tb_StockZero]
			"; 
			
$stmtStockZero = sqlsrv_query($conn1, $sqlStockZero);

	// var_dump('Test de fonctionnement 1');
	// echo ' <br />';

	// var_dump($stmtStockZero);
    // die();

	while ($result = sqlsrv_fetch_array($stmtStockZero, SQLSRV_FETCH_ASSOC)) {
		
		if(strcmp($result['validation'],'Non') == 0){
			
			// var_dump('Test de fonctionnement 2');
			// echo ' <br />';
			
			$today = date("Y-m-d");
			
			$date1 = strtotime($today);
			$date2 = strtotime(date('Y-m-d',date_timestamp_get($result['dateEntree'])));
			
			$nbJoursTimestamp = $date1 - $date2;
			
			$nbJours = $nbJoursTimestamp/86400;
			
			// var_dump('Test de fonctionnement 3');
			// echo ' <br />';
			
			if($nbJours >= 90){
				
				$sql = "UPDATE [dbo].[Tb_StockZero] SET [validation] = 'Oui' WHERE [idStockZero] =".$result['idStockZero'];
				
				$stmtLocal = sqlsrv_query($conn1, $sql);
				
				//$addCompteur = BonNonLivre::miseJour(1,$result['idBonNonLivre']);
				
				// echo ' <br />';
				
			}
			
		}
		
	}
	
	
 ?>
