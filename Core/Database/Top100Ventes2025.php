<?php

namespace Core\Database;

use Core\Model\Table;

class Top100Ventes2025 extends Table
{

    protected static $table = 'STOCK_VENDU';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [basex3].[dbo].[table_TOP_100_VIEW_2025]";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}