<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Prdts02Ans extends Table
{

    protected static $table = 'ARTICLE_2_ans';
	
	public static function SelectAll()
    {
		$sql = "SELECT [ITMREF_0],[DESIGNATION],[FAMILLE],[SITE],[QTE] FROM [dbo].[ARTICLE_2_ans]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
	
	
}
