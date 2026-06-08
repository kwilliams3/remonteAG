<?php

namespace Core\Database;

use Core\Model\Table;

class Cap extends Table
{

    protected static $table = 'Tb_Cap';

    public static function save($tauxJournalier,$Realisations90,$RealisationsAV,$nbreLivraison,$idUser,$dateEntree,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [tauxJournalier] = ?,[Realisations90] = ?,[RealisationsAV] = ?,[nbreLivraison] = ?,[idUser] = ?,[dateEntree]= ? WHERE [idCap] = ?';
            $param = array(htmlentities($tauxJournalier),htmlentities($Realisations90),htmlentities($RealisationsAV),htmlentities($nbreLivraison),htmlentities($idUser),htmlentities($dateEntree),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([tauxJournalier],[Realisations90],[RealisationsAV],[nbreLivraison],[idUser],[dateEntree]) VALUES (?,?,?,?,?,?) ';
            $param = array(htmlentities($tauxJournalier),htmlentities($Realisations90),htmlentities($RealisationsAV),htmlentities($nbreLivraison),htmlentities($idUser),htmlentities($dateEntree));
            return self::query($sql, $param);
        }
    }
	
	public static function oldCapDay($today,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }
	

}