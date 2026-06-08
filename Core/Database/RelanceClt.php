<?php

namespace Core\Database;

use Core\Model\Table;

class RelanceClt extends Table
{
	
    protected static $table = 'Tb_RelanceClt';

    public static function save($dateEntree,$nomClient,$nomVendeur,$motifRelance,$observationVendeur,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ? ,[nomClient] = ?,[nomVendeur] = ?,[motifRelance] = ?, [observationVendeur] = ?, [idUser] = ? WHERE [idRelanceClt] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($nomClient),htmlentities($nomVendeur),htmlentities($motifRelance),htmlentities($observationVendeur),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree] ,[nomClient],[nomVendeur],[motifRelance],[observationVendeur],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($nomClient),htmlentities($nomVendeur),htmlentities($motifRelance),htmlentities($observationVendeur),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourGesnat($numeroFacture,$montantFacture,$observationClient,$observationVendeur,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [numeroFacture]  = ? ,[montantFacture] = ? ,[observationClient] = ? ,[observationVendeur] = ? WHERE [idRelanceClt] = ?';
		$param = array(htmlentities($numeroFacture),htmlentities($montantFacture),htmlentities($observationClient),htmlentities($observationVendeur),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
      public static function miseJourCCIAL($observationCcial,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationCcial] = ? WHERE [idRelanceClt] = ?';
		$param = array(htmlentities(htmlentities($observationCcial),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idRelanceClt] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberRuptures()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[Tb_RelanceClt]";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'En Cours' OR [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[" . self::getTable() . " WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	public static function numberRuptureAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	public static function numberRuptureAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[" . self::getTable() . "] WHERE [dbo].[Tb_Rupture].idUser = ".$idUser." AND ([statut] = 'Anuule'";
		return self::querySelect($sql);
        
    }
	
	
	

}