<?php

namespace Core\Database;

use Core\Model\Table;

class Kpi extends Table
{

    protected static $table = 'Tb_Kpi';
	
    public static function save($designation,$processus,$unite,$seuil,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?,[processus] = ?,[unite] = ?,[seuil] = ? WHERE [idKpi] = ?';
            $param = array(htmlentities($designation),htmlentities($processus),htmlentities($unite),htmlentities($seuil),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[processus],[unite],[seuil]) VALUES (?,?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($processus),htmlentities($unite),htmlentities($seuil));
            return self::query($sql, $param);
        }
    }
	

}