<?php

namespace Core\Database;

use Core\Model\Table;

class SecuriteConso extends Table
{

    protected static $table = 'Tb_SecuriteConso';
	
	/* [codeArticle] ,[designation] ,[stockCritique],[stockMin],[stockMax]  */

    public static function save($codeArticle,$designation,$stockCritique,$stockMin,$stockMax,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticle] = ?,[designation] = ?,[stockCritique] = ?,[stockMin] = ?,[stockMax] = ? WHERE [idSecuriteConso] = ?';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($stockCritique),htmlentities($stockMin),htmlentities($stockMax),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticle],[designation],[stockCritique],[stockMin],[stockMax]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($codeArticle),htmlentities($designation),htmlentities($stockCritique),htmlentities($stockMin),htmlentities($stockMax));
            return self::query($sql, $param);
        }
    }
	
	public static function searchArticle($codeArt)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [codeArticle] = '".$codeArt."'";
		return self::querySelect($sql);
        
    }
	
	
}

