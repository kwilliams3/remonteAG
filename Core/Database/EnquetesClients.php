<?php

namespace Core\Database;

use Core\Model\Table;

class EnquetesClients extends Table
{

    protected static $table = 'Tb_EnquetesClient';
	
    public static function save($designation,$dateDebut,$dateFin,$description,$dateEntree,$idUser,$statut,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [designation] = ?,[dateDebut] = ?,[dateFin] = ?,[description] = ?,[dateEntree] = ?,[idUser] = ? ,[statut] = ? WHERE [idEnquetesClient] = ?';
            $param = array(htmlentities($designation),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($description),htmlentities($dateEntree),htmlentities($idUser),htmlentities($statut),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([designation],[dateDebut],[dateFin],[description],[dateEntree],[idUser],[statut]) VALUES (?,?,?,?,?,?,?) ';
			$param = array(htmlentities($designation),htmlentities($dateDebut),htmlentities($dateFin),htmlentities($description),htmlentities($dateEntree),htmlentities($idUser),htmlentities($statut));
            return self::query($sql, $param);
        }
    }
	
}