<?php

namespace Core\Database;

use Core\Model\Table;

class VeillesFamilles extends Table
{

    protected static $table = 'Tb_VeillesFamilles';


    public static function searchAll(){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."]";
        $param = array();
        return self::querySelect($sql,$param);
    }   
    
    public static function searchByDate($begin,$end){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."'";
        $param = array();
        return self::querySelect($sql,$param);
    }  
    
    public static function searchByAgence($begin,$end,$agence,$famille){
        $sql = "SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] BETWEEN '".$begin."' AND '".$end."' AND [famille] = '".$famille."' AND [Agence] = '".$agence."'";
        $param = array();
        return self::querySelect($sql,$param);
    }  
    
    public static function searchAllFamille(){
        $sql = "SELECT DISTINCT [famille] FROM [dbo].[". self::getTable() ."]";
        $param = array();
        return self::querySelect($sql,$param);
    } 
    
    public static function searchAllAgences(){
        $sql = "SELECT DISTINCT [Agence] FROM [dbo].[". self::getTable() ."]";
        $param = array();
        return self::querySelect($sql,$param);
    }
    
}