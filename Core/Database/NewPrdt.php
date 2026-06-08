<?php

namespace Core\Database;

use Core\Model\Table;

class NewPrdt extends Table
{
	
    protected static $table = 'Tb_NewPrdt';

    public static function save($dateEntree,$designation,$famille,$nomEmetteur,$idUser,$motivation,$imagePrdt,$caracteristiques,$qtiteCmd,$clientsPotentiel,$prixVenteCompetitif,$veille,$bonCde,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].['. self::getTable() .'] SET [dateEntree] = ?,[designation] = ?,[famille] = ?,[nomEmetteur] = ?,[idUser] = ?,[motivation] = ? ,[imagePrdt] = ?, [caracteristiques] = ?,[qtiteCmd] = ?,[clientsPotentiel] = ?,[prixVenteCompetitif] = ?,[veille] = ?,[bonCde] = ? WHERE [idNewPrdt] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($famille),htmlentities($nomEmetteur),htmlentities($idUser),htmlentities($motivation),htmlentities($imagePrdt),htmlentities($caracteristiques),htmlentities($qtiteCmd),htmlentities($clientsPotentiel),htmlentities($prixVenteCompetitif),htmlentities($veille),htmlentities($bonCde),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[designation],[famille],[nomEmetteur],[idUser],[motivation],[imagePrdt],[caracteristiques],[qtiteCmd],[clientsPotentiel],[prixVenteCompetitif],[veille],[bonCde]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($famille),htmlentities($nomEmetteur),htmlentities($idUser),htmlentities($motivation),htmlentities($imagePrdt),htmlentities($caracteristiques),htmlentities($qtiteCmd),htmlentities($clientsPotentiel),htmlentities($prixVenteCompetitif),htmlentities($veille),htmlentities($bonCde));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourChef($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationChefLigne] = ? WHERE [idNewPrdt] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	public static function miseJourAchat($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationAchat] = ? WHERE [idNewPrdt] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idNewPrdt] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberNewPrdt()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "]";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
    public static function numberNewPrdtByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }    
	
	
	// Pour une periode 
	
	public static function numberNewPrdtAgence($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewPrdt],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewPrdt].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewPrdt],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewPrdt].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'En Cours  '";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewPrdt],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewPrdt].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewPrdt],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewPrdt].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine   '"; 
		return self::querySelect($sql);
        
    }
	public static function numberNewPrdtAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_NewPrdt],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_NewPrdt].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	
	
	

}