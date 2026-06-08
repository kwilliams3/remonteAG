<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class NbreArticles extends Table
{

    protected static $table = 'NBR_REF';

	public static function SelectAll()
    {
		$user = array();
        $session = Session::getInstance();
        $user = $_SESSION['user'];
		
		$sql = "SELECT * FROM [dbo].[NBR_REF]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
	
}
