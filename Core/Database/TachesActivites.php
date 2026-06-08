<?php

namespace Core\Database;

use Core\Model\Table;

class TachesActivites extends Table
{

    protected static $table = 'Tb_TachesActivites';

    /*   [designation]
      ,[standard]   */

    public static function save($designation,$standard,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [standard] = ? WHERE [idTachesActivites] = ?';
            $param = array(htmlentities($designation),htmlentities($standard),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[standard]) VALUES (?,?) ';
            $param = array(htmlentities($designation),htmlentities($standard));
            return self::query($sql, $param);
        }
    }
    
    public static function SelectAll(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] ORDER BY idTachesActivites ASC ";
        $param = array();
        return self::querySelect($sql,$param);
    }
    
}