<?php

namespace Core\Database;

use Core\Model\Table;

class RistournesClientsNew2080 extends Table
{

    protected static $table = 'Tb_ContratsClientsNew2080Hist';

    public static function save($dateEntree,$dateEmission,$ristourne,$idClientsNew2080,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ? ,[dateEmission] = ?,[ristourne] = ?,[idClientsNew2080] = ?,[idUser] = ? WHERE [idRistournesClientsNew2080Hist] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($dateEmission),htmlentities($ristourne),htmlentities($idClientsNew2080),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateEmission],[ristourne],[idClientsNew2080],[idUser]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($dateEmission),htmlentities($ristourne),htmlentities($idClientsNew2080),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }

}