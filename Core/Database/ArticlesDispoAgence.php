<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class ArticlesDispoAgence extends Table
{

    protected static $table = 'Article_disponibilite';

   
	public static function SelectAll($agence){
		
        $sql = "SELECT * FROM [dbo].[Article_disponibilite] where [INTITULE] = '".$agence."'";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectAgence(){
		
        $sql = "SELECT distinct [INTITULE] FROM [dbo].[Article_disponibilite]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
