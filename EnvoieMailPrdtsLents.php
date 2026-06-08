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

$sqlPrdtsLents = "SELECT *
			  FROM [dbo].[Tb_PrdtsRotationLente] 
			"; 
			
$stmtPrdtsLents = sqlsrv_query($conn1, $sqlPrdtsLents);


	// Recuperation des bons non traites par la logistique dans les systeme de plus de 48h
		
		$nbresPrdtsLents = '';
		
		$nbresPrdt = 0 ;
		
		$compteur = 2;

	while ($result = sqlsrv_fetch_array($stmtPrdtsLents, SQLSRV_FETCH_ASSOC)) {
		
		// recuperer l'agence Receptrice
		
		/* $sqlAgence = "SELECT *
			  FROM [dbo].[Tb_Agence] where [idAgence] =".$result['agenceDestinatrice']; 
			
		$stmtAgence = sqlsrv_query($conn1, $sqlAgence);
		
		$agence = array();
		
		while ($result1 = sqlsrv_fetch_array($stmtAgence, SQLSRV_FETCH_ASSOC)) {
			
			$agence = array(
					"id" => $result1['idAgence'],
					"designation" => $result1['designation'],
					"objectif" => $result1['objectif'],
					"nomMag" => $result1['nomMag'],
				);
		}  */
		
		// recuperer l'agence qui a saisie
		
		$sqlUser = "SELECT *
			  FROM [dbo].[Tb_User] where [idUser] =".$result['idUser']; 
			
		$stmtUser = sqlsrv_query($conn1, $sqlUser);
		
		$user = array();
		
		while ($result2 = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC)) {
			
			$user = array("idUser"=>$result2['idUser'],
						"login"=>$result2['login'],
						"privilege"=>$result2['privilege'],
						"password"=>$result2['password'],
						"agence"=>$result2['agence'],
						"famille"=>$result2['famille'],
						);	
		}
		
		$today = date("Y-m-d");
		
		$date1 = strtotime($today);
		$date2 = strtotime(date('Y-m-d',date_timestamp_get($result['dateEntree'])));
		
		$nbJoursTimestamp = $date1 - $date2;
		
		$nbJours = $nbJoursTimestamp/86400;
		
		// var_dump($nbJours); 
		// var_dump('Test');
		
		 if(empty($result['actionsMenes']) && $nbJours >= 7){
			
			//$nbresPrdtsLents = $nbresPrdtsLents.','.$result['numeroBon'];
			
			$compteur = $compteur + 1;
			
			$nbresPrdt = $nbresPrdt + 1;
			
		}
		
	}
	
// var_dump($nbresBonsNonLivres);
// die();

/* $writer = new PHPExcel_Writer_Excel2007($workbook);

$records = './BonNonLivres.xlsx';

$writer->save($records);  */

// Appel a l'extension pour l'envoie des mails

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
$mail->FromName = "Remontes Agences";

$mail->smtpConnect(
    array(
        "ssl" => array(
            "verify_peer" => false,
            "verify_peer_name" => false,
            "allow_self_signed" => true
        )
    )
);

$mail->addAddress("arlette.njinkeu@info.groupesorepco.com", "Arlette Aimee");
$mail->addAddress("chef@info.groupesorepco.com", "Ndula Divine");
$mail->addAddress("awouche@groupesorepco.com", "Armand WOUCHE");

$mail->isHTML(true);

$mail->Subject = "Produits a rotation lente";
// $mail->addAttachment('./BonNonLivre.xlsx');
$mail->Body = "<a>Bonjour M </a>  <br />  <br /> 
			   <a> &Agrave; ce jour, plusieurs produits a rotation lentes en attente de traitement. Nous avons notamment constat&eacute; que ".$nbresPrdt." produits a rotation lentes sont actuellement en instance de traitement, comme indiqu&eacute; dans l'application <strong> Remontes Agence (Remontes AG) </strong> </a> <br /><br />
			   <a> Pour consulter ces informations, vous pouvez acc&eacute;der &agrave; <strong> l&prime;application Remontes AG </strong> en suivant le lien ci-dessous : </a> <br /><br /> 
			   <a> http://192.168.0.13:8088/incidentsag2 </a> <br /><br /> 
			   <a>Nous restons &agrave; votre disposition pour toute information compl&eacute;mentaire </a>";
$mail->AltBody = "Produits a rotation lente"; 

if(!$mail->send()) 
{
    echo "Mailer Error: " . $mail->ErrorInfo;
} 
else 
{
    echo "Message has been sent successfully";
} 
