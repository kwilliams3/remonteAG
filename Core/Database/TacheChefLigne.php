<?php

namespace Core\Database;

use Core\Model\Table;

class TacheChefLigne extends Table
{

    protected static $table = 'Tb_TacheChefLigne';
	
    public static function save($designation,$indicateursMajeurs,$actionsChecklist,$heure,$periodicite,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?, [indicateursMajeurs] = ? , [actionsChecklist] = ?, [heure] = ?, [periodicite] = ? WHERE [idTacheChefLigne] = ?';
            $param = array(htmlentities($designation),htmlentities($indicateursMajeurs),htmlentities($actionsChecklist),htmlentities($heure),htmlentities($periodicite),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation], [indicateursMajeurs], [actionsChecklist], [heure],[periodicite]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($designation),htmlentities($indicateursMajeurs),htmlentities($actionsChecklist),htmlentities($heure),htmlentities($periodicite));
            return self::query($sql, $param);
        }
    }
}