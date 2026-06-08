<?php

namespace Core\Database;

use Core\Model\Table;

class Arrivage extends Table
{

    protected static $table = 'Tb_Arrivage';
	
	/* [codeArticle],[famille] ,[designation],[qtite],[dateProbaleArrivee],[dateEntree],[idUser],[observationsAchat]  */

    public static function save($dateEntree,$codeX3,$code,$designation,$famille,$qtiteArrivage,$observations,$dateProbable,$statut,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeX3] = ?,[codeArticle] = ?,[famille] = ?,[designation] = ?,[qtite] = ?,[dateProbaleArrivee] = ?,[dateEntree] = ?,[statut] = ?,[idUser] = ?,[observationsAchat] = ? WHERE [idArrivage] = ?';
            $param = array(htmlentities($codeX3),htmlentities($code),htmlentities($famille),htmlentities($designation),htmlentities($qtiteArrivage),htmlentities($dateProbable),htmlentities($dateEntree),htmlentities($statut),htmlentities($idUser),htmlentities($observations),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeX3],[codeArticle],[famille],[designation],[qtite],[dateProbaleArrivee],[dateEntree],[statut],[idUser],[observationsAchat]) VALUES (?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($codeX3),htmlentities($code),htmlentities($famille),htmlentities($designation),htmlentities($qtiteArrivage),htmlentities($dateProbable),htmlentities($dateEntree),htmlentities($statut),htmlentities($idUser),htmlentities($observations));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourArrivage($statut,$observationsArrivage,$dateEffectiveArrivee,$id)
    {  
														 // [statut],[observationsArrivage],[dateEffectiveArrivee]
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ?,[observationsArrivage] = ?,[dateEffectiveArrivee] = ? WHERE [idArrivage] = ?';
		$param = array(htmlentities($statut),htmlentities($observationsArrivage),htmlentities($dateEffectiveArrivee),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function searchArticleArrivage($statut,$codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeX3] = '".$codeArt."' AND [statut] = '".$statut."'";
		return self::querySelect($sql);
        
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."'";
		return self::querySelect($sql);
        
    }
	
	public static function oldArticle($codex3){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeX3] = '".$codex3."' AND [statut] = 'En cours  '";
        $param = array();
        return self::querySelect($sql,$param);
    }

	
}

