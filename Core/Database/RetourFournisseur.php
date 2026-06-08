<?php

namespace Core\Database;

use Core\Model\Table;

class RetourFournisseur extends Table
{

    protected static $table = 'Tb_RetourFournisseur';

    public static function save($famille,$codeArticle,$designation,$qtite,$dateEntree,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [famille] = ?,[codeArticle] = ?,[designation] = ?,[qtite] = ?,[dateEntree] = ?,[idUser] = ? WHERE [idRetourFournisseur] = ?';
            $param = array(htmlentities($famille),htmlentities($codeArticle),htmlentities($designation),htmlentities($qtite),htmlentities($dateEntree),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([famille],[codeArticle],[designation],[qtite],[dateEntree],[idUser]) VALUES (?,?,?,?,?,?) ';
			$param = array(htmlentities($famille),htmlentities($codeArticle),htmlentities($designation),htmlentities($qtite),htmlentities($dateEntree),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }

}