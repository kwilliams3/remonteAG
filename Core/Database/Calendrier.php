<?php

namespace Core\Database;

use Core\Model\Table;

class Calendrier  extends Table
{

    protected static $table = 'Tb_Calendrier';

    public static function save($tachesStrategiques,$periodicite,$outils,$pilotes,$recurence,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [tachesStrategiques] = ? ,[periodicite] = ? ,[outils] = ?,[pilotes] = ? ,[recurence] = ? ,[idUser] = ? WHERE [idCalendrier] = ?';
            $param = array(htmlentities($tachesStrategiques),htmlentities($periodicite),htmlentities($outils),htmlentities($pilotes),htmlentities($recurence),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([tachesStrategiques],[periodicite],[outils],[pilotes],[recurence],[idUser]) VALUES (?,?,?,?,?,?) ';
             $param = array(htmlentities($tachesStrategiques),htmlentities($periodicite),htmlentities($outils),htmlentities($pilotes),htmlentities($recurence),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	

}