<?php

namespace Core\Database;

use Core\Model\Table;

class Veilles2080 extends Table
{

    protected static $table = 'Tb_Vielles2080';

    public static function save($dateEntree,$codex3,$designation,$famille,$familleDetail,$priorite,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ? ,[codex3] = ? ,[designation] = ?,[famille] = ?,[familleDetail] = ?,[priorite] = ? WHERE [idVielles2080] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codex3),htmlentities($designation),htmlentities($famille),htmlentities($familleDetail),htmlentities($priorite),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codex3],[designation] ,[famille] ,[familleDetail] ,[priorite] ) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($codex3),htmlentities($designation),htmlentities($famille),htmlentities($familleDetail),htmlentities($priorite));
            return self::query($sql, $param);
        }
    }
	
	public static function oldArticle($codex3){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codex3] = '".$codex3."'";
        $param = array();
        return self::querySelect($sql,$param);
    }
	
    
    // pour le dashboard 
	
    public static function numberVeilles2080ByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."'";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilles2080EnCoursByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'En Cours'";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilles2080NullByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] IS NULL OR [statut] = '               ' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilles2080TermineByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Termine' ";
		return self::querySelect($sql);
        
    }
	
	public static function numberVeilles2080AnnuleByPeriod($dateDebut,$dateFin)
    {
		$sql = " SELECT COUNT(*) FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$dateDebut."' AND '".$dateFin."' AND [statut] = 'Annule' ";
		return self::querySelect($sql);
        
    }    
	
    
    

}