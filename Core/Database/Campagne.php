<?php

namespace Core\Database;

use Core\Model\Table;

class Campagne extends Table
{
	
    protected static $table = 'Tb_Campagne';

    public static function save($dateEntree,$codePromo,$categorie,$article,$principe,$agencesConcernes,$dateDebut,$dateFin,$objectif,$but,$portee,$noteImportante,$type,$gagetsCamp,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[codePromo] = ?,[categorie] = ?,[code_designation_famille] = ?,[principe] = ?,[agencesConcernes] = ?,[dateDebut] = ?,[dateFin] = ?,[objectif] = ?,[but] = ?,[portee] = ?,[noteImportante] = ?,[type] = ?, [gagetsCamp] = ?,[idUser] = ? WHERE [idCampagne] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codePromo),htmlentities($categorie),htmlentities($article),htmlentities($principe),htmlentities($agencesConcernes),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($objectif),htmlentities($but),htmlentities($portee),htmlentities($noteImportante),htmlentities($type),htmlentities($gagetsCamp),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codePromo],[categorie],[code_designation_famille],[principe],[agencesConcernes],[dateDebut],[dateFin],[objectif],[but],[portee],[noteImportante],[type],[gagetsCamp],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($codePromo),htmlentities($categorie),htmlentities($article),htmlentities($principe),htmlentities($agencesConcernes),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($objectif),htmlentities($but),htmlentities($portee),htmlentities($noteImportante),htmlentities($type),htmlentities($gagetsCamp),htmlentities($idUser));
           
			return self::query($sql, $param);
        }
    }
	
	public static function miseJourChef($observations,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ? WHERE [idCampagne] = ?';
		$param = array(htmlentities($observations),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$appreciation,$observations,$impactPromo,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ?, [appreciation] = ?, [observation] = ?, [impactPromo] = ? WHERE [idCampagne] = ?';
		$param = array(htmlentities($statut),htmlentities($appreciation),htmlentities($observations),htmlentities($impactPromo),htmlentities($id));
		return self::query($sql, $param);
        
    
	}
	
	public static function miseJourPVValidation($pvValidation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [pvValidation] = ? WHERE [idCampagne] = ?';
		$param = array(htmlentities($pvValidation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function LastCampagne()
    {
		$sql = 'SELECT MAX([idCampagne]) AS last FROM [dbo].['.self::getTable().']';
		return self::querySelect($sql);
    }
	
	public static function numberPromotions()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionsEnCours()
    {
		$date = date('d-m-Y');
		$today = date("Y-m-d h:m:s");
		
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateFin] >= '".$today."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberPromotionsTermine()
    {
		$date = date('d-m-Y');
		$today = date("Y-m-d h:m:s");
		
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateFin] <= '".$today."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceNull($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND OR [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	
	public static function numberObseletesAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND ([statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	

}