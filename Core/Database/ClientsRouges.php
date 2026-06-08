<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class ClientsRouges extends Table
{

    protected static $table = 'VENTE_AGENCE';
	
	public static function SelectAllObjectif()
    {
		$sql = "SELECT [NUM_CLT],[CLIENT],[CA_MOIS],[CONTACT],[ETAT],[SITE],[categorie],[Agence appartenance] FROM [dbo].[OBJ_REA_CLT]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectAllLast()
    {
		$sql = "SELECT [DATEMAX],[CLIENT],[NBR_JR],[CONTACT],[CATEGOIE],[Agence Appartenance] FROM [dbo].[CLT_NA_15]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }	
	
	public static function SelectAllObjectifClts()
    {
		$sql = "SELECT [idObjectifClts],[agence],[client],[categorie],[objectif],[contact] FROM [dbo].[Tb_ObjectifClts]";
		$param = array();
        return self::querySelect($sql);
    }
	
	
	
}
