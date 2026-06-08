<?php

namespace Core\Database;

use Core\Model\Table;

class CompteRendu extends Table
{

    protected static $table = 'Tb_CompteRendu';

    public static function save($dateEntree,$codeArticle,$designation,$famille,$bonDeCommande,$observations,$idUser,$idAgence,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[codeArticle] = ?,[designation] = ?,[famille] = ?,[bonDeCommande] = ?,[observations] = ?,[idUser] = ?,[idAgence] = ? WHERE [idCompteRendu] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($bonDeCommande),htmlentities($observations),htmlentities($idUser),htmlentities($idAgence),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[bonDeCommande],[observations],[idUser],[idAgence]) VALUES (?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($bonDeCommande),htmlentities($observations),htmlentities($idUser),htmlentities($idAgence));
            return self::query($sql, $param);
        }
    }
	
}