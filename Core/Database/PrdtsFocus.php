<?php

namespace Core\Database;

use Core\Model\Table;

class PrdtsFocus extends Table
{
	
    protected static $table = 'Tb_PrdtsFocus';
	
	/* [idPrdtsFocus]
      ,[codeX3]
      ,[designation]
      ,[famille]
      ,[observations]
      ,[dateEntree] */ 

    public static function save($codeArticle,$designation,$famille,$observation,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeX3] = ?,[designation] = ?,[famille] = ?,[observations] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idPrdtsFocus] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($observation),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeX3],[designation],[famille],[observations],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($observation),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeX3] = '".$codeArt."' AND ([statut] = 'En Cours' OR [statut] IS NULL)";
		return self::querySelect($sql);
        
    }

}