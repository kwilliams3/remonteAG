<?php

namespace Core\Database;

use Core\Model\Table;

class CampagnesReponses extends Table
{

    protected static $table = 'Tb_CampagnesReponses';
	
    public static function save($ProblemeRencontrer,$Observation,$idCampagne,$idUser,$dateEntree,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [ProblemeRencontrer] = ?,[Observation] = ?,[idCampagne] = ?,[idUser] = ?,[dateEntree]= ? WHERE [idCampagnesReponses] = ?';
            $param = array(htmlentities($ProblemeRencontrer),htmlentities($Observation),htmlentities($idCampagne),htmlentities($idUser),htmlentities($dateEntree),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([ProblemeRencontrer],[Observation],[idCampagne],[idUser],[dateEntree]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($ProblemeRencontrer),htmlentities($Observation),htmlentities($idCampagne),htmlentities($idUser),htmlentities($dateEntree));
            return self::query($sql, $param);
        }
    }
	
	public static function allReponses($id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idCampagne] = ".$id;
		return self::querySelect($sql);
        
    }

}