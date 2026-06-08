<?php

namespace Core\Database;

use Core\Model\Table;

class OTReponses extends Table
{

    protected static $table = 'Tb_OTReponses';
	
    public static function save($qtiteDepart,$qtiteArrivee,$piecesJointes,$idOT,$idUser,$dateEntree,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [qtiteDepart] = ?,[qtiteArrive] = ?,[piecesJointes] = ?,[idOT] = ?,[idUser] = ?,[dateEntree]= ? WHERE [idOTReponses] = ?';
            $param = array(htmlentities($qtiteDepart),htmlentities($qtiteArrivee),htmlentities($piecesJointes),htmlentities($idOT),htmlentities($idUser),htmlentities($dateEntree),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([qtiteDepart],[qtiteArrive],[piecesJointes],[idOT],[idUser],[dateEntree]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($qtiteDepart),htmlentities($qtiteArrivee),htmlentities($piecesJointes),htmlentities($idOT),htmlentities($idUser),htmlentities($dateEntree));
            return self::query($sql, $param);
        }
    }
	
	public static function saveQtitDepart($qtiteDepart,$idOT,$idUser,$dateEntree)
    {
		$sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([qtiteDepart],[idOT],[idUser],[dateEntree]) VALUES (?,?,?,?) ';
		$param = array(htmlentities($qtiteDepart),htmlentities($idOT),htmlentities($idUser),htmlentities($dateEntree));
		return self::query($sql, $param);
        
    }
	
	public static function compareOT($idOT,$idUser)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idOT] = ".$idOT." AND [idUser] = ".$idUser;
		return self::querySelect($sql);
        
    }
	
	public static function allReponses($idOT)
    {
		$sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idOT] = ".$idOT;
		return self::querySelect($sql);
        
    }

}