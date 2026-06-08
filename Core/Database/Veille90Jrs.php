<?php

namespace Core\Database;

use Core\Model\Table;

class Veille90Jrs extends Table
{
	
    protected static $table = 'Tb_Veille90Jrs';

    public static function save($codeArticle,$designation,$famille,$prixSRPC,$nomConcurrent,$prixConcurrent,$categorie,$dateEntree,$idUser,$observationAg,$qtite,$id = null)
    {	
	  
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[prixSRPC] = ?,[idConcurrent] = ?,[prixConcurrent] = ?,[categorie] = ? ,[dateEntree] = ? ,[idUser] = ?,[observationAg] = ?,[qtite] = ? WHERE [idVeille90Jrs] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($prixSRPC),htmlentities($nomConcurrent),htmlentities($prixConcurrent),htmlentities($categorie),htmlentities($dateEntree),htmlentities($idUser),htmlentities($observationAg),htmlentities($qtite),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[prixSRPC],[idConcurrent],[prixConcurrent],[categorie],[dateEntree],[idUser],[observationAg],[qtite]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($prixSRPC),htmlentities($nomConcurrent),htmlentities($prixConcurrent),htmlentities($categorie),htmlentities($dateEntree),htmlentities($idUser),htmlentities($observationAg),htmlentities($qtite));
            return self::query($sql, $param);
        }
    }
	
	
	public static function miseJour($observation,$id)
		{
			$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ? WHERE [idVeille90Jrs] = ?';
			$param = array(htmlentities($observation),htmlentities($id));
			return self::query($sql, $param);
			
		}
		
		public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idVeille90Jrs] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberVeille()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberVeilleAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberVeilleAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Annule'";
		return self::querySelect($sql);
        
    }

}