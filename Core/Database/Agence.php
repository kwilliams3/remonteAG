<?php

namespace Core\Database;

use Core\Model\Table;

class Agence extends Table
{

    protected static $table = 'Tb_Agence';

    public static function save($designation,$objectif,$site,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [objectif] = ? , [nomMag] = ? WHERE [idAgence] = ?';
            $param = array(htmlentities($designation),htmlentities($objectif),htmlentities($site),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[objectif],[nomMag]) VALUES (?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($objectif),htmlentities($site));
            return self::query($sql, $param);
        }
    }
	
	public static function searchByAgence(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [nomMag] IN ('AXBTQ','AKBTQ','BQMBO','BQDOU','BQBON','BQEME','SBEA','BQGDH','YABTQ','SSR','HMCOR','BQMOK','BQLON','BQMES','BQNGA','BQKRI','BQTAM','BQDJE','BQBAM','BQBER','NKOBQ','LDBES','LDMBO')";
        $param = array();
        return self::querySelect($sql,$param);
    }
	

}