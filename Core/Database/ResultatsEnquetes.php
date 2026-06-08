<?php

namespace Core\Database;

use Core\Model\Table;

class ResultatsEnquetes extends Table
{

    protected static $table = 'Tb_ResultatsEnquetes';
	
	
    public static function save($dateEntree,$observations,$pourcentageInterroges,$pourcentageSatisfaction,$documents,$idEnquete,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[observations] = ?,[pourcentageInterroges] = ?,[pourcentageSatisfaction] = ?,[documents] = ?,[idEnquete] = ? ,[idUser] = ? WHERE [idResultatsEnquetes] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($observations),htmlentities($pourcentageInterroges),htmlentities($pourcentageSatisfaction),htmlentities($documents),htmlentities($idEnquete),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[observations],[pourcentageInterroges],[pourcentageSatisfaction],[documents],[idEnquete],[idUser]) VALUES (?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($observations),htmlentities($pourcentageInterroges),htmlentities($pourcentageSatisfaction),htmlentities($documents),htmlentities($idEnquete),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function searchBy($id)
	{
		$sql = 'SELECT * FROM [dbo].[' . self::getTable() . '] WHERE [idEnquete] = ?';
		$param = array(htmlentities($id));
		return self::querySelect($sql, $param);
        
    }
}