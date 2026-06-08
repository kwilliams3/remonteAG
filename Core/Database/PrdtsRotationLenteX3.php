<?php

namespace Core\Database;

use Core\Model\Table;

class PrdtsRotationLenteX3 extends Table
{

    protected static $table = 'Tb_Clients2080';

    
	public static function SelectByAgence($agence)
    {
		$sql = "SELECT * FROM [dbo].[table_TAUX_ROTATION_90J] WHERE [Agence] LIKE '%".$agence."%'";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectAll()
    {
		$sql = "SELECT * FROM [dbo].[table_TAUX_ROTATION_90J] ";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectAllCroiser()
    {
		$sql = "SELECT * FROM [dbo].[TAUX_ROTATION_CROISER]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	
}