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

$sheet = $workbook->getActiveSheet();

$sheet->setCellValue('A1','Date Entree');
$sheet->setCellValue('B1','Date Emission');
$sheet->setCellValue('C1','Numero Bon');
$sheet->setCellValue('D1','Agence Receptrice');
$sheet->setCellValue('E1','Magasin');
$sheet->setCellValue('F1','Statut');
$sheet->setCellValue('G1','Observations');

$sqlBonNonLivre = "SELECT *
			  FROM [dbo].[Tb_BonNonLivre]
			"; 
			
$stmtBonNonLivre = sqlsrv_query($conn1, $sqlBonNonLivre);

	// var_dump('Test de fonctionnement 1');
	// echo ' <br />';

	// var_dump($stmtStockZero);
    // die();
	
		$compteur = 2;

	while ($result = sqlsrv_fetch_array($stmtBonNonLivre, SQLSRV_FETCH_ASSOC)) {
		
		// recuperer l'agence Receptrice
		
		$sqlAgence = "SELECT *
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
		}
		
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
		// var_dump($compteur);
		
		 if(empty($result['dateLivraison']) && $nbJours > 3){
			
			$sheet->setCellValue('A'.$compteur,date('Y-m-d',date_timestamp_get($result['dateEntree'])));
			$sheet->setCellValue('B'.$compteur,date('Y-m-d',date_timestamp_get($result['dateEmission'])));
			$sheet->setCellValue('C'.$compteur,$result['numeroBon']);
			$sheet->setCellValue('D'.$compteur,$agence['designation']);
			$sheet->setCellValue('E'.$compteur,$user['login']);
			$sheet->setCellValue('F'.$compteur,$result['statut']);
			$sheet->setCellValue('G'.$compteur,$result['observation']); 
			
			$compteur = $compteur + 1;
		}
		
	}

$writer = new PHPExcel_Writer_Excel2007($workbook);

$records = './fichier.xlsx';

$writer->save($records);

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

$mail->addAddress("arlette.njinkeu@info.groupesorepco.com", "Arlette Aimee");
$mail->addAddress("chef@info.groupesorepco.com", "Ndula Divine");
$mail->addAddress("patrickdjemmo@groupesorepco.com", "TOWO PATRICK");

$mail->isHTML(true);

$mail->Subject = "Test Message";
$mail->addAttachment('./fichier.xlsx');
$mail->Body = "<i>Mail body in HTML</i>";
$mail->AltBody = "This is the plain text version of the email content"; 

if(!$mail->send()) 
{
    echo "Mailer Error: " . $mail->ErrorInfo;
} 
else 
{
    echo "Message has been sent successfully";
}


