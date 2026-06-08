<?php
/**
 * Created by PhpStorm.
 * User: Computer
 * Date: 20/02/2018
 * Time: 12:05
 */
require_once "Classes/PHPExcel.php";

//$serverName = "192.168.2.52\MSSQL2";
$serverName = "192.168.0.13";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dir@SIEX!1989");

/*$serverName = "DLA-SIE1319\MSSQL2";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dirSRPC3555");*/
$conn1 = sqlsrv_connect($serverName, $connection1);

$fichierExcel = "clients2080.xls";
/*var_dump($conn1);
die();*/

$excelReader = PHPExcel_IOFactory::createReaderForFile($fichierExcel);
$excelObj = $excelReader->load($fichierExcel);
$worksheet = $excelObj->getActiveSheet();
$lastRow = $worksheet->getHighestRow();

// pour les familles et sous familles
 for ($row = 1; $row < 5647; $row++){

    /* $sql = "INSERT INTO [dbo].[Tb_Prospection] ([probleme],[actions],[service],[numDS],[dateEntree],[idUser],[delai],[observation],[statut]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', '".$worksheet->getCell('H'.$row)->getValue()."', '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."')"; */
	
	/*$sql = "INSERT INTO [dbo].[Tb_ObjectifClts] ([agence],[client],[categorie],[objectif],[contact]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".(string)$worksheet->getCell('B'.$row)->getValue()."','".(string)$worksheet->getCell('C'.$row)->getValue()."',".$worksheet->getCell('D'.$row)->getValue().",'".$worksheet->getCell('F'.$row)->getValue()."')";*/
	
	/*$sql = "INSERT INTO [dbo].[Tb_Concurrent] ([designation]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."') ";*/
	
	$sql = "INSERT INTO [dbo].[Tb_Clients2080] ([client],[numeroClient],[contact],[montant],[site],[pourcentage]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".(string)$worksheet->getCell('B'.$row)->getValue()."',".(int)$worksheet->getCell('C'.$row)->getValue().",".(int)$worksheet->getCell('D'.$row)->getValue().",'".(string)$worksheet->getCell('E'.$row)->getValue()."',".(float)$worksheet->getCell('F'.$row)->getValue().")";
	
    $stmt = sqlsrv_query($conn1, $sql);
	
     echo $stmt.' '.$row. ' <br />';
     echo $stmt.' '.$worksheet->getCell('A'.$row)->getValue(). ' <br />';
	 
}
