<?php

namespace Core\Database;

use Core\Model\Table;

class PrdtsDiff extends Table
{

    protected static $table = 'Tb_PrdtsDiff';

    public static function save($codeArticle,$designation,$famille,$stockAgence,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[stockAgence] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idPrdtsDiff] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($stockAgence),htmlentities($delai),htmlentities($numDS),htmlentities($observation),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[stockAgence],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($stockAgence),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ? WHERE [idPrdtsDiff] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourSup($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationSup] = ? WHERE [idPrdtsDiff] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idPrdtsDiff] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."' AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }

	public static function numberPrdtsDiff()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsDiffEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours' ";
		return self::querySelect($sql);
        
    }
	public static function numberPrdtsDiffNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsDiffTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsDiffAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsDiffAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberPrdtsDiffAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberPrdtsDiffAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	
}