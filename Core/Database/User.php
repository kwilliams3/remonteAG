<?php

namespace Core\Database;

use Core\Model\Table;

class User extends Table
{

    protected static $table = 'Tb_User';


    public static function save($login,$password,$agence,$privilege,$famille,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [login] = ?, [password] = ?, [privilege] = ?, [agence] = ?, [famille] = ? WHERE [idUser] = ?';
            $param = array(htmlentities($login),htmlentities($password),htmlentities($privilege),htmlentities($agence),htmlentities($famille),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([login],[password],[privilege],[agence],[famille]) VALUES (?,?,?,?,?) ';
            $param = array(htmlentities($login),htmlentities($password),htmlentities($privilege),htmlentities($agence),htmlentities($famille));
            return self::query($sql, $param);
        }
    } 
	
	public static function searchByPrivilege(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [privilege] IN ('Agence')";
        $param = array();
        return self::querySelect($sql,$param);
    }
	
	public static function searchBylogin($login){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [login] = ?";
        $param = array($login);
        return self::querySelect($sql,$param);
    }
	
	public static function resetPassword($password,$id){
        $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [password] = ? WHERE [idUser] = ?';
        $param = array($password,$id);
        return self::querySelect($sql,$param);
    }
	
	public static function searchByUser(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [login] IN ('CA Axe','CA Showroom ','CA Yassa ','CA Grd Hangar ','CA Emeraude ','CA Sodiko ','CA Mboppi ','CA Beach ','DJELENG ','TAMDJA ','BAMENDA ','BERTOUA ','NGAOUNDERE ','MESSASSI ','NLONGKAK ','PDV MOKOLO ','HM MOKOLO','KRIBI','admin')";
        $param = array();
        return self::querySelect($sql,$param);
    }
	
	/* public static function clientsNoCarte(){
        $sql = "SELECT * FROM [dbo].[Tb_Client] WHERE [Tb_Client].[idClient] NOT IN (SELECT [Tb_Carte].[id_clt]  FROM [Tb_Carte])";
        return self::querySelect($sql);
    } */

}