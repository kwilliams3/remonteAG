<?php

namespace Core\Database;

use Core\Model\Table;

class ProblemeRecense extends Table
{
    protected static $table = 'Tb_ProblemeRecense';

    public static function save($dateEntree,$typePb,$descriptionPB,$solutionsPB,$idUser,$IdAgence,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[typePb] = ? ,[descriptionPB] = ? ,[solutionsPB] = ? ,[idUser] = ? ,[IdAgence] = ? WHERE [idProblemeRecense] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($typePb),htmlentities($descriptionPB),htmlentities($solutionsPB),htmlentities($idUser),htmlentities($IdAgence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[typePb],[descriptionPB],[solutionsPB],[idUser],[IdAgence]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($typePb),htmlentities($descriptionPB),htmlentities($solutionsPB),htmlentities($idUser),htmlentities($IdAgence));
            return self::query($sql, $param);
        }
    }
	
}