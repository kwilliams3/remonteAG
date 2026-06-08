<?php

namespace Core\Database;

use Core\Model\Table;

class TauxDisponibilite extends Table
{

    protected static $table = 'Article_disponibilite';
	
	public static function selectAll()
    {
		
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]";
		  return self::querySelect($sql,null,true,'ERP');
		  
    }
	

}