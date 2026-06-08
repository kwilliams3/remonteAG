<?php

namespace Core\Database;

use Core\Model\Table;

class Solution90Jrs extends Table
{

    protected static $table = 'Tb_Solution90Jrs';

    public static function save($codeArticle,$designation,$famille,$solution,$dateEntree,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle]  = ? ,[designation]  = ?  ,[famille] = ? ,[solution] = ? ,[dateEntree] = ? WHERE [idSolution90Jrs] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($solution),htmlentities($dateEntree),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[famille],[solution],[dateEntree]) VALUES (?,?,?,?,?) ';
			$param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($solution),htmlentities($dateEntree));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idSolution90Jrs] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	
}