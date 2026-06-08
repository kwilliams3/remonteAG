<?php

namespace Core\Database;

use Core\Model\Table;

class EspaceVides extends Table
{  
    protected static $table = 'Tb_EspaceVides';
    
    /*   [idChecklist]
      ,[dateEntree]  */

    public static function save($codeArticles,$numeroBC,$observations,$dateEntree,$idAgence,$idUser,$idChecklist,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [codeArticles] = ?, [numeroBC] = ?, [observations] = ?, [dateEntree] = ?, [idAgence] = ?, [idUser] = ?, [idChecklist] = ? WHERE [idEspaceVides] = ?';
            $param = array(htmlentities($codeArticles),htmlentities($numeroBC),htmlentities($observations),htmlentities($dateEntree),htmlentities($idAgence),htmlentities($idUser),htmlentities($idChecklist),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([codeArticles],[numeroBC],[observations],[dateEntree], [idAgence], [idUser], [idChecklist]) VALUES (?,?,?,?,?,?,?) ';
            $param = array(htmlentities($codeArticles),htmlentities($numeroBC),htmlentities($observations),htmlentities($dateEntree),htmlentities($idAgence),htmlentities($idUser),htmlentities($idChecklist));
            return self::query($sql, $param);
        }
    }
    
    public static function oldCapDay($today,$idChecklist,$idAgence,$id)
    {
		$sql = " SELECT * FROM [dbo].[". self::getTable() ."] WHERE [dateEntree] = '".$today."' AND [idChecklist] = ".$idChecklist." AND [idAgence] = ".$idAgence." AND [idUser] = ".$id;
		return self::querySelect($sql);
        
    }

}