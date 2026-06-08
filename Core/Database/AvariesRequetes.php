<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class AvariesRequetes extends Table
{

    protected static $table = 'LISTING ARTICLE SITE STOCK';

   
	public static function searchArticle($site){
		
        $sql = "SELECT * FROM [dbo].[LISTING ARTICLE SITE STOCK] WHERE [STATUT] IN ('Q','A2') AND [SITE] LIKE '%".$site."%'";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	
}
