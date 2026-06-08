<?php

namespace Core\Database;

use Core\Model\Table;

class OT extends Table
{
	
    protected static $table = 'Tb_OT';
	
    public static function save($dateEntree,$dateDebut,$dateFin,$description,$rubrique,$numDS,$numOT,$superviseur,$pilotes,$pieceJointes,$butOT,$nomSuperviseur,$idUser,$numeroLot = null,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[dateDebut] = ?,[dateFin] = ?,[description] = ?,[rubrique] = ?,[numDS] = ?,[pilotes] = ?,[numOT] = ?,[superviseur] = ?,[butOT] = ?,[nomSuperviseur] = ?,[idUser] = ? WHERE [idOT] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($description),htmlentities($rubrique),htmlentities($numDS),htmlentities($pilotes),htmlentities($numOT),htmlentities($superviseur),htmlentities($butOT),htmlentities($nomSuperviseur),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else if (isset($numeroLot)) {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateDebut],[dateFin],[description],[rubrique],[numDS],[pilotes],[numOT],[superviseur],[pieceJointes],[butOT],[nomSuperviseur],[numeroLot],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($description),htmlentities($rubrique),htmlentities($numDS),htmlentities($pilotes),htmlentities($numOT),htmlentities($superviseur),htmlentities($pieceJointes),htmlentities($butOT),htmlentities($nomSuperviseur),htmlentities($numeroLot),htmlentities($idUser));
           
			return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateDebut],[dateFin],[description],[rubrique],[numDS],[pilotes],[numOT],[superviseur],[pieceJointes],[butOT],[nomSuperviseur],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($description),htmlentities($rubrique),htmlentities($numDS),htmlentities($pilotes),htmlentities($numOT),htmlentities($superviseur),htmlentities($pieceJointes),htmlentities($butOT),htmlentities($nomSuperviseur),htmlentities($idUser));
           
			return self::query($sql, $param);
        }
    }
	
	public static function miseJourCcial($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ? WHERE [idOT] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourAgence($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [commentaires] = ? WHERE [idOT] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idOT] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberOT()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[".self::getTable()."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberOTEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[".self::getTable()."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberOTTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[".self::getTable()."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberOTNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberOTAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[".self::getTable()."] WHERE [statut] = 'Anuule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[".self::getTable()."] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberRuptureAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[".self::getTable()."] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberRuptureAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[".self::getTable()."] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'Anuule'";
		return self::querySelect($sql);
        
    }
	
	
	

}