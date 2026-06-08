<?php
/**
 * Created by PhpStorm.
 * User: Computer
 * Date: 20/02/2018
 * Time: 12:05
 */
require_once "Classes/PHPExcel.php";

$serverName = "192.168.0.13";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dir@SIEX!1989");

/*$serverName = "DLA-SIE1319\MSSQL2";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dirSRPC3555");*/
$conn1 = sqlsrv_connect($serverName, $connection1);

$fichierExcel = "Veilles2.xls";
/*var_dump($conn1);
die();*/

$excelReader = PHPExcel_IOFactory::createReaderForFile($fichierExcel);
$excelObj = $excelReader->load($fichierExcel);
$worksheet = $excelObj->getActiveSheet();
$lastRow = $worksheet->getHighestRow();

// pour les familles et sous familles
 for ($row = 2; $row < 60; $row++){
	 
	 if(empty($worksheet->getCell('H'.$row)->getValue()) && empty($worksheet->getCell('L'.$row)->getValue()) && empty($worksheet->getCell('M'.$row)->getValue())){
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', NULL, '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', NULL, NULL)";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}elseif(!empty($worksheet->getCell('H'.$row)->getValue()) && empty($worksheet->getCell('L'.$row)->getValue()) && empty($worksheet->getCell('M'.$row)->getValue())){
		
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', '".$worksheet->getCell('H'.$row)->getValue()."', '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', NULL, NULL)";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}elseif(!empty($worksheet->getCell('H'.$row)->getValue()) && !empty($worksheet->getCell('L'.$row)->getValue()) && empty($worksheet->getCell('M'.$row)->getValue())){
		
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', '".$worksheet->getCell('H'.$row)->getValue()."', '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', '".$worksheet->getCell('L'.$row)->getValue()."', NULL)";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}elseif(!empty($worksheet->getCell('H'.$row)->getValue()) && !empty($worksheet->getCell('L'.$row)->getValue()) && !empty($worksheet->getCell('M'.$row)->getValue())){
		
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', '".$worksheet->getCell('H'.$row)->getValue()."', '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', '".$worksheet->getCell('L'.$row)->getValue()."', '".$worksheet->getCell('M'.$row)->getValue()."')";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}elseif(empty($worksheet->getCell('H'.$row)->getValue()) && !empty($worksheet->getCell('L'.$row)->getValue()) && empty($worksheet->getCell('M'.$row)->getValue())){
		
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."',NULL, '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', '".$worksheet->getCell('L'.$row)->getValue()."', NULL)";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}elseif(empty($worksheet->getCell('H'.$row)->getValue()) && !empty($worksheet->getCell('L'.$row)->getValue()) && !empty($worksheet->getCell('M'.$row)->getValue())){
		
	
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', NULL, '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', '".$worksheet->getCell('L'.$row)->getValue()."', '".$worksheet->getCell('M'.$row)->getValue()."')";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}elseif(empty($worksheet->getCell('H'.$row)->getValue()) && empty($worksheet->getCell('L'.$row)->getValue()) && !empty($worksheet->getCell('M'.$row)->getValue())){
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', NULL, '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', NULL, '".$worksheet->getCell('M'.$row)->getValue()."')";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}else{
		
		$sql = "INSERT INTO [dbo].[Tb_Veille] ([codeArticle],[designation],[prixSRPC],[categorie],[dateEntree],[idUser],[observation],[nomConcurrent],[prixConcurrent],[famille],[statut],[observationAg]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', '".$worksheet->getCell('H'.$row)->getValue()."', '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."', '".$worksheet->getCell('K'.$row)->getValue()."', '".$worksheet->getCell('L'.$row)->getValue()."', '".$worksheet->getCell('M'.$row)->getValue()."')";
		$stmt = sqlsrv_query($conn1, $sql);
		var_dump($stmt);
		echo $worksheet->getCell('A' . $row)->getValue().' '.$row. ' <br />';
		
	}

}
