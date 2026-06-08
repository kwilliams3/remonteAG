<?php

namespace Core\Database;

use Core\Model\Table;

class AgencePredilection extends Table
{

    protected static $table = 'Tb_AgencePredilection';
    
    public static function save($dateEntree,$agence,$idPrdtsRotationLente,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?, [agence] = ?, [idPrdtsRotationLente] = ? WHERE [idAgencePredilection] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($agence),htmlentities($idPrdtsRotationLente),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[agence],[idPrdtsRotationLente]) VALUES (?,?,?)';
            $param = array(htmlentities($dateEntree),htmlentities($agence),htmlentities($idPrdtsRotationLente));
            return self::query($sql, $param);
        }
    }
    
    public static function SearchPrdtLent($id){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idPrdtsRotationLente] = ".$id;
        $param = array();
        return self::querySelect($sql,$param);
    }
	
	public static function searchByAgence(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [nomMag] IN ('AXBTQ','AKBTQ','BQMBO','BQDOU','BQBON','BQEME','SBEA','BQGDH','YABTQ','SSR','HMCOR','BQMOK','BQLON','BQMES','BQNGA','BQKRI','BQTAM','BQDJE','BQBAM','BQBER','NKOBQ','LDBES','LDMBO')";
        $param = array();
        return self::querySelect($sql,$param);
    }
	

}