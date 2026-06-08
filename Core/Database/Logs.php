<?php

namespace Core\Database;

use Core\Model\Table;

class Logs extends Table
{
	
    protected static $table = 'Tb_Logs';

    public static function save($dateEntree,$idUser,$idRubrique,$designation,$typeTrans,$modification)
    {
		$sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[idUser],[idRubrique],[designation],[typeTrans],[modification]) VALUES (?,?,?,?,?,?) ';
		$param = array(htmlentities($dateEntree),htmlentities($idUser),htmlentities($idRubrique),htmlentities($designation),htmlentities($typeTrans),htmlentities($modification));
		return self::query($sql, $param);
        
    }
	
	public static function SearchByIdUser($idUser)
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] WHERE [idUser] = ".$idUser;
		return self::querySelect($sql);
        
    }
	
	public static function SearchByRubrique($rubrique)
    {
		$sql = "SELECT * FROM [dbo].[" . self::getTable() . "] WHERE [designation] = '".$rubrique."'";
		return self::querySelect($sql);
        
    }
	
	
	

}