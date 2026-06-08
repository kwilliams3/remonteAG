<?php

namespace Core\Database;

use Core\Model\Table;

class ReponsesPlaques extends Table
{

    protected static $table = 'Tb_ReponsesPlaques';
	
    public static function save($idAgence,$codeArticle,$designation,$famille,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [idAgence] = ? ,[codeArticle] = ?,[designation] = ?,[famille] = ? ,[idUser] = ? WHERE [idReponsesPlaques] = ?';
            $param = array(htmlentities($idAgence),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([idAgence] ,[codeArticle],[designation],[famille],[idUser]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($idAgence),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function compareAgence($idAgence,$codeArticle)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idAgence] = ".$idAgence." AND [codeArticle] = '".$codeArticle."'";
		return self::querySelect($sql);
        
    }
	
	public static function compareByAgence($idAgence)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idAgence] = ".$idAgence;
		return self::querySelect($sql);
        
    }
	
}