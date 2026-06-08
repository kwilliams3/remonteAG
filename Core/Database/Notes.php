<?php

namespace Core\Database;

use Core\Model\Table;

class Notes extends Table
{

    protected static $table = 'Tb_Notes';
    
    /*  [idNotes]
      ,[designation]
      ,[idUser]
      ,[piecesJointes]
      ,[dateEntree]  */

    public static function save($dateEntree,$designation,$piecesJointes,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?, [designation] = ?, [piecesJointes] = ?, [idUser] = ? WHERE [idNotes] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($piecesJointes),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[designation],[piecesJointes],[idUser]) VALUES (?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($piecesJointes),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
}