<?php

namespace Core\Database;

use Core\Model\Table;

class ReponseRotation extends Table
{
	
    protected static $table = 'Tb_ReponseRotation';

    public static function save($stock,$dateEntree,$numeroLot,$idRotation,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [stock] = ?,[dateEntree] = ?,[idUser] = ?,[idRotation] = ?, [numeroLot] = ? WHERE [idReponseRotation] = ?';
            $param = array(htmlentities($stock),htmlentities($dateEntree),htmlentities($idUser),htmlentities($idRotation),htmlentities($numeroLot),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([stock],[dateEntree],[idUser],[idRotation],[numeroLot]) VALUES (?,?,?,?,?) ';
			$param = array(htmlentities($stock),htmlentities($dateEntree),htmlentities($idUser),htmlentities($idRotation),htmlentities($numeroLot));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$bonCde,$dateProvisoire,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ?, [bonCde] = ?,[dateProvisoire] = ? WHERE [idRupture] = ?';
		$param = array(htmlentities($observation),htmlentities($bonCde),htmlentities($dateProvisoire),htmlentities($id));
		return self::query($sql, $param);
        
    }
	

}