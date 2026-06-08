<?php

namespace Core\Database;

use Core\Model\Table;

class Chauffeurs extends Table
{

    protected static $table = 'Tb_Chauffeurs';

    public static function save($nomChauffeurs,$region,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [nomChauffeurs] = ?, [region] = ?  WHERE [idChauffeurs] = ?';
            $param = array(htmlentities($nomChauffeurs),htmlentities($region),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([nomChauffeurs],[region]) VALUES (?,?) ';
            $param = array(htmlentities($nomChauffeurs),htmlentities($region));
            return self::query($sql, $param);
        }
    }
}