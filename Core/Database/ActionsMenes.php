<?php

namespace Core\Database;

use Core\Model\Table;

class ActionsMenes extends Table
{

    protected static $table = 'Tb_ActionsMenes';
	
    public static function save($actions,$assigne,$echeance,$observation,$idAutreIncident,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [actions] = ?,[assigne] = ?,[echeance] = ?,[observation] = ?,[idAutreIncident] = ? WHERE [idActionsMenes] = ?';
            $param = array(htmlentities($actions),htmlentities($assigne),htmlentities($echeance),htmlentities($observation),htmlentities($idAutreIncident),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([actions],[assigne],[echeance],[observation],[idAutreIncident]) VALUES (?,?,?,?,?) ';
			$param = array(htmlentities($actions),htmlentities($assigne),htmlentities($echeance),htmlentities($observation),htmlentities($idAutreIncident));
            return self::query($sql, $param);
        }
    }
	
	public static function searchBy($id)
	{
		$sql = 'SELECT * FROM [dbo].[' . self::getTable() . '] WHERE [idAutreIncident] = ?';
		$param = array(htmlentities($id));
		return self::querySelect($sql, $param);
        
    }
	
}