<?php

namespace Core\Database;

use Core\Model\Table;

class IncidentMoyens extends Table
{

    protected static $table = 'Tb_IncidentMoyens';

    public static function save($probleme,$actions,$delai,$observation,$statut,$typeIncidents,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
			//   [probleme],[actions],[delai],[observation],[dateEntree],[idUser],[observationPlus],[statut],[observationSup],[TypeIncidents] 
			
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [probleme] = ?,[actions] = ?,[delai] = ?,[observation] = ?,[statut] = ?,[TypeIncidents] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idIncidentMoyens] = ?';
            $param = array(htmlentities($probleme),htmlentities($actions),htmlentities($delai),htmlentities($observation),htmlentities($statut),htmlentities($typeIncidents),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([probleme],[actions],[delai],[observation],[statut],[TypeIncidents],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($probleme),htmlentities($actions),htmlentities($delai),htmlentities($observation),htmlentities($statut),htmlentities($typeIncidents),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationPlus] = ? WHERE [idIncidentMoyens] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourSup($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationSup] = ? WHERE [idIncidentMoyens] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idIncidentMoyens] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	
	// pour le dashboard 
	
    public static function numberIncidentMoyensByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentMoyensEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentMoyensNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentMoyensTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentMoyensAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }    
	

}