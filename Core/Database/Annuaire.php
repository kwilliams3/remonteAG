<?php

namespace Core\Database;

use Core\Model\Table;

class Annuaire extends Table
{

    protected static $table = 'Tb_Annuaire';
	
    public static function save($telephone,$nomChef,$site,$poste,$categorie,$type,$matricule,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [telephone] = ?, [nomChef] = ? , [site] = ? , [poste] = ? , [categorie] = ?, [type] = ?, [matricule] = ? WHERE [idAnnuaire] = ?';
            $param = array(htmlentities($telephone),htmlentities($nomChef),htmlentities($site),htmlentities($poste),htmlentities($categorie),htmlentities($type),htmlentities($matricule),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([telephone],[nomChef],[site],[poste],[categorie],[type],[matricule]) VALUES (?,?,?,?,?,?,?) ';
            $param = array(htmlentities($telephone),htmlentities($nomChef),htmlentities($site),htmlentities($poste),htmlentities($categorie),htmlentities($type),htmlentities($matricule));
            return self::query($sql, $param);
        }
    }
	
	
	public static function SearchByCat($categrie){

        $sql = "SELECT * FROM [dbo].[".self::getTable()."] where [categorie] = '".$categrie."'";

        return self::querySelect($sql);
    }

	
}