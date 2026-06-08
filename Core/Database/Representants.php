<?php

namespace Core\Database;

use Core\Model\Table;

class Representants extends Table
{

    protected static $table = 'Tb_Representants';

    public static function save($nomRepresentant,$numero,$agence,$id = null)
    {
		
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [nomRepresentant] = ?,[numero] = ?,[agence] = ? WHERE [idAgence] = ?';
            $param = array(htmlentities($nomRepresentant),htmlentities($numero),htmlentities($agence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([nomRepresentant],[numero],[agence]) VALUES (?,?,?) ';
            $param = array(htmlentities($nomRepresentant),htmlentities($numero),htmlentities($agence));
            return self::query($sql, $param);
        }
    }
	
	
}