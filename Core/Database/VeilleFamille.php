<?php

namespace Core\Database;

use Core\Model\Table;

class VeilleFamille extends Table
{
	
    protected static $table = 'Tb_VeilleFamille';

    public static function save($dateEntree,$famille,$observations,$idUser,$idAgence,$statut,$id = null)
    {	
	  
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[famille] = ?,[observations] = ?,[idUser] = ?,[idAgence] = ?,[statut] = ? WHERE [idVeilleFamille] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($famille),htmlentities($observations),htmlentities($idUser),htmlentities($idAgence),htmlentities($statut),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[famille],[observations],[idUser],[idAgence],[statut]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($famille),htmlentities($observations),htmlentities($idUser),htmlentities($idAgence),htmlentities($statut));
            return self::query($sql, $param);
        }
    }
	
	public static function miseJour($observationsAchat,$id)
		{
			$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [observationsAchat] = ? WHERE [idVeilleFamille] = ?';
			$param = array(htmlentities($observation),htmlentities($id));
			return self::query($sql, $param);
			
		}
		
	public static function searchVeilleFamilleByAg($famille,$agence)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [famille] = '".$famille."' AND [idAgence] = ".$agence;
		return self::querySelect($sql);
        
    }
	
	public static function searchVeilleFamilleByAgByPeriod($begin,$end,$idAgence)
    {
		
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."]  WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' AND [idAgence] = ".$idAgence;
		  return self::querySelect($sql);
		  
		// $sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [DATE_FACTURE] BETWEEN '".$begin."' AND '".$end."' AND [VENDEUR] = ".$code."'";
		 // return self::querySelect($sql,null,true,'ERP');
        
    }

}