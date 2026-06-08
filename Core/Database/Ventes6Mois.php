<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Ventes6Mois extends Table
{

    protected static $table = 'VENTE_6_MOIS';

   
	public static function SelectAll(){
		
        $sql = "SELECT * FROM [dbo].[VENTE_6_MOIS]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
