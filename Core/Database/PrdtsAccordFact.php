<?php

namespace Core\Database;

use Core\Model\Table;

class PrdtsAccordFact extends Table
{

    protected static $table = 'Tb_PrdtsAccordFact';
    
    public static function save($dateEntree,$dateDebut,$dateFin,$codeArticle,$designation,$famille,$agence,$statut,$idPrdtRotationLent,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ? ,[dateDebut] = ?,[dateFin] = ?,[codeArticle] = ?,[designation] = ?,[famille] = ?,[agence] = ?,[statut] = ?,[idPrdtRotationLent] = ?,[idUser] = ? WHERE [idPrdtsAccordFact] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($agence),htmlentities($statut),htmlentities($idPrdtRotationLent),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateDebut],[dateFin],[codeArticle],[designation],[famille],[agence],[statut],[idPrdtRotationLent],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($agence),htmlentities($statut),htmlentities($idPrdtRotationLent),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function oldArticle($codex3,$begin,$end){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codex3."' AND [dateDebut] = '".$begin."' AND [dateFin] = '".$end."'";
        $param = array();
        return self::querySelect($sql,$param);
    }
    
    public static function SearchPrdtLent($id){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idPrdtRotationLent] = ".$id;
        $param = array();
        return self::querySelect($sql,$param);
    }
    
    // pour le dashboard 
	
    public static function numberPrdtsAccordFactByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsAccordFactEnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En cours  '";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsAccordFactNullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsAccordFactTermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine   ' AND [statut] = 'Archive   '";
		return self::querySelect($sql);
        
    }
	
	public static function numberPrdtsAccordFactAnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule    ' ";
		return self::querySelect($sql);
        
    }
	

}