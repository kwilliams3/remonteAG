<?php

namespace Core\Database;

use Core\Model\Table;

class VisiteClt extends Table
{

    protected static $table = 'Tb_VisiteClt';

    public static function save($visite,$idUser,$dateEntree,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [visite] = ?,[idUser] = ?,[dateEntree]= ? WHERE [idVisiteClt] = ?';
            $param = array(htmlentities($visite),htmlentities($idUser),htmlentities($dateEntree),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([visite],[idUser],[dateEntree]) VALUES (?,?,?) ';
            $param = array(htmlentities($visite),htmlentities($idUser),htmlentities($dateEntree));
            return self::query($sql, $param);
        }
    }
	
	public static function oldCapDay($today,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }
	

}