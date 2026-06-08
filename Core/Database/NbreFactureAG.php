<?php

namespace Core\Database;

use Core\Model\Table;

class NbreFactureAG extends Table
{

    protected static $table = 'NBR_FAC_SITE_sans_vendeur';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
        
    }
	
	public static function selectAllAgence()
    {
		$sql = "SELECT DISTINCT [SITE] FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
        
    
	
	}public static function selectAllMois()
    {
		$sql = "SELECT DISTINCT [MOIS] FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
        
    }
	

}