<?php

namespace Core\Database;

use Core\Model\Table;

class KpiLivraisons extends Table
{

    protected static $table = 'KpiLivaisons';

    public static function SelectAll($dateDebut,$dateFin)
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] WHERE [created_at] BETWEEN CONVERT(VARCHAR, '".$dateDebut."', 103) AND CONVERT(VARCHAR, '".$dateFin."', 103)";
		$param = array();
        return self::querySelect($sql,$param);
    }
	
}