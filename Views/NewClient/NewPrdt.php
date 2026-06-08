<?php

namespace Core\Database;

use Core\Model\Table;

class NewPrdt extends Table
{
	
    protected static $table = 'Tb_NewPrdt';

    public static function save($dateEntree,$designation,$famille,$nomEmetteur,$idUser,$motivation,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[designation] = ?,[famille] = ?,[nomEmetteur] = ?,[idUser] = ?,[motivation] = ? WHERE [idNewPrdt] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($famille),htmlentities($nomEmetteur),htmlentities($idUser),htmlentities($motivation),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[designation],[famille],[nomEmetteur],[idUser],[motivation]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($famille),htmlentities($nomEmetteur),htmlentities($idUser),htmlentities($motivation));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourChef($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationChefLigne] = ? WHERE [idNewPrdt] = ?';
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
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'En Cours' OR [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Anuule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberNewPrdtAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Rupture] WHERE [dbo].[" . self::getTable() . "].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberNewPrdtAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Rupture] WHERE [dbo].[" . self::getTable() . "].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberNewPrdtAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Rupture] WHERE [dbo].[" . self::getTable() . "].idUser = ".$idUser." AND ([statut] = 'Anuule'";
		return self::querySelect($sql);
        
    }
	
	
	

}