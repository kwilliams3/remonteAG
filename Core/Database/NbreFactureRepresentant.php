<?php

namespace Core\Database;

use Core\Model\Table;

class NbreFactureRepresentant extends Table
{
    protected static $table = 'NBR_FAC_VENDEUR';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
        
    }
	
	public static function selectAllRepresentant()
    {
		$sql = "SELECT DISTINCT [VENDEUR] FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
        
    
	
	}
	
	public static function selectAllMois()
    {
		$sql = "SELECT DISTINCT [MOIS] FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
        
    }
	

}