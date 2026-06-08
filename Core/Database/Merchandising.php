<?php

namespace Core\Database;

use Core\Model\Table;

class Merchandising extends Table
{
    protected static $table = 'Tb_Merchandising';

    public static function save($dateEntree,$familleArt,$motifMerchandising,$observationsAg,$designation,$agence,$statut,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[familleArt] = ?,[motifMerchandising] = ?,[observationsAg] = ?,[idPresentoire] = ?,[agence] = ?,[statut] = ?,[idUser] = ? WHERE [idMerchandising] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($familleArt),htmlentities($motifMerchandising),htmlentities($observationsAg),htmlentities($designation),htmlentities($agence),htmlentities($statut),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[familleArt],[motifMerchandising],[observationsAg],[idPresentoire],[agence],[statut],[idUser]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($familleArt),htmlentities($motifMerchandising),htmlentities($observationsAg),htmlentities($designation),htmlentities($agence),htmlentities($statut),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
    
    public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idMerchandising] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
    
    public static function miseJourCcial($observation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationsSceCon] = ? WHERE [idMerchandising] = ?';
		$param = array(htmlentities($observation),htmlentities($id));
		return self::query($sql, $param);
        
    }
    
}