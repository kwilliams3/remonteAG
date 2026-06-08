<?php

namespace Core\Database;

use Core\Model\Table;

class ActionsStrategie extends Table
{  
    protected static $table = 'Tb_ActionsStrategie';

    public static function save($designation,$pilote,$delai,$dateDebut,$dateFin,$idStrategie,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [pilote] = ?, [delai] = ?, [dateDebut] = ?, [dateFin] = ?, [idStrategie] = ? WHERE [idActionsStrategie] = ?';
            $param = array(htmlentities($designation),htmlentities($pilote),htmlentities($delai),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($idStrategie),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[pilote],[delai],[dateDebut],[dateFin],[idStrategie]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($pilote),htmlentities($delai),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($idStrategie));
            return self::query($sql, $param);
        }
    }
    
    public static function searchByStrategie($id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [idStrategie] = ".$id;
        return self::querySelect($sql);
        
    }
    

}