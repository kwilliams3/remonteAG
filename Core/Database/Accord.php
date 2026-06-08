<?php

namespace Core\Database;

use Core\Model\Table;

class Accord extends Table
{

    protected static $table = 'Tb_Accord';
	
	// ,[idPrdtsAccordFact] ,[typeAccord]

    public static function save($codeArticle,$designation,$pilote,$client,$prixGrosActuel,$prixDemiGrosActuel,$prixSouhaite,$motivationVendeur,$dateEntree,$idUser,$idPrdtsAccordFact,$typeAccord,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[pilote] = ?,[client] = ?,[prixGrosActuel] = ?,[prixDemiGrosActuel] = ?,[prixSouhaite] = ?,[motivationVendeur] = ?,[dateEntree] = ?,[idUser] = ?,[idPrdtsAccordFact] = ?,[typeAccord] = ? WHERE [idAccord] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($pilote),htmlentities($client),htmlentities($prixGrosActuel),htmlentities($prixDemiGrosActuel),htmlentities($prixSouhaite),htmlentities($motivationVendeur),htmlentities($dateEntree),htmlentities($idUser),htmlentities($idPrdtsAccordFact),htmlentities($typeAccord),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[pilote],[client],[prixGrosActuel],[prixDemiGrosActuel],[prixSouhaite],[motivationVendeur],[dateEntree],[idUser],[idPrdtsAccordFact],[typeAccord]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($pilote),htmlentities($client),htmlentities($prixGrosActuel),htmlentities($prixDemiGrosActuel),htmlentities($prixSouhaite),htmlentities($motivationVendeur),htmlentities($dateEntree),htmlentities($idUser),htmlentities($idPrdtsAccordFact),htmlentities($typeAccord));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourAgence($prixValide,$valideur,$observation,$id)
    {
	  
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [prixValide] = ?, [valideur] = ?, [observation] = ? WHERE [idAccord] = ?';
		$param = array(htmlentities($prixValide),htmlentities($valideur),htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourCcial($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationCcial] = ? WHERE [idAccord] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idAccord] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberAccord()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule         ' ";
		return self::querySelect($sql);
        
    }
	
	// POUR LE DASHBOARD
	
    public static function numberAccordByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule         ' ";
		return self::querySelect($sql);
        
    }   
	
	
	// Sur une periode 
	
	public static function numberAccordAgence($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Accord],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Accord].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Accord],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Accord].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'En Cours       ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAccordAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Accord],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Accord].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	public static function numberAccordAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Accord],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Accord].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					AND [statut] = 'Termine        '"; 
		return self::querySelect($sql);
        
    }
	public static function numberAccordAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Accord],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Accord].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Annule         '";
		return self::querySelect($sql);
        
    }
	

}