<?php

namespace Core\Database;

use Core\Model\Table;

class Obseletes extends Table
{
	
    protected static $table = 'Tb_Obseletes';

    public static function save($codeArticle,$designation,$famille,$qtite,$dateEntree,$observation,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[qtiteObselete] = ?,[dateEntree] = ?,[observation] = ? ,[idUser] = ? WHERE [idObseletes] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($qtite),htmlentities($dateEntree),htmlentities($observation),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[qtiteObselete],[dateEntree],[observation],[idUser]) VALUES (?,?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($qtite),htmlentities($dateEntree),htmlentities($observation),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourCcial($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationCcial] = ? WHERE [idObseletes] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."' AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletes()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours       '";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine        ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule         ' ";
		return self::querySelect($sql);
        
    }
	
	// pour une periode
	
	public static function numberObseletesAgence($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Obseletes],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Obseletes].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Obseletes],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Obseletes].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'En Cours       '";
						
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Obseletes],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Obseletes].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Obseletes],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Obseletes].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine        '"; 
						
		return self::querySelect($sql);
        
    }
	public static function numberObseletesAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Obseletes],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Obseletes].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Annule         '";
		return self::querySelect($sql);
        
    }
	

}