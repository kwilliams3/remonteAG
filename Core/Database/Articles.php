<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Articles extends Table
{

    protected static $table = 'Tb_Articles';

    public static function searchArticle(){
		
        $sql = "SELECT * FROM [dbo].[Tb_Articles]";
        return self::querySelect($sql,null);
    }
	
	public static function truncateArticle(){
		
        $sql = "TRUNCATE TABLE [dbo].[Tb_Articles]";
        return self::querySelect($sql,null);
    }
	
	public static function searchFamille(){
		
        $sql = "SELECT distinct [FAMILLE] FROM [dbo].[Tb_Articles]";
        return self::querySelect($sql,null);
    }
	
	   public static function searchSingleArticle($code){
		
        $sql = "SELECT * FROM [dbo].[Tb_Articles] WHERE [CODE] LIKE '".$code."' OR [CODE_SAGE] LIKE '".$code."'";
        return self::querySelect($sql,null);
    }
	
	public static function allArticles()
    {
		$sql = "SELECT * FROM [dbo].[ARTICLE_PRIX]";
		  return self::querySelect($sql,null,true,'ERP');
        
    }
	//[FAMILLE] ,[DATE_CREA],[DESIGNATION],[CODE],[CODE_SAGE] ,[PRIXGROS],[PRIXDEMIGROS]
	
	public static function save($famille,$date,$designation,$code,$codesage,$prixgros,$prixdemigros)
    {
        $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([FAMILLE],[DATE_CREA],[DESIGNATION],[CODE],[CODE_SAGE],[PRIXGROS],[PRIXDEMIGROS]) VALUES (?,?,?,?,?,?,?) ';
		//$param = array(htmlentities($famille),htmlentities($date),htmlentities($designation),htmlentities($code),htmlentities($codesage),(int)$prixgros,(int)$prixdemigros);
		$param = array(htmlentities($famille,ENT_SUBSTITUTE | ENT_IGNORE,'UTF-8'),htmlentities($date),htmlentities($designation,ENT_SUBSTITUTE | ENT_IGNORE,'UTF-8'),htmlentities($code),htmlentities($codesage),htmlentities($prixgros),htmlentities($prixdemigros));
		return self::query($sql, $param);
       
    }
	
}
