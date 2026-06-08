<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Representants1 extends Table
{

    protected static $table = '[LISTE_REP]';

    public static function searchRepresant(){
		
        $sql = "SELECT top 20 [REPNAM_0] FROM [dbo].[LISTE_REP]";
		return self::querySelect($sql,null,true,'ERP');
		
    }
	
}
