<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Clients2080Articles extends Table
{

    protected static $table = 'table_CLIENT_20_80_DORMANT';

    public static function SelectAll(){
		
        $sql = "SELECT * FROM [dbo].[table_CLIENT_20_80_DORMANT]";
		return self::querySelect($sql,null,true,'ERP');
		
    }
	
	public static function SelectByAgence($agence){
		
        $sql = "SELECT * FROM [dbo].[table_CLIENT_20_80_DORMANT] WHERE [INTITULE] LIKE '%".$agence."%'";
		return self::querySelect($sql,null,true,'ERP');
		
    }
	
}
