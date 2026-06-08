<?php

namespace Core\Database;

use Core\Model\Table;

class Clients2080 extends Table
{

    protected static $table = 'Tb_Clients2080';

    
	public static function SelectAll()
    {
		$sql = "SELECT * FROM [dbo].[Tb_Clients2080]";
        return self::querySelect($sql);
    }
	
	
}