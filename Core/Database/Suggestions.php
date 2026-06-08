<?php

namespace Core\Database;

use Core\Model\Table;

class Suggestions extends Table
{
	
    protected static $table = 'Tb_Suggestions';

    public static function save($dateEntree,$description,$typeSuggestion,$justificatifs,$proposition,$idUser,$idAgence,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[description] = ?,[typeSuggestion] = ?,[justificatifs] = ?,[proposition] = ?,[idUser] = ?,[idAgence] = ? WHERE [idSuggestions] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($description),htmlentities($typeSuggestion),htmlentities($justificatifs),htmlentities($proposition),htmlentities($idUser),htmlentities($idAgence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[description],[typeSuggestion],[justificatifs],[proposition],[idUser],[idAgence]) VALUES (?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($description),htmlentities($typeSuggestion),htmlentities($justificatifs),htmlentities($proposition),htmlentities($idUser),htmlentities($idAgence));
            return self::query($sql, $param);
        }
    }
}