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

// lien de connxion au serveur 128
$serverName2 = "192.168.0.128\SAGEX3REQ";
$connection2 = array("Database"=>"basex3","UID"=>"sa", "PWD"=>"Password01*");

/*$serverName = "DLA-SIE1319\MSSQL2";
$connection1 = array("Database"=>"IncidentsAG","UID"=>"sa", "PWD"=>"dirSRPC3555");*/
$conn1 = sqlsrv_connect($serverName, $connection1);

$conn2 = sqlsrv_connect($serverName2, $connection2);

var_dump($conn2);

$fichierExcel = "Articles02.xlsx";
/*var_dump($conn1);
die();*/

$excelReader = PHPExcel_IOFactory::createReaderForFile($fichierExcel);
$excelObj = $excelReader->load($fichierExcel);
$worksheet = $excelObj->getActiveSheet();
$lastRow = $worksheet->getHighestRow();

// copie des articles

	$sqlx3 = "SELECT [CODE]
				  ,[CODE_SAGE]
				  ,[DESIGNATION]
				  ,[FAMILLE]
				  ,[DATE_CREA]
				  ,[UNITE_STOCKAGE]
				  ,[PRIX_GROS]
				  ,[PRIX_DEMIGROS]
			  FROM [dbo].[ARTICLE_PRIX]
			"; 
	$stmtX3 = sqlsrv_query($conn2, $sqlx3);
	
while ($result = sqlsrv_fetch_array($stmtX3, SQLSRV_FETCH_ASSOC)) {
	
	// if($result['PRIX_GROS'] == NULL && $result['PRIX_DEMIGROS'] == NULL){
		
	//	$sql = "INSERT INTO [dbo].[Tb_Articles] ([CODE], [CODE_SAGE] ,[DESIGNATION] ,[FAMILLE] ,[DATE_CREA] ,[PRIXGROS] ,[PRIXDEMIGROS]) VALUES('".$result['CODE']."','".$result['CODE_SAGE']."','".$result['DESIGNATION']."','".$result['FAMILLE']."','2022-01-12',0,0)";
		
	//}else{
		
		$sql = "INSERT INTO [dbo].[Tb_Articles] ([CODE], [CODE_SAGE] ,[DESIGNATION] ,[FAMILLE] ,[DATE_CREA] ,[PRIXGROS] ,[PRIXDEMIGROS]) VALUES('".$result['CODE']."','".$result['CODE_SAGE']."','".htmlentities($result['DESIGNATION'],ENT_SUBSTITUTE | ENT_IGNORE,'UTF-8')."','".htmlentities($result['FAMILLE'],ENT_SUBSTITUTE | ENT_IGNORE,'UTF-8')."','2022-01-12',".(int)$result['PRIX_GROS'].",".(int)$result['PRIX_DEMIGROS'].")";
	//}
	
	$stmtLocal = sqlsrv_query($conn1, $sql);
	
	echo $stmtLocal.' '.$result['PRIX_GROS']. ' <br />';
}

// pour les familles et sous familles
 //for ($row = 2; $row < 142; $row++){
		$Test = 0;
    /* $sql = "INSERT INTO [dbo].[Tb_Prospection] ([probleme],[actions],[service],[numDS],[dateEntree],[idUser],[delai],[observation],[statut]) VALUES('".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."','".$worksheet->getCell('D'.$row)->getValue()."', '".$worksheet->getCell('E'.$row)->getValue()."', '".$worksheet->getCell('F'.$row)->getValue()."', '".$worksheet->getCell('G'.$row)->getValue()."', '".$worksheet->getCell('H'.$row)->getValue()."', '".$worksheet->getCell('I'.$row)->getValue()."', '".$worksheet->getCell('J'.$row)->getValue()."')"; */
	
	/*var_dump($worksheet->getCell('H'.$row)->getValue());
	var_dump($worksheet->getCell('H'.$row)->getValue());*/
	
	/*if($worksheet->getCell('G'.$row)->getValue() == NULL && $worksheet->getCell('H'.$row)->getValue() == NULL){
		var_dump($worksheet->getCell('H'.$row)->getValue()); 
		var_dump('test 1'); 
		 echo ' <br />';
		 echo ' <br />';
		 $sql = "INSERT INTO [dbo].[Tb_Articles] ([CODE], [CODE_SAGE] ,[DESIGNATION] ,[FAMILLE] ,[DATE_CREA] ,[PRIXGROS] ,[PRIXDEMIGROS]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."', '".$worksheet->getCell('D'.$row)->getValue()."', '2022-01-12',".$Test.",".$Test.") ";
		
	}else if($worksheet->getCell('G'.$row)->getValue() == NULL ){
		var_dump($worksheet->getCell('G'.$row)->getValue()); 
		var_dump('test 2'); 
		 echo ' <br />';
		 echo ' <br />';
		$sql = "INSERT INTO [dbo].[Tb_Articles] ([CODE], [CODE_SAGE] ,[DESIGNATION] ,[FAMILLE] ,[DATE_CREA] ,[PRIXGROS] ,[PRIXDEMIGROS]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."', '".$worksheet->getCell('D'.$row)->getValue()."', '2022-01-12',".$Test.",".$worksheet->getCell('H'.$row)->getValue().") ";
	}else if($worksheet->getCell('H'.$row)->getValue() == NULL){
		var_dump($worksheet->getCell('H'.$row)->getValue()); 
		var_dump($worksheet->getCell('G'.$row)->getValue()); 
		var_dump('test 3'); 
		 echo ' <br />';
		 echo ' <br />';
		 $sql = "INSERT INTO [dbo].[Tb_Articles] ([CODE], [CODE_SAGE] ,[DESIGNATION] ,[FAMILLE] ,[DATE_CREA] ,[PRIXGROS] ,[PRIXDEMIGROS]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."', '".$worksheet->getCell('D'.$row)->getValue()."', '2022-01-12',".$worksheet->getCell('G'.$row)->getValue().",".$Test.")";
	 
	}else{
		var_dump($worksheet->getCell('H'.$row)->getValue()); 
		var_dump($worksheet->getCell('G'.$row)->getValue()); 
		var_dump('test 4'); 
		 echo ' <br />';
		 echo ' <br />';
		$sql = "INSERT INTO [dbo].[Tb_Articles] ([CODE], [CODE_SAGE] ,[DESIGNATION] ,[FAMILLE] ,[DATE_CREA] ,[PRIXGROS] ,[PRIXDEMIGROS]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".$worksheet->getCell('B'.$row)->getValue()."','".$worksheet->getCell('C'.$row)->getValue()."', '".$worksheet->getCell('D'.$row)->getValue()."', '2022-01-12',".$worksheet->getCell('G'.$row)->getValue().",".$worksheet->getCell('H'.$row)->getValue().") ";
	}*/
	
	/*$sql = "INSERT INTO [dbo].[Tb_Representants] ([nomRepresentant],[numero],[agence]) VALUES('".(string)$worksheet->getCell('A'.$row)->getValue()."','".(string)$worksheet->getCell('B'.$row)->getValue()."','".(int)$worksheet->getCell('C'.$row)->getValue()."')";
	
     $stmt = sqlsrv_query($conn1, $sql);
	
     echo $stmt.' '.$row. ' <br />';
     echo $stmt.' '.$worksheet->getCell('A'.$row)->getValue(). ' <br />';
    /* echo $stmt.' '.$worksheet->getCell('F'.$row)->getValue(). ' <br />';
     echo $stmt.' '.$worksheet->getCell('G'.$row)->getValue(). ' <br />'; */

//}
