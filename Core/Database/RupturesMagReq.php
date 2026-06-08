<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class RupturesMagReq extends Table
{

    protected static $table = 'LISTING ARTICLE SITE STOCK';

   
	public static function RupturesMagM100(){
		
        $sql = "SELECT [REFERENCE]
					  ,[DESIGNATION]
					  ,[FAMILLE]
					  ,[Magasin]
					  ,[QUANTITE VENDUE MENSUELLE]
					  ,[DATE DERNIER RECEPT]
					  ,[DERNIERE RECEPTION]
					  ,[QTE EN PRODUCTION]
					  ,[STOCK_Total_DATE]
			  FROM [dbo].[RUPTURE_MAGASIN_CENTRAL_M100]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function RupturesMagM120(){
		
        $sql = "SELECT *
				  FROM [dbo].[RUPTURE_MAGASIN_CENTRAL_M120]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function RupturesMagPk5(){
		
        $sql = "SELECT *
			  FROM [dbo].[RUPTURE_MAGASIN_CENTRAL_PK5]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	public static function RupturesMagM20(){
		
        $sql = "SELECT *
			  FROM [dbo].[RUPTURE_MAGASIN_CENTRAL_M20]";
        return self::querySelect($sql,null,true,'ERP');
    }
	
	
}
