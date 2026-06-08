<?php

namespace Core\Database;

use Core\Model\Table;

class Denonciations extends Table
{
	
    protected static $table = 'Tb_Denonciations';

    public static function save($dateEntree,$dateArrivee,$observations,$nomConstatateur,$idAgenceConserne,$idChauffeurs,$statut,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[dateArrivee] = ?,[observations] = ?,[nomConstatateur] = ?,[idAgenceConserne] = ?,[idUser] = ?,[idChauffeurs] = ?,[statut] = ? WHERE [idDenonciations] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($dateArrivee),htmlentities($observations),htmlentities($nomConstatateur),htmlentities($idAgenceConserne),htmlentities($idChauffeurs),htmlentities($statut),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[dateArrivee],[observations],[nomConstatateur],[idAgenceConserne],[idChauffeurs],[statut],[idUser]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($dateArrivee),htmlentities($observations),htmlentities($nomConstatateur),htmlentities($idAgenceConserne),htmlentities($idChauffeurs),htmlentities($statut),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($justifications,$obsJustificatifs,$statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [justifications] = ?, [obsJustificatifs] = ?, [statut] = ? WHERE [idDenonciations] = ?';
		$param = array(htmlentities($justifications),htmlentities($obsJustificatifs),htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
    
}