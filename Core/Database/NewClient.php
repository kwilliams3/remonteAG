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
	
	public static function miseJourCcial($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationCcial] = ? WHERE [idNewClient] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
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
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	// Sur une periode
	
		public static function numberAgenceNewClient($idAgence,$begin,$end)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[Tb_NewClient],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewClient].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
						
		return self::querySelect($sql);
        
    }
	
	public static function numberNewClientAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewClient],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewClient].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'En Cours  '";
						
		return self::querySelect($sql);
        
    }
	public static function numberNewClientAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewClient],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewClient].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND  [statut] IS NULL";
						
		return self::querySelect($sql);
        
    }
	public static function numberNewClientAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewClient],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewClient].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine   '"; 
		return self::querySelect($sql);
        
    }
	public static function numberNewClientAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewClient],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewClient].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Annule    '";
		return self::querySelect($sql);
        
    }
	
	// cette requete recupere les elements sur le mois en Cours
	
    public static function newClientMoisActuel()
    {
		$sql = "SELECT * FROM [". self::getTable() ."] WHERE MONTH(dateEntree) = MONTH(GETDATE())";
		return self::querySelect($sql);
        
    }
	

}