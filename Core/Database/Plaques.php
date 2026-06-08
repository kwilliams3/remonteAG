<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Plaques extends Table
{

    protected static $table = 'PLAQUES';

	public static function SelectAll()
    {
		$sql = "SELECT * FROM [dbo].[PLAQUES]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }

	
}
