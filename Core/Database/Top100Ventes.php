<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Top100Ventes extends Table
{

    protected static $table = 'TOP_100_ARTICLE';

   
	public static function SelectAll(){
		
        $sql = "SELECT * FROM [dbo].[TOP_100_ARTICLE]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
