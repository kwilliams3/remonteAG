<?php

namespace Core\Database;

use Core\Model\Table;

class RetoursFournisseur90Jrs extends Table
{
	
    protected static $table = 'Tb_RetourFournisseur90Jrs';

    public static function save($famille,$codeArticle,$designation,$qtite,$observation,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [famille] = ?,[codeArticle] = ?,[designation] = ?,[qtite] = ?,[observationAg] = ? ,[dateEntree] = ? ,[idUser] = ? WHERE [idRetourFournisseur90Jrs] = ?';
            $param = array(htmlentities($famille),htmlentities($codeArticle),htmlentities($designation),htmlentities($qtite),htmlentities($observation),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([famille],[codeArticle],[designation],[qtite],[observationAg],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?,?) ';
			$param = array(htmlentities($famille),htmlentities($codeArticle),htmlentities($designation),htmlentities($qtite),htmlentities($observation),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$agenceRecep,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ?, [agenceRecep] = ? WHERE [idRetourFournisseur90Jrs] = ?';
		$param = array(htmlentities($observation),htmlentities($agenceRecep),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idRetourFournisseur90Jrs] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."' AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }

	public static function numberRetours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberRetoursEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRetoursNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRetoursTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRetoursAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRetoursAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberRetoursAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberRetoursAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	
}