<?php

namespace Core\Database;

use Core\Model\Table;

class RetourArticlesAgR extends Table
{

    protected static $table = 'STOCK_VENDU';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [basex3].[dbo].[RETOUR_article_agence_soeur]";
			  
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}