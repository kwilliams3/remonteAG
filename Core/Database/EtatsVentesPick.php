<?php

namespace Core\Database;

use Core\Model\Table;

class EtatsVentesPick extends Table
{

    protected static $table = 'table_PICK_VENTE';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [basex3].[dbo].[table_PICK_VENTE] ";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}