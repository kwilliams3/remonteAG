<?php

namespace Core\Database;

use Core\Model\Table;

class SuiviCargaisons extends Table
{

    protected static $table = 'Tb_SuiviCargaisons';

    public static function save($dateEntree,$semiCiment,$fer,$toles,$autres,$divers,$total,$idUser,$agence,$idChecklist,$observations,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?, [semiCiment] = ? , [fer] = ?, [toles] = ?, [autres] = ?, [divers] = ?, [total] = ?, [idUser] = ? , [agence] = ? , [idChecklist] = ? , [observations] = ? WHERE [idSuiviCargaisons] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($semiCiment),htmlentities($fer),htmlentities($toles),htmlentities($autres),htmlentities($divers),htmlentities($total),htmlentities($idUser),htmlentities($agence),htmlentities($idChecklist),htmlentities($observations),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[semiCiment],[fer],[toles],[autres],[divers],[total],[idUser],[agence],[idChecklist],[observations]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($semiCiment),htmlentities($fer),htmlentities($toles),htmlentities($autres),htmlentities($divers),htmlentities($total),htmlentities($idUser),htmlentities($agence),htmlentities($idChecklist),htmlentities($observations));
            return self::query($sql, $param);
        }
    }
    
    public static function oldCapDay($today,$idChecklist,$idAgence,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idChecklist] = ".$idChecklist." AND [agence] = ".$idAgence." AND [idUser] = ".$id;
        return self::querySelect($sql);
        
    }
	

}