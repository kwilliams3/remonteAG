<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Invendu90Jrs extends Table
{

    protected static $table = 'INVENDUS_90J';

    public static function searchInvendus90(){
		
        $sql = "SELECT * FROM [dbo].[90J_AGENCE_NEW]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	 public static function searchInvendus90Mag(){
		
        $sql = "SELECT * FROM [dbo].[90J_MAGASIN_NEW]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function searchArticle($site){
		
        $sql = "SELECT [CODE_X3],[CODE_SAGE],[DESIGNATION],[FAMILLE],[QTE_STOCK],[SITE],[MNT] FROM [dbo].[90J_AGENCE_NEW] WHERE [SITE] ='".$site."'";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function searchArticle500($site){
		
        $sql = "SELECT [CODE_X3],[CODE_SAGE],[DESIGNATION],[FAMILLE],[QTE_STOCK],[SITE],[MNT] FROM [dbo].[90_JRS_500] WHERE [SITE] ='".$site."'";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function searchArticleSol(){
		
        $sql = "SELECT DISTINCT top 3 [CODE_X3],[CODE_SAGE],[DESIGNATION],[FAMILLE] FROM [dbo].[90J_AGENCE_NEW] ";
        return self::querySelect($sql,null,true,'ERP');
    }
}
