<?php

namespace Core\Database;

use Core\Model\Table;

class ProspectionMeventes extends Table
{
	
    protected static $table = 'Tb_ProspectionMeventes';

    public static function save($codeArticle,$designation,$famille,$stock,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[stock] = ?,[dateEntree] = ?,[idUser] = ? WHERE  [idProspectionMeventes] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($stock),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[stock],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($stock),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourProspectionMeventes($qtiteVendues,$raisonMevente,$pilotes,$delai,$qtiteRealises,$actionsCorrections,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [qtiteVendues] = ?, [raisonMevente] = ?,  [pilotes] = ?,  [delai] = ?,  [valeursRealises] = ?,  [ActionsCorrections] = ? WHERE [idProspectionMeventes] = ?';
		$param = array(htmlentities($qtiteVendues),htmlentities($raisonMevente),htmlentities($pilotes),htmlentities($delai),htmlentities($qtiteRealises),htmlentities($actionsCorrections),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idProspectionMeventes] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	

}