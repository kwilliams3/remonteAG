<?php

namespace Core\Database;

use Core\Model\Table;

class Veille extends Table
{
	
    protected static $table = 'Tb_Veille';

    public static function save($codeArticle,$designation,$famille,$prixSRPC,$nomConcurrent,$prixConcurrent,$categorie,$dateEntree,$idUser,$observationAg,$typeVeille,$id = null)
    {	
	  
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[prixSRPC] = ?,[idConcurrent] = ?,[prixConcurrent] = ?,[categorie] = ? ,[dateEntree] = ? ,[idUser] = ?,[idProposVeille] = ? ,[observationAg] = ? WHERE [idVeille] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($prixSRPC),htmlentities($nomConcurrent),htmlentities($prixConcurrent),htmlentities($categorie),htmlentities($dateEntree),htmlentities($idUser),htmlentities($observationAg),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[prixSRPC],[idConcurrent],[prixConcurrent],[categorie],[dateEntree],[idUser],[typeVeille],[observationAg]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($prixSRPC),htmlentities($nomConcurrent),htmlentities($prixConcurrent),htmlentities($categorie),htmlentities($dateEntree),htmlentities($idUser),htmlentities($typeVeille),htmlentities($observationAg));
            return self::query($sql, $param);
        }
    }
	
	public static function numberVeilleByAg($famille,$agence)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [famille] = '".$famille."' AND  [idUser] = ".$agence;
		return self::querySelect($sql);
        
    }
	
	public static function miseJour($observation,$id)
		{
			$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ? WHERE [idVeille] = ?';
			$param = array(htmlentities($observation),htmlentities($id));
			return self::query($sql, $param);
			
		}
		
		public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idVeille] = ?';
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
	
	// Pour le nouveau dashboard
	
    public static function numberVeilleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }    
	
	
	// sur une periode 
	
		public static function numberAgenceVeille($idAgence,$begin,$end)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[Tb_Veille],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Veille].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
		
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Veille],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Veille].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					    AND [statut] = 'En Cours       '";
						
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Veille],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Veille].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					    AND [statut] IS NULL ";
						
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Veille],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Veille].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine        '"; 
						
		return self::querySelect($sql);
        
    }

	public static function numberVeilleAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Veille],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Veille].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					   AND [statut] = 'Annule        '";
					   
		return self::querySelect($sql);
        
    }
	
	// cette requete recupere les elements sur le mois en Cours
	
    public static function veilleMoisActuel()
    {
		$sql = "SELECT * FROM [". self::getTable() ."] WHERE MONTH(dateEntree) = MONTH(GETDATE())";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilleFam($famille)
    {
		$sql = " SELECT * FROM [dbo].[Tb_Veille] WHERE [famille] = '".$famille."'";
		
		return self::querySelect($sql);
        
    }

}