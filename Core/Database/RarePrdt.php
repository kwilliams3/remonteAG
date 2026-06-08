<?php

namespace Core\Database;

use Core\Model\Table;

class RarePrdt extends Table
{
	
    protected static $table = 'Tb_RarePrdt';

    public static function save($dateEntree,$codeArticle,$designation,$famille,$nomEmetteur,$dateFin,$compteur,$idUser,$observation,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].['. self::getTable() .'] SET [dateEntree] = ?,[codeArticle] = ?,[designation] = ?,[famille] = ?,[nomEmetteur] = ?,[dateFinCondtmnt] = ?,[compteur] = ?,[idUser] = ?,[observation] = ? WHERE [idRarePrdt] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($nomEmetteur),htmlentities($dateFin), htmlentities($compteur),htmlentities($idUser),htmlentities($observation),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[nomEmetteur],[dateFinCondtmnt],[compteur],[idUser],[observation]) VALUES (?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($nomEmetteur),htmlentities($dateFin),htmlentities($compteur),htmlentities($idUser),htmlentities($observation));
            return self::query($sql, $param);
        }
    }
	
	public static function selectPeriod($debutDebut,$debutFin)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."' ORDER BY [idRarePrdt] DESC";
		return self::querySelect($sql);
        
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
	
	public static function numberNewPrdtAgence($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser;
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceNull($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberNewPrdtAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dbo].[". self::getTable() ."].idUser = ".$idUser." AND [statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	
	
	

}