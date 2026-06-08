<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class PrdtsPeremption extends Table
{

    protected static $table = 'PRODUIT_PEREMPTION';

    public static function allPrdts(){
		
        $sql = "SELECT * FROM [dbo].[PRODUIT_PEREMPTION]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
