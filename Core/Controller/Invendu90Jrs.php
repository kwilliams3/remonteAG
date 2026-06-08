<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Invendu90Jrs extends Table
{

    protected static $table = 'INVENDUS_90J';

    public static function searchInvendus90(){
		
        $sql = "SELECT * FROM [dbo].[90J_AGENCE_NEW]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
