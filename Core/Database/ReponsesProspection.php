<?php

namespace Core\Database;

use Core\Model\Table;

class ReponsesProspection extends Table
{
	
    protected static $table = 'Tb_ReponsesProspection';

    public static function save($qtiteVendues,$raisonMevente,$pilotes,$delai,$qtiteRealises,$actionsCorrections,$idProspectionMeventes,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [valeursVendues] = ?,[raisonMevente] = ?,[pilotes] = ?,[delai] = ?,[valeursRealises] = ?,[ActionsCorrections] = ?,[idProspectionMeventes] = ?,[idUser] = ? WHERE  [idReponsesProspection] = ?';
            $param = array(htmlentities($qtiteVendues),htmlentities($raisonMevente),htmlentities($pilotes),htmlentities($delai),htmlentities($qtiteRealises),htmlentities($actionsCorrections),htmlentities($idProspectionMeventes),htmlentities($idUser),htmlentities($id));
			return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([valeursVendues],[raisonMevente],[pilotes],[delai],[valeursRealises],[ActionsCorrections],[idProspectionMeventes],[idUser]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($qtiteVendues),htmlentities($raisonMevente),htmlentities($pilotes),htmlentities($delai),htmlentities($qtiteRealises),htmlentities($actionsCorrections),htmlentities($idProspectionMeventes),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	
	public static function searchIdProspection($id,$idUser)
    {
		$sql = 'SELECT * FROM [dbo].[' . self::getTable() . '] WHERE [idProspectionMeventes] = ? AND [idUser] = ?';
		$param = array(htmlentities($id),htmlentities($idUser));
		return self::querySelect($sql, $param);
        
    }
	
	public static function responsesProspection($id)
    {
		$sql = 'SELECT * FROM [dbo].[' . self::getTable() . '] WHERE [idProspectionMeventes] = ? ';
		$param = array(htmlentities($id));
		return self::querySelect($sql, $param);
        
    }
	

}