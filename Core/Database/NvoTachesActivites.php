<?php

namespace Core\Database;

use Core\Model\Table;

class NvoTachesActivites extends Table
{

    protected static $table = 'Tb_NvoTachesActivites';

    public static function save($designation,$standard,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [standard] = ? WHERE [idNvoTachesActivites] = ?';
            $param = array(htmlentities($designation),htmlentities($standard),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[standard]) VALUES (?,?) ';
            $param = array(htmlentities($designation),htmlentities($standard));
            return self::query($sql, $param);
        }
    }
    
    public static function SelectAll(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] ORDER BY idNvoTachesActivites ASC ";
        $param = array();
        return self::querySelect($sql,$param);
    }
    
}