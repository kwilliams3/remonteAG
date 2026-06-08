<?php

namespace Core\Database;

use Core\Model\Table;

class ArticlesPacks extends Table
{  
    protected static $table = 'Tb_ArticlesPacks';
    

    public static function save($codeX3Article,$codeSageArticle,$designation,$famille,$qtite,$idPack,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeX3Article] = ?, [codeSageArticle] = ?, [designation] = ?, [famille] = ?, [qtite] = ?, [idPack] = ? WHERE [idArticlesPacks] = ?';
            $param = array(htmlentities($codeX3Article),htmlentities($codeSageArticle),htmlentities($designation),htmlentities($famille),htmlentities($qtite),htmlentities($idPack),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeX3Article], [codeSageArticle], [designation], [famille], [qtite], [idPack]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($codeX3Article),htmlentities($codeSageArticle),htmlentities($designation),htmlentities($famille),htmlentities($qtite),htmlentities($idPack));
            return self::query($sql, $param);
        }
    }
    
    public static function searchByPack($id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idPack] = ".$id;
        return self::querySelect($sql);
        
    }
    
}