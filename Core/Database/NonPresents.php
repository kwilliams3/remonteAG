<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class NonPresents extends Table
{

    protected static $table = 'STOCK_0_AG_DISPOMAG';
	
	public static function SelectAll($site)
    {
		
		$sql = "SELECT * FROM [dbo].[STOCK_0_AG_DISPOMAG] WHERE [AGENCE] = '".$site."'";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }

	public static function AllSites()
    {
		
		$sql = "SELECT * FROM [dbo].[SITE]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
