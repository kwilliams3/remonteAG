<?php

namespace Core\Database;

use Core\Model\Table;

class RetourArticles extends Table
{

    protected static $table = 'RETOUR_article';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [basex3].[dbo].[RETOUR_article] ORDER BY [STOCK_MAG_CENTRAl] ASC";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}