<?php

namespace Core\Database;

use Core\Model\Table;

class ContratsClientsNew2080Hist extends Table
{

    protected static $table = 'Tb_ContratsClientsNew2080Hist';

    public static function save($dateEntree,$dateDebut,$dateFin,$nomContrat,$idClientNew2080,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ? ,[dateDebut] = ?,[dateFin] = ?,[nomContrat] = ?,[idClientNew2080] = ?,[idUser] = ? WHERE [idContratsClientsNew2080Hist] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($nomContrat),htmlentities($idClientNew2080),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateDebut],[dateFin],[nomContrat],[idClientNew2080],[idUser]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($nomContrat),htmlentities($idClientNew2080),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }

}