<?php

namespace Core\Database;

use Core\Model\Table;

class MerchandisingAg extends Table
{

    protected static $table = 'Tb_Merchandising';

    public static function SelectAll($dateDebut,$dateFin)
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] WHERE [dateCreation] BETWEEN CONVERT(datetime, '".$dateDebut."', 103) AND CONVERT(datetime, '".$dateFin."', 103)";
		$param = array();
        return self::querySelect($sql,$param);
    }
	
}