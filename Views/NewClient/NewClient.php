<?php

namespace Core\Database;

use Core\Model\Table;

class NewClient extends Table
{
	
    protected static $table = 'Tb_NewClient';

    public static function save($dateEntree,$nomClient,$categorie,$pieceIdentity,$motivation,$telephone,$email,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[nomClient] = ?,[categorie] = ?,[pieceIdentity] = ?,[motivation] = ?,[telephone] = ?,[email] = ?,[idUser] = ? WHERE [idNewClient] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($nomClient),htmlentities($categorie),htmlentities($pieceIdentity),htmlentities($motivation),htmlentities($telephone),htmlentities($email),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[nomClient],[categorie],[pieceIdentity],[motivation],[telephone],[email],[idUser]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($nomClient),htmlentities($categorie),htmlentities($pieceIdentity),htmlentities($motivation),htmlentities($telephone),htmlentities($email),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourCG($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationCG] = ? WHERE [idNewClient] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idNewClient] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberNewClient()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "]";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'En Cours' OR [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Anuule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberNewClientAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberNewClientAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'Anuule'";
		return self::querySelect($sql);
        
    }
	
	
	

}