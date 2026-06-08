<?php

namespace Core\Database;

use Core\Model\Table;

class PromotionChantier extends Table
{
	
    protected static $table = 'Tb_PromotionChantier';

    public static function save($rubrique,$constats,$recommandations,$categorie,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [rubrique] = ?,[constats] = ?,[recommandations] = ?,[categorie] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idPromotionChantier] = ?';
            $param = array(htmlentities($rubrique),htmlentities($constats),htmlentities($recommandations),htmlentities($categorie),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([rubrique],[constats],[recommandations],[categorie],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($rubrique),htmlentities($constats),htmlentities($recommandations),htmlentities($categorie),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ? WHERE [idPromotionChantier] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idPromotionChantier] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberPromotionChantier()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] = 'En Cours' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierAgenceNull($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionChantierAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberPromotionChantierAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	

}