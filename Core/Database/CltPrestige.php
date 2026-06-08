<?php

namespace Core\Database;

use Core\Model\Table;

class CltPrestige extends Table
{
	
    protected static $table = 'Tb_CltPrestige';
	
    public static function save($dateEntree,$nomClient,$vendeur,$contact,$typeClient,$articlesAchetes,$valeurAchats,$observations,$idUser,$id = null)
    {
        if (isset($id)) {
            $sql = 'UPDATE [dbo].[' . self::getTable() . '] SET [dateEntree] = ?,[nomClient] = ?,[vendeur] = ?,[contact] = ?,[typeClient] = ?,[articlesAchetes] = ?,[valeurAchats] = ?,[observations] = ? ,[idUser] = ? WHERE [idCltPrestige] = ?';
            $param = array(htmlentities($dateEntree),htmlentities($nomClient),htmlentities($vendeur),htmlentities($contact),htmlentities($typeClient),htmlentities($articlesAchetes),htmlentities($valeurAchats),htmlentities($observations),htmlentities($idUser),htmlentities($id));
            return self::query($sql, $param);
        } else {
            $sql = 'INSERT INTO [dbo].[' . self::getTable() . '] ([dateEntree],[nomClient],[vendeur],[contact],[typeClient],[articlesAchetes],[valeurAchats],[observations],[idUser]) VALUES (?,?,?,?,?,?,?,?,?) ';
			$param = array(htmlentities($dateEntree),htmlentities($nomClient),htmlentities($vendeur),htmlentities($contact),htmlentities($typeClient),htmlentities($articlesAchetes),htmlentities($valeurAchats),htmlentities($observations),htmlentities($idUser));
            return self::query($sql, $param);
        }
    }

}