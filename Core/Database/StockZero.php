<?php

namespace Core\Database;

use Core\Model\Table;

class StockZero extends Table
{
	
    protected static $table = 'Tb_StockZero';
	

    public static function save($dateEntree,$codeArticle,$designation,$famille,$observations,$idUser,$statut,$validation,$idPrdtRotationLent,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[codeArticle] = ?,[designation] = ?,[famille] = ?,[observations] = ?,[idUser] = ?,[statut] = ?,[validation] = ?,[idPrdtRotationLent] = ? WHERE [idStockZero] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($observations),htmlentities($idUser),htmlentities($statut),htmlentities($validation),htmlentities($idPrdtRotationLent),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[observations],[idUser],[statut],[validation],[idPrdtRotationLent]) VALUES (?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($observations),htmlentities($idUser),htmlentities($statut),htmlentities($validation),htmlentities($idPrdtRotationLent));
            return self::query($sql, $param);
        }
    }
	
	public static function SearchPrdtLent($id){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idPrdtRotationLent] = ".$id;
        $param = array();
        return self::querySelect($sql,$param);
    }
	
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idStockZero] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	
	public static function miseJourValidation($id,$validation)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [validation] = ? WHERE [idStockZero] = ?';
		$param = array(htmlentities($validation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."' AND ([statut] = 'En cours  ' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }

}