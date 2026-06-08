<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class RequeteVentesAmeublement extends Table
{

    protected static $table = 'VENTE_VENDEUR_CLIENT_AMMEUBLEMENT';

	public static function SelectAll()
    {
		$sql = "SELECT * FROM [dbo].[VENTE_VENDEUR_CLIENT_AMMEUBLEMENT]";
		$param = array();
        return self::querySelect($sql,null,true,'ERP');
    }
}
