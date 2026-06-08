<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class ArticlesDispoReseau extends Table
{

    protected static $table = 'Taux_disponibilite_reseau';

   
	public static function SelectAll($famille){
		
        $sql = "SELECT * FROM [dbo].[Taux_disponibilite_reseau] where [FAMILLE] = '".$famille."'";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectFamille(){
		
        $sql = "SELECT distinct [FAMILLE] FROM [dbo].[Taux_disponibilite_reseau]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
