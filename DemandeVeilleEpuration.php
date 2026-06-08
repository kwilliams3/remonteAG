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

$serverName = "192.168.0.13";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dir@SIEX!1989");

/*$serverName = "DLA-SIE1319\MSSQL2";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dirSRPC3555");*/
$conn1 = sqlsrv_connect($serverName, $connection1);

// pour generer le fichier excel
$workbook = new PHPExcel;

$sqlDemandeVeille = "SELECT *
			  FROM [dbo].[Tb_ProposVeilles] WHERE [statut] = 'En cours  '
			"; 
			
$stmtDemandeVeille = sqlsrv_query($conn1, $sqlDemandeVeille);

	while ($result = sqlsrv_fetch_array($stmtDemandeVeille, SQLSRV_FETCH_ASSOC)) {
		
		$today0 = date("Y-m-d");
		
		$date01 = strtotime($today0);
		$date02 = strtotime(date('Y-m-d',date_timestamp_get($result['dateEntree'])));
		
		$nbJoursTimestamp01 = $date01 - $date02;
		
		$nbJours01 = $nbJoursTimestamp01/86400;
	
	if($nbJours01 > 14){ 
		
		$sqlUpdate02 = "UPDATE [dbo].[Tb_ProposVeilles] SET [statut] = 'Termine' WHERE [idProposVeilles] = ".$result['idProposVeilles'];
						
		$stmtBonNonLivreUpdate = sqlsrv_query($conn1, $sqlUpdate02); 
		
		 echo $result['idProposVeilles']." 00001111 </br> </br> ";
	}

}

