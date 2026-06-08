<?php
/**
 * Created by PhpStorm.
 * User: Poizon
 * Date: 20/11/2015
 * Time: 13:22
 */
 var_dump('Test de fonctionnement 0');
 
// $serverName = "192.168.0.13";
// $connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dir@SIEX!1989");

// $conn1 = sqlsrv_connect($serverName, $connection1);

// $sqlBonNonLivrer = "[idBonNonLivre]
				  // ,[dateEntree]
				  // ,[dateEmission]
				  // ,[numeroBon]
				  // ,[agenceDestinatrice]
				  // ,[idUser]
				  // ,[dateLivraison]
				  // ,[dateSaisie]
				  // ,[chaffeur]
				  // ,[observationLivraison]
				  // ,[statut]
				  // ,[observation]
				  // ,[Compteur]
			  // FROM [dbo].[Tb_BonNonLivre]
			// "; 
			
// $stmtBonNonLivrer = sqlsrv_query($conn1, $sqlBonNonLivrer);

// var_dump('Test de fonctionnement 1');

	// while ($result = sqlsrv_fetch_array($stmtBonNonLivrer, SQLSRV_FETCH_ASSOC)) {
		
		// if($result['Compteur'] == 0){
			
			// var_dump('Test de fonctionnement 2');
			
			// $today = date("Y-m-d");
			
			// $date1 = strtotime($today);
			// $date2 = strtotime($result['dateEmission']);
			
			// $nbJoursTimestamp = $date1 - $date2;
			
			// $nbJours = $nbJoursTimestamp/86400;
			
			// var_dump('Test de fonctionnement 3');
			
			// if($nbJours > 2){
				// var_dump('Test de fonctionnement 4');
				// $addCompteur = BonNonLivre::miseJour(1,$result['idBonNonLivre']);
				
			// }
			
		// }
		
	// }

?>
