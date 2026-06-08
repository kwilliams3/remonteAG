<?php

namespace Core\Database;

use Core\Model\Table;

class StatsVentes extends Table
{

    protected static $table = 'VENTE_VENDEUR_CLIENT';
	
	public static function searchStatsRepresent($begin,$end,$code)
    {
		
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]  WHERE [DATE_FACTURE] BETWEEN '".$begin."' AND '".$end."' AND [VENDEUR] = '".$code."'";
		  return self::querySelect($sql,null,true,'ERP');
		  
		// $sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [DATE_FACTURE] BETWEEN '".$begin."' AND '".$end."' AND [VENDEUR] = ".$code."'";
		 // return self::querySelect($sql,null,true,'ERP');
        
    }
	
	public static function allRepresentants()
    {
		$sql = " SELECT DISTINCT VENDEUR FROM [dbo].[". self::getTable() ."]  WHERE [VENDEUR] = [VENDEUR2]";
		  return self::querySelect($sql,null,true,'ERP');
        
    }
	

}