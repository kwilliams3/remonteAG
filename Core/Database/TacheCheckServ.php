<?php

namespace Core\Database;

use Core\Model\Table;

class TacheCheckServ extends Table
{

    protected static $table = 'Tb_TacheCheckServ';

    public static function save($designation,$heure,$periodicite,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [desgnation] = ?, [heure] = ? , [periodicite] = ? WHERE [idTacheCheckServ] = ?';
            $param = array(htmlentities($designation),htmlentities($heure),htmlentities($periodicite),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([desgnation],[heure],[periodicite]) VALUES (?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($heure),htmlentities($periodicite));
            return self::query($sql, $param);
        }
    }
	
	public static function searchChecklist($begin,$end,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }
	
	public static function searchKpi($idPki)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idKpi] = ".$idPki;
		return self::querySelect($sql);
        
    }
	
		public static function selectTaches()
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] ORDER BY [idTacheCheckServ] ASC";
		return self::querySelect($sql);
        
    }

}