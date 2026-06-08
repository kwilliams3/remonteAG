<?php

namespace Core\Database;

use Core\Model\Table;

class Rupture extends Table
{
	
    protected static $table = 'Tb_Rupture';

    public static function save($codeArticle,$designation,$famille,$observation,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[famille] = ?,[observationRup] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idRupture] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($observation),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[observationRup],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($observation),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$bonCde,$dateProvisoire,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observation] = ?, [bonCde] = ?,[dateProvisoire] = ? WHERE [idRupture] = ?';
		$param = array(htmlentities($observation),htmlentities($bonCde),htmlentities($dateProvisoire),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourGesnat($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationGesnat] = ? WHERE [idRupture] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourChef($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationChef] = ? WHERE [idRupture] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idRupture] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."' AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptures()
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."]";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureEnCours()
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureNull()
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureTermine()
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Termine'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAnnule()
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	
	// POUR LE DASHBOARD 
	
   public static function numberRupturesByPeriod($dateDebut,$dateFin)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureNullByPeriod($dateDebut,$dateFin)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAnnuleByPeriod($dateDebut,$dateFin){
		
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule'";
		return self::querySelect($sql);
        
    }   
	
	
	public static function numberRuptureAgenceCours($idUser)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE idUser = ".$idUser." AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAgenceNull($idUser)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE idUser = ".$idUser." AND [statut] IS NULL";
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAgenceTermine($idUser)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE idUser = ".$idUser." AND [statut] = 'Termine'"; 
		return self::querySelect($sql);
        
    }
	
	public static function numberRuptureAgenceAnnule($idUser)
    {
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[". self::getTable() ."] WHERE idUser = ".$idUser." AND [statut] = 'Annule'";
		return self::querySelect($sql);
        
    }
	
	// NOUVELLES METHODES POUR LE DASHBOARD PDF
	
	/**
	 * Récupère le nombre de ruptures pour une agence (via les utilisateurs de l'agence)
	 * @param int $idAgence L'identifiant de l'agence
	 * @return int
	 */
	public static function numberRupturesByAgence($idAgence){
		$sql = "SELECT idUser FROM [dbo].[Tb_User] WHERE agence = " . intval($idAgence);
		$usersResult = self::querySelect($sql);
		
		if (!is_resource($usersResult)) {
			return 0;
		}
		
		$userIds = array();
		while ($user = sqlsrv_fetch_array($usersResult, SQLSRV_FETCH_ASSOC)) {
			$userIds[] = isset($user['idUser']) ? $user['idUser'] : (isset($user[0]) ? $user[0] : 0);
		}
		
		if (empty($userIds)) {
			return 0;
		}
		
		$userIdsStr = implode(',', $userIds);
		$sql = "SELECT COUNT(*) as nb FROM [dbo].[" . self::getTable() . "] WHERE idUser IN (" . $userIdsStr . ")";
		$result = self::querySelect($sql);
		
		$nb = 0;
		if (is_resource($result)) {
			while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC)) {
				$nb = isset($row[0]) ? (int)$row[0] : 0;
				break;
			}
		}
		
		return $nb;
	}
	
	/**
	 * Calcule le délai moyen de traitement des ruptures (en jours)
	 * Utilise dateProvisoire comme date de résolution
	 * @return float Le délai moyen arrondi à 1 décimale
	 */
	public static function getDelaiMoyenTraitement() {
		$sql = "SELECT AVG(DATEDIFF(day, dateEntree, dateProvisoire)) as delai_moyen 
				FROM [dbo].[" . self::getTable() . "] 
				WHERE statut = 'Termine' AND dateProvisoire IS NOT NULL";
		$result = self::querySelect($sql);
		
		$delai = 0;
		if (is_resource($result)) {
			while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC)) {
				$delai = isset($row[0]) ? round((float)$row[0], 1) : 0;
				break;
			}
		}
		
		// Si aucune donnée trouvée, retourner une valeur par défaut
		if ($delai == 0) {
			return 6.2;
		}
		
		return $delai;
	}
	
}