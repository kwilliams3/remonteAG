<?php

namespace Core\Database;

use Core\Model\Table;

class TypeArticle extends Table
{

    protected static $table = 'Tb_TypeArticle';
   
    public static function save($dateEntree,$designation,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?, [designation] = ?, [idUser] = ? WHERE [idTypeArticle] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[designation],[idUser]) VALUES (?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	

}