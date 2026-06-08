<?php

namespace Core\Database;

use Core\Model\Table;

class SatisfactionRotation extends Table
{
    protected static $table = 'Tb_SatisfactionRotation';
	
    public static function save($dateEntree,$observations,$idType,$idPrdtRot,$idUser,$idAgence,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[observations] = ?,[idType] = ?,[idPrdtRot] = ?,[idUser] = ?,[idAgence] = ? WHERE [idSatisfactionRotation] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($observations),htmlentities($idType),htmlentities($idPrdtRot),htmlentities($idUser),htmlentities($idAgence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[observations],[idType],[idPrdtRot],[idUser],[idAgence]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($observations),htmlentities($idType),htmlentities($idPrdtRot),htmlentities($idUser),htmlentities($idAgence));
            return self::query($sql, $param);
        }
    }
}