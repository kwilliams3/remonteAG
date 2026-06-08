<?php

namespace Core\Database;

use Core\Model\Table;

class Packs extends Table
{
	
    protected static $table = 'Tb_Packs';
	
	/*          */

    public static function save($dateEntree,$designation,$observationsCcial,$idUser,$statut,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[designation] = ?,[observationCcial] = ?,[idUser] = ?,[statut] = ? WHERE [idPacks] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($observationsCcial),htmlentities($idUser),htmlentities($statut),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[designation],[observationCcial],[idUser],[statut]) VALUES (?,?,?,?,?)';
			$param = array(htmlentities($dateEntree),htmlentities($designation),htmlentities($observationsCcial),htmlentities($idUser),htmlentities($statut));
           
			return self::query($sql, $param);
        }
    }
	
	public static function lastInsert(){
        $sql = 'SELECT MAX([idPacks]) AS last FROM [dbo].['.self::getTable().']';
        return self::querySelect($sql);
    }
	
	public static function miseJourStatut($statut,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [statut] = ? WHERE [idPacks] = ?';
		$param = array(htmlentities($statut),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourValidation($date,$validation,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateValidation] = ?, [validationAchat] = ? WHERE [idPacks] = ?';
		$param = array(htmlentities($date),htmlentities($validation),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	public static function miseJourPacksAchat($codeX3,$codeSage,$qtite,$prix,$observations,$id)
    {
		$sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codePacksX3] = ?, [codePacksSage] = ?, [qtite] = ?, [prix] = ?, [observationAchat] = ? WHERE [idPacks] = ?';
		$param = array(htmlentities($codeX3),htmlentities($codeSage),htmlentities($qtite),htmlentities($prix),htmlentities($observations),htmlentities($id));
		return self::query($sql, $param);
        
    }
	
	
	
}