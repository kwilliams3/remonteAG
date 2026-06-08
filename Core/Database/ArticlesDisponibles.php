<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class ArticlesDisponibles extends Table
{

    protected static $table = 'COMMAND_Recept_recent4';

   
	public static function SelectAll() {
		
        $sql = "SELECT * FROM [dbo].[COMMAND_Recept_recent4]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function SelectByArticle($article)
    {
		$sql = "SELECT * FROM [dbo].[COMMAND_Recept_recent4] WHERE [CODE_ART] = '".$article."'";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
	
}
