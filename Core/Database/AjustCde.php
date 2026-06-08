<?php

namespace Core\Database;

use Core\Model\Table;

class Ajustcde extends Table
{

    protected static $table = 'Tb_Ajustcde';

    public static function save($dateEntree,$code,$designation,$famille,$ventes3Mois,$qtiteProd,$qtiteAjust,$motifAjust,$pilote,$qtiteReajuter,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[code] = ?,[designation] = ?,[famille] = ?,[ventes3Mois] = ?,[qtiteProd] = ?,[qtiteAjust] = ?,[motifAjust] = ?,[pilote] = ?,[qtiteReajuster] = ?,[idUser] = ? WHERE [idAjustCde] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($code),htmlentities($designation),htmlentities($famille),htmlentities($ventes3Mois),htmlentities($qtiteProd),htmlentities($qtiteAjust),htmlentities($motifAjust),htmlentities($pilote),htmlentities($qtiteReajuter),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[code],[designation],[famille],[ventes3Mois],[qtiteProd],[qtiteAjust],[motifAjust],[pilote],[qtiteReajuster],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($code),htmlentities($designation),htmlentities($famille),htmlentities($ventes3Mois),htmlentities($qtiteProd),htmlentities($qtiteAjust),htmlentities($motifAjust),htmlentities($pilote),htmlentities($qtiteReajuter),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [code] = '".$codeArt."' AND ([statut] = 'En Cours  ' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	
	
	public static function miseJourAchat($bonCmdImport,$observation,$id)
		{
			$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [bonCmdImport] = ?, [commentaireAchat] = ? WHERE [idAjustCde] = ?';
			$param = array(htmlentities($bonCmdImport),htmlentities($observation),htmlentities($id));
			return self::query($sql, $param);
			
		}
		
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idAjustCde] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function numberAjustCde()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeEnCours()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeNull()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeTermine()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeAnnule()
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }
	
	// POUR LE DASHBORD 
	
   public static function numberAjustCdeByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }    
	
	
	// sur une periode
	
		public static function numberAgenceAjustCde($idAgence,$begin,$end)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[Tb_Ajustcde],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Ajustcde].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence;
						
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeAgenceCours($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Ajustcde],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Ajustcde].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'En Cours  '";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeAgenceNull($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Ajustcde],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Ajustcde].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					    AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberAjustCdeAgenceTermine($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Ajustcde],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Ajustcde].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
						AND [statut] = 'Termine   '"; 
						
		return self::querySelect($sql);
        
    }
	public static function numberAjustCdeAgenceAnnule($idAgence,$begin,$end)
    {
		$sql = "SELECT COUNT(*) FROM [dbo].[Tb_Ajustcde],[dbo].[Tb_User],[dbo].[Tb_Agence] 
						WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' 
						AND [Tb_Ajustcde].[idUser] = [Tb_User].[idUser] 
						AND [Tb_Agence].[idAgence] = [Tb_User].[agence]
						AND [Tb_Agence].[idAgence] = ".$idAgence." 
					    AND [statut] = 'Annule    '";
						
		return self::querySelect($sql);
        
    }
	
}

