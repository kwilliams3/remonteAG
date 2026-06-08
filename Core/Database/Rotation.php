<?php

namespace Core\Database;

use Core\Model\Table;

class Rotation extends Table
{
	
    protected static $table = 'Tb_Rotation';
	
    public static function save($codeArticle,$designation,$famille,$stock,$dateEntree,$statut,$lotArt,$idAgence,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[qtiteDepart] = ?,[dateEntree] = ?,[statut] = ?,[lotArt] = ?,[idAgence] = ?,[idUser] = ? WHERE [idRotation] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($stock),htmlentities($dateEntree),htmlentities($statut),htmlentities($lotArt),htmlentities($idAgence),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[qtiteDepart],[dateEntree],[statut],[lotArt],[idAgence],[idUser]) VALUES (?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($stock),htmlentities($dateEntree),htmlentities($statut),htmlentities($lotArt),htmlentities($idAgence),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function searchArticle($codeArt,$agence)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."' AND [idAgence] = ".$agence." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	
	public static function lotArt()
    {
		$sql = 'SELECT distinct [lotArt] FROM [dbo].[Tb_Rotation]';
		return self::querySelect($sql);
        
    }
	
	public static function selectLotArt($lotArt)
    {
		
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]  WHERE [lotArt] = '".$lotArt."'";
		  return self::querySelect($sql,null,true);
		  
        
    }
	
	public static function numberRotationByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRotationEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours            '";
		return self::querySelect($sql);
        
    }
	
	public static function numberRotationNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberRotationTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND  ([statut] = 'Termine             ' OR [statut] = 'Archive             ') ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRotationAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule              ' ";
		return self::querySelect($sql);
        
    }
	

}