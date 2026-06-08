<?php

namespace Core\Database;

use Core\Model\Table;

class IncidentsAG extends Table
{

    protected static $table = 'IncidentsAG';

    public static function SelectAll($dateDebut,$dateFin)
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] WHERE [declaration_date] BETWEEN CONVERT(VARCHAR, '".$dateDebut."', 103) AND CONVERT(VARCHAR, '".$dateFin."', 103)";
		$param = array();
        return self::querySelect($sql,$param);
    }
	
}