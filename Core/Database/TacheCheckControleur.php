<?php

namespace Core\Database;

use Core\Model\Table;

class TacheCheckControleur extends Table
{

    protected static $table = 'Tb_TacheCheckControleur';

    public static function save($designation,$heure,$periodicite,$typeTache,$module,$designationModule,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [desgnation] = ?, [heure] = ? , [periodicite] = ?, [typeTache] = ?, [module] = ?, [designationModule] = ? WHERE [idTacheCheckControleur] = ?';
            $param = array(htmlentities($designation),htmlentities($heure),htmlentities($periodicite),htmlentities($typeTache),htmlentities($module),htmlentities($designationModule),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([desgnation],[heure],[periodicite],[typeTache],[module],[designationModule]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($heure),htmlentities($periodicite),htmlentities($typeTache),htmlentities($module),htmlentities($designationModule));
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
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] ORDER BY [idTacheCheckControleur] ASC";
		return self::querySelect($sql);
        
    }

}