<?php

namespace Core\Database;

use Core\Model\Table;

class NvoRapportActivitesAg extends Table
{

    protected static $table = 'Tb_NvoRapportActivitesAG';


    public static function save($dateEntree,$famille,$commentaires,$idUser,$idAgence,$idTache,$nombre,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[famille] = ?,[commentaires] = ?,[idUser] = ? ,[idAgence] = ?,[idTache] = ? ,[nombre] = ? WHERE [idNvoRapportActivitesAG] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($famille),htmlentities($commentaires),htmlentities($idUser),htmlentities($idAgence),htmlentities($idTache),htmlentities($nombre),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[famille],[commentaires],[idUser],[idAgence],[idTache],[nombre]) VALUES (?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($famille),htmlentities($commentaires),htmlentities($idUser),htmlentities($idAgence),htmlentities($idTache),htmlentities($nombre));
            return self::query($sql, $param);
        }
    }
	
	public static function searchByAgence($idAgence,$debutDebut,$debutFin,$idTache,$famille){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idAgence] = ".$idAgence." AND [famille] = '".$famille."' AND [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."' AND [idTache] = ".$idTache;
        $param = array();
        return self::querySelect($sql,$param);
    }
    
    public static function searchByAgenceOutFamille($idAgence,$debutDebut,$debutFin,$idTache){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idAgence] = ".$idAgence." AND [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."' AND [idTache] = ".$idTache;
        $param = array();
        return self::querySelect($sql,$param);
    }
    
    public static function searchByAgenceFamille($idAgence,$debutDebut,$debutFin,$famille){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idAgence] = ".$idAgence." AND [famille] = '".$famille."' AND [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."'";
        $param = array();
        return self::querySelect($sql,$param);
    }
    
    public static function selectPeriod($debutDebut,$debutFin)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$debutDebut."' AND '".$debutFin."' ORDER BY [idNvoRapportActivitesAG] DESC";
		return self::querySelect($sql);
        
    }
	

}