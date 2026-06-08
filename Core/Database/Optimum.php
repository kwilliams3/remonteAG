<?php

namespace Core\Database;

use Core\Model\Table;

class Optimum extends Table
{

    protected static $table = 'Tb_Optimum2';

    public static function save($designation,$objectif,$site,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [objectif] = ? , [nomMag] = ? WHERE [idAgence] = ?';
            $param = array(htmlentities($designation),htmlentities($objectif),htmlentities($site),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[objectif],[nomMag]) VALUES (?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($objectif),htmlentities($site));
            return self::query($sql, $param);
        }
    }
	
	
	

}