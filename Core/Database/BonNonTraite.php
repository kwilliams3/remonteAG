<?php

namespace Core\Database;

use Core\Model\Table;

class BonNonTraite extends Table
{
	
    protected static $table = 'Tb_BonNonTraite';

    public static function save($numBon,$date,$observation,$delaiLivraison,$dateEntree,$TypeArticle,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [numBon] = ?,[dateEmission] = ?,[observationAg] = ?,[delaiLivraison] = ?,[dateEntree] = ?,[TypeArticle] = ? ,[idUser] = ? WHERE [idBonNonTraite] = ?';
            $param = array(htmlentities($numBon),htmlentities($date),htmlentities($observation),htmlentities($delaiLivraison),htmlentities($dateEntree),htmlentities($TypeArticle),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([numBon],[dateEmission],[observationAg],[delaiLivraison],[dateEntree],[TypeArticle],[idUser]) VALUES (?,?,?,?,?,?,?) ';
			$param = array(htmlentities($numBon),htmlentities($date),htmlentities($observation),htmlentities($delaiLivraison),htmlentities($dateEntree),htmlentities($TypeArticle),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationDir] = ? WHERE [idBonNonTraite] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourCon($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationControl] = ? WHERE [idBonNonTraite] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idBonNonTraite] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberBonNonTraite()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	// sur la periode 
	
	public static function numberBonNonTraiteAgence($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_BonNonTraite],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_BonNonTraite].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_BonNonTraite],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_BonNonTraite].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'En Cours       '";
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_BonNonTraite],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_BonNonTraite].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberBonNonTraiteAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_BonNonTraite],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_BonNonTraite].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine        '"; 
		return self::querySelect($sql);
        
    }
	public static function numberBonNonTraiteAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_BonNonTraite],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_BonNonTraite].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Annule         '";
		return self::querySelect($sql);
        
    }
	

}