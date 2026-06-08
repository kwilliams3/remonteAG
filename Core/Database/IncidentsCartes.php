<?php

namespace Core\Database;

use Core\Model\Table;

class IncidentsCartes extends Table
{
	
    protected static $table = 'Tb_IncidentsCartes';

    public static function save($dateEntree,$problemes,$actionsMenes,$observations,$delai,$typePb,$statut,$idUser,$idAgence,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[problemes] = ?,[actionsMenes] = ?,[observations] = ?,[delai] = ?,[typePb] = ?,[statut] = ?,[idUser] = ?,[idAgence] = ? WHERE [idIncidentsCartes] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($problemes),htmlentities($actionsMenes),htmlentities($observations),htmlentities($delai),htmlentities($typePb),htmlentities($statut),htmlentities($idUser),htmlentities($idAgence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[problemes],[actionsMenes],[observations],[delai],[typePb],[statut],[idUser],[idAgence]) VALUES (?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($problemes),htmlentities($actionsMenes),htmlentities($observations),htmlentities($delai),htmlentities($typePb),htmlentities($statut),htmlentities($idUser),htmlentities($idAgence));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourCcial($observationsCcial,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [commentaireCcial] = ? WHERE [idIncidentsCartes] = ?';
		$param = array(htmlentities($observationsCcial),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idIncidentsCartes] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	// pour le dashboard 
	
    public static function numberIncidentCarteByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentCarteEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentCarteNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentCarteTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberIncidentCarteAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }    

}