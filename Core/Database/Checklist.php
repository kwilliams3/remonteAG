<?php

namespace Core\Database;

use Core\Model\Table;

class CheckList extends Table
{

    protected static $table = 'Tb_CheckList';

    public static function save($dateEntree,$statut,$idTache,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?, [statut] = ?, [idTache] = ?, [idUser] = ? WHERE [idCheckList] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($statut),htmlentities($idTache),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[statut],[idTache],[idUser]) VALUES (?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($statut),htmlentities($idTache),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function oldCapDay($today,$idTache,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idTache] = ".$idTache." AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }
	
	public static function searchTache($begin,$end,$idTache,$idUser)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' AND [idTache] = ".$idTache." AND [idUser] = ".$idUser;
		return self::querySelect($sql);
        
    }
	
	public static function selectPeriod($debutDebut,$debutFin)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."' ORDER BY [idCheckList] DESC";
		return self::querySelect($sql);
        
    }
	

}