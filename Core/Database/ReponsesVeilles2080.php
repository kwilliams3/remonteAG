<?php

namespace Core\Database;

use Core\Model\Table;

class ReponsesVeilles2080 extends Table
{

    protected static $table = 'Tb_ReponsesVeilles2080';
    
    public static function save($dateEntree,$codeArticle,$designation,$famille,$familleDetail,$categorie,$nomConcurrent,$prixConcurrent,$prixSRPC,$observationAG,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree]  = ? ,[codeArticle] = ?,[designation] = ? ,[famille] = ?,[familleDetail] = ?,[categorie] = ?,[nomConcurrent] = ?,[prixConcurrent] = ?,[prixSRPC] = ?,[observationAG] = ?,[idUser] = ? WHERE [idReponsesVeilles2080] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($familleDetail),htmlentities($categorie),htmlentities($nomConcurrent),htmlentities($prixConcurrent),htmlentities($prixSRPC),htmlentities($observationAG),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[codeArticle],[designation],[famille],[familleDetail],[categorie],[nomConcurrent],[prixConcurrent],[prixSRPC],[observationAG],[idUser]) VALUES (?,?,?,?,?,?,?,?,?,?,?) ';
            $param = array(htmlentities($dateEntree),htmlentities($codeArticle),htmlentities($designation),htmlentities($famille),htmlentities($familleDetail),htmlentities($categorie),htmlentities($nomConcurrent),htmlentities($prixConcurrent),htmlentities($prixSRPC),htmlentities($observationAG),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }
	

}