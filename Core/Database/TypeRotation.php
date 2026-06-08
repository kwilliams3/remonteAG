<?php

namespace Core\Database;

use Core\Model\Table;

class TypeRotation extends Table
{
    
    protected static $table = 'Tb_TypeRotation';

    public static function save($designation,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ? WHERE [idTypeRotation] = ?';
            $param = array(htmlentities($designation),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation]) VALUES (?) ';
            $param = array(htmlentities($designation));
            return self::query($sql, $param);
        }
    }
	

}