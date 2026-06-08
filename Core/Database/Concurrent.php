<?php

namespace Core\Database;

use Core\Model\Table;

class Concurrent extends Table
{

    protected static $table = 'Tb_Concurrent';

    public static function save($designation,$famille = null,$id = null)
    {
        if (isset($id) && isset($famille) ) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?,[famille] = ? WHERE [idConcurrent] = ?';
            $param = array(htmlentities($designation),htmlentities($famille),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[famille]) VALUES (?,?) ';
            $param = array(htmlentities($designation),htmlentities($famille));
            return self::query($sql, $param);
        }
    }
	
    
    public static function searchByFamille(){
		
        $sql = "SELECT * FROM [dbo].[Tb_Concurrent] WHERE [famille] IS NOT NULL";
        return self::querySelect($sql,null);
    }

}