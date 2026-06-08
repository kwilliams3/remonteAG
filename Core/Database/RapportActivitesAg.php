<?php

namespace Core\Database;

use Core\Model\Table;

class RapportActivitesAg extends Table
{

    protected static $table = 'Tb_RapportActivitesAG2';
    
    /*   [idRapportActivitesAG]
      ,[dateEntree]
      ,[commentaires]
      ,[idUser]
      ,[idAgence]
      ,[idTache]
  FROM [dbo].[Tb_RapportActivitesAG]    */

    public static function save($dateEntree,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[commentaires] = ?,[idUser] = ? ,[idAgence] = ?,[idTache] = ? ,[nombre] = ? WHERE [idRapportActivitesAG2] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($commentaires),htmlentities($idUser),htmlentities($idAgence),htmlentities($idTache),htmlentities($nombre),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[commentaires],[idUser],[idAgence],[idTache],[nombre]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($commentaires),htmlentities($idUser),htmlentities($idAgence),htmlentities($idTache),htmlentities($nombre));
            return self::query($sql, $param);
        }
    }
	
	public static function searchByAgence($idAgence,$dateEntree,$idTache){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idAgence] = ".$idAgence." AND [dateEntree] = '".$dateEntree."' AND [idTache] = ".$idTache;
        $param = array();
        return self::querySelect($sql,$param);
    }
    
    public static function selectPeriod($debutDebut,$debutFin)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."' ORDER BY [idRapportActivitesAG2] DESC";
		return self::querySelect($sql);
        
    }
	

}