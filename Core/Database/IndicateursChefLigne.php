<?php

namespace Core\Database;

use Core\Model\Table;

class IndicateursChefLigne extends Table
{

    protected static $table = 'Tb_IndicateursChefLigne';

    public static function save($designation,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ? WHERE [idIndicateursChefLigne] = ?';
            $param = array(htmlentities($designation),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation]) VALUES (?) ';
            $param = array(htmlentities($designation));
            return self::query($sql, $param);
        }
    }

}