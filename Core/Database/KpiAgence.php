<?php

namespace Core\Database;

use Core\Model\Table;

class KpiAgence extends Table
{

    protected static $table = 'Tb_KpiAgence';
	
    public static function save($dateEntree,$valeur,$idKPI,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?, [valeur] = ?, [idKPI] = ?, [idUser] = ? WHERE [idKpiAgence] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($valeur),htmlentities($idKPI),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree], [valeur], [idKPI], [idUser]) VALUES (?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($valeur),htmlentities($idKPI),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	
	public static function oldCapDay($today,$idKpi,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idKPI] = ".$idKpi." AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }
	
	public static function searchkPI($begin,$end,$idKPI,$idUser)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' AND [idKPI] = ".$idKPI." AND [idUser] = ".$idUser;
		return self::querySelect($sql);
        
    }
	

}