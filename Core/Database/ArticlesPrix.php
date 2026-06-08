<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class ArticlesPrix extends Table
{

    protected static $table = 'ARTICLE_PRIX';

    public static function searchArticle(){
		
        $sql = "SELECT * FROM [dbo].[ARTICLE_PRIX]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
