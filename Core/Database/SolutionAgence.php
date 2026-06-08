<?php

namespace Core\Database;

use Core\Model\Table;

class SolutionAgence extends Table
{

    protected static $table = 'Tb_SolutionAgence';
	
    public static function save($typeDifficulte,$pilotes,$service,$contact,$description,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [typeDifficulte] = ?, [pilotes] = ? , [service] = ? , [contact] = ? , [description] = ? WHERE [idSolutionAgence] = ?';
            $param = array(htmlentities($typeDifficulte),htmlentities($pilotes),htmlentities($service),htmlentities($contact),htmlentities($description),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([typeDifficulte],[pilotes],[service],[contact],[description]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($typeDifficulte),htmlentities($pilotes),htmlentities($service),htmlentities($contact),htmlentities($description));
            return self::query($sql, $param);
        }
    }
	
}