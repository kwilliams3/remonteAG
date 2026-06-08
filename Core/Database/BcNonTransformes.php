<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class BcNonTransformes extends Table
{

    protected static $table = 'table_CLIENT_20_80_DORMANT';

    public static function SelectAll(){
		
        $sql = "SELECT * FROM [dbo].[BT_non_transforme] WHERE [Reception] IS NULL AND [date commande] > '2026-01-01' AND [Etat commande] = 'non solde'";
		return self::querySelect($sql,null,true,'ERP');
		
    }
	
	
	
}
