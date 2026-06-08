<?php

namespace Core\Database;

use Core\Model\Table;

class Clients2080Famille extends Table
{

    protected static $table = 'CLIENT_20_80_best_famille';
	
	public static function selectAll()
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
		 
    }
	

}