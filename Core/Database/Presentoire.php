<?php

namespace Core\Database;

use Core\Model\Table;

class Presentoire extends Table
{

    protected static $table = 'Tb_Presentoire';
    
    public static function save($designation,$image,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [image] = ?  WHERE [idPresentoire] = ?';
            $param = array(htmlentities($designation),htmlentities($image),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[image]) VALUES (?,?) ';
            $param = array(htmlentities($designation),htmlentities($image));
            return self::query($sql, $param);
        }
    }
	
}