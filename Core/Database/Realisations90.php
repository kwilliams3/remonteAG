<?php

namespace Core\Database;

use Core\Model\Table;

class Realisations90 extends Table
{

    protected static $table = 'Tb_Realisations90';

    public static function save($Realisations90,$idUser,$dateEntree,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [Realisations90] = ?,[idUser] = ?,[dateEntree]= ? WHERE [idCap] = ?';
            $param = array(htmlentities($Realisations90),htmlentities($idUser),htmlentities($dateEntree),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([Realisations90],[idUser],[dateEntree]) VALUES (?,?,?) ';
            $param = array(htmlentities($Realisations90),htmlentities($idUser),htmlentities($dateEntree));
            return self::query($sql, $param);
        }
    }
	
	public static function oldCapDay($today,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }
	

}