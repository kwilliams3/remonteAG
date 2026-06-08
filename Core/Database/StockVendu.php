<?php

namespace Core\Database;

use Core\Model\Table;

class StockVendu extends Table
{

    protected static $table = 'STOCK_VENDU';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [basex3].[dbo].[STOCK_VENDU]";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}