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
/* $workbook = new PHPExcel;

$sheet = $workbook->getActiveSheet();

$sheet->setCellValue('A1','Date Entree');
$sheet->setCellValue('B1','Date Emission');
$sheet->setCellValue('C1','Numero Bon');
$sheet->setCellValue('D1','Agence Receptrice');
$sheet->setCellValue('E1','Magasin');
$sheet->setCellValue('F1','Statut');
$sheet->setCellValue('G1','Observations');   */

$sqlIncidentsConso = "SELECT *
			  FROM [dbo].[Tb_NewPrdt] 
			"; 
			
$stmtIncidentsConso = sqlsrv_query($conn1, $sqlIncidentsConso);


	// Recuperation des bons non traites par la logistique dans les systeme de plus de 48h
		
		$nbresIncidentsConso = '';
		
		$nbresIncConso = 0 ;
		
		$compteur = 2;

	while ($result = sqlsrv_fetch_array($stmtIncidentsConso, SQLSRV_FETCH_ASSOC)) {
		
		$today = date("Y-m-d");
		
		$date1 = strtotime($today);
		$date2 = strtotime(date('Y-m-d',date_timestamp_get($result['dateEntree'])));
		
		$nbJoursTimestamp = $date1 - $date2;
		
		$nbJours = $nbJoursTimestamp/86400;
		
		// En Cours  
		
		 if(empty($result['observationAchat']) && (strcmp($result['statut'], 'En cours       ') == 0 || $result['statut'] == NULL ) && $nbJours >= 3){
			
			$compteur = $compteur + 1;
			
			$nbresIncConso = $nbresIncConso + 1;
			
		}
		
	}

// Appel a l'extension pour l'envoie des mails

$mail = new PHPMailer();

    //Enable SMTP debugging. 
$mail->SMTPDebug = 3;                               
//Set PHPMailer to use SMTP.
$mail->isSMTP();            
//Set SMTP host name                          
$mail->Host = "192.168.0.247";
//Set this to true if SMTP host requires authentication to send email
$mail->SMTPAuth = true;                          
//Provide username and password     
$mail->Username = "fabrice.gousse@info.groupesorepco.com";                 
$mail->Password = "dirSRPC2854";                           
//If SMTP requires TLS encryption then set it
//$mail->SMTPSecure = "tls";                           
//Set TCP port to connect to 
$mail->Port = 587;                                   

$mail->From = "arlette.njinkeu@info.groupesorepco.com";
$mail->FromName = "Arlette Aimee";

$mail->smtpConnect(
    array(
        "ssl" => array(
            "verify_peer" => false,
            "verify_peer_name" => false,
            "allow_self_signed" => true
        )
    )
);

/*   $mail->Body = "<a>Bonjour M </a>  <br />  <br /> 
			   <a> &Agrave; ce jour, plusieurs bons non livr&eacute;s demeurent en attente de traitement. Nous avons notamment constat&eacute; que ".$nbresBon." bons sont actuellement en instance de livraison dans les magasins, comme indiqu&eacute; dans l'application Remontes Agence (Remontes AG)</a> <br /><br />
			   <a> Pour consulter ces informations, vous pouvez acc&eacute;der &agrave; l&prime;application Remontes AG en suivant le lien ci-dessous : </a> <br /><br /> 
			   <a href='http://41.202.216.189:8089/incidentsag2'> http://41.202.216.189:8089/incidentsag2 </a> <br /><br />
			   <a>Nous restons à votre disposition pour toute information complémentaire </a>";
$mail->AltBody = "Bons non livr&eacute;s depuis 48h";   chef_logistic@appro.groupesorepco.com

logist@ccial.groupesorepco.com

deploiement_erp@groupesorepco.com 

À ce jour, plusieurs nouvelles propositions de produits soumises par les agences sont en attente de traitement. Nous avons notamment constaté la présence de 12 nouvelles propositions, comme indiqué dans l’application Remontées Agence (Remontes AG).

*/

$mail->addAddress("arlette.njinkeu@info.groupesorepco.com", "Arlette Aimee");
/*$mail->addAddress("coordo@groupesorepco.com", "WOUABE BERTRAND");
$mail->addAddress("assist.exploitation@groupesorepco.com", "CYRILLE MEFO MOPOUONG");
/* $mail->addAddress("chef_logistic@appro.groupesorepco.com", "DEFFEU BERTRAND");
$mail->addAddress("logist@ccial.groupesorepco.com", "LOGISTIQUE"); */
// $mail->addAddress("deploiement_erp@groupesorepco.com", "Jean Pierre DEFFO");
// $mail->addAddress("chef@info.groupesorepco.com", "Ndula Divine");
// $mail->addAddress("patrickdjemmo@groupesorepco.com", "TOWO PATRICK"); EnvoieMailIncidentsConsommables


$mail->isHTML(true);

$mail->Subject = "Incidents lies aux consommables de plus de 48h";
// $mail->addAttachment('./BonNonLivre.xlsx');
$mail->Body = "<a>Bonjour M </a>  <br />  <br /> 
			   <a> &Agrave; ce jour, plusieurs nouvelles propositions de produits soumises par les agences sont en attente de traitement. Nous avons notamment constat&eacute; la pr&eacute;sence de ".$nbresIncConso." nouvelles propositions, comme indiqu&eacute; dans l'application <strong> Remontes Agence (Remontes AG) </strong></a> <br /><br />
			   <a> Pour consulter ces informations, vous pouvez acc&eacute;der &agrave; <strong> l&prime;application Remontes AG </strong> en suivant le lien ci-dessous : </a> <br /><br /> 
			   <a> http://192.168.0.13:8088/incidentsag2 </a> <br /><br /> 
			   <a> Nous restons &agrave; votre disposition pour toute information compl&eacute;mentaire </a>";
$mail->AltBody = "Incidents lies aux consommables de plus de 48h"; 

 if($nbresIncConso !== 0){
	
		if(!$mail->send()) 
		{
			echo "Mailer Error: " . $mail->ErrorInfo;
		} 
		else 
		{
			echo "Message has been sent successfully";
		} 	
	
 }

