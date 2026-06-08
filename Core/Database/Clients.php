<?php

namespace Core\Database;

use Core\Model\Session;
use Core\Model\Table;

class Clients extends Table
{

    protected static $table = 'LISTE_CLIENT';

    public static function searchClient(){
		
        $sql = "SELECT TOP 690 * FROM [dbo].[LISTE_CLIENT] WHERE [NOM] NOT LIKE '%[~,@,#,$,%,&,*,(,),.,!,Ã½,0-9]%'";
		return self::querySelect($sql,null,true,'ERP');
		
    }
	
}
